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

class RekapRingkasanSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize
{
    protected Collection $rekapKelas;
    protected int $rowHeaderTingkat = 0;
    protected int $rowTotalTingkat = 0;
    protected int $rowHeaderMatriks = 0;
    protected int $rowTotalMatriks = 0;

    public function __construct(Collection $rekapKelas)
    {
        $this->rekapKelas = $rekapKelas;
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function array(): array
    {
        $totalSiswa  = $this->rekapKelas->sum('jumlah_siswa');
        $totalRombel = $this->rekapKelas->count();
        $rataRata    = $totalRombel > 0 ? round($totalSiswa / $totalRombel, 1) : 0;
        $terbanyak   = $this->rekapKelas->sortByDesc('jumlah_siswa')->first();
        $tersedikit  = $this->rekapKelas->where('jumlah_siswa', '>', 0)->sortBy('jumlah_siswa')->first()
                       ?? $this->rekapKelas->sortBy('jumlah_siswa')->first();

        $rows = [
            ['REKAPITULASI DISTRIBUSI SISWA — SMA-SMK MULIA BUANA'],
            ['Tanggal Cetak: ' . now()->format('d/m/Y H:i')],
            [''],
            ['TOTAL SISWA', 'TOTAL ROMBEL / KELAS', 'RATA-RATA SISWA / KELAS', 'TERBANYAK / TERSEDIKIT'],
            [
                $totalSiswa,
                $totalRombel,
                $rataRata,
                ($terbanyak['jumlah_siswa'] ?? 0) . ' (' . ($terbanyak['nama_kelas'] ?? '-') . ') / ' .
                ($tersedikit['jumlah_siswa'] ?? 0) . ' (' . ($tersedikit['nama_kelas'] ?? '-') . ')',
            ],
            [''],
            ['1. REKAPITULASI PER TINGKAT KELAS'],
            ['Tingkat', 'Jumlah Kelas', 'Jumlah Siswa', 'Persentase (%)'],
        ];

        $this->rowHeaderTingkat = count($rows);

        $urutanTingkat = ['Kelas 10', 'Kelas 11', 'Kelas 12'];
        $tingkatEkstra = $this->rekapKelas->pluck('tingkat')->unique()->diff($urutanTingkat)->values()->all();
        $daftarTingkat = array_merge($urutanTingkat, $tingkatEkstra);

        foreach ($daftarTingkat as $t) {
            $items = $this->rekapKelas->where('tingkat', $t);
            if ($items->isEmpty() && !in_array($t, $urutanTingkat)) {
                continue;
            }
            $jmlSiswa = $items->sum('jumlah_siswa');
            $persen   = $totalSiswa > 0 ? round(($jmlSiswa / $totalSiswa) * 100, 1) : 0;

            $rows[] = [$t, $items->count(), $jmlSiswa, $persen];
        }

        $rows[] = ['TOTAL', $totalRombel, $totalSiswa, 100.0];
        $this->rowTotalTingkat = count($rows);

        $rows[] = [''];
        $rows[] = ['2. MATRIKS SISWA PER JURUSAN & TINGKAT'];
        $rows[] = ['Jurusan / Program', 'Jumlah Kelas', 'Kelas 10', 'Kelas 11', 'Kelas 12', 'Total Siswa'];
        $this->rowHeaderMatriks = count($rows);

        $matriks = $this->rekapKelas->groupBy('jurusan')->map(function ($items, $jur) {
            return [
                'jurusan'     => $jur,
                'jml_kelas'   => $items->count(),
                'kelas_10'    => $items->where('tingkat', 'Kelas 10')->sum('jumlah_siswa'),
                'kelas_11'    => $items->where('tingkat', 'Kelas 11')->sum('jumlah_siswa'),
                'kelas_12'    => $items->where('tingkat', 'Kelas 12')->sum('jumlah_siswa'),
                'total_siswa' => $items->sum('jumlah_siswa'),
            ];
        })->sortByDesc('total_siswa')->values();

        foreach ($matriks as $m) {
            $rows[] = [
                $m['jurusan'],
                $m['jml_kelas'],
                $m['kelas_10'],
                $m['kelas_11'],
                $m['kelas_12'],
                $m['total_siswa'],
            ];
        }

        $rows[] = [
            'TOTAL',
            $matriks->sum('jml_kelas'),
            $matriks->sum('kelas_10'),
            $matriks->sum('kelas_11'),
            $matriks->sum('kelas_12'),
            $matriks->sum('total_siswa'),
        ];
        $this->rowTotalMatriks = count($rows);

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $navyHeader = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];

        $totalRowStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
        ];

        $thinBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'CBD5E1'],
                ],
            ],
        ];

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('1E3A8A');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('64748B');

        // KPI Box
        $sheet->getStyle('A4:D4')->applyFromArray($navyHeader);
        $sheet->getStyle('A5:D5')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle('A4:D5')->applyFromArray($thinBorder);

        // Tabel 1: Tingkat
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle("A{$this->rowHeaderTingkat}:D{$this->rowHeaderTingkat}")->applyFromArray($navyHeader);
        $sheet->getStyle("A{$this->rowHeaderTingkat}:D{$this->rowTotalTingkat}")->applyFromArray($thinBorder);
        $sheet->getStyle("A{$this->rowTotalTingkat}:D{$this->rowTotalTingkat}")->applyFromArray($totalRowStyle);

        // Tabel 2: Matriks Jurusan
        $titleMatriksRow = $this->rowHeaderMatriks - 1;
        $sheet->getStyle("A{$titleMatriksRow}")->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle("A{$this->rowHeaderMatriks}:F{$this->rowHeaderMatriks}")->applyFromArray($navyHeader);
        $sheet->getStyle("A{$this->rowHeaderMatriks}:F{$this->rowTotalMatriks}")->applyFromArray($thinBorder);
        $sheet->getStyle("A{$this->rowTotalMatriks}:F{$this->rowTotalMatriks}")->applyFromArray($totalRowStyle);

        return [];
    }
}