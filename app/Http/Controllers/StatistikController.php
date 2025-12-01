<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CovidPatient;
use App\Models\Hospital;
use App\Models\TestResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        // periode tren (default 14 hari terakhir)
        $days = 14;
        $end = Carbon::today();
        $start = (clone $end)->subDays($days - 1);

        // summary utama
        $totalPasien = CovidPatient::count();
        $positif     = CovidPatient::where('status_covid', 'Positif')->count();
        $negatif     = CovidPatient::where('status_covid', 'Negatif')->count();
        $sembuh      = CovidPatient::where('status_covid', 'Sembuh')->count();
        $dirawat     = CovidPatient::where('status_covid', 'Dirawat')->count(); // jika ada

        $totalRumahSakit = Hospital::count();
        $totalTes        = TestResult::count();

        // tren harian berdasarkan tanggal_periksa (last $days)
        $raw = CovidPatient::select(
                DB::raw("DATE(tanggal_periksa) as date"),
                DB::raw("COUNT(*) as total"),
                DB::raw("SUM(case when status_covid = 'Positif' then 1 else 0 end) as positif"),
                DB::raw("SUM(case when status_covid = 'Negatif' then 1 else 0 end) as negatif"),
                DB::raw("SUM(case when status_covid = 'Sembuh' then 1 else 0 end) as sembuh")
            )
            ->whereBetween('tanggal_periksa', [$start->toDateString(), $end->toDateString()])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->keyBy('date');

        // siapkan labels dan arrays dengan mengisi 0 jika tidak ada data
        $labels = [];
        $totals = [];
        $positives = [];
        $negatives = [];
        $sembuhs = [];

        for ($d = clone $start; $d->lte($end); $d->addDay()) {
            $date = $d->toDateString();
            $labels[] = $d->format('d M'); // contoh: 01 Jan
            if (isset($raw[$date])) {
                $totals[]    = (int) $raw[$date]->total;
                $positives[] = (int) $raw[$date]->positif;
                $negatives[] = (int) $raw[$date]->negatif;
                $sembuhs[]   = (int) $raw[$date]->sembuh;
            } else {
                $totals[] = 0;
                $positives[] = 0;
                $negatives[] = 0;
                $sembuhs[] = 0;
            }
        }

        // grafik test results per hari (opsional) — menggunakan TestResult tanggal_tes
        $rawTes = TestResult::select(
                DB::raw("DATE(tanggal_tes) as date"),
                DB::raw("COUNT(*) as total"),
                DB::raw("SUM(case when hasil_tes = 'Positif' then 1 else 0 end) as positif")
            )
            ->whereBetween('tanggal_tes', [$start->toDateString(), $end->toDateString()])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->keyBy('date');

        $tesTotals = [];
        $tesPositives = [];
        for ($d = clone $start; $d->lte($end); $d->addDay()) {
            $date = $d->toDateString();
            if (isset($rawTes[$date])) {
                $tesTotals[] = (int) $rawTes[$date]->total;
                $tesPositives[] = (int) $rawTes[$date]->positif;
            } else {
                $tesTotals[] = 0;
                $tesPositives[] = 0;
            }
        }

        // hospital overview
        $hospitals = Hospital::orderByDesc('pasien_dirawat')->get();

        // insight/perubahan: bandingkan 7 hari terakhir vs 7 hari sebelumnya
        $mid = (clone $end)->subDays(7);
        $last7 = CovidPatient::whereBetween('tanggal_periksa', [$mid->addDay()->toDateString(), $end->toDateString()])->count();
        $prev7Start = (clone $mid)->subDays(6);
        $prev7 = CovidPatient::whereBetween('tanggal_periksa', [$prev7Start->toDateString(), $mid->toDateString()])->count();

        $percentChange = null;
        if ($prev7 > 0) {
            $percentChange = round((($last7 - $prev7) / $prev7) * 100, 1); // persentase perubahan
        } elseif ($last7 > 0) {
            $percentChange = 100.0; // dari 0 ke >0
        } else {
            $percentChange = 0.0;
        }

        // positivity rate (tes positif / total tes) — guard divide by zero
        $positivityRate = 0;
        if ($totalTes > 0) {
            $positivityRate = round((TestResult::where('hasil_tes', 'Positif')->count() / $totalTes) * 100, 2);
        }

        return view('statistik.index', compact(
            'totalPasien','positif','negatif','sembuh','dirawat','totalRumahSakit','totalTes',
            'labels','totals','positives','negatives','sembuhs',
            'tesTotals','tesPositives','hospitals','percentChange','positivityRate','start','end'
        ));
    }
}
