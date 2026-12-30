<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Rental;
use App\Models\RentalGuarantee;
use App\Models\RentalPayment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleHealthLog;
use App\Models\VehicleInspection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@deeliatrans.id'],
            [
                'name' => 'Putra Suyapratama (Owner / PM)',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@deeliatrans.id'],
            [
                'name' => 'Admin Operasional Deelia Trans',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Generic non-sensitive demo placeholder image for Private Storage Blur Toggle demo
        $placeholderSvg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="400" viewBox="0 0 640 400">
  <rect width="640" height="400" rx="18" fill="#F1F5F9" stroke="#1E293B" stroke-width="4"/>
  <rect x="24" y="24" width="592" height="56" rx="8" fill="#1E293B"/>
  <text x="320" y="59" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#FFFFFF" text-anchor="middle">SAMPLE GUARANTEE DOCUMENT (DEMO)</text>
  <rect x="40" y="110" width="140" height="170" rx="10" fill="#CBD5E1" stroke="#64748B" stroke-width="2"/>
  <text x="110" y="200" font-family="Arial, sans-serif" font-size="14" fill="#334155" text-anchor="middle">PHOTO AREA</text>
  <text x="210" y="140" font-family="Arial, sans-serif" font-size="16" font-weight="bold" fill="#0F172A">Jenis Dokumen : Jaminan Demo</text>
  <text x="210" y="175" font-family="Arial, sans-serif" font-size="15" fill="#334155">Status Storage : Private Bucket</text>
  <text x="210" y="210" font-family="Arial, sans-serif" font-size="15" fill="#334155">Akses URL      : Temporary Signed URL (5 mnt)</text>
  <text x="210" y="245" font-family="Arial, sans-serif" font-size="15" fill="#334155">Audit Trail    : Tercatat di audit_logs</text>
  <rect x="40" y="315" width="560" height="50" rx="8" fill="#E2E8F0"/>
  <text x="320" y="346" font-family="Arial, sans-serif" font-size="14" font-weight="bold" fill="#1E293B" text-anchor="middle">DOKUMEN CONTOH PROTOTIPE — BUKAN DATA PRIBADI ASLI</text>
</svg>
SVG;
        Storage::disk('local')->put('sensitive-docs/demo-guarantee-placeholder.svg', $placeholderSvg);

        $defaultEquipment = [
            'stnk' => true,
            'tool_kit' => true,
            'ban_serep' => true,
            'dongkrak_handle' => true,
            'kunci_roda' => true,
            'segitiga_pengaman' => true,
            'radio_lcd_speaker' => true,
            'velg_racing' => true,
            'kotak_p3k' => true,
            'kunci_stir' => true,
            'sarung_stir' => true,
            'karpet' => true,
        ];

        $sampleCanvas = [
            'template_version' => 'mpv-4side-v1',
            'canvas_width' => 900,
            'canvas_height' => 520,
            'strokes' => [
                [
                    'color' => '#2563EB',
                    'width' => 4,
                    'type' => 'existing_damage',
                    'points' => [[165, 170], [195, 172], [220, 178]],
                ],
            ],
        ];

        // 5 Fleet Vehicles
        $avanza = Vehicle::create([
            'vehicle_type' => 'Toyota Avanza G 1.5 AT',
            'license_plate' => 'D 1428 ABC',
            'color' => 'Silver Metallic',
            'current_km' => 42350,
            'status' => 'rented',
            'latest_canvas_json' => $sampleCanvas,
            'latest_health_notes' => 'Baret halus lama pada pintu depan kiri (sudah tercatat).',
        ]);

        $innova = Vehicle::create([
            'vehicle_type' => 'Toyota Innova Zenix V Hybrid',
            'license_plate' => 'D 1902 ZNX',
            'color' => 'Hitam',
            'current_km' => 18900,
            'status' => 'available',
            'latest_canvas_json' => null,
            'latest_health_notes' => 'Kondisi prima, baru servis berkala 18.000 km.',
        ]);

        $xpander = Vehicle::create([
            'vehicle_type' => 'Mitsubishi Xpander Ultimate',
            'license_plate' => 'D 1675 XPD',
            'color' => 'Putih Mutiara',
            'current_km' => 31200,
            'status' => 'rented',
            'latest_canvas_json' => $sampleCanvas,
            'latest_health_notes' => 'Bumper belakang kanan ada goresan minor.',
        ]);

        $brio = Vehicle::create([
            'vehicle_type' => 'Honda Brio RS CVT',
            'license_plate' => 'D 1184 BRI',
            'color' => 'Kuning',
            'current_km' => 27400,
            'status' => 'available',
            'latest_canvas_json' => null,
            'latest_health_notes' => 'Bersih, siap jalan.',
        ]);

        $hiace = Vehicle::create([
            'vehicle_type' => 'Toyota Hiace Commuter',
            'license_plate' => 'D 7821 HCE',
            'color' => 'Putih',
            'current_km' => 65100,
            'status' => 'maintenance',
            'latest_canvas_json' => null,
            'latest_health_notes' => 'Sedang penggantian kampas rem & cek AC belakang.',
        ]);

        // Health Logs
        VehicleHealthLog::create([
            'vehicle_id' => $avanza->id,
            'recorded_by' => $admin->id,
            'category' => 'scratch',
            'severity' => 'minor',
            'side' => 'left',
            'description' => 'Baret halus 8 cm di pintu depan sisi kiri (lecet lama).',
            'is_resolved' => false,
        ]);

        VehicleHealthLog::create([
            'vehicle_id' => $hiace->id,
            'recorded_by' => $owner->id,
            'category' => 'service',
            'severity' => 'moderate',
            'side' => 'engine',
            'description' => 'Servis rutin 65.000 km + penggantian kampas rem depan.',
            'is_resolved' => false,
        ]);

        // Rental 1: ACTIVE (with Checkout Inspection, Guarantee for Blur Demo, and DP Payment)
        $rentalActive = Rental::create([
            'rental_code' => 'DT-202612-001',
            'vehicle_id' => $avanza->id,
            'created_by' => $admin->id,
            'customer_id_number' => 'DEMO-ID-001',
            'customer_name' => 'Andi Pratama',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Cihampelas No. 45, Bandung',
            'customer_instagram' => '@andipratama.bdg',
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(2),
            'duration_days' => 3,
            'base_price' => 1200000,
            'delivery_fee' => 50000,
            'pickup_fee' => 50000,
            'extension_fee' => 0,
            'penalty_fee' => 0,
            'rental_status' => 'active',
            'terms_accepted' => true,
            'terms_accepted_at' => now()->subDay(),
        ]);

        VehicleInspection::create([
            'rental_id' => $rentalActive->id,
            'inspected_by' => $admin->id,
            'inspection_type' => 'checkout',
            'odometer_km' => 42350,
            'fuel_level' => 6,
            'equipment_checklist' => $defaultEquipment,
            'canvas_annotations' => $sampleCanvas,
            'general_notes' => 'Baret lama pintu depan kiri sudah ditunjukkan ke penyewa.',
            'inspected_at' => now()->subDay(),
        ]);

        RentalGuarantee::create([
            'rental_id' => $rentalActive->id,
            'guarantee_type' => 'ktp',
            'owner_name' => 'Andi Pratama',
            'file_path' => 'sensitive-docs/demo-guarantee-placeholder.svg',
            'is_sensitive' => true,
            'return_status' => 'held',
        ]);

        RentalPayment::create([
            'rental_id' => $rentalActive->id,
            'recorded_by' => $admin->id,
            'payment_category' => 'dp',
            'payment_method' => 'transfer',
            'amount' => 500000,
            'notes' => 'Transfer BCA DP awal',
            'paid_at' => now()->subDay(),
        ]);
        $rentalActive->recalculateTotalsAndPaymentStatus();

        // Rental 2: PENDING_CLIENT (Ready for Client Portal Demo!)
        $rentalPending = Rental::create([
            'rental_code' => 'DT-202612-002',
            'vehicle_id' => $innova->id,
            'created_by' => $owner->id,
            'start_at' => now()->addHours(2),
            'end_at' => now()->addDays(2)->addHours(2),
            'duration_days' => 2,
            'base_price' => 1500000,
            'delivery_fee' => 75000,
            'pickup_fee' => 0,
            'rental_status' => 'pending_client',
        ]);

        VehicleInspection::create([
            'rental_id' => $rentalPending->id,
            'inspected_by' => $owner->id,
            'inspection_type' => 'checkout',
            'odometer_km' => 18900,
            'fuel_level' => 8,
            'equipment_checklist' => $defaultEquipment,
            'canvas_annotations' => null,
            'general_notes' => 'Unit mulus tanpa lecet, bensin penuh (F).',
            'inspected_at' => now(),
        ]);

        // Rental 3: OVERDUE (Demo Monitoring Board Alert!)
        $rentalOverdue = Rental::create([
            'rental_code' => 'DT-202612-003',
            'vehicle_id' => $xpander->id,
            'created_by' => $admin->id,
            'customer_id_number' => 'DEMO-ID-003',
            'customer_name' => 'Rina Kusuma',
            'customer_phone' => '082198765432',
            'customer_address' => 'Jl. Setiabudhi No. 112, Bandung',
            'customer_instagram' => '@rinakusuma',
            'start_at' => now()->subDays(3),
            'end_at' => now()->subHours(4),
            'duration_days' => 3,
            'base_price' => 1350000,
            'delivery_fee' => 0,
            'pickup_fee' => 50000,
            'rental_status' => 'overdue',
            'terms_accepted' => true,
            'terms_accepted_at' => now()->subDays(3),
        ]);

        VehicleInspection::create([
            'rental_id' => $rentalOverdue->id,
            'inspected_by' => $admin->id,
            'inspection_type' => 'checkout',
            'odometer_km' => 31200,
            'fuel_level' => 5,
            'equipment_checklist' => $defaultEquipment,
            'canvas_annotations' => $sampleCanvas,
            'general_notes' => 'Bumper belakang kanan ada goresan halus.',
            'inspected_at' => now()->subDays(3),
        ]);

        RentalGuarantee::create([
            'rental_id' => $rentalOverdue->id,
            'guarantee_type' => 'sim',
            'owner_name' => 'Rina Kusuma',
            'file_path' => 'sensitive-docs/demo-guarantee-placeholder.svg',
            'is_sensitive' => true,
            'return_status' => 'held',
        ]);

        RentalPayment::create([
            'rental_id' => $rentalOverdue->id,
            'recorded_by' => $admin->id,
            'payment_category' => 'dp',
            'payment_method' => 'cash',
            'amount' => 700000,
            'notes' => 'DP Tunai saat ambil unit',
            'paid_at' => now()->subDays(3),
        ]);
        $rentalOverdue->recalculateTotalsAndPaymentStatus();

        AuditLog::create([
            'user_id' => $owner->id,
            'action' => 'seed_initialized',
            'target_type' => 'System',
            'target_id' => 0,
            'ip_address' => '127.0.0.1',
            'metadata' => ['note' => 'Initial Deelia Trans prototype demo data seeded'],
        ]);
    }
}
