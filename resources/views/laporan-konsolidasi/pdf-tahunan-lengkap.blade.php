<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Tahunan - {{ $year }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 10px;
            color: #000;
            line-height: 1.4;
            padding: 1cm;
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
        }
        .summary {
            margin: 15px 0;
            padding: 4px;
        }
        .summary table {
            width: 100%;
            font-size: 10px;
        }
        .summary td {
            padding: 5px 0;
        }
        .summary td:first-child {
            font-weight: bold;
            width: 120px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 9px;
        }
        table.data th {
            background-color: #e0e0e0;
            color: #000;
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #666;
        }
        table.data th.text-center {
            text-align: center;
        }
        table.data td {
            padding: 5px 4px;
            border: 1px solid #666;
        }
        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table.data tfoot td {
            font-weight: bold;
            background-color: #e0e0e0;
            padding: 6px 4px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h1>LEMBAGA PEMERIKSA HALAL (LPH)</h1>
        <p>UIN Sunan Kalijaga Yogyakarta</p>
        <p>Jl. Marsda Adisucipto, Yogyakarta 55281</p>
        <p>Telp: (0274) 512840 | Email: lph@uin-suka.ac.id</p>
    </div>

    {{-- TITLE --}}
    <div class="title">
        <h2>LAPORAN TAHUNAN KEUANGAN</h2>
        <p>Tahun: {{ $year }}</p>
    </div>

    {{-- SUMMARY --}}
    <div class="summary">
        <table>
            <tr style="border-top: 1px solid #999;">
                <td style="padding-top: 8px;"><strong>Total Kontrak</strong></td>
                <td style="padding-top: 8px;"><strong>: Rp {{ number_format($grandTotals['total_kontrak'], 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Fee BPJPH</td>
                <td>: Rp {{ number_format($grandTotals['bpjph'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Fee UIN</td>
                <td>: Rp {{ number_format($grandTotals['uin'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Fee LPH</td>
                <td>: Rp {{ number_format($grandTotals['lph_admin'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Honorarium Auditor</td>
                <td>: Rp {{ number_format($grandTotals['auditor'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Operasional</td>
                <td>: Rp {{ number_format($grandTotals['total_biaya_ops'], 0, ',', '.') }}</td>
            </tr>
        </table>

    </div>

    {{-- DETAIL PER BULAN --}}
    <h3 style="font-size: 12px; margin: 20px 0 10px 0; font-weight: bold;">Detail Per Bulan</h3>
    
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;" class="text-center">Bulan</th>
                <th style="width: 8%;" class="text-center">Jumlah PU</th>
                <th style="width: 13%;" class="text-center">Total Kontrak</th>
                <th style="width: 12%;" class="text-center">BPJPH</th>
                <th style="width: 12%;" class="text-center">UIN</th>
                <th style="width: 12%;" class="text-center">LPH</th>
                <th style="width: 13%;" class="text-center">Honorarium Auditor</th>
                <th style="width: 13%;" class="text-center">Biaya Operasional</th>
            </tr>
        </thead>
        <tbody>
            @php
                $namaBulan = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                ];
            @endphp
            @foreach($dataPerBulan as $data)
                <tr>
                    <td class="text-center">{{ $data['bulan'] }}</td>
                    <td>{{ $namaBulan[$data['bulan']] }}</td>
                    <td class="text-center">{{ $data['jumlah'] }}</td>
                    <td class="text-right">{{ number_format($data['total_kontrak'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($data['bpjph'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($data['uin'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($data['lph_admin'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($data['auditor'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($data['total_biaya_ops'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">TOTAL</td>
                <td class="text-center">{{ $total_pelaku_usaha }}</td>
                <td class="text-right">{{ number_format($grandTotals['total_kontrak'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotals['bpjph'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotals['uin'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotals['lph_admin'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotals['auditor'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($grandTotals['total_biaya_ops'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ANALISIS PERSENTASE --}}
    <div style="margin-top: 20px; padding: 10px;">
        <h3 style="font-size: 11px; margin-bottom: 10px; font-weight: bold;">Analisis Distribusi Biaya (%)</h3>
        <table style="width: 100%; font-size: 10px;">
            <tr>
                <td style="padding: 3px 4px; width: 100px;">Fee BPJPH</td>
                <td style="padding: 3px 4px;">: {{ $grandTotals['total_kontrak'] > 0 ? number_format(($grandTotals['bpjph'] / $grandTotals['total_kontrak']) * 100, 2) : 0 }}%</td>
            </tr>
            <tr>
                <td style="padding: 3px 4px;">Fee UIN</td>
                <td style="padding: 3px 4px;">: {{ $grandTotals['total_kontrak'] > 0 ? number_format(($grandTotals['uin'] / $grandTotals['total_kontrak']) * 100, 2) : 0 }}%</td>
            </tr>
            <tr>
                <td style="padding: 3px 4px;">Fee LPH Admin</td>
                <td style="padding: 3px 4px;">: {{ $grandTotals['total_kontrak'] > 0 ? number_format(($grandTotals['lph_admin'] / $grandTotals['total_kontrak']) * 100, 2) : 0 }}%</td>
            </tr>
            <tr>
                <td style="padding: 3px 4px;">Honorarium Auditor</td>
                <td style="padding: 3px 4px;">: {{ $grandTotals['total_kontrak'] > 0 ? number_format(($grandTotals['auditor'] / $grandTotals['total_kontrak']) * 100, 2) : 0 }}%</td>
            </tr>
            <tr>
                <td style="padding: 3px 4px;">Biaya Operasional</td>
                <td style="padding: 3px 4px;">: {{ $grandTotals['total_kontrak'] > 0 ? number_format(($grandTotals['total_biaya_ops'] / $grandTotals['total_kontrak']) * 100, 2) : 0 }}%</td>
            </tr>
        </table>
    </div>
    @if($pelaku_usaha_belum_rekap > 0)
        <p style="margin-top: 6px; font-size: 10px;">
            Keterangan: {{ $pelaku_usaha_belum_rekap }} dari {{ $total_pelaku_usaha }} pelaku usaha belum selesai direkap.
        </p>
    @endif

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dicetak pada: {{ now('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
        <p>Sistem Keuangan LPH</p>
    </div>

</body>
</html>
