<?php

namespace App\Exports;

use App\Models\TestResult;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings
{
    protected $start;
    protected $end;

    public function __construct($start, $end)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function collection()
    {
        return TestResult::whereBetween('created_at', [$this->start, $this->end])
            ->select('id', 'patient_name', 'result', 'created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pasien',
            'Hasil',
            'Tanggal Tes',
        ];
    }
}
