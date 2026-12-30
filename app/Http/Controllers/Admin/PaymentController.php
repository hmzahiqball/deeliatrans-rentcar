<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\RentalPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function store(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'payment_category' => ['required', 'in:dp,settlement,extension,penalty'],
            'payment_method' => ['required', 'in:cash,transfer,credit'],
            'amount' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
            'proof_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $ext = $request->file('proof_image')->getClientOriginalExtension() ?: 'jpg';
            $proofPath = $request->file('proof_image')->storeAs(
                'payment-proofs',
                "{$rental->rental_code}-" . Str::random(6) . ".{$ext}",
                'public'
            );
        }

        RentalPayment::create([
            'rental_id' => $rental->id,
            'recorded_by' => $request->user()->id,
            'payment_category' => $data['payment_category'],
            'payment_method' => $data['payment_method'],
            'amount' => (int) $data['amount'],
            'proof_image_path' => $proofPath,
            'notes' => $data['notes'] ?? null,
            'paid_at' => now(),
        ]);

        $rental->recalculateTotalsAndPaymentStatus();

        return back()->with('success', 'Catatan pembayaran sebesar Rp ' . number_format((int) $data['amount'], 0, ',', '.') . ' berhasil disimpan.');
    }
}
