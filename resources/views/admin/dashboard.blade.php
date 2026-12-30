@extends('layouts.admin')
@section('title', 'Live Monitoring Board')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Live Monitoring Board</h1>
        <p class="text-sm text-slate-500">Pantau status armada, rental berjalan, jatuh tempo, dan transaksi Deelia Trans secara real-time.</p>
    </div>
    <a href="{{ route('admin.rentals.create') }}" class="inline-flex items-center justify-center gap-2 bg-red-700 hover:bg-red-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm">
        + Buat Draft Sewa Baru
    </a>
</div>

<!-- KPI Grid -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Armada Tersedia</div>
        <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $kpi['available_vehicles'] }} <span class="text-xs font-normal text-slate-400">unit</span></div>
        <div class="text-[11px] text-slate-400 mt-1">Maintenance: {{ $kpi['maintenance_vehicles'] }} unit</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Sedang Disewa</div>
        <div class="text-2xl font-bold text-blue-700 mt-1">{{ $kpi['active_rentals'] }} <span class="text-xs font-normal text-slate-400">transaksi</span></div>
        <div class="text-[11px] text-slate-400 mt-1">Menunggu Client: {{ $kpi['pending_client'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Jatuh Tempo Hari Ini</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $kpi['due_today'] }}</div>
        <div class="text-[11px] text-slate-400 mt-1">Poin 5: Lapor 3 jam sebelum habis</div>
    </div>
    <div class="bg-white rounded-xl border {{ $kpi['overdue_rentals'] > 0 ? 'border-red-300 bg-red-50/40' : 'border-slate-200' }} p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Terlambat (Overdue)</div>
        <div class="text-2xl font-bold text-red-700 mt-1">{{ $kpi['overdue_rentals'] }}</div>
        <div class="text-[11px] text-red-600 mt-1">Butuh tindak lanjut admin</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm col-span-2 lg:col-span-1">
        <div class="text-xs font-medium text-slate-500">Pemasukan Bulan Ini</div>
        <div class="text-xl font-bold text-slate-900 mt-1">Rp {{ number_format($kpi['monthly_revenue'], 0, ',', '.') }}</div>
        <div class="text-[11px] text-slate-400 mt-1">Total DP & Pelunasan</div>
    </div>
</div>

<!-- Monitoring Table -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-8">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-slate-900">Transaksi Aktif, Overdue & Menunggu Client</h2>
            <p class="text-xs text-slate-500">Klik "Salin Link Client" untuk mengirim form digital & cek fisik 4 sisi via WhatsApp.</p>
        </div>
        <a href="{{ route('admin.rentals.index') }}" class="text-xs font-semibold text-red-700 hover:underline">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kode Sewa</th>
                    <th class="px-4 py-3">Armada</th>
                    <th class="px-4 py-3">Penyewa</th>
                    <th class="px-4 py-3">Jadwal Sewa</th>
                    <th class="px-4 py-3">Status & Bayar</th>
                    <th class="px-4 py-3 text-right">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($monitoringRentals as $rental)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-mono text-xs font-bold text-slate-900">
                            <a href="{{ route('admin.rentals.show', $rental) }}" class="hover:text-red-700">{{ $rental->rental_code }}</a>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $rental->vehicle->vehicle_type }}</div>
                            <div class="text-xs text-slate-500">{{ $rental->vehicle->license_plate }} • {{ $rental->vehicle->color }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @if($rental->customer_name)
                                <div class="font-medium text-slate-900">{{ $rental->customer_name }}</div>
                                <div class="text-xs text-slate-500">{{ $rental->customer_phone }}</div>
                            @else
                                <span class="text-xs italic text-amber-700">Menunggu diisi client</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div>{{ $rental->start_at->format('d M Y H:i') }}</div>
                            <div class="text-slate-500">s/d {{ $rental->end_at->format('d M Y H:i') }} ({{ $rental->duration_days }} hr)</div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($rental->rental_status) {
                                    'overdue' => 'bg-red-100 text-red-800 border-red-200',
                                    'active' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'pending_client' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $payBadge = match($rental->payment_status) {
                                    'paid' => 'bg-emerald-100 text-emerald-800',
                                    'dp' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            @endphp
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full border {{ $badge }} uppercase">{{ str_replace('_', ' ', $rental->rental_status) }}</span>
                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full {{ $payBadge }} uppercase">{{ $rental->payment_status }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                            @if(Route::has('client.rental.show'))
                                <button type="button"
                                        onclick="navigator.clipboard.writeText('{{ route('client.rental.show', $rental->unique_token) }}'); this.innerText='Tersalin!'; setTimeout(() => this.innerText='Salin Link', 1800);"
                                        class="text-xs px-2.5 py-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium border border-slate-300">
                                    Salin Link
                                </button>
                                <a href="{{ route('client.rental.show', $rental->unique_token) }}" target="_blank"
                                   class="text-xs px-2.5 py-1.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-900 font-medium border border-amber-300">
                                    Buka Portal
                                </a>
                            @endif
                            <a href="{{ route('admin.rentals.show', $rental) }}"
                               class="text-xs px-2.5 py-1.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white font-medium">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500 text-sm">Belum ada transaksi aktif saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Fleet Quick Status -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Ringkasan Kondisi & Status Armada</h2>
        <a href="{{ route('admin.vehicles.index') }}" class="text-xs font-semibold text-red-700 hover:underline">Kelola Armada →</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
        @foreach($vehicles as $v)
            <a href="{{ route('admin.vehicles.show', $v) }}" class="block rounded-xl border border-slate-200 p-4 hover:border-slate-400 transition">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="font-bold text-slate-900 text-sm">{{ $v->vehicle_type }}</div>
                        <div class="text-xs text-slate-500">{{ $v->license_plate }} • {{ $v->color }} • {{ number_format($v->current_km) }} km</div>
                    </div>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full uppercase {{ $v->status === 'available' ? 'bg-emerald-100 text-emerald-800' : ($v->status === 'rented' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ $v->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-600 mt-2.5 line-clamp-2">{{ $v->latest_health_notes ?: 'Tidak ada catatan khusus.' }}</p>
                @if($v->unresolved_health_logs_count > 0)
                    <div class="mt-2 text-[11px] font-semibold text-amber-700">{{ $v->unresolved_health_logs_count }} catatan lecet/servis belum resolved</div>
                @endif
            </a>
        @endforeach
    </div>
</div>
@endsection
