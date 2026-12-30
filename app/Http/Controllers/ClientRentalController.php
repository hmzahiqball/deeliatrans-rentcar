<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\RentalGuarantee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientRentalController extends Controller
{
    public const RENTAL_TERMS = [
        'Pembayaran uang sewa kendaraan dilakukan di muka.',
        'Penyewa wajib memeriksa kondisi (body, perlengkapan, peralatan) kendaraan sebelum serah terima.',
        'Penyewa bertanggung jawab penuh mengganti kerugian akibat kehilangan, kelalaian, dan lain-lain, termasuk pelanggaran hukum; selama kendaraan dalam masa perbaikan atau proses penyelesaian masalah tetap dihitung disewa tanpa kecuali.',
        'Pemberi sewa / pemilik tidak bertanggung jawab atas segala tindakan yang dilakukan oleh penyewa.',
        'Penyewa wajib melapor minimal 3 jam sebelum habis masa pakai apabila ingin memperpanjang masa sewa.',
        'Pada waktu pengembalian, kendaraan wajib dalam keadaan baik berikut perlengkapan dan peralatan lengkap; keterlambatan karena alasan apapun menjadi tanggung jawab Penyewa.',
        'Kendaraan tidak boleh dipindahtangankan kepada pihak lain.',
        'Khusus Penyewa yang memakai supir, biaya makan, parkir, tol, dan penginapan ditanggung oleh Penyewa.',
        'Dengan menandatangani surat ini, Penyewa menyetujui seluruh ketentuan perjanjian di atas.',
        'Apabila konsumen/penyewa terkena tilang elektronik (ETLE), biaya tilang sepenuhnya ditanggung konsumen/penyewa.',
    ];

    public function show(string $token): View
    {
        $rental = Rental::with([
            'vehicle.unresolvedHealthLogs',
            'checkoutInspection',
            'checkinInspection',
            'guarantees',
            'payments',
        ])->where('unique_token', $token)->firstOrFail();

        $terms = self::RENTAL_TERMS;
        $isEditable = in_array($rental->rental_status, ['draft', 'pending_client'], true);

        return view('client.rental-portal', compact('rental', 'terms', 'isEditable'));
    }

    public function submit(Request $request, string $token): RedirectResponse
    {
        $rental = Rental::with('vehicle')
            ->where('unique_token', $token)
            ->firstOrFail();

        if (! in_array($rental->rental_status, ['draft', 'pending_client'], true)) {
            return back()->withErrors(['status' => 'Formulir sewa ini sudah aktif dan terkunci.']);
        }

        $data = $request->validate([
            'customer_id_number' => ['required', 'string', 'max:50'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:1000'],
            'customer_instagram' => ['nullable', 'string', 'max:80'],
            'guarantee_type' => ['required', 'in:ktp,kk,ktm,paspor,stnk,sim,bpjs,npwp,other'],
            'other_type_label' => ['nullable', 'string', 'max:80'],
            'guarantee_owner_name' => ['required', 'string', 'max:120'],
            'guarantee_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'terms_accepted' => ['accepted'],
            'signature_data' => ['required', 'string'],
        ]);

        // Store uploaded guarantee document into Private Storage ('local' disk)
        $ext = $request->file('guarantee_file')->getClientOriginalExtension() ?: 'jpg';
        $privatePath = "sensitive-docs/{$rental->id}/" . Str::uuid() . ".{$ext}";
        Storage::disk('local')->put($privatePath, file_get_contents($request->file('guarantee_file')->getRealPath()));

        RentalGuarantee::create([
            'rental_id' => $rental->id,
            'guarantee_type' => $data['guarantee_type'],
            'other_type_label' => $data['other_type_label'] ?? null,
            'owner_name' => $data['guarantee_owner_name'],
            'file_path' => $privatePath,
            'is_sensitive' => true,
            'return_status' => 'held',
        ]);

        // Save customer e-signature PNG
        $sigPath = null;
        if (str_starts_with($data['signature_data'], 'data:image/png;base64,')) {
            $sigBin = base64_decode(substr($data['signature_data'], strlen('data:image/png;base64,')));
            if ($sigBin !== false) {
                $sigPath = "signatures/{$rental->rental_code}-client-" . Str::random(6) . ".png";
                Storage::disk('public')->put($sigPath, $sigBin);
            }
        }

        $rental->update([
            'customer_id_number' => $data['customer_id_number'],
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_address' => $data['customer_address'],
            'customer_instagram' => $data['customer_instagram'] ?? null,
            'terms_accepted' => true,
            'terms_accepted_at' => now(),
            'customer_signature_path' => $sigPath,
            'rental_status' => 'active',
        ]);

        $rental->vehicle->update(['status' => 'rented']);

        return redirect()
            ->route('client.rental.show', $rental->unique_token)
            ->with('success', 'Terima kasih! Bukti Sewa Digital berhasil disetujui dan transaksi kini berstatus AKTIF.');
    }

    public function pdf(string $token): View
    {
        $rental = Rental::with([
            'vehicle',
            'checkoutInspection',
            'checkinInspection',
            'guarantees',
            'payments',
        ])->where('unique_token', $token)->firstOrFail();

        $terms = self::RENTAL_TERMS;

        return view('client.bukti-sewa-pdf', compact('rental', 'terms'));
    }
}
