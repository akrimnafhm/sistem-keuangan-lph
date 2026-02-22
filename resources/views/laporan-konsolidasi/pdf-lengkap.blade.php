<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan - {{ $period_text }}</title>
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
        <h2>LAPORAN KEUANGAN</h2>
        <p>Periode: {{ $period_text }}</p>
    </div>

    {{-- SUMMARY --}}
    <div class="summary">
        <table>
            <tr>
                <td>Jumlah Pelaku Usaha</td>
                <td>: {{ $jumlah_pelaku_usaha }} Pelaku Usaha</td>
            </tr>
            <tr>
                <td><strong>Total Kontrak</strong></td>
                <td><strong>: Rp {{ number_format($totals['total_kontrak'], 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Fee BPJPH</td>
                <td>: Rp {{ number_format($totals['bpjph'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Fee UIN</td>
                <td>: Rp {{ number_format($totals['uin'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Fee LPH</td>
                <td>: Rp {{ number_format($totals['lph_admin'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Honorarium Auditor</td>
                <td>: Rp {{ number_format($totals['auditor'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Biaya Operasional</strong></td>
                <td>: Rp {{ number_format($totals['total_biaya_ops'], 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- DETAIL PER PELAKU USAHA --}}
    <h3 style="font-size: 12px; margin: 20px 0 10px 0; font-weight: bold;">Detail Per Pelaku Usaha</h3>
    
    <table class="data">
        <thead>
            <tr>
                <th style="width: 3%;" class="text-center">No</th>
                <th style="width: 10%;" class="text-center">No Rekap</th>
                <th style="width: 18%;">Pelaku Usaha</th>
                <th style="width: 12%;" class="text-right">Total Kontrak</th>
                <th style="width: 9%;" class="text-right">BPJPH</th>
                <th style="width: 9%;" class="text-right">UIN</th>
                <th style="width: 9%;" class="text-right">LPH</th>
                <th style="width: 9%;" class="text-right">Honorarium</th>
                <th style="width: 10%;" class="text-right">Operasional</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelakuUsahaMasuk as $index => $pelakuUsaha)
                @php
                    $rekap = $pelakuUsaha->rekapitulasi;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $rekap ? $rekap->no_rekap : '-' }}</td>
                    <td>
                        <strong>{{ Str::limit($pelakuUsaha->nama_usaha, 30) }}</strong><br>
                        <small>{{ $pelakuUsaha->no_sttd }}</small>
                    </td>
                    <td class="text-right">{{ number_format($pelakuUsaha->biaya, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $rekap ? number_format($rekap->potongan_bpjph, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $rekap ? number_format($rekap->potongan_uin, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $rekap ? number_format($rekap->biaya_admin_lph, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $rekap ? number_format($rekap->unit_cost_auditor, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $rekap ? number_format($rekap->total_biaya_ops, 0, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right">TOTAL:</td>
                <td class="text-right">{{ number_format($totals['total_kontrak'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totals['bpjph'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totals['uin'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totals['lph_admin'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totals['auditor'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totals['total_biaya_ops'], 0, ',', '.') }}</td>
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
