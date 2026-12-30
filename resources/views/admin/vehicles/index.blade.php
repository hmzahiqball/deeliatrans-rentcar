@extends('layouts.admin')
@section('title', 'Master Armada & Kesehatan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6" x-data="{ openModal: false }">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Master Armada & Kesehatan Mobil</h1>
        <p class="text-sm text-slate-500">Kelola daftar unit rental, odometer terakhir, dan catatan kondisi/lecet persisten.</p>
    </div>
    <button @click="openModal = true" class="inline-flex items-center justify-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
        + Tambah Armada
    </button>

    <!-- Add Vehicle Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
        <div @click.away="openModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Unit Armada Baru</h2>
            <form method="POST" action="{{ route('admin.vehicles.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis / Model Kendaraan</label>
                    <input type="text" name="vehicle_type" required placeholder="Contoh: Toyota Avanza G 1.5 AT" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No Polisi (Plat)</label>
                        <input type="text" name="license_plate" required placeholder="D 1234 XYZ" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Warna</label>
                        <input type="text" name="color" required placeholder="Hitam / Silver" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">KM Saat Ini</label>
                        <input type="number" name="current_km" required min="0" value="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="available">Available</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Kesehatan Awal</label>
                    <textarea name="latest_health_notes" rows="2" placeholder="Kondisi prima, dll." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="openModal = false" class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-red-700 text-white font-semibold hover:bg-red-800">Simpan Armada</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kendaraan</th>
                    <th class="px-4 py-3">No Pol & Warna</th>
                    <th class="px-4 py-3">KM Terakhir</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Catatan Kesehatan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($vehicles as $v)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $v->vehicle_type }}</td>
                        <td class="px-4 py-3">
                            <div class="font-mono text-xs font-bold text-slate-900">{{ $v->license_plate }}</div>
                            <div class="text-xs text-slate-500">{{ $v->color }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs">{{ number_format($v->current_km) }} km</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full uppercase {{ $v->status === 'available' ? 'bg-emerald-100 text-emerald-800' : ($v->status === 'rented' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $v->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600 max-w-xs">
                            <div>{{ $v->latest_health_notes ?: '-' }}</div>
                            @if($v->unresolved_health_logs_count > 0)
                                <span class="inline-block mt-1 text-[11px] font-semibold text-amber-700">{{ $v->unresolved_health_logs_count }} catatan aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.vehicles.show', $v) }}" class="text-xs px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 font-medium">
                                Detail & Log Kesehatan
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
