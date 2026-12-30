<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Sewa Digital {{ $rental->rental_code }} — Deelia Trans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased min-h-screen py-6 px-3 sm:px-6">
    <div class="max-w-3xl mx-auto space-y-5">
        <!-- Brand Header -->
        <div class="bg-slate-900 text-white rounded-2xl p-5 shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-red-700 flex items-center justify-center font-extrabold text-xl">D</div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight">DEELIA TRANS</h1>
                    <p class="text-xs text-slate-300">Tour N Travel • Rent Car — Bukti Sewa Digital</p>
                </div>
            </div>
            <div class="sm:text-right">
                <div class="font-mono text-sm font-bold text-amber-300">{{ $rental->rental_code }}</div>
                <div class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $rental->rental_status === 'active' ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/40' : 'bg-amber-500/20 text-amber-200 border border-amber-400/40' }}">
                    Status: {{ str_replace('_', ' ', $rental->rental_status) }}
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-300 p-4 text-sm text-emerald-900 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-300 p-4 text-sm text-red-900">
                <div class="font-bold mb-1">Mohon lengkapi data berikut:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan Unit & Biaya (Read-Only dari Admin) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-slate-900">1. Rincian Kendaraan & Biaya Sewa</h2>
                @if(!$isEditable)
                    <a href="{{ route('client.rental.pdf', $rental->unique_token) }}" target="_blank"
                       class="text-xs bg-slate-900 hover:bg-slate-800 text-white font-semibold px-3 py-1.5 rounded-lg">
                        Cetak / Simpan PDF Bukti Sewa
                    </a>
                @endif
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 space-y-1">
                    <div class="text-xs text-slate-500 uppercase font-semibold">Kendaraan</div>
                    <div class="font-bold text-slate-900">{{ $rental->vehicle->vehicle_type }}</div>
                    <div class="text-xs text-slate-600">No Pol: <strong class="font-mono">{{ $rental->vehicle->license_plate }}</strong> • Warna: {{ $rental->vehicle->color }}</div>
                    <div class="text-xs text-slate-600 pt-1">Mulai: <strong>{{ $rental->start_at->format('d M Y, H:i') }} WIB</strong></div>
                    <div class="text-xs text-slate-600">Selesai: <strong>{{ $rental->end_at->format('d M Y, H:i') }} WIB</strong> ({{ $rental->duration_days }} hari)</div>
                </div>
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200 space-y-1 text-xs">
                    <div class="text-slate-500 uppercase font-semibold mb-1">Rincian Biaya</div>
                    <div class="flex justify-between"><span>Harga Sewa</span><span class="font-mono">Rp {{ number_format($rental->base_price, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Biaya Antar</span><span class="font-mono">Rp {{ number_format($rental->delivery_fee, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Biaya Jemput</span><span class="font-mono">Rp {{ number_format($rental->pickup_fee, 0, ',', '.') }}</span></div>
                    @if($rental->extension_fee > 0)
                        <div class="flex justify-between"><span>Perpanjangan</span><span class="font-mono">Rp {{ number_format($rental->extension_fee, 0, ',', '.') }}</span></div>
                    @endif
                    @if($rental->penalty_fee > 0)
                        <div class="flex justify-between text-red-700"><span>Denda / Tilang</span><span class="font-mono">Rp {{ number_format($rental->penalty_fee, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-slate-300 text-sm font-bold text-slate-900">
                        <span>Total Biaya</span><span class="font-mono">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Sudah Dibayar ({{ strtoupper($rental->payment_status) }})</span>
                        <span class="font-mono">Rp {{ number_format($rental->totalPaid(), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transparansi Cek Fisik 4 Sisi (Read-Only untuk Client) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-1">2. Transparansi Cek Fisik Kendaraan (4 Sisi)</h2>
            <p class="text-xs text-slate-500 mb-4">Mohon periksa hasil pengecekan fisik dari admin Deelia Trans sebelum menandatangani perjanjian.</p>

            @if($rental->checkoutInspection)
                @php($insp = $rental->checkoutInspection)
                @if($insp->canvas_image_path)
                    <div class="border border-slate-300 rounded-xl overflow-hidden mb-4 bg-white">
                        <img src="{{ asset('storage/' . $insp->canvas_image_path) }}" alt="Cek Fisik 4 Sisi" class="w-full h-auto">
                    </div>
                @else
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 mb-4">
                        Belum ada coretan lecet tambahan pada diagram 4 sisi.
                    </div>
                @endif

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4 text-xs">
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                        <div class="text-slate-500">KM Awal</div>
                        <div class="font-mono font-bold text-sm text-slate-900">{{ number_format($insp->odometer_km) }} km</div>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                        <div class="text-slate-500">Jarum Bensin</div>
                        <div class="font-mono font-bold text-sm text-slate-900">{{ $insp->fuel_level }} / 8 (E → F)</div>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 col-span-2 sm:col-span-1">
                        <div class="text-slate-500">Catatan Kondisi</div>
                        <div class="font-medium text-slate-800">{{ $insp->general_notes ?: 'Kondisi baik' }}</div>
                    </div>
                </div>

                <div>
                    <div class="text-xs font-semibold text-slate-700 mb-2">Checklist Kelengkapan (12 Item):</div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                        @foreach(\App\Models\VehicleInspection::EQUIPMENT_LABELS as $k => $lbl)
                            @php($ok = !empty($insp->equipment_checklist[$k]))
                            <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded border {{ $ok ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-400 line-through' }}">
                                <span>{{ $ok ? '✓' : '✕' }}</span>
                                <span>{{ $lbl }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-900">
                    Admin sedang menyiapkan data cek fisik awal kendaraan.
                </div>
            @endif
        </div>

        @if($isEditable)
            <!-- Form Pengisian Client -->
            <form id="clientRentalForm" method="POST" action="{{ route('client.rental.submit', $rental->unique_token) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="signature_data" id="signature_data">

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <h2 class="font-bold text-slate-900">3. Data Penyewa & Upload Jaminan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Identitas *</label>
                            <input type="text" name="customer_id_number" required value="{{ old('customer_id_number', $rental->customer_id_number) }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name', $rental->customer_name) }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon / WhatsApp *</label>
                            <input type="text" name="customer_phone" required value="{{ old('customer_phone', $rental->customer_phone) }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Instagram (Opsional)</label>
                            <input type="text" name="customer_instagram" value="{{ old('customer_instagram', $rental->customer_instagram) }}" placeholder="@username"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
                            <textarea name="customer_address" required rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('customer_address', $rental->customer_address) }}</textarea>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 space-y-3">
                        <div class="text-xs font-bold text-slate-800 uppercase">Dokumen Jaminan (Disimpan Terenkripsi & Privat)</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Jaminan *</label>
                                <select name="guarantee_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <option value="ktp">KTP</option>
                                    <option value="sim">SIM</option>
                                    <option value="kk">KK</option>
                                    <option value="ktm">KTM</option>
                                    <option value="paspor">Paspor</option>
                                    <option value="stnk">STNK</option>
                                    <option value="bpjs">BPJS</option>
                                    <option value="npwp">NPWP</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jaminan Atas Nama *</label>
                                <input type="text" name="guarantee_owner_name" required value="{{ old('guarantee_owner_name') }}"
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Foto Dokumen Jaminan (JPG/PNG/WebP) *</label>
                                <input type="file" name="guarantee_file" id="guarantee_file" accept="image/*" required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-slate-50">
                                <p class="text-[11px] text-slate-500 mt-1">Foto otomatis dikompresi sebelum dikirim dan disimpan pada Private Storage (ter-blur default di dashboard admin).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 10 Poin Perjanjian & E-Signature -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <h2 class="font-bold text-slate-900">4. Perjanjian Sewa & Tanggung Jawab Penyewa</h2>
                    <ol class="list-decimal pl-5 space-y-1.5 text-xs text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-200 leading-relaxed">
                        @foreach($terms as $term)
                            <li>{{ $term }}</li>
                        @endforeach
                    </ol>

                    <label class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50 border border-amber-200 cursor-pointer">
                        <input type="checkbox" name="terms_accepted" value="1" required class="mt-0.5 w-4 h-4 rounded border-slate-300 text-red-700">
                        <span class="text-xs font-semibold text-slate-900">Saya telah memeriksa kondisi fisik 4 sisi kendaraan di atas dan menyetujui seluruh 10 poin perjanjian sewa Deelia Trans.</span>
                    </label>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-slate-700">Tanda Tangan Digital Penyewa *</label>
                            <button type="button" onclick="clearSig()" class="text-xs text-red-700 font-semibold hover:underline">Ulangi TTD</button>
                        </div>
                        <div class="border-2 border-dashed border-slate-300 rounded-xl bg-white overflow-hidden">
                            <canvas id="sigCanvas" width="600" height="180" class="w-full h-40 block cursor-crosshair touch-none"></canvas>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-xl text-sm shadow">
                        Setujui Perjanjian & Kirim Bukti Sewa Digital
                    </button>
                </div>
            </form>
        @else
            <!-- Read-Only Summary Setelah Submit -->
            <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-sm space-y-3">
                <h2 class="font-bold text-emerald-900">Bukti Sewa Telah Disetujui & Aktif</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-700">
                    <div><strong>Penyewa:</strong> {{ $rental->customer_name }} ({{ $rental->customer_phone }})</div>
                    <div><strong>Disetujui Pada:</strong> {{ optional($rental->terms_accepted_at)->format('d M Y, H:i') }} WIB</div>
                </div>
                @if($rental->customer_signature_path)
                    <div class="pt-2">
                        <div class="text-xs text-slate-500 mb-1">Tanda Tangan Penyewa:</div>
                        <img src="{{ asset('storage/' . $rental->customer_signature_path) }}" alt="TTD Penyewa" class="h-24 border border-slate-200 rounded-lg bg-white p-2">
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if($isEditable)
    <script>
        const sigCanvas = document.getElementById('sigCanvas');
        const sigCtx = sigCanvas.getContext('2d');
        let sigDrawing = false;
        let sigHasInk = false;

        function sigPos(e) {
            const r = sigCanvas.getBoundingClientRect();
            const cx = e.touches ? e.touches[0].clientX : e.clientX;
            const cy = e.touches ? e.touches[0].clientY : e.clientY;
            return [(cx - r.left) * (sigCanvas.width / r.width), (cy - r.top) * (sigCanvas.height / r.height)];
        }

        function sigStart(e) {
            e.preventDefault();
            sigDrawing = true;
            sigHasInk = true;
            const [x, y] = sigPos(e);
            sigCtx.strokeStyle = '#0F172A';
            sigCtx.lineWidth = 2.8;
            sigCtx.lineCap = 'round';
            sigCtx.beginPath();
            sigCtx.moveTo(x, y);
        }

        function sigMove(e) {
            if (!sigDrawing) return;
            e.preventDefault();
            const [x, y] = sigPos(e);
            sigCtx.lineTo(x, y);
            sigCtx.stroke();
        }

        function sigEnd() { sigDrawing = false; }
        function clearSig() {
            sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
            sigHasInk = false;
        }

        sigCanvas.addEventListener('mousedown', sigStart);
        sigCanvas.addEventListener('mousemove', sigMove);
        window.addEventListener('mouseup', sigEnd);
        sigCanvas.addEventListener('touchstart', sigStart, { passive: false });
        sigCanvas.addEventListener('touchmove', sigMove, { passive: false });
        window.addEventListener('touchend', sigEnd);

        document.getElementById('clientRentalForm').addEventListener('submit', function (e) {
            if (!sigHasInk) {
                e.preventDefault();
                alert('Silakan bubuhkan tanda tangan digital terlebih dahulu.');
                return;
            }
            document.getElementById('signature_data').value = sigCanvas.toDataURL('image/png');
        });
    </script>
    @endif
</body>
</html>
