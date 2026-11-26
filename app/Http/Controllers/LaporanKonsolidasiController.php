<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RekapitulasiBiaya;
use App\Models\PelakuUsaha;
use App\Models\RekapitulasiAuditor;
use App\Models\Auditor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class LaporanKonsolidasiController extends Controller
{
    public function auditorDetail(Request $request)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $periodText = $this->formatPeriodText($startDate, $endDate);
        $auditorId = (int) $request->get('auditor_id');

        $auditor = Auditor::find($auditorId);

        if (!$auditor) {
            return redirect()->route('laporan-konsolidasi.index', [
                'start_date' => $startDateValue,
                'end_date' => $endDateValue,
            ])->with('error', 'Auditor tidak ditemukan');
        }

        $detailAuditor = RekapitulasiAuditor::query()
            ->where('auditor_id', $auditorId)
            ->whereHas('rekapitulasiBiaya', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'Final')
                    ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with(['rekapitulasiBiaya.pelakuUsaha.city.province'])
            ->orderByDesc('id')
            ->get();

        $rekapIds = $detailAuditor->pluck('rekapitulasi_biaya_id')->unique()->values();

        $jumlahAuditorPerRekap = RekapitulasiAuditor::query()
            ->whereIn('rekapitulasi_biaya_id', $rekapIds)
            ->select('rekapitulasi_biaya_id', DB::raw('COUNT(*) as auditor_count'))
            ->groupBy('rekapitulasi_biaya_id')
            ->pluck('auditor_count', 'rekapitulasi_biaya_id');

        $detailAuditor = $detailAuditor->map(function ($item) use ($jumlahAuditorPerRekap) {
            $jumlahAuditor = max((int) ($jumlahAuditorPerRekap[$item->rekapitulasi_biaya_id] ?? 1), 1);
            
            // Ambil total UHPD dan Hotel dari semua auditor di rekapitulasi yang sama
            $allAuditorsInRekap = RekapitulasiAuditor::where('rekapitulasi_biaya_id', $item->rekapitulasi_biaya_id)->get();
            $totalUHPD = $allAuditorsInRekap->sum('total_uhpd');
            $totalHotel = $allAuditorsInRekap->sum('biaya_hotel');
            
            // UHPD dan Hotel dibagi rata untuk semua auditor
            $uhpdPerAuditor = $totalUHPD / $jumlahAuditor;
            $hotelPerAuditor = $totalHotel / $jumlahAuditor;
            
            // Honorarium dibagi rata (sudah dikurangi pajak jika ada)
            $unitCost = (float) ($item->rekapitulasiBiaya->unit_cost_auditor ?? 0);
            $pajak = (float) ($item->rekapitulasiBiaya->pajak ?? 0);
            $honorNetTotal = $unitCost - ($unitCost * $pajak / 100);
            $honorarium = $honorNetTotal / $jumlahAuditor;
            
            // Simpan nilai yang sudah dihitung
            $item->honorarium = $honorarium;
            $item->uhpd_dibagi = $uhpdPerAuditor;
            $item->hotel_dibagi = $hotelPerAuditor;
            
            // Total diterima = honorarium + (UHPD dibagi rata) + transport + (hotel dibagi rata) + pesawat
            $item->total_diterima =
                $honorarium +
                $uhpdPerAuditor +
                (float) $item->biaya_transport +
                $hotelPerAuditor +
                (float) $item->biaya_pesawat;

            return $item;
        });

        $summary = [
            'jumlah_audit' => $detailAuditor->count(),
            'total_honorarium' => $detailAuditor->sum('honorarium'),
            'total_uhpd' => $detailAuditor->sum('uhpd_dibagi'),
            'total_transport' => $detailAuditor->sum('biaya_transport'),
            'total_hotel' => $detailAuditor->sum('hotel_dibagi'),
            'total_pesawat' => $detailAuditor->sum('biaya_pesawat'),
            'total_diterima' => $detailAuditor->sum('total_diterima'),
        ];

        return view('laporan-konsolidasi.auditor-detail', compact(
            'auditor',
            'startDateValue',
            'endDateValue',
            'periodText',
            'detailAuditor',
            'summary'
        ));
    }

    /**
     * Tampilkan halaman laporan konsolidasi
     */
    public function index(Request $request)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $institusi = $request->get('institusi', 'all');
        $year = $endDate->year;
        $periodText = $this->formatPeriodText($startDate, $endDate);

        // Ambil semua PelakuUsaha yang masuk di periode
        $pelakuUsahaMasuk = PelakuUsaha::query()
            ->where(function ($query) use ($startDate, $endDate) {
                $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
            })
            ->get();

        // Ambil rekapitulasi Final terbaru per pelaku usaha dalam periode
        $rekapitulasiFinal = $this->latestFinalRekapitulasiQuery()
            ->whereHas('pelakuUsaha', function ($query) use ($startDate, $endDate) {
                $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
            })
            ->get();

        // Hitung total dari PelakuUsaha yang sudah di-rekap
        $totals = [
            'bpjph' => $rekapitulasiFinal->sum('potongan_bpjph'),
            'uin' => $rekapitulasiFinal->sum('potongan_uin'),
            'lph_admin' => $rekapitulasiFinal->sum('biaya_admin_lph'),
            'auditor' => $rekapitulasiFinal->sum('unit_cost_auditor'),
            'pajak' => $rekapitulasiFinal->sum('pajak'),
            'total_kontrak' => $pelakuUsahaMasuk->sum('biaya'),  // Dari semua PelakuUsaha
            'total_biaya_ops' => $rekapitulasiFinal->sum('total_biaya_ops'),
            'sisa_margin' => $rekapitulasiFinal->sum('sisa_margin'),
        ];

        // Hitung jumlah pelaku usaha yang masuk pada periode
        $jumlah_pelaku_usaha = $pelakuUsahaMasuk->count();

        // Get auditor data with cost breakdown
        $laporanAuditor = RekapitulasiAuditor::query()
            ->select([
                'auditor_id',
                DB::raw('COUNT(DISTINCT rekapitulasi_biaya_id) as jumlah_audit'),
                DB::raw('SUM(mandays) as total_mandays'),
                DB::raw('SUM(total_uhpd) as total_uhpd'),
                DB::raw('SUM(biaya_transport) as total_transport'),
                DB::raw('SUM(biaya_hotel) as total_hotel'),
                DB::raw('SUM(biaya_pesawat) as total_pesawat'),
            ])
            ->whereHas('rekapitulasiBiaya', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'Final')
                    ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with('auditor:id,nama')
            ->groupBy('auditor_id')
            ->orderByDesc('jumlah_audit')
            ->get()
            ->map(function ($item) use ($startDate, $endDate) {
                // Get all rekapitulasi IDs for this auditor
                $auditorRekapDetails = RekapitulasiAuditor::query()
                    ->where('auditor_id', $item->auditor_id)
                    ->whereHas('rekapitulasiBiaya', function ($query) use ($startDate, $endDate) {
                        $query->where('status', 'Final')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    })
                    ->with('rekapitulasiBiaya')
                    ->get();

                $totalHonorariumAuditor = 0;
                $totalBiayaOpsAuditor = 0;
                
                foreach ($auditorRekapDetails as $detail) {
                    $rekapId = $detail->rekapitulasi_biaya_id;
                    $rekap = $detail->rekapitulasiBiaya;
                    
                    if ($rekap) {
                        // Count auditors in this rekapitulasi
                        $jumlahAuditor = RekapitulasiAuditor::where('rekapitulasi_biaya_id', $rekapId)->count();
                        $jumlahAuditor = max($jumlahAuditor, 1);
                        
                        // Get all auditors' data in this rekapitulasi
                        $allAuditorsInRekap = RekapitulasiAuditor::where('rekapitulasi_biaya_id', $rekapId)->get();
                        $totalUHPD = $allAuditorsInRekap->sum('total_uhpd');
                        $totalHotel = $allAuditorsInRekap->sum('biaya_hotel');
                        
                        // UHPD and Hotel divided equally
                        $uhpdPerAuditor = $totalUHPD / $jumlahAuditor;
                        $hotelPerAuditor = $totalHotel / $jumlahAuditor;
                        
                        // Honorarium (after tax) divided equally
                        $unitCost = (float) $rekap->unit_cost_auditor;
                        $pajak = (float) $rekap->pajak;
                        $honorNetTotal = $unitCost - ($unitCost * $pajak / 100);
                        $honorariumPerAuditor = $honorNetTotal / $jumlahAuditor;
                        
                        $totalHonorariumAuditor += $honorariumPerAuditor;
                        
                        // Operational cost: UHPD (divided) + Transport (full) + Hotel (divided) + Pesawat (full)
                        $biayaOpsPerRekap = $uhpdPerAuditor + 
                                           (float) $detail->biaya_transport + 
                                           $hotelPerAuditor + 
                                           (float) $detail->biaya_pesawat;
                        
                        $totalBiayaOpsAuditor += $biayaOpsPerRekap;
                    }
                }

                $item->honorarium = $totalHonorariumAuditor;
                $item->biaya_ops = $totalBiayaOpsAuditor;
                
                // Total biaya = honorarium + biaya operasional
                $item->total_biaya = $totalHonorariumAuditor + $totalBiayaOpsAuditor;

                return $item;
            });

        $auditorSummary = [
            'jumlah_auditor' => $laporanAuditor->count(),
            'total_honorarium' => $laporanAuditor->sum('honorarium'),
            'total_biaya_ops' => $laporanAuditor->sum('biaya_ops'),
            'jumlah_audit' => $laporanAuditor->sum('jumlah_audit'),
            'total_mandays' => $laporanAuditor->sum('total_mandays'),
            'total_uhpd' => $laporanAuditor->sum('total_uhpd'),
            'total_transport' => $laporanAuditor->sum('total_transport'),
            'total_hotel' => $laporanAuditor->sum('total_hotel'),
            'total_pesawat' => $laporanAuditor->sum('total_pesawat'),
        ];

        // Extract rekapitulasi collection for view
        $rekapitulasi = $rekapitulasiFinal;

        return view('laporan-konsolidasi.index', compact(
            'startDateValue',
            'endDateValue',
            'periodText',
            'year',
            'institusi',
            'totals',
            'jumlah_pelaku_usaha',
            'rekapitulasi',
            'laporanAuditor',
            'auditorSummary'
        ));
    }

    /**
     * Detail laporan untuk institusi tertentu atau semua
     */
    public function detail(Request $request)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $institusi = $request->get('institusi');
        $periodText = $this->formatPeriodText($startDate, $endDate);

        if (!$institusi) {
            return redirect()->route('laporan-konsolidasi.index')
                ->with('error', 'Parameter institusi diperlukan');
        }

        // Mapping kolom database
        $kolomInstitusi = [
            'bpjph' => 'potongan_bpjph',
            'uin' => 'potongan_uin',
            'lph_admin' => 'biaya_admin_lph',
            'auditor' => 'unit_cost_auditor',
            'pajak' => 'pajak',
        ];

        // Nama institusi untuk display
        $namaInstitusi = [
            'all' => 'Total Kontrak',
            'bpjph' => 'BPJPH',
            'uin' => 'UIN',
            'lph_admin' => 'LPH Admin',
            'auditor' => 'Auditor',
            'pajak' => 'Pajak',
        ];

        $namaInstitusiLabel = $namaInstitusi[$institusi] ?? 'Institusi';

        $pelakuUsahaMasuk = PelakuUsaha::query()
            ->where(function ($query) use ($startDate, $endDate) {
                $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
            })
            ->get();

        $pelakuUsahaDetail = collect();

        // Handle "all" untuk menampilkan semua
        if ($institusi === 'all') {
            $pelakuUsahaDetail = PelakuUsaha::query()
                ->where(function ($query) use ($startDate, $endDate) {
                    $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
                })
                ->with(['city.province'])
                ->orderBy('biaya', 'desc')
                ->get();

            $rekapitulasi = collect();

            $total = $pelakuUsahaMasuk->sum('biaya');
            $jumlah = $pelakuUsahaMasuk->count();
            $kolom = 'total_kontrak';
        } else {
            // Handle institusi spesifik - ambil dari PelakuUsaha yang masuk di periode dan punya rekapitulasi
            $kolom = $kolomInstitusi[$institusi] ?? null;

            if (!$kolom) {
                return back()->with('error', 'Institusi tidak valid');
            }

            // Ambil rekapitulasi Final terbaru per pelaku usaha pada periode
            $rekapitulasi = $this->latestFinalRekapitulasiQuery()
                ->whereHas('pelakuUsaha', function ($query) use ($startDate, $endDate) {
                    $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
                })
                ->with(['pelakuUsaha.city.province'])
                ->get();

            // Filter koleksi untuk hanya yang ada nilai institusi > 0
            $rekapitulasi = $rekapitulasi->filter(function ($item) use ($kolom) {
                return (float) $item->{$kolom} > 0;
            });

            // Sort by institusi column descending
            $rekapitulasi = $rekapitulasi->sortByDesc($kolom)->values();

            $total = $rekapitulasi->sum($kolom);
            $jumlah = $rekapitulasi->count();
        }

        return view('laporan-konsolidasi.detail', compact(
            'startDateValue',
            'endDateValue',
            'periodText',
            'institusi',
            'kolom',
            'rekapitulasi',
            'pelakuUsahaDetail',
            'total',
            'jumlah',
            'namaInstitusi',
            'namaInstitusiLabel'
        ));
    }

    /**
     * Download PDF laporan institusi
     */
    public function downloadPdf(Request $request)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $institusi = $request->get('institusi');
        $periodText = $this->formatPeriodText($startDate, $endDate);

        if (!$institusi) {
            return back()->with('error', 'Pilih institusi terlebih dahulu');
        }

        // Mapping kolom database
        $kolomInstitusi = [
            'bpjph' => 'potongan_bpjph',
            'uin' => 'potongan_uin',
            'lph_admin' => 'biaya_admin_lph',
            'auditor' => 'unit_cost_auditor',
            'pajak' => 'pajak',
        ];

        // Nama institusi
        $namaInstitusi = [
            'all' => 'Total Kontrak',
            'bpjph' => 'BPJPH',
            'uin' => 'UIN',
            'lph_admin' => 'LPH Admin',
            'auditor' => 'Auditor',
            'pajak' => 'Pajak',
        ];

        if ($institusi === 'all') {
            // Untuk laporan Total Kontrak: tampilkan semua pelaku usaha yang masuk
            $pelakuUsahaMasuk = PelakuUsaha::query()
                ->where(function ($query) use ($startDate, $endDate) {
                    $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
                })
                ->with(['city.province', 'rekapitulasi'])
                ->orderBy('biaya', 'desc')
                ->get();
            
            $total = $pelakuUsahaMasuk->sum('biaya');
            $jumlah = $pelakuUsahaMasuk->count();
            $labelTotal = 'Total Kontrak';

            $data = [
                'start_date' => $startDateValue,
                'end_date' => $endDateValue,
                'period_text' => $periodText,
                'institusi' => $institusi,
                'nama_institusi' => $namaInstitusi[$institusi],
                'pelakuUsahaMasuk' => $pelakuUsahaMasuk,
                'total' => $total,
                'jumlah' => $jumlah,
                'labelTotal' => $labelTotal,
            ];
        } else {
            // Untuk institusi spesifik: ambil PelakuUsaha yang masuk di periode dan punya rekapitulasi
            $kolom = $kolomInstitusi[$institusi] ?? null;

            if (!$kolom) {
                return back()->with('error', 'Institusi tidak valid');
            }

            // Ambil rekapitulasi Final terbaru per pelaku usaha pada periode
            $rekapitulasi = $this->latestFinalRekapitulasiQuery()
                ->whereHas('pelakuUsaha', function ($query) use ($startDate, $endDate) {
                    $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
                })
                ->with(['pelakuUsaha.city.province'])
                ->get();

            // Filter koleksi untuk hanya yang ada nilai institusi > 0
            $rekapitulasi = $rekapitulasi->filter(function ($item) use ($kolom) {
                return (float) $item->{$kolom} > 0;
            });

            // Sort by institusi column descending
            $rekapitulasi = $rekapitulasi->sortByDesc($kolom)->values();

            $total = $rekapitulasi->sum($kolom);
            $jumlah = $rekapitulasi->count();
            $labelTotal = $namaInstitusi[$institusi];

            $data = [
                'start_date' => $startDateValue,
                'end_date' => $endDateValue,
                'period_text' => $periodText,
                'institusi' => $institusi,
                'nama_institusi' => $namaInstitusi[$institusi],
                'kolom' => $kolom,
                'rekapitulasi' => $rekapitulasi,
                'total' => $total,
                'jumlah' => $jumlah,
                'labelTotal' => $labelTotal,
            ];
        }

        $pdf = Pdf::loadView('laporan-konsolidasi.pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan-' . $namaInstitusi[$institusi] . '-' . $startDate->format('Y-m-d') . '-sampai-' . $endDate->format('Y-m-d') . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Download PDF laporan konsolidasi lengkap (semua institusi)
     */
    public function downloadPdfKonsolidasi(Request $request)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $periodText = $this->formatPeriodText($startDate, $endDate);

        // Ambil semua pelaku usaha yang masuk pada periode dengan relasinya
        $pelakuUsahaMasuk = PelakuUsaha::query()
            ->where(function ($query) use ($startDate, $endDate) {
                $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
            })
            ->with(['rekapitulasi', 'city.province'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil semua data rekapitulasi Final untuk periode (untuk hitung total)
        $rekapitulasi = $this->latestFinalRekapitulasiQuery()
            ->whereHas('pelakuUsaha', function ($query) use ($startDate, $endDate) {
                $this->applyPelakuUsahaDateRangeFilter($query, $startDate, $endDate);
            })
            ->get();

        // Hitung total per institusi (dari rekapitulasi Final saja)
        $totals = [
            'bpjph' => $rekapitulasi->sum('potongan_bpjph'),
            'uin' => $rekapitulasi->sum('potongan_uin'),
            'lph_admin' => $rekapitulasi->sum('biaya_admin_lph'),
            'auditor' => $rekapitulasi->sum('unit_cost_auditor'),
            'pajak' => $rekapitulasi->sum('pajak'),
            'total_kontrak' => $pelakuUsahaMasuk->sum('biaya'),
            'total_biaya_ops' => $rekapitulasi->sum('total_biaya_ops'),
            'sisa_margin' => $rekapitulasi->sum('sisa_margin'),
        ];

        $jumlah_pelaku_usaha = $pelakuUsahaMasuk->count();

        $data = [
            'start_date' => $startDateValue,
            'end_date' => $endDateValue,
            'period_text' => $periodText,
            'totals' => $totals,
            'jumlah_pelaku_usaha' => $jumlah_pelaku_usaha,
            'pelakuUsahaMasuk' => $pelakuUsahaMasuk,
        ];

        $pdf = Pdf::loadView('laporan-konsolidasi.pdf-lengkap', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan-Konsolidasi-' . $startDate->format('Y-m-d') . '-sampai-' . $endDate->format('Y-m-d') . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Download PDF laporan tahunan
     */
    public function downloadPdfTahunan(Request $request)
    {
        $year = $request->get('year', now()->year);
        $institusi = $request->get('institusi');

        // Jika tidak ada institusi spesifik, buat laporan lengkap
        if (!$institusi || $institusi == 'all') {
            return $this->downloadPdfTahunanLengkap($year);
        }

        // Mapping kolom database
        $kolomInstitusi = [
            'bpjph' => 'potongan_bpjph',
            'uin' => 'potongan_uin',
            'lph_admin' => 'biaya_admin_lph',
            'auditor' => 'unit_cost_auditor',
            'pajak' => 'pajak',
        ];

        $kolom = $kolomInstitusi[$institusi] ?? null;

        if (!$kolom) {
            return back()->with('error', 'Institusi tidak valid');
        }

        // Ambil data per bulan
        $dataPerBulan = [];
        $grandTotal = 0;

        for ($m = 1; $m <= 12; $m++) {
            $rekap = $this->latestFinalRekapitulasiQuery()
                ->whereHas('pelakuUsaha', function ($query) use ($year, $m) {
                    $this->applyPelakuUsahaYearMonthFilter($query, (int) $year, $m);
                })
                ->get();
            $pelakuUsaha = PelakuUsaha::query()
                ->where(function ($query) use ($year, $m) {
                    $this->applyPelakuUsahaYearMonthFilter($query, (int) $year, $m);
                })
                ->get();

            $total = $rekap->sum($kolom);
            $jumlah = $rekap->where($kolom, '>', 0)->count();

            $dataPerBulan[] = [
                'bulan' => $m,
                'total' => $total,
                'jumlah' => $jumlah,
            ];

            $grandTotal += $total;
        }

        // Nama institusi
        $namaInstitusi = [
            'bpjph' => 'BPJPH',
            'uin' => 'UIN',
            'lph_admin' => 'LPH Admin',
            'auditor' => 'Auditor',
            'pajak' => 'Pajak',
        ];

        $data = [
            'year' => $year,
            'institusi' => $institusi,
            'nama_institusi' => $namaInstitusi[$institusi],
            'dataPerBulan' => $dataPerBulan,
            'grandTotal' => $grandTotal,
        ];

        $pdf = Pdf::loadView('laporan-konsolidasi.pdf-tahunan', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan-Tahunan-' . $namaInstitusi[$institusi] . '-' . $year . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Download PDF laporan tahunan lengkap (semua institusi)
     */
    private function downloadPdfTahunanLengkap($year)
    {
        // Ambil data per bulan untuk semua institusi
        $dataPerBulan = [];

        for ($m = 1; $m <= 12; $m++) {
            $rekap = $this->latestFinalRekapitulasiQuery()
                ->whereHas('pelakuUsaha', function ($query) use ($year, $m) {
                    $this->applyPelakuUsahaYearMonthFilter($query, (int) $year, $m);
                })
                ->get();
            $pelakuUsaha = PelakuUsaha::query()
                ->where(function ($query) use ($year, $m) {
                    $this->applyPelakuUsahaYearMonthFilter($query, (int) $year, $m);
                })
                ->get();

            $dataPerBulan[] = [
                'bulan' => $m,
                'bpjph' => $rekap->sum('potongan_bpjph'),
                'uin' => $rekap->sum('potongan_uin'),
                'lph_admin' => $rekap->sum('biaya_admin_lph'),
                'auditor' => $rekap->sum('unit_cost_auditor'),
                'total_biaya_ops' => $rekap->sum('total_biaya_ops'),
                'total_kontrak' => $pelakuUsaha->sum('biaya'),
                'jumlah' => $pelakuUsaha->count(),
            ];
        }

        // Hitung grand total
        $grandTotals = [
            'bpjph' => collect($dataPerBulan)->sum('bpjph'),
            'uin' => collect($dataPerBulan)->sum('uin'),
            'lph_admin' => collect($dataPerBulan)->sum('lph_admin'),
            'auditor' => collect($dataPerBulan)->sum('auditor'),
            'total_biaya_ops' => collect($dataPerBulan)->sum('total_biaya_ops'),
            'total_kontrak' => collect($dataPerBulan)->sum('total_kontrak'),
        ];

        $totalPelakuUsaha = PelakuUsaha::query()
            ->where(function ($query) use ($year) {
                $this->applyPelakuUsahaYearFilter($query, (int) $year);
            })
            ->count();
        $pelakuUsahaBelumRekap = PelakuUsaha::query()
            ->where(function ($query) use ($year) {
                $this->applyPelakuUsahaYearFilter($query, (int) $year);
            })
            ->whereDoesntHave('rekapitulasi', function ($query) use ($year) {
                $query->where('status', 'Final')
                    ->whereYear('created_at', $year);
            })
            ->count();

        $data = [
            'year' => $year,
            'dataPerBulan' => $dataPerBulan,
            'grandTotals' => $grandTotals,
            'total_pelaku_usaha' => $totalPelakuUsaha,
            'pelaku_usaha_belum_rekap' => $pelakuUsahaBelumRekap,
        ];

        $pdf = Pdf::loadView('laporan-konsolidasi.pdf-tahunan-lengkap', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan-Tahunan-Konsolidasi-' . $year . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    private function resolveDateRange(Request $request): array
    {
        $defaultStart = now()->startOfMonth()->toDateString();
        $defaultEnd = now()->toDateString();

        try {
            $startDate = Carbon::parse($request->get('start_date', $defaultStart))->startOfDay();
        } catch (\Throwable $th) {
            $startDate = Carbon::parse($defaultStart)->startOfDay();
        }

        try {
            $endDate = Carbon::parse($request->get('end_date', $defaultEnd))->endOfDay();
        } catch (\Throwable $th) {
            $endDate = Carbon::parse($defaultEnd)->endOfDay();
        }

        if ($startDate->gt($endDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
        }

        return [
            $startDate,
            $endDate,
            $startDate->toDateString(),
            $endDate->toDateString(),
        ];
    }

    private function latestFinalRekapitulasiQuery()
    {
        $table = (new RekapitulasiBiaya())->getTable();

        return RekapitulasiBiaya::query()
            ->where('status', 'Final')
            ->whereIn('id', function ($query) use ($table) {
                $query->from($table)
                    ->selectRaw('MAX(id)')
                    ->where('status', 'Final')
                    ->groupBy('pelaku_usaha_id');
            });
    }

    private function applyPelakuUsahaDateRangeFilter(Builder $query, Carbon $startDate, Carbon $endDate): void
    {
        $query->whereBetween('tanggal_masuk', [$startDate->toDateString(), $endDate->toDateString()])
            ->orWhere(function ($subQuery) use ($startDate, $endDate) {
                $subQuery->whereNull('tanggal_masuk')
                    ->whereBetween('created_at', [$startDate, $endDate]);
            });
    }

    private function applyPelakuUsahaYearMonthFilter(Builder $query, int $year, int $month): void
    {
        $query->whereYear('tanggal_masuk', $year)
            ->whereMonth('tanggal_masuk', $month)
            ->orWhere(function ($subQuery) use ($year, $month) {
                $subQuery->whereNull('tanggal_masuk')
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month);
            });
    }

    private function applyPelakuUsahaYearFilter(Builder $query, int $year): void
    {
        $query->whereYear('tanggal_masuk', $year)
            ->orWhere(function ($subQuery) use ($year) {
                $subQuery->whereNull('tanggal_masuk')
                    ->whereYear('created_at', $year);
            });
    }

    private function formatPeriodText(Carbon $startDate, Carbon $endDate): string
    {
        return $this->formatTanggalIndonesia($startDate) . ' s/d ' . $this->formatTanggalIndonesia($endDate);
    }

    private function formatTanggalIndonesia(Carbon $date): string
    {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $date->format('d') . ' ' . $namaBulan[$date->month] . ' ' . $date->year;
    }

    /**
     * Download PDF laporan per auditor
     */
    public function downloadPdfAuditor(Request $request, Auditor $auditor)
    {
        [$startDate, $endDate, $startDateValue, $endDateValue] = $this->resolveDateRange($request);
        $periodText = $this->formatPeriodText($startDate, $endDate);

        // Ambil detail auditor dengan rekapitulasi yang sudah Final
        $detailAuditor = RekapitulasiAuditor::query()
            ->where('auditor_id', $auditor->id)
            ->whereHas('rekapitulasiBiaya', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'Final')
                    ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with(['rekapitulasiBiaya.pelakuUsaha.city.province'])
            ->orderByDesc('id')
            ->get();

        $rekapIds = $detailAuditor->pluck('rekapitulasi_biaya_id')->unique()->values();

        $jumlahAuditorPerRekap = RekapitulasiAuditor::query()
            ->whereIn('rekapitulasi_biaya_id', $rekapIds)
            ->select('rekapitulasi_biaya_id', DB::raw('COUNT(*) as auditor_count'))
            ->groupBy('rekapitulasi_biaya_id')
            ->pluck('auditor_count', 'rekapitulasi_biaya_id');

        // Hitung detail dengan pembagian biaya yang sama seperti di halaman detail
        $detailAuditor = $detailAuditor->map(function ($item) use ($jumlahAuditorPerRekap) {
            $jumlahAuditor = max((int) ($jumlahAuditorPerRekap[$item->rekapitulasi_biaya_id] ?? 1), 1);
            
            // Ambil total UHPD dan Hotel dari semua auditor di rekapitulasi yang sama
            $allAuditorsInRekap = RekapitulasiAuditor::where('rekapitulasi_biaya_id', $item->rekapitulasi_biaya_id)->get();
            $totalUHPD = $allAuditorsInRekap->sum('total_uhpd');
            $totalHotel = $allAuditorsInRekap->sum('biaya_hotel');
            
            // UHPD dan Hotel dibagi rata untuk semua auditor
            $uhpdPerAuditor = $totalUHPD / $jumlahAuditor;
            $hotelPerAuditor = $totalHotel / $jumlahAuditor;
            
            // Honorarium dibagi rata (sudah dikurangi pajak jika ada)
            $unitCost = (float) ($item->rekapitulasiBiaya->unit_cost_auditor ?? 0);
            $pajak = (float) ($item->rekapitulasiBiaya->pajak ?? 0);
            $honorNetTotal = $unitCost - ($unitCost * $pajak / 100);
            $honorarium = $honorNetTotal / $jumlahAuditor;
            
            // Simpan nilai yang sudah dihitung
            $item->honorarium = $honorarium;
            $item->uhpd_dibagi = $uhpdPerAuditor;
            $item->hotel_dibagi = $hotelPerAuditor;
            
            // Total diterima = honorarium + (UHPD dibagi rata) + transport + (hotel dibagi rata) + pesawat
            $item->total_diterima =
                $honorarium +
                $uhpdPerAuditor +
                (float) $item->biaya_transport +
                $hotelPerAuditor +
                (float) $item->biaya_pesawat;

            return $item;
        });

        // Hitung total keseluruhan
        $totalHonorarium = $detailAuditor->sum('honorarium');
        $totalUHPD = $detailAuditor->sum('uhpd_dibagi');
        $totalTransport = $detailAuditor->sum('biaya_transport');
        $totalHotel = $detailAuditor->sum('hotel_dibagi');
        $totalPesawat = $detailAuditor->sum('biaya_pesawat');
        $totalBiaya = $detailAuditor->sum('total_diterima');

        $data = [
            'start_date' => $startDateValue,
            'end_date' => $endDateValue,
            'period_text' => $periodText,
            'auditor' => $auditor,
            'detailAuditor' => $detailAuditor,
            'totalHonorarium' => $totalHonorarium,
            'totalUHPD' => $totalUHPD,
            'totalTransport' => $totalTransport,
            'totalHotel' => $totalHotel,
            'totalPesawat' => $totalPesawat,
            'totalBiaya' => $totalBiaya,
        ];

        $pdf = Pdf::loadView('laporan-konsolidasi.pdf-auditor', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Laporan-Auditor-' . str_replace(' ', '-', $auditor->nama) . '-' . $startDate->format('Y-m-d') . '-sampai-' . $endDate->format('Y-m-d') . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
