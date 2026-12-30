<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Rental;
use App\Models\RentalGuarantee;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeeliaTransE2ETest extends TestCase
{
    use RefreshDatabase;

    public function test_full_end_to_end_rental_canvas_blur_payment_and_pdf_flow(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        // RBAC check: Admin cannot view audit logs, Owner can
        $this->actingAs($admin)->get('/admin/audit-logs')->assertStatus(403);
        $this->actingAs($owner)->get('/admin/audit-logs')->assertStatus(200);

        // 1. Create vehicle
        $vehicle = Vehicle::create([
            'vehicle_type' => 'Toyota Avanza G',
            'license_plate' => 'D 9999 TST',
            'color' => 'Hitam',
            'current_km' => 10000,
            'status' => 'available',
        ]);

        // 2. Admin creates rental draft
        $this->actingAs($admin)->post('/admin/rentals', [
            'vehicle_id' => $vehicle->id,
            'start_at' => now()->addHour()->format('Y-m-d H:i:s'),
            'end_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'base_price' => 1000000,
            'delivery_fee' => 50000,
            'pickup_fee' => 50000,
        ])->assertRedirect();

        $rental = Rental::firstOrFail();
        $this->assertEquals('draft', $rental->rental_status);
        $this->assertEquals(1100000, $rental->total_amount);

        // 3. Admin completes 4-side checkout inspection
        $tinyPng = 'data:image/png;base64,' . base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
        $this->actingAs($admin)->post("/admin/rentals/{$rental->id}/inspection/checkout", [
            'odometer_km' => 10050,
            'fuel_level' => 7,
            'equipment' => ['stnk' => '1', 'tool_kit' => '1'],
            'canvas_annotations' => json_encode(['strokes' => [['color' => '#DC2626', 'points' => [[10, 10], [20, 20]]]]]),
            'canvas_image_data' => $tinyPng,
            'general_notes' => 'Baret kecil sisi kiri',
        ])->assertRedirect("/admin/rentals/{$rental->id}");

        $rental->refresh();
        $this->assertEquals('pending_client', $rental->rental_status);

        // 4. Client opens unique portal & submits data + private guarantee + e-signature
        $this->get("/sewa/{$rental->unique_token}")->assertStatus(200);

        $file = UploadedFile::fake()->image('doc.jpg', 400, 300);
        $this->post("/sewa/{$rental->unique_token}/submit", [
            'customer_id_number' => 'DEMO-999',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081200001111',
            'customer_address' => 'Jl. Braga No. 1, Bandung',
            'customer_instagram' => '@budisantoso',
            'guarantee_type' => 'ktp',
            'guarantee_owner_name' => 'Budi Santoso',
            'guarantee_file' => $file,
            'terms_accepted' => '1',
            'signature_data' => $tinyPng,
        ])->assertRedirect("/sewa/{$rental->unique_token}");

        $rental->refresh();
        $vehicle->refresh();
        $this->assertEquals('active', $rental->rental_status);
        $this->assertEquals('rented', $vehicle->status);

        // 5. Security: Guarantee stored in private disk & Toggle Unblur logs audit + returns signed URL
        $guarantee = RentalGuarantee::firstOrFail();
        Storage::disk('local')->assertExists($guarantee->file_path);

        $revealRes = $this->actingAs($admin)->postJson("/admin/guarantees/{$guarantee->id}/reveal");
        $revealRes->assertStatus(200)->assertJsonStructure(['signed_url', 'expires_in_seconds']);
        $this->assertTrue(AuditLog::where('action', 'unblur_guarantee')->where('target_id', $guarantee->id)->exists());

        // Stream works with signed URL for authenticated admin
        $signedUrl = $revealRes->json('signed_url');
        $this->actingAs($admin)->get($signedUrl)->assertStatus(200);

        // 6. Manual Payment: DP -> dp, Settlement -> paid
        $this->actingAs($admin)->post("/admin/rentals/{$rental->id}/payments", [
            'payment_category' => 'dp',
            'payment_method' => 'transfer',
            'amount' => 500000,
        ])->assertRedirect();
        $this->assertEquals('dp', $rental->fresh()->payment_status);

        $this->actingAs($admin)->post("/admin/rentals/{$rental->id}/payments", [
            'payment_category' => 'settlement',
            'payment_method' => 'cash',
            'amount' => 600000,
        ])->assertRedirect();
        $this->assertEquals('paid', $rental->fresh()->payment_status);

        // 7. Check-in rejects KM < checkout KM
        $this->actingAs($admin)->post("/admin/rentals/{$rental->id}/inspection/checkin", [
            'odometer_km' => 9999,
            'fuel_level' => 6,
        ])->assertSessionHasErrors('odometer_km');

        // 8. Printable PDF Bukti Sewa renders cleanly
        $this->get("/sewa/{$rental->unique_token}/pdf")
            ->assertStatus(200)
            ->assertSee($rental->rental_code)
            ->assertSee('Budi Santoso');
    }
}
