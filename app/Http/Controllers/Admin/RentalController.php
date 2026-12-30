<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Rental;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $rentals = Rental::with(['vehicle', 'checkoutInspection', 'guarantees'])
            ->when($status, fn ($q) => $q->where('rental_status', $status))
            ->latest()
            ->get();

        return view('admin.rentals.index', compact('rentals', 'status'));
    }

    public function create(): View
    {
        $vehicles = Vehicle::whereIn('status', ['available', 'rented'])
            ->orderBy('status')
            ->orderBy('vehicle_type')
            ->get();

        return view('admin.rentals.create', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'base_price' => ['required', 'integer', 'min:0'],
            'delivery_fee' => ['nullable', 'integer', 'min:0'],
            'pickup_fee' => ['nullable', 'integer', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        if (in_array($vehicle->status, ['maintenance', 'inactive'], true)) {
            return back()->withErrors(['vehicle_id' => 'Unit sedang dalam status maintenance / tidak aktif.'])->withInput();
        }

        $start = Carbon::parse($data['start_at']);
        $end = Carbon::parse($data['end_at']);

        // Overlap check (BR-02)
        $hasConflict = Rental::where('vehicle_id', $vehicle->id)
            ->whereIn('rental_status', ['pending_client', 'active', 'overdue'])
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($hasConflict) {
            return back()->withErrors(['vehicle_id' => 'Armada sudah memiliki jadwal sewa yang bentrok pada rentang waktu tersebut.'])->withInput();
        }

        $days = max(1, (int) ceil($start->diffInHours($end) / 24));

        $rental = Rental::create([
            'vehicle_id' => $vehicle->id,
            'created_by' => $request->user()->id,
            'customer_name' => $data['customer_name'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'start_at' => $start,
            'end_at' => $end,
            'duration_days' => $days,
            'base_price' => (int) $data['base_price'],
            'delivery_fee' => (int) ($data['delivery_fee'] ?? 0),
            'pickup_fee' => (int) ($data['pickup_fee'] ?? 0),
            'rental_status' => 'draft',
            'payment_status' => 'unpaid',
        ]);

        return redirect()
            ->route('admin.inspections.edit', [$rental, 'checkout'])
            ->with('success', "Draft {$rental->rental_code} dibuat. Silakan lanjutkan Cek Fisik Awal (4 Sisi) sebelum mengirim link ke client.");
    }

    public function show(Rental $rental): View
    {
        $rental->load([
            'vehicle.unresolvedHealthLogs',
            'creator',
            'checkoutInspection.inspector',
            'checkinInspection.inspector',
            'guarantees',
            'payments.recorder',
        ]);

        return view('admin.rentals.show', compact('rental'));
    }

    public function updateFees(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'extension_fee' => ['required', 'integer', 'min:0'],
            'penalty_fee' => ['required', 'integer', 'min:0'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
        ]);

        $old = [
            'extension_fee' => $rental->extension_fee,
            'penalty_fee' => $rental->penalty_fee,
            'end_at' => optional($rental->end_at)->toIso8601String(),
        ];

        $rental->extension_fee = (int) $data['extension_fee'];
        $rental->penalty_fee = (int) $data['penalty_fee'];
        if (! empty($data['end_at'])) {
            $rental->end_at = Carbon::parse($data['end_at']);
            $rental->duration_days = max(1, (int) ceil($rental->start_at->diffInHours($rental->end_at) / 24));
        }
        $rental->recalculateTotalsAndPaymentStatus();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_rental_fees',
            'target_type' => 'Rental',
            'target_id' => $rental->id,
            'ip_address' => $request->ip(),
            'metadata' => ['old' => $old, 'new' => $data],
        ]);

        return back()->with('success', 'Biaya perpanjangan / denda berhasil diperbarui.');
    }

    public function complete(Request $request, Rental $rental): RedirectResponse
    {
        $nextVehicleStatus = $request->input('vehicle_status', 'available');
        if (! in_array($nextVehicleStatus, ['available', 'maintenance'], true)) {
            $nextVehicleStatus = 'available';
        }

        $rental->update([
            'rental_status' => 'completed',
            'actual_return_at' => now(),
        ]);

        $rental->guarantees()->update(['return_status' => 'returned']);
        $rental->vehicle->update(['status' => $nextVehicleStatus]);

        return back()->with('success', "Transaksi {$rental->rental_code} selesai & jaminan ditandai dikembalikan.");
    }

    public function cancel(Rental $rental): RedirectResponse
    {
        if (! in_array($rental->rental_status, ['draft', 'pending_client'], true)) {
            return back()->withErrors(['status' => 'Hanya transaksi Draft atau Pending Client yang dapat dibatalkan.']);
        }

        $rental->update(['rental_status' => 'cancelled']);
        return back()->with('success', "Transaksi {$rental->rental_code} dibatalkan.");
    }
}
