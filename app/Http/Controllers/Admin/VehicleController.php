<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleHealthLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::withCount(['unresolvedHealthLogs', 'rentals'])
            ->orderBy('vehicle_type')
            ->get();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_type' => ['required', 'string', 'max:100'],
            'license_plate' => ['required', 'string', 'max:20', 'unique:vehicles,license_plate'],
            'color' => ['required', 'string', 'max:50'],
            'current_km' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,rented,maintenance,inactive'],
            'latest_health_notes' => ['nullable', 'string'],
        ]);

        $data['license_plate'] = strtoupper(trim($data['license_plate']));
        Vehicle::create($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Armada berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['healthLogs.recorder', 'rentals' => fn ($q) => $q->latest()->take(10)]);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_type' => ['required', 'string', 'max:100'],
            'license_plate' => ['required', 'string', 'max:20', 'unique:vehicles,license_plate,' . $vehicle->id],
            'color' => ['required', 'string', 'max:50'],
            'current_km' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,rented,maintenance,inactive'],
            'latest_health_notes' => ['nullable', 'string'],
        ]);

        $data['license_plate'] = strtoupper(trim($data['license_plate']));
        $vehicle->update($data);

        return back()->with('success', 'Data armada berhasil diperbarui.');
    }

    public function storeHealthLog(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'in:scratch,dent,mechanical,interior,service'],
            'severity' => ['required', 'in:minor,moderate,major'],
            'side' => ['nullable', 'in:front,back,left,right,interior,engine'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        VehicleHealthLog::create(array_merge($data, [
            'vehicle_id' => $vehicle->id,
            'recorded_by' => $request->user()->id,
            'is_resolved' => false,
        ]));

        $vehicle->update(['latest_health_notes' => $data['description']]);

        return back()->with('success', 'Catatan kesehatan / lecet kendaraan berhasil disimpan.');
    }

    public function toggleResolveHealthLog(Vehicle $vehicle, VehicleHealthLog $healthLog): RedirectResponse
    {
        abort_unless($healthLog->vehicle_id === $vehicle->id, 404);
        $healthLog->update(['is_resolved' => ! $healthLog->is_resolved]);

        return back()->with('success', 'Status perbaikan catatan kesehatan diperbarui.');
    }
}
