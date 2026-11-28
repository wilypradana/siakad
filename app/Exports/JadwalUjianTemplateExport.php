<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JadwalUjianTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'nama_kelas',
            'tanggal_ujian',
            'jam_mulai',
            'jam_selesai',
            'nama_mapel',
            'ruang_ujian'
        ];
    }

    public function array(): array
    {
        return [
            ['10 TKJ-1', '2026-12-01', '07:30', '09:00', 'B. INDONESIA', 'Ruang 01'],
            ['10 TKJ-1', '2026-12-01', '09:30', '11:00', 'PBTJKT & JF/T', 'Ruang 01'],
            ['10 MPLB-1', '2026-12-01', '07:30', '09:00', 'B. INDONESIA', 'Ruang 02'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E293B']]
            ],
        ];
    }
}