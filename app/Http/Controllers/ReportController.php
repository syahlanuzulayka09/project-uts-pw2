<?php

namespace App\Http\Controllers;

use App\Models\CovidPatient;
use App\Models\Hospital;
use App\Models\TestResult;
use Illuminate\Http\Request;

// Export
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal
        $start = $request->start_date;
        $end   = $request->end_date;

        $query = TestResult::query();

        if ($start && $end) {
            $query->whereBetween('tanggal_tes', [$start, $end]);
        }

        $filteredResults = $query->get();

        return view('report.index', [
            'totalPasien' => CovidPatient::count(),
            'totalRS'     => Hospital::count(),
            'totalTes'    => TestResult::count(),
            'positif'     => $filteredResults->where('hasil_tes', 'Positif')->count(),
            'negatif'     => $filteredResults->where('hasil_tes', 'Negatif')->count(),
            'inkonklusif' => $filteredResults->where('hasil_tes', 'Inkonklusif')->count(),

            'filteredResults' => $filteredResults,
            'start' => $start,
            'end' => $end,
        ]);
    }

    // EXPORT PDF
    public function exportPDF(Request $request)
    {
        $results = TestResult::all();
        $pdf = Pdf::loadView('report.pdf', compact('results'));
        return $pdf->download('laporan-covid.pdf');
    }

    // EXPORT EXCEL
    public function exportExcel()
    {
        return Excel::download(new ReportExport, 'laporan-covid.xlsx');
    }
}
