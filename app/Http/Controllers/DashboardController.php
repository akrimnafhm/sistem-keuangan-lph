<?php

namespace App\Http\Controllers;

use App\Models\PelakuUsaha;
use App\Models\RekapitulasiBiaya;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil month & year dari request, default ke bulan sekarang
        $month = request()->input('month', now()->month);
        $year = request()->input('year', now()->year);
        
        // Convert ke integer untuk safety
        $month = (int) $month;
        $year = (int) $year;
        
        // Pastikan month valid (1-12)
        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        // Data untuk semua user: Pelaku Usaha per bulan
        $pelakuUsahaThisMonth = PelakuUsaha::query()
            ->where(function ($query) use ($year, $month) {
                $this->applyPelakuUsahaYearMonthFilter($query, $year, $month);
            })
            ->count();

        $pelakuUsahaBySkala = PelakuUsaha::query()
            ->where(function ($query) use ($year, $month) {
                $this->applyPelakuUsahaYearMonthFilter($query, $year, $month);
            })
            ->selectRaw('skala_usaha, COUNT(*) as total')
            ->groupBy('skala_usaha')
            ->get();

        // Data untuk 12 bulan terakhir (Pelaku Usaha) - dari periode yang dipilih
        $selectedDate = Carbon::create($year, $month, 1);
        $pelakuUsaha12Months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = $selectedDate->copy()->subMonths($i);
            $count = PelakuUsaha::query()
                ->where(function ($query) use ($date) {
                    $this->applyPelakuUsahaYearMonthFilter($query, (int) $date->year, (int) $date->month);
                })
                ->count();
            $pelakuUsaha12Months[
                $date->format('M')
            ] = $count;
        }

        // Pelaku usaha yang masuk bulan ini untuk menghitung total kontrak masuk
        $pelakuUsahaMasukThisMonth = PelakuUsaha::query()
            ->where(function ($query) use ($year, $month) {
                $this->applyPelakuUsahaYearMonthFilter($query, $year, $month);
            })
            ->with('rekapitulasi')
            ->get();

        // Rekapitulasi Final dari pelaku usaha yang masuk bulan ini
        $rekapFinalThisMonth = $pelakuUsahaMasukThisMonth
            ->filter(function ($pelaku) {
                return $pelaku->rekapitulasi && $pelaku->rekapitulasi->status === 'Final';
            });
        
        // Rekapitulasi Draft dari pelaku usaha yang masuk bulan ini
        $rekapDraftThisMonth = $pelakuUsahaMasukThisMonth
            ->filter(function ($pelaku) {
                return $pelaku->rekapitulasi && $pelaku->rekapitulasi->status === 'Draft';
            });
        
        // Pelaku Usaha terdaftar di bulan ini (untuk menghitung rekap yang belum selesai)
        $pelakuUsahaRegisteredThisMonth = $pelakuUsahaMasukThisMonth->count();
        
        // Pelaku usaha yang sudah punya rekapitulasi (baik draft maupun final)
        // Hitung dari pelaku usaha yang masuk bulan ini yang punya rekap
        $pelakuUsahaWithRekapThisMonth = $pelakuUsahaMasukThisMonth
            ->filter(function ($pelaku) {
                return $pelaku->rekapitulasi !== null;
            })
            ->count();
        
        // Rekap yang belum disentuh = pelaku usaha yang belum ada rekap sama sekali
        $rekapNotTouchedThisMonth = $pelakuUsahaRegisteredThisMonth - $pelakuUsahaWithRekapThisMonth;
        
        // Data default untuk semua user
        $totalBiaya = 0;
        $totalBpjph = 0;
        $totalLph = 0;
        $totalUin = 0;
        $totalOps = 0;
        $totalMargin = 0;
        $keuangan12Months = [];
        $isAdmin = false;

        // Jika admin: tambahkan data keuangan
        if (strtolower((string)$user->level) === 'admin' || (int)$user->level === 1) {
            $isAdmin = true;
            // Total Kontrak dari pelaku usaha yang masuk pada bulan terpilih
            $totalBiaya = $pelakuUsahaMasukThisMonth->sum('biaya');
            
            // Potongan & Biaya dari rekapitulasi yang sudah Final
            // Akses melalui relationship rekapitulasi pada pelaku usaha
            $totalBpjph = 0;
            $totalLph = 0;
            $totalUin = 0;
            $totalOps = 0;
            $totalMargin = 0;
            
            foreach ($rekapFinalThisMonth as $pelaku) {
                if ($pelaku->rekapitulasi) {
                    $totalBpjph += (float) $pelaku->rekapitulasi->potongan_bpjph;
                    $totalLph += (float) $pelaku->rekapitulasi->biaya_admin_lph;
                    $totalUin += (float) $pelaku->rekapitulasi->potongan_uin;
                    $totalOps += (float) $pelaku->rekapitulasi->total_biaya_ops;
                    $totalMargin += (float) $pelaku->rekapitulasi->sisa_margin;
                }
            }

            // Data keuangan 12 bulan terakhir (dari periode yang dipilih)
            $selectedDateKeuangan = Carbon::create($year, $month, 1);
            
            for ($i = 11; $i >= 0; $i--) {
                $date = $selectedDateKeuangan->copy()->subMonths($i);
                $total = PelakuUsaha::query()
                    ->where(function ($query) use ($date) {
                        $this->applyPelakuUsahaYearMonthFilter($query, (int) $date->year, (int) $date->month);
                    })
                    ->sum('biaya');
                $keuangan12Months[$date->format('M')] = (int) $total;
            }
        }

        return view('dashboard', compact(
            'user',
            'isAdmin',
            'month',
            'year',
            'rekapFinalThisMonth',
            'rekapDraftThisMonth',
            'rekapNotTouchedThisMonth',
            'pelakuUsahaThisMonth',
            'pelakuUsahaBySkala',
            'pelakuUsaha12Months',
            'totalBiaya',
            'totalBpjph',
            'totalLph',
            'totalUin',
            'totalOps',
            'totalMargin',
            'keuangan12Months'
        ));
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
}
