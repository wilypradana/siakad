<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapPerKelasSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize
{
    protected Collection $rekapKelas;
    protected int $lastRow = 4;

    public function __construct(Collection $rekapKelas)
    {
        $this->rekapKelas = $rekapKelas;
    }

    public function title(): string
    {
        return 'Rekap Per Kelas';
    }

    public function array(): array
    {
        $totalSiswa = $this->rekapKelas->sum('jumlah_siswa');

        $rows = [
            ['REKAPITULASI JUMLAH SISWA PER KELAS — SMA-SMK MULIA BUANA'],
            ['Total: ' . $this->rekapKelas->count() . ' Kelas | ' . $totalSiswa . ' Siswa'],
            [''],
            ['No', 'Tingkat', 'Jurusan / Program', 'Nama Kelas', 'Jumlah Siswa', 'Persentase (%)'],
        ];

        $no = 1;
        foreach ($this->rekapKelas as $kls) {
            $jml    = $kls['jumlah_siswa'];
            $persen = $totalSiswa > 0 ? round(($jml / $totalSiswa) * 100, 2) : 0;

            $rows[] = [
                $no++,
                $kls['tingkat'],
                $kls['jurusan'],
                $kls['nama_kelas'],
                $jml,
                $persen,
            ];
        }

        $rows[] = ['', '', '', 'TOTAL KESELURUHAN', $totalSiswa, 100.0];
        $this->lastRow = count($rows);

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('1E3A8A');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('64748B');

        $sheet->getStyle('A4:F4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle("A4:F{$this->lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        $sheet->getStyle("A5:A{$this->lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E5:F{$this->lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $sheet->getStyle("A{$this->lastRow}:F{$this->lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
        ]);

        return [];
    }
}
