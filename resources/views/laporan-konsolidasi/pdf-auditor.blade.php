<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Auditor {{ $auditor->nama }} - {{ $period_text }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11px;
            color: #000;
            line-height: 1.5;
            padding: 1.5cm;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .kop-surat h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .kop-surat p {
            font-size: 10px;
            margin: 2px 0;
        }
        .title {
            text-align: center;
            margin: 15px 0;
        }
        .title h2 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .title p {
            font-size: 11px;
            margin: 3px 0;
        }
        .info-periode {
            margin: 15px 0;
            padding: 4px;
        }
        .info-periode table {
            width: 100%;
            font-size: 11px;
        }
        .info-periode td {
            padding: 5px 0;
        }
        .info-periode td:first-child {
            font-weight: bold;
            width: 120px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10px;
        }
        table.data th {
            background-color: #e0e0e0;
            color: #000;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #666;
        }
        table.data td {
            padding: 6px 5px;
            border: 1px solid #666;
        }
        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table.data tfoot td {
            font-weight: bold;
            background-color: #e0e0e0;
            padding: 8px 5px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
        .footer p {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h1>LEMBAGA PEMERIKSA HALAL</h1>
        <p>UIN Sunan Kalijaga Yogyakarta</p>
        <p>Jl. Marsda Adisucipto, Yogyakarta 55281</p>
        <p>Telp: (0274) 512840 | Email: lph@uin-suka.ac.id</p>
    </div>

    {{-- TITLE --}}
    <div class="title">
        <h2>LAPORAN AKTIVITAS AUDITOR</h2>
        <p>Periode: {{ $period_text }}</p>
    </div>

    {{-- INFO PERIODE --}}
    <div class="info-periode">
        <table>
            <tr>
                <td>Nama Auditor</td>
                <td>: {{ $auditor->nama }}</td>
            </tr>
            <tr>
                <td>Nomor Aktif</td>
                <td>: {{ $auditor->nomor_aktif }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: {{ $auditor->email }}</td>
            </tr>
            <tr>
                <td>Jumlah Audit</td>
                <td>: {{ $detailAuditor->count() }} Audit</td>
            </tr>
        </table>
    </div>

    {{-- TABEL DATA AUDIT --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 35%;">Pelaku Usaha</th>
                <th style="width: 12%;" class="text-right">Honorarium</th>
                <th style="width: 12%;" class="text-right">UHPD</th>
                <th style="width: 12%;" class="text-right">Transport</th>
                <th style="width: 12%;" class="text-right">Hotel</th>
                <th style="width: 12%;" class="text-right">Pesawat</th>
                <th style="width: 12%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detailAuditor as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $detail->rekapitulasiBiaya->pelakuUsaha->nama_usaha }}</strong><br>
                        <small>{{ $detail->rekapitulasiBiaya->no_rekap }}</small>
                    </td>
                    <td class="text-right">Rp {{ number_format($detail->honorarium, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->uhpd_dibagi, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->biaya_transport, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->hotel_dibagi, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->biaya_pesawat, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($detail->total_diterima, 0, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">TOTAL:</td>
                <td class="text-right"><strong>Rp {{ number_format($totalHonorarium, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalUHPD, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalTransport, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalHotel, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalPesawat, 0, ',', '.') }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalBiaya, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak pada: {{ now('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Keuangan LPH</p>
    </div>

</body>
</html>
