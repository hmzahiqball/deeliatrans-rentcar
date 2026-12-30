<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Sewa {{ $rental->rental_code }} — Deelia Trans</title>
    <style>
        * { box-sizing: border-box; color: #000000; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; margin: 0; padding: 16px; background: #f1f5f9; }
        .toolbar { max-width: 820px; margin: 0 auto 12px; display: flex; justify-content: space-between; align-items: center; }
        .btn { background: #111827; color: #ffffff !important; border: none; padding: 8px 14px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; text-decoration: none; }
        .sheet { max-width: 820px; margin: 0 auto; background: #ffffff; border: 1.5px solid #000000; padding: 16px 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000000; padding-bottom: 8px; margin-bottom: 10px; }
        .brand { font-size: 18px; font-weight: bold; letter-spacing: 0.5px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #000000; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #e5e7eb; font-weight: bold; }
        .sec-title { background: #e5e7eb; border: 1px solid #000000; padding: 4px 8px; font-weight: bold; text-align: center; text-transform: uppercase; margin-bottom: 4px; }
        .canvas-box { border: 1px solid #000000; padding: 4px; text-align: center; margin-bottom: 8px; }
        .canvas-box img { max-width: 100%; height: auto; max-height: 220px; }
        .checklist { display: grid; grid-template-columns: repeat(3, 1fr); gap: 3px 8px; border: 1px solid #000000; padding: 6px 8px; font-size: 10px; }
        .terms { font-size: 9.5px; line-height: 1.35; border: 1px solid #000000; padding: 6px 10px 6px 22px; margin: 0; }
        .sign-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 14px; text-align: center; }
        .sign-box { height: 68px; display: flex; align-items: center; justify-content: center; }
        .sign-box img { max-height: 64px; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { border: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('client.rental.show', $rental->unique_token) }}" class="btn">← Kembali</a>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <div class="brand">DEELIA TRANS</div>
                <div style="font-size: 10px;">Tour N Travel • Rent Car — Bandung</div>
            </div>
            <div style="text-align: center; font-size: 10px;">
                <strong>BUKTI SEWA DIGITAL</strong><br>
                NO: <strong style="font-family: monospace; font-size: 12px;">{{ $rental->rental_code }}</strong>
            </div>
            <div style="text-align: right; font-size: 10px;">
                Status: <strong>{{ strtoupper(str_replace('_', ' ', $rental->rental_status)) }}</strong><br>
                Bayar: <strong>{{ strtoupper($rental->payment_status) }}</strong>
            </div>
        </div>

        <div class="grid-2">
            <!-- Left: Customer & Pricing -->
            <div>
                <div class="sec-title">Data Penyewa</div>
                <table>
                    <tr><td style="width: 34%;">No. Identitas</td><td>{{ $rental->customer_id_number ?? '-' }}</td></tr>
                    <tr><td>Nama</td><td><strong>{{ $rental->customer_name ?? '-' }}</strong></td></tr>
                    <tr><td>No. Telepon</td><td>{{ $rental->customer_phone ?? '-' }}</td></tr>
                    <tr><td>Alamat</td><td>{{ $rental->customer_address ?? '-' }}</td></tr>
                    <tr><td>Instagram</td><td>{{ $rental->customer_instagram ?? '-' }}</td></tr>
                </table>

                <div class="sec-title">Rincian Waktu & Biaya</div>
                <table>
                    <tr>
                        <th>Waktu Sewa</th>
                        <th>Harga (IDR)</th>
                    </tr>
                    <tr>
                        <td>
                            Mulai: {{ $rental->start_at->format('d/m/Y H:i') }}<br>
                            Selesai: {{ $rental->end_at->format('d/m/Y H:i') }}<br>
                            Durasi: <strong>{{ $rental->duration_days }} hari</strong>
                        </td>
                        <td style="font-family: monospace;">Rp {{ number_format($rental->base_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr><td>Biaya Antar</td><td style="font-family: monospace;">Rp {{ number_format($rental->delivery_fee, 0, ',', '.') }}</td></tr>
                    <tr><td>Biaya Jemput</td><td style="font-family: monospace;">Rp {{ number_format($rental->pickup_fee, 0, ',', '.') }}</td></tr>
                    <tr><td>Perpanjangan</td><td style="font-family: monospace;">Rp {{ number_format($rental->extension_fee, 0, ',', '.') }}</td></tr>
                    <tr><td>Denda / Tilang ETLE</td><td style="font-family: monospace;">Rp {{ number_format($rental->penalty_fee, 0, ',', '.') }}</td></tr>
                    <tr><th>Total Biaya</th><th style="font-family: monospace;">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</th></tr>
                    <tr><td>Total Dibayar</td><td style="font-family: monospace;">Rp {{ number_format($rental->totalPaid(), 0, ',', '.') }}</td></tr>
                    <tr><td>Sisa Tagihan</td><td style="font-family: monospace;"><strong>Rp {{ number_format($rental->remainingBalance(), 0, ',', '.') }}</strong></td></tr>
                </table>

                <div class="sec-title">Jaminan</div>
                <table>
                    <tr>
                        <td>
                            @forelse($rental->guarantees as $g)
                                [✓] <strong>{{ $g->displayType() }}</strong> a.n. {{ $g->owner_name }} ({{ strtoupper($g->return_status) }})<br>
                            @empty
                                -
                            @endforelse
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Right: Vehicle & 4-Side Check -->
            <div>
                <div class="sec-title">Jenis Kendaraan</div>
                <table>
                    <tr><td style="width: 34%;">Kendaraan</td><td><strong>{{ $rental->vehicle->vehicle_type }}</strong></td></tr>
                    <tr><td>No Pol / Warna</td><td><strong>{{ $rental->vehicle->license_plate }}</strong> / {{ $rental->vehicle->color }}</td></tr>
                    <tr>
                        <td>KM Awal / Akhir</td>
                        <td style="font-family: monospace;">
                            {{ $rental->checkoutInspection ? number_format($rental->checkoutInspection->odometer_km) : '-' }} km /
                            {{ $rental->checkinInspection ? number_format($rental->checkinInspection->odometer_km) : '-' }} km
                        </td>
                    </tr>
                    <tr>
                        <td>Jarum Bensin</td>
                        <td style="font-family: monospace;">
                            Keluar: {{ $rental->checkoutInspection ? $rental->checkoutInspection->fuel_level . '/8' : '-' }} |
                            Kembali: {{ $rental->checkinInspection ? $rental->checkinInspection->fuel_level . '/8' : '-' }}
                        </td>
                    </tr>
                </table>

                <div class="sec-title">Cek Fisik Kendaraan (4 Sisi)</div>
                <div class="canvas-box">
                    @if($rental->checkoutInspection?->canvas_image_path)
                        <img src="{{ asset('storage/' . $rental->checkoutInspection->canvas_image_path) }}" alt="Cek Fisik 4 Sisi">
                    @else
                        <div style="padding: 28px 0; font-style: italic;">Tidak ada coretan lecet tambahan.</div>
                    @endif
                </div>

                <div class="sec-title">Checklist Kelengkapan (12 Item)</div>
                @php($eq = $rental->checkoutInspection?->equipment_checklist ?? [])
                <div class="checklist">
                    @foreach(\App\Models\VehicleInspection::EQUIPMENT_LABELS as $key => $label)
                        <div>[{{ !empty($eq[$key]) ? '✓' : ' ' }}] {{ $label }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="sec-title" style="margin-top: 8px;">Perjanjian Sewa & Tanggung Jawab Penyewa / Pemakai Kendaraan</div>
        <ol class="terms">
            @foreach($terms as $term)
                <li>{{ $term }}</li>
            @endforeach
        </ol>

        <div class="sign-grid">
            <div>
                <div>Bandung, {{ optional($rental->terms_accepted_at ?? $rental->created_at)->format('d M Y') }}</div>
                <div style="font-weight: bold; margin-top: 2px;">Penyewa</div>
                <div class="sign-box">
                    @if($rental->customer_signature_path)
                        <img src="{{ asset('storage/' . $rental->customer_signature_path) }}" alt="TTD Penyewa">
                    @endif
                </div>
                <div>( {{ $rental->customer_name ?? '________________________' }} )</div>
            </div>
            <div>
                <div>&nbsp;</div>
                <div style="font-weight: bold; margin-top: 2px;">Deelia Trans</div>
                <div class="sign-box">
                    <span style="font-style: italic; font-size: 10px;">Terverifikasi Sistem Digital</span>
                </div>
                <div>( Admin Deelia Trans )</div>
            </div>
        </div>
    </div>
</body>
</html>
