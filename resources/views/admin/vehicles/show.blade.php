@extends('layouts.admin')
@section('title', $vehicle->vehicle_type)

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.vehicles.index') }}" class="text-xs text-slate-500 hover:text-slate-800">← Kembali ke Master Armada</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $vehicle->vehicle_type }} <span class="font-mono text-lg text-slate-500">({{ $vehicle->license_plate }})</span></h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Edit Vehicle -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-4">Informasi Unit</h2>
        <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kendaraan</label>
                <input type="text" name="vehicle_type" value="{{ $vehicle->vehicle_type }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No Polisi</label>
                    <input type="text" name="license_plate" value="{{ $vehicle->license_plate }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Warna</label>
                    <input type="text" name="color" value="{{ $vehicle->color }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">KM Terakhir</label>
                    <input type="number" name="current_km" value="{{ $vehicle->current_km }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach(['available', 'rented', 'maintenance', 'inactive'] as $st)
                            <option value="{{ $st }}" @selected($vehicle->status === $st)>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Kesehatan Terkini</label>
                <textarea name="latest_health_notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $vehicle->latest_health_notes }}</textarea>
            </div>
            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold py-2 rounded-lg">
                Simpan Perubahan Unit
            </button>
        </form>
    </div>

    <!-- Health Logs -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-3">Tambah Catatan Kesehatan / Lecet Mobil</h2>
            <form method="POST" action="{{ route('admin.vehicles.health-logs.store', $vehicle) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="scratch">Lecet (Scratch)</option>
                        <option value="dent">Penyok (Dent)</option>
                        <option value="mechanical">Mekanikal / Mesin</option>
                        <option value="interior">Interior</option>
                        <option value="service">Servis Berkala</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Keparahan</label>
                    <select name="severity" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="minor">Minor (Ringan)</option>
                        <option value="moderate">Moderate (Sedang)</option>
                        <option value="major">Major (Berat)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sisi / Area</label>
                    <select name="side" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="front">Depan</option>
                        <option value="back">Belakang</option>
                        <option value="left">Samping Kiri</option>
                        <option value="right">Samping Kanan</option>
                        <option value="interior">Interior</option>
                        <option value="engine">Mesin</option>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kondisi / Lecet</label>
                    <input type="text" name="description" required placeholder="Misal: Baret halus 10cm pada bumper depan kanan..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-3 text-right">
                    <button type="submit" class="bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                        + Catat Kondisi Mobil
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-3">Riwayat Kesehatan & Lecet Persisten</h2>
            <div class="space-y-3">
                @forelse($vehicle->healthLogs as $log)
                    <div class="rounded-lg border {{ $log->is_resolved ? 'border-slate-200 bg-slate-50 opacity-75' : 'border-amber-200 bg-amber-50/40' }} p-3.5 flex items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold uppercase">
                                <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-800">{{ $log->category }}</span>
                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900">{{ $log->severity }}</span>
                                @if($log->side)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">Sisi: {{ $log->side }}</span>
                                @endif
                                @if($log->is_resolved)
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">RESOLVED / DIPERBAIKI</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-900 mt-1.5">{{ $log->description }}</p>
                            <div class="text-[11px] text-slate-500 mt-1">Dicatat oleh {{ $log->recorder->name }} • {{ $log->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.vehicles.health-logs.toggle', [$vehicle, $log]) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs px-2.5 py-1.5 rounded border {{ $log->is_resolved ? 'border-slate-300 text-slate-600' : 'border-emerald-300 bg-emerald-50 text-emerald-800 font-semibold' }}">
                                {{ $log->is_resolved ? 'Buka Lagi' : 'Tandai Diperbaiki' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada catatan lecet atau servis pada unit ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
