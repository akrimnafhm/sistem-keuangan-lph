<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $nama_institusi }} - {{ $period_text }}</title>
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
            text-align: center;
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
        .page-break {
            page-break-after: always;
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
        <h2>LAPORAN KEUANGAN {{ strtoupper($nama_institusi) }}</h2>
        <p>Periode: {{ $period_text }}</p>
    </div>

    {{-- INFO PERIODE --}}
    <div class="info-periode">
        <table>
            <tr>
                <td>Jumlah Pelaku Usaha</td>
                <td>: {{ $jumlah }} Pelaku Usaha</td>
            </tr>
            <tr>
                <td>{{ $labelTotal }}</td>
                <td>: Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- TABEL DATA --}}
    <table class="data">
        <thead>
            @if($institusi === 'all')
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">No Rekap</th>
                <th style="width: 28%;">Pelaku Usaha</th>
                <th style="width: 18%;">Wilayah</th>
                <th style="width: 12%;">Skala</th>
                <th style="width: 25%;" class="text-right">Total Kontrak</th>
            </tr>
            @else
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">No Rekap</th>
                <th style="width: 25%;">Pelaku Usaha</th>
                <th style="width: 20%;">Wilayah</th>
                <th style="width: 18%;" class="text-right">Total Kontrak</th>
                <th style="width: 20%;" class="text-right">{{ $nama_institusi }}</th>
            </tr>
            @endif
        </thead>
        <tbody>
            @if($institusi === 'all')
                @foreach($pelakuUsahaMasuk as $index => $pu)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $pu->rekapitulasi?->no_rekap ?? '-' }}</td>
                        <td>
                            <strong>{{ $pu->nama_usaha }}</strong><br>
                            <small>{{ $pu->no_sttd }}</small>
                        </td>
                        <td>
                            {{ $pu->city?->name }}<br>
                            <small>{{ $pu->city?->province?->name }}</small>
                        </td>
                        <td>{{ $pu->skala_usaha ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format($pu->biaya, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @else
                @foreach($rekapitulasi as $index => $rekap)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $rekap->no_rekap }}</td>
                        <td>
                            <strong>{{ $rekap->pelakuUsaha->nama_usaha }}</strong><br>
                            <small>{{ $rekap->pelakuUsaha->no_sttd }}</small>
                        </td>
                        <td>
                            {{ $rekap->pelakuUsaha->city?->name }}<br>
                            <small>{{ $rekap->pelakuUsaha->city?->province?->name }}</small>
                        </td>
                        <td class="text-right">Rp {{ number_format($rekap->total_kontrak, 0, ',', '.') }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($rekap->$kolom, 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            @if($institusi === 'all')
            <tr>
                <td colspan="5" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            @else
            <tr>
                <td colspan="5" class="text-right">TOTAL:</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak pada: {{ now('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Keuangan LPH</p>
    </div>

</body>
</html>
