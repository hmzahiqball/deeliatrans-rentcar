@extends('layouts.admin')
@section('title', 'Daftar Transaksi Sewa')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Transaksi Sewa & Digital BAST</h1>
        <p class="text-sm text-slate-500">Kelola seluruh draft sewa, tautan unik client, inspeksi 4 sisi, dan pembayaran manual.</p>
    </div>
    <a href="{{ route('admin.rentals.create') }}" class="inline-flex items-center justify-center bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
        + Buat Draft Sewa Baru
    </a>
</div>

<div class="flex flex-wrap gap-2 mb-4 text-xs">
    @foreach(['' => 'Semua', 'draft' => 'Draft', 'pending_client' => 'Pending Client', 'active' => 'Active', 'overdue' => 'Overdue', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
        <a href="{{ route('admin.rentals.index', $key ? ['status' => $key] : []) }}"
           class="px-3 py-1.5 rounded-full border font-semibold {{ ($status ?? '') === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Armada</th>
                    <th class="px-4 py-3">Penyewa</th>
                    <th class="px-4 py-3">Total Biaya</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($rentals as $rental)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $rental->rental_code }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $rental->vehicle->vehicle_type }}</div>
                            <div class="text-xs text-slate-500">{{ $rental->vehicle->license_plate }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-medium text-slate-900">{{ $rental->customer_name ?? 'Menunggu Client' }}</div>
                            <div class="text-slate-500">{{ $rental->customer_phone ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-bold text-slate-900">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</div>
                            <div class="uppercase text-[11px] font-semibold {{ $rental->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $rental->payment_status }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-800 uppercase">{{ str_replace('_', ' ', $rental->rental_status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('admin.rentals.show', $rental) }}" class="text-xs px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 font-medium">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
