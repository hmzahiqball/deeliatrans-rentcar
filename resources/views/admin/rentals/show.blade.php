@extends('layouts.admin')
@section('title', 'Detail Sewa ' . $rental->rental_code)

@section('content')
<div x-data="{ globalBlur: true }" class="space-y-6">
    <!-- Top Header & Quick Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <a href="{{ route('admin.rentals.index') }}" class="text-xs text-slate-500 hover:text-slate-800">← Kembali ke Transaksi</a>
            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                <h1 class="text-2xl font-bold text-slate-900 font-mono">{{ $rental->rental_code }}</h1>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $rental->rental_status === 'overdue' ? 'bg-red-100 text-red-800' : ($rental->rental_status === 'active' ? 'bg-blue-100 text-blue-800' : ($rental->rental_status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800')) }}">
                    {{ str_replace('_', ' ', $rental->rental_status) }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $rental->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    Bayar: {{ $rental->payment_status }}
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-0.5">{{ $rental->vehicle->vehicle_type }} ({{ $rental->vehicle->license_plate }}) • {{ $rental->start_at->format('d M Y H:i') }} s/d {{ $rental->end_at->format('d M Y H:i') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                    onclick="navigator.clipboard.writeText('{{ route('client.rental.show', $rental->unique_token) }}'); this.innerText='Link Client Tersalin!'; setTimeout(() => this.innerText='Salin Link Client (WA)', 2000);"
                    class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300">
                Salin Link Client (WA)
            </button>
            <a href="{{ route('client.rental.show', $rental->unique_token) }}" target="_blank"
               class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-800 border border-slate-300">
                Buka Portal Client ↗
            </a>
            <a href="{{ route('client.rental.pdf', $rental->unique_token) }}" target="_blank"
               class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white">
                Cetak / PDF Bukti Sewa
            </a>
            <button type="button" @click="globalBlur = true; window.dispatchEvent(new CustomEvent('force-blur-all'))"
                    class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-800 border border-red-200">
                🔒 Blur Semua Data Sensitif
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 Columns -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Data Penyewa & Dokumen Jaminan (Toggle Blur) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900">Data Penyewa & Dokumen Jaminan (Privasi Blur)</h2>
                    <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">Private Storage + Audit Log</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm mb-5 pb-4 border-b border-slate-200">
                    <div><span class="text-xs text-slate-500 block">Nama Penyewa</span><strong>{{ $rental->customer_name ?? 'Belum diisi client' }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Nomor Identitas</span><strong class="font-mono">{{ $rental->customer_id_number ?? '-' }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Telepon / WA</span><strong>{{ $rental->customer_phone ?? '-' }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Instagram</span><strong>{{ $rental->customer_instagram ?? '-' }}</strong></div>
                    <div class="sm:col-span-2"><span class="text-xs text-slate-500 block">Alamat</span><span>{{ $rental->customer_address ?? '-' }}</span></div>
                </div>

                <!-- Guarantee Cards with Toggle On/Off Blur -->
                <div class="space-y-4">
                    @forelse($rental->guarantees as $g)
                        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50"
                             x-data="{
                                revealed: false,
                                loading: false,
                                imgUrl: '',
                                async toggleReveal() {
                                    if (this.revealed) {
                                        this.revealed = false;
                                        this.imgUrl = '';
                                        return;
                                    }
                                    this.loading = true;
                                    try {
                                        const res = await fetch('{{ route('admin.guarantees.reveal', $g) }}', {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                                'Accept': 'application/json'
                                            }
                                        });
                                        const data = await res.json();
                                        this.imgUrl = data.signed_url;
                                        this.revealed = true;
                                    } finally {
                                        this.loading = false;
                                    }
                                }
                             }"
                             @force-blur-all.window="revealed = false; imgUrl = ''">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                <div>
                                    <span class="px-2 py-0.5 rounded bg-slate-900 text-white text-[11px] font-bold uppercase">{{ $g->displayType() }}</span>
                                    <span class="text-sm font-bold text-slate-900 ml-1.5">a.n. {{ $g->owner_name }}</span>
                                    <span class="ml-2 text-[11px] font-semibold uppercase {{ $g->return_status === 'returned' ? 'text-emerald-700' : 'text-amber-700' }}">({{ $g->return_status }})</span>
                                </div>
                                <button type="button" @click="toggleReveal()" :disabled="loading"
                                        :class="revealed ? 'bg-red-700 text-white hover:bg-red-800' : 'bg-slate-900 text-white hover:bg-slate-800'"
                                        class="text-xs font-semibold px-3.5 py-1.5 rounded-lg transition">
                                    <span x-show="loading">Memuat Signed URL...</span>
                                    <span x-show="!loading && !revealed">👁 Tampilkan Data Sensitif (Unblur)</span>
                                    <span x-show="!loading && revealed">🔒 Sembunyikan / Blur Kembali</span>
                                </button>
                            </div>

                            <!-- Protected Preview Box -->
                            <div class="relative rounded-xl overflow-hidden border border-slate-300 bg-slate-200 min-h-[180px] flex items-center justify-center">
                                <template x-if="revealed && imgUrl">
                                    <img :src="imgUrl" alt="Dokumen Jaminan" class="w-full max-h-72 object-contain bg-white">
                                </template>
                                <template x-if="!revealed">
                                    <div class="w-full h-44 bg-gradient-to-br from-slate-300 via-slate-200 to-slate-300 flex flex-col items-center justify-center p-4 text-center">
                                        <div class="backdrop-blur-md bg-white/75 border border-slate-300 rounded-xl px-5 py-3 shadow-sm">
                                            <div class="text-sm font-bold text-slate-900">🔒 Dokumen Jaminan Terlindungi (Mode Blur)</div>
                                            <div class="text-xs text-slate-600 mt-0.5">URL asli tidak dimuat sebelum tombol Unblur ditekan (tercatat di Audit Log).</div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 italic">Belum ada dokumen jaminan yang diunggah oleh penyewa.</p>
                    @endforelse
                </div>
            </div>

            <!-- Cek Fisik 4 Sisi (Check-out & Check-in) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="font-bold text-slate-900">Cek Fisik 4 Sisi Kendaraan</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.inspections.edit', [$rental, 'checkout']) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 hover:bg-blue-100">
                            {{ $rental->checkoutInspection ? 'Edit Check-out' : '+ Cek Fisik Check-out' }}
                        </a>
                        <a href="{{ route('admin.inspections.edit', [$rental, 'checkin']) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100">
                            {{ $rental->checkinInspection ? 'Edit Check-in' : '+ Cek Fisik Check-in (Kembali)' }}
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach(['checkout' => $rental->checkoutInspection, 'checkin' => $rental->checkinInspection] as $label => $insp)
                        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50">
                            <div class="text-xs font-bold uppercase text-slate-700 mb-2">{{ $label === 'checkout' ? 'Saat Keluar (Check-out)' : 'Saat Kembali (Check-in)' }}</div>
                            @if($insp)
                                @if($insp->canvas_image_path)
                                    <img src="{{ asset('storage/' . $insp->canvas_image_path) }}" alt="Canvas {{ $label }}" class="w-full rounded-lg border border-slate-300 bg-white mb-2.5">
                                @endif
                                <div class="text-xs space-y-1">
                                    <div><strong>KM:</strong> {{ number_format($insp->odometer_km) }} km • <strong>Bensin:</strong> {{ $insp->fuel_level }}/8</div>
                                    <div><strong>Catatan:</strong> {{ $insp->general_notes ?: '-' }}</div>
                                    <div class="text-[11px] text-slate-500">Diperiksa {{ $insp->inspector->name }} ({{ $insp->inspected_at->format('d M Y H:i') }})</div>
                                </div>
                            @else
                                <p class="text-xs text-slate-400 italic">Belum dilakukan inspeksi {{ $label }}.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Financial Ledger & Completion -->
        <div class="space-y-6">
            <!-- Ringkasan Keuangan & Pembayaran Manual -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                <h2 class="font-bold text-slate-900">Kelola Transaksi & Pembayaran Manual</h2>

                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 text-xs space-y-1.5">
                    <div class="flex justify-between"><span>Harga Sewa</span><span class="font-mono">Rp {{ number_format($rental->base_price, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Biaya Antar + Jemput</span><span class="font-mono">Rp {{ number_format($rental->delivery_fee + $rental->pickup_fee, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Perpanjangan</span><span class="font-mono">Rp {{ number_format($rental->extension_fee, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-red-700"><span>Denda / Tilang ETLE</span><span class="font-mono">Rp {{ number_format($rental->penalty_fee, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-slate-300 font-bold text-sm text-slate-900">
                        <span>Total Tagihan</span><span class="font-mono">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Total Dibayar</span><span class="font-mono">Rp {{ number_format($rental->totalPaid(), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-red-700 font-bold">
                        <span>Sisa Tagihan</span><span class="font-mono">Rp {{ number_format($rental->remainingBalance(), 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Add Payment Form -->
                <form method="POST" action="{{ route('admin.payments.store', $rental) }}" enctype="multipart/form-data" class="space-y-2.5 pt-2 border-t border-slate-200">
                    @csrf
                    <div class="text-xs font-bold text-slate-700">Catat Pembayaran Baru (Di Luar Web)</div>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="payment_category" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                            <option value="dp">DP</option>
                            <option value="settlement">Pelunasan</option>
                            <option value="extension">Perpanjangan</option>
                            <option value="penalty">Denda / Tilang</option>
                        </select>
                        <select name="payment_method" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                            <option value="transfer">Transfer BCA</option>
                            <option value="cash">Cash / Tunai</option>
                            <option value="credit">Credit</option>
                        </select>
                    </div>
                    <input type="number" name="amount" required min="1" placeholder="Nominal (Rp)" value="{{ $rental->remainingBalance() > 0 ? $rental->remainingBalance() : '' }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-mono">
                    <input type="text" name="notes" placeholder="Catatan (mis. Transfer BCA a.n. Penyewa)"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2 rounded-lg">
                        + Catat Pembayaran
                    </button>
                </form>

                <!-- Payment History -->
                <div class="space-y-2 pt-2 border-t border-slate-200">
                    <div class="text-xs font-bold text-slate-700">Riwayat Pembayaran</div>
                    @forelse($rental->payments as $pay)
                        <div class="text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 flex items-center justify-between">
                            <div>
                                <div class="font-bold uppercase text-slate-900">{{ $pay->payment_category }} ({{ $pay->payment_method }})</div>
                                <div class="text-[11px] text-slate-500">{{ $pay->notes ?: '-' }} • {{ $pay->paid_at->format('d M H:i') }}</div>
                            </div>
                            <div class="font-mono font-bold text-emerald-700">Rp {{ number_format($pay->amount, 0, ',', '.') }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada pembayaran tercatat.</p>
                    @endforelse
                </div>
            </div>

            <!-- Tambah Perpanjangan / Denda -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h2 class="font-bold text-slate-900 text-sm mb-3">Update Perpanjangan / Denda</h2>
                <form method="POST" action="{{ route('admin.rentals.fees.update', $rental) }}" class="space-y-2.5">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Biaya Perpanjangan (Rp)</label>
                        <input type="number" name="extension_fee" min="0" value="{{ $rental->extension_fee }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Denda / Tilang Elektronik (Rp)</label>
                        <input type="number" name="penalty_fee" min="0" value="{{ $rental->penalty_fee }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-mono">
                    </div>
                    <button type="submit" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 text-xs font-semibold py-2 rounded-lg">
                        Update Biaya Tambahan
                    </button>
                </form>
            </div>

            <!-- Selesaikan Transaksi -->
            @if(in_array($rental->rental_status, ['active', 'overdue'], true))
                <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 shadow-sm">
                    <h2 class="font-bold text-emerald-900 text-sm mb-2">Selesaikan Pengembalian Unit</h2>
                    <form method="POST" action="{{ route('admin.rentals.complete', $rental) }}" class="space-y-2.5">
                        @csrf
                        <label class="block text-[11px] font-semibold text-emerald-900">Status Armada Setelah Kembali:</label>
                        <select name="vehicle_status" class="w-full rounded-lg border border-emerald-300 bg-white px-3 py-1.5 text-xs">
                            <option value="available">Available (Siap Sewa Lagi)</option>
                            <option value="maintenance">Maintenance (Perlu Perbaikan / Servis)</option>
                        </select>
                        <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold py-2.5 rounded-lg">
                            ✓ Tandai Selesai & Kembalikan Jaminan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
