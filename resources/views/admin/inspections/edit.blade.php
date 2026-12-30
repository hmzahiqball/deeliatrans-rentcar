@extends('layouts.admin')
@section('title', 'Cek Fisik 4 Sisi — ' . $rental->rental_code)

@section('content')
<div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <div>
        <a href="{{ route('admin.rentals.show', $rental) }}" class="text-xs text-slate-500 hover:text-slate-800">← Kembali ke Detail {{ $rental->rental_code }}</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">
            Cek Fisik 4 Sisi Mobil — {{ $type === 'checkout' ? 'CHECK-OUT (SAAT KELUAR)' : 'CHECK-IN (SAAT KEMBALI)' }}
        </h1>
        <p class="text-sm text-slate-500">{{ $rental->vehicle->vehicle_type }} ({{ $rental->vehicle->license_plate }} • {{ $rental->vehicle->color }})</p>
    </div>
</div>

<form id="inspectionForm" method="POST" action="{{ route('admin.inspections.store', [$rental, $type]) }}" class="space-y-6">
    @csrf
    <input type="hidden" name="canvas_annotations" id="canvas_annotations">
    <input type="hidden" name="canvas_image_data" id="canvas_image_data">

    <!-- 1. Interactive 4-Side Vehicle Canvas -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <h2 class="font-bold text-slate-900">1. Kanvas Coret Kondisi Fisik (4 Sisi Kendaraan)</h2>
                <p class="text-xs text-slate-500">Coret langsung pada area mobil menggunakan mouse atau jari (HP/Tablet). Coretan <strong>Biru</strong> = lecet lama, <strong>Merah</strong> = temuan lecet baru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" id="btnPenRed" onclick="setPen('#DC2626', 'new_damage')"
                        class="px-3 py-1.5 rounded-lg border-2 border-red-600 bg-red-50 text-red-800 font-bold">
                    ● Pena Merah (Lecet Baru)
                </button>
                <button type="button" id="btnPenBlue" onclick="setPen('#2563EB', 'existing_damage')"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-blue-700 font-semibold">
                    ● Pena Biru (Lecet Lama)
                </button>
                <button type="button" onclick="undoStroke()"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 font-medium">
                    ↶ Undo
                </button>
                <button type="button" onclick="clearNewStrokes()"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 font-medium">
                    Hapus Coretan Baru
                </button>
            </div>
        </div>

        <div class="border-2 border-slate-300 rounded-xl overflow-hidden bg-white">
            <canvas id="carCanvas" width="900" height="520" class="w-full h-auto block cursor-crosshair touch-none"></canvas>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Sisi Temuan Lecet Baru (Opsional)</label>
                <select name="new_damage_side" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="left">Samping Kiri</option>
                    <option value="right">Samping Kanan</option>
                    <option value="front">Tampak Depan</option>
                    <option value="back">Tampak Belakang</option>
                    <option value="interior">Interior</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catat Temuan Lecet Baru ke Riwayat Kesehatan Mobil (Opsional)</label>
                <input type="text" name="new_damage_note" value="{{ old('new_damage_note') }}"
                       placeholder="Misal: Baret halus 5cm di bumper belakang kanan"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <!-- 2. Odometer & Fuel Gauge -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h2 class="font-bold text-slate-900">2. Odometer (KM) & Jarum Bensin</h2>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">
                    {{ $type === 'checkout' ? 'KM Awal' : 'KM Akhir' }}
                    @if($type === 'checkin' && $rental->checkoutInspection)
                        <span class="text-slate-400 font-normal">(KM Awal: {{ number_format($rental->checkoutInspection->odometer_km) }} km)</span>
                    @endif
                </label>
                <input type="number" name="odometer_km" required min="0" value="{{ old('odometer_km', $initialKm) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-mono font-bold">
            </div>

            <div x-data="{ fuel: {{ (int) old('fuel_level', $initialFuel) }} }">
                <label class="block text-xs font-semibold text-slate-700 mb-2">
                    Posisi Jarum Bensin (E s/d F): <span class="font-mono text-red-700" x-text="fuel + ' / 8'"></span>
                </label>
                <input type="hidden" name="fuel_level" :value="fuel">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-red-700 mr-1">E</span>
                    @for($i = 0; $i <= 8; $i++)
                        <button type="button" @click="fuel = {{ $i }}"
                                :class="fuel >= {{ $i }} && {{ $i }} > 0 ? 'bg-slate-900 text-white border-slate-900' : (fuel === 0 && {{ $i }} === 0 ? 'bg-red-600 text-white border-red-600' : 'bg-slate-100 text-slate-500 border-slate-300')"
                                class="flex-1 py-2 text-xs font-bold rounded border transition">
                            {{ $i }}
                        </button>
                    @endfor
                    <span class="text-xs font-bold text-emerald-700 ml-1">F</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Umum Cek Fisik (Dapat dilihat Client)</label>
                <textarea name="general_notes" rows="3" placeholder="Tulis catatan kondisi mobil, bau kabin, kebersihan, dll."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('general_notes', $inspection?->general_notes) }}</textarea>
            </div>
        </div>

        <!-- 3. 12 Equipment Checklist -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-1">3. Checklist Kelengkapan Kendaraan (12 Item)</h2>
            <p class="text-xs text-slate-500 mb-4">Sesuai daftar kelengkapan resmi pada formulir Bukti Sewa Deelia Trans.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach(\App\Models\VehicleInspection::EQUIPMENT_LABELS as $key => $label)
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="equipment[{{ $key }}]" value="1"
                               @checked(!empty($initialEquipment[$key]))
                               class="w-4 h-4 rounded border-slate-300 text-red-700 focus:ring-red-600">
                        <span class="text-sm font-medium text-slate-800">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.rentals.show', $rental) }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-red-700 hover:bg-red-800 text-white text-sm font-bold shadow">
            Simpan Inspeksi 4 Sisi & Lanjutkan
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const canvas = document.getElementById('carCanvas');
    const ctx = canvas.getContext('2d');

    let strokes = @json($initialCanvas['strokes'] ?? []);
    let currentStroke = null;
    let isDrawing = false;
    let penColor = '#DC2626';
    let penType = 'new_damage';

    function setPen(color, type) {
        penColor = color;
        penType = type;
        const btnRed = document.getElementById('btnPenRed');
        const btnBlue = document.getElementById('btnPenBlue');
        if (type === 'new_damage') {
            btnRed.className = 'px-3 py-1.5 rounded-lg border-2 border-red-600 bg-red-50 text-red-800 font-bold';
            btnBlue.className = 'px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-blue-700 font-semibold';
        } else {
            btnBlue.className = 'px-3 py-1.5 rounded-lg border-2 border-blue-600 bg-blue-50 text-blue-800 font-bold';
            btnRed.className = 'px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-red-700 font-semibold';
        }
    }

    function drawCarTemplate() {
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Dividers for 4 panels
        ctx.strokeStyle = '#E2E8F0';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(560, 15); ctx.lineTo(560, 505);
        ctx.moveTo(15, 260); ctx.lineTo(885, 260);
        ctx.stroke();

        // Titles
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 13px Arial';
        ctx.fillText('SAMPING KIRI (LEFT SIDE)', 24, 34);
        ctx.fillText('SAMPING KANAN (RIGHT SIDE)', 24, 286);
        ctx.fillText('TAMPAK DEPAN (FRONT)', 584, 34);
        ctx.fillText('TAMPAK BELAKANG (REAR)', 584, 286);

        // Helper for MPV Side Profile
        function drawSideProfile(ox, oy, flip) {
            ctx.save();
            ctx.translate(ox, oy);
            if (flip) {
                ctx.translate(460, 0);
                ctx.scale(-1, 1);
            }
            ctx.strokeStyle = '#1E293B';
            ctx.fillStyle = '#F8FAFC';
            ctx.lineWidth = 2.4;

            // Body outline
            ctx.beginPath();
            ctx.moveTo(30, 140);
            ctx.lineTo(30, 95);
            ctx.quadraticCurveTo(45, 78, 95, 72);
            ctx.lineTo(155, 28);
            ctx.lineTo(385, 28);
            ctx.quadraticCurveTo(420, 32, 430, 75);
            ctx.lineTo(435, 138);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();

            // Windows
            ctx.fillStyle = '#E2E8F0';
            ctx.lineWidth = 1.6;
            ctx.beginPath();
            ctx.moveTo(115, 74); ctx.lineTo(162, 38); ctx.lineTo(240, 38); ctx.lineTo(240, 74); ctx.closePath(); ctx.fill(); ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(250, 38); ctx.lineTo(335, 38); ctx.lineTo(335, 74); ctx.lineTo(250, 74); ctx.closePath(); ctx.fill(); ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(345, 38); ctx.lineTo(395, 38); ctx.lineTo(412, 74); ctx.lineTo(345, 74); ctx.closePath(); ctx.fill(); ctx.stroke();

            // Door lines
            ctx.beginPath();
            ctx.moveTo(245, 74); ctx.lineTo(245, 138);
            ctx.moveTo(340, 74); ctx.lineTo(340, 138);
            ctx.stroke();

            // Wheels
            [115, 355].forEach(wx => {
                ctx.fillStyle = '#1E293B';
                ctx.beginPath(); ctx.arc(wx, 142, 30, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#CBD5E1';
                ctx.beginPath(); ctx.arc(wx, 142, 16, 0, Math.PI * 2); ctx.fill();
            });
            ctx.restore();
        }

        // Helper for Front / Rear Profile
        function drawFrontRear(ox, oy, isFront) {
            ctx.save();
            ctx.translate(ox, oy);
            ctx.strokeStyle = '#1E293B';
            ctx.fillStyle = '#F8FAFC';
            ctx.lineWidth = 2.4;

            // Body
            ctx.beginPath();
            ctx.moveTo(35, 145);
            ctx.lineTo(35, 80);
            ctx.lineTo(55, 25);
            ctx.lineTo(195, 25);
            ctx.lineTo(215, 80);
            ctx.lineTo(215, 145);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();

            // Windshield / Rear glass
            ctx.fillStyle = '#E2E8F0';
            ctx.lineWidth = 1.6;
            ctx.beginPath();
            ctx.moveTo(62, 34); ctx.lineTo(188, 34); ctx.lineTo(202, 76); ctx.lineTo(48, 76); ctx.closePath();
            ctx.fill(); ctx.stroke();

            // Side mirrors
            ctx.fillStyle = '#F8FAFC';
            ctx.fillRect(18, 66, 17, 14); ctx.strokeRect(18, 66, 17, 14);
            ctx.fillRect(215, 66, 17, 14); ctx.strokeRect(215, 66, 17, 14);

            // Lights
            ctx.fillStyle = isFront ? '#FEF9C3' : '#FECACA';
            ctx.fillRect(44, 88, 38, 18); ctx.strokeRect(44, 88, 38, 18);
            ctx.fillRect(168, 88, 38, 18); ctx.strokeRect(168, 88, 38, 18);

            // Grille / Plate
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(92, 108, 66, 20); ctx.strokeRect(92, 108, 66, 20);
            ctx.fillStyle = '#475569';
            ctx.font = 'bold 10px Arial';
            ctx.fillText(isFront ? 'DEPAN' : 'BELAKANG', isFront ? 108 : 98, 122);

            // Tires bottom
            ctx.fillStyle = '#1E293B';
            ctx.fillRect(42, 145, 32, 16);
            ctx.fillRect(176, 145, 32, 16);
            ctx.restore();
        }

        drawSideProfile(48, 58, false);
        drawSideProfile(48, 310, true);
        drawFrontRear(602, 58, true);
        drawFrontRear(602, 310, false);
    }

    function redraw() {
        drawCarTemplate();
        strokes.forEach(s => {
            if (!s.points || s.points.length < 2) return;
            ctx.strokeStyle = s.color || '#DC2626';
            ctx.lineWidth = s.width || 4;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.beginPath();
            ctx.moveTo(s.points[0][0], s.points[0][1]);
            for (let i = 1; i < s.points.length; i++) {
                ctx.lineTo(s.points[i][0], s.points[i][1]);
            }
            ctx.stroke();
        });
    }

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return [
            Math.round((clientX - rect.left) * (canvas.width / rect.width)),
            Math.round((clientY - rect.top) * (canvas.height / rect.height))
        ];
    }

    function startDraw(e) {
        e.preventDefault();
        isDrawing = true;
        const pt = getPos(e);
        currentStroke = { color: penColor, width: 4, type: penType, points: [pt] };
        strokes.push(currentStroke);
        redraw();
    }

    function moveDraw(e) {
        if (!isDrawing || !currentStroke) return;
        e.preventDefault();
        currentStroke.points.push(getPos(e));
        redraw();
    }

    function endDraw() {
        isDrawing = false;
        currentStroke = null;
    }

    function undoStroke() {
        strokes.pop();
        redraw();
    }

    function clearNewStrokes() {
        strokes = strokes.filter(s => s.type === 'existing_damage');
        redraw();
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', moveDraw);
    window.addEventListener('mouseup', endDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', moveDraw, { passive: false });
    window.addEventListener('touchend', endDraw);

    document.getElementById('inspectionForm').addEventListener('submit', function () {
        redraw();
        document.getElementById('canvas_annotations').value = JSON.stringify({
            template_version: 'mpv-4side-v1',
            canvas_width: canvas.width,
            canvas_height: canvas.height,
            strokes: strokes
        });
        document.getElementById('canvas_image_data').value = canvas.toDataURL('image/png');
    });

    redraw();
</script>
@endpush
