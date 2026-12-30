@extends('layouts.admin')
@section('title', 'Buat Draft Sewa Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.rentals.index') }}" class="text-xs text-slate-500 hover:text-slate-800">← Kembali ke Transaksi</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1 mb-1">Buat Draft Transaksi Sewa</h1>
    <p class="text-sm text-slate-500 mb-6">Langkah 1: Pilih armada, jadwal, dan rincian biaya. Setelah disimpan, Anda akan langsung diarahkan ke halaman <strong>Cek Fisik 4 Sisi Mobil</strong>.</p>

    <form method="POST" action="{{ route('admin.rentals.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Unit Armada</label>
            <select name="vehicle_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <option value="">-- Pilih Armada --</option>
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" @selected(old('vehicle_id') == $v->id)>
                        {{ $v->vehicle_type }} ({{ $v->license_plate }} • {{ $v->color }}) — [{{ strtoupper($v->status) }}]
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Jam Mulai</label>
                <input type="datetime-local" name="start_at" required value="{{ old('start_at', now()->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Jam Selesai</label>
                <input type="datetime-local" name="end_at" required value="{{ old('end_at', now()->addDays(2)->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Sewa (Rp)</label>
                <input type="number" name="base_price" required min="0" value="{{ old('base_price', 800000) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Antar (Rp)</label>
                <input type="number" name="delivery_fee" min="0" value="{{ old('delivery_fee', 0) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Jemput (Rp)</label>
                <input type="number" name="pickup_fee" min="0" value="{{ old('pickup_fee', 0) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Penyewa (Opsional, bisa diisi Client)</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Boleh dikosongkan"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No WA Penyewa (Opsional)</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="{{ route('admin.rentals.index') }}" class="px-4 py-2.5 text-sm rounded-lg border border-slate-300 text-slate-700">Batal</a>
            <button type="submit" class="px-5 py-2.5 text-sm rounded-lg bg-red-700 hover:bg-red-800 text-white font-semibold">
                Simpan Draft & Lanjut Cek Fisik 4 Sisi →
            </button>
        </div>
    </form>
</div>
@endsection
