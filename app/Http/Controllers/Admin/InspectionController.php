<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\VehicleHealthLog;
use App\Models\VehicleInspection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public function edit(Rental $rental, string $type): View
    {
        abort_unless(in_array($type, ['checkout', 'checkin'], true), 404);

        $rental->load(['vehicle', 'checkoutInspection', 'checkinInspection']);
        $inspection = $type === 'checkout' ? $rental->checkoutInspection : $rental->checkinInspection;

        $initialCanvas = $inspection?->canvas_annotations
            ?? ($type === 'checkin' ? $rental->checkoutInspection?->canvas_annotations : null)
            ?? $rental->vehicle->latest_canvas_json;

        $initialEquipment = $inspection?->equipment_checklist
            ?? ($type === 'checkin' ? $rental->checkoutInspection?->equipment_checklist : null)
            ?? array_fill_keys(array_keys(VehicleInspection::EQUIPMENT_LABELS), true);

        $initialKm = $inspection?->odometer_km ?? $rental->vehicle->current_km;
        $initialFuel = $inspection?->fuel_level ?? 6;

        return view('admin.inspections.edit', compact(
            'rental',
            'type',
            'inspection',
            'initialCanvas',
            'initialEquipment',
            'initialKm',
            'initialFuel'
        ));
    }

    public function store(Request $request, Rental $rental, string $type): RedirectResponse
    {
        abort_unless(in_array($type, ['checkout', 'checkin'], true), 404);

        $checkoutKm = $rental->checkoutInspection?->odometer_km ?? 0;

        $data = $request->validate([
            'odometer_km' => ['required', 'integer', 'min:0'],
            'fuel_level' => ['required', 'integer', 'min:0', 'max:8'],
            'equipment' => ['nullable', 'array'],
            'canvas_annotations' => ['nullable', 'string'],
            'canvas_image_data' => ['nullable', 'string'],
            'general_notes' => ['nullable', 'string', 'max:2000'],
            'new_damage_note' => ['nullable', 'string', 'max:1000'],
            'new_damage_side' => ['nullable', 'in:front,back,left,right,interior,engine'],
        ]);

        if ($type === 'checkin' && $checkoutKm > 0 && (int) $data['odometer_km'] < $checkoutKm) {
            return back()
                ->withErrors(['odometer_km' => "KM Akhir tidak boleh kurang dari KM Awal ({$checkoutKm} km)."])
                ->withInput();
        }

        // Normalize 12 equipment items
        $checklist = [];
        foreach (array_keys(VehicleInspection::EQUIPMENT_LABELS) as $key) {
            $checklist[$key] = isset($data['equipment'][$key]) && $data['equipment'][$key] == '1';
        }

        $annotations = null;
        if (! empty($data['canvas_annotations'])) {
            $decoded = json_decode($data['canvas_annotations'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $annotations = $decoded;
            }
        }

        // Save rendered 4-side canvas PNG to public storage
        $imagePath = $rental->inspections()->where('inspection_type', $type)->value('canvas_image_path');
        if (! empty($data['canvas_image_data']) && str_starts_with($data['canvas_image_data'], 'data:image/png;base64,')) {
            $binary = base64_decode(substr($data['canvas_image_data'], strlen('data:image/png;base64,')));
            if ($binary !== false) {
                $filename = "inspections/{$rental->rental_code}-{$type}-" . Str::random(6) . ".png";
                Storage::disk('public')->put($filename, $binary);
                $imagePath = $filename;
            }
        }

        VehicleInspection::updateOrCreate(
            ['rental_id' => $rental->id, 'inspection_type' => $type],
            [
                'inspected_by' => $request->user()->id,
                'odometer_km' => (int) $data['odometer_km'],
                'fuel_level' => (int) $data['fuel_level'],
                'equipment_checklist' => $checklist,
                'canvas_annotations' => $annotations,
                'canvas_image_path' => $imagePath,
                'general_notes' => $data['general_notes'] ?? null,
                'inspected_at' => now(),
            ]
        );

        // Persist latest vehicle condition & KM
        $vehicleUpdate = [
            'current_km' => max($rental->vehicle->current_km, (int) $data['odometer_km']),
        ];
        if ($annotations !== null) {
            $vehicleUpdate['latest_canvas_json'] = $annotations;
        }
        if ($imagePath) {
            $vehicleUpdate['latest_canvas_image_path'] = $imagePath;
        }
        if (! empty($data['new_damage_note'])) {
            $vehicleUpdate['latest_health_notes'] = $data['new_damage_note'];
            VehicleHealthLog::create([
                'vehicle_id' => $rental->vehicle_id,
                'rental_id' => $rental->id,
                'recorded_by' => $request->user()->id,
                'category' => 'scratch',
                'severity' => 'minor',
                'side' => $data['new_damage_side'] ?? 'left',
                'description' => $data['new_damage_note'],
                'is_resolved' => false,
            ]);
        }
        $rental->vehicle->update($vehicleUpdate);

        // Transition draft -> pending_client after checkout inspection
        if ($type === 'checkout' && $rental->rental_status === 'draft') {
            $rental->update(['rental_status' => 'pending_client']);
        }

        return redirect()
            ->route('admin.rentals.show', $rental)
            ->with('success', 'Inspeksi cek fisik 4 sisi (' . strtoupper($type) . ') berhasil disimpan.');
    }
}
