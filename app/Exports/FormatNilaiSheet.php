<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FormatNilaiSheet implements FromArray, WithTitle, WithStyles, WithColumnWidths, WithColumnFormatting, WithEvents
{
    protected $jenisUjian;
    protected $kelas;
    protected $mapel;
    protected $guru;
    protected ?string $overrideSts;
    protected $siswas;
    protected int $jumlahSiswa = 0;

    public function __construct($jenisUjian, $kelas, $mapel, $guru = null, ?string $overrideSts = null, $siswas = null)
    {
        $this->jenisUjian  = $jenisUjian;
        $this->kelas       = $kelas;
        $this->mapel       = $mapel;
        $this->guru        = $guru;
        $this->overrideSts = $overrideSts;
        $this->siswas      = $siswas;
    }

    public function title(): string
    {
        $rawTitle = ($this->kelas->nama_kelas ?? 'Kelas') . ' - ' . ($this->mapel->nama_mapel ?? 'Mapel');
        $clean    = preg_replace('/[\\\\\/\?\*\[\]\:]/', '', $rawTitle);

        return mb_substr($clean, 0, 31);
    }

    protected function resolveHeaderSts(): array
    {
        $namaJenis = strtolower(trim((string) ($this->jenisUjian->nama_jenis ?? '')));
        $mode      = strtolower(trim((string) ($this->overrideSts ?? '')));

        if ($mode === 'genap' || preg_match('/(akhir tahun|\bsat\b|genap)/i', $namaJenis)) {
            $labelSts   = 'NILAI STS GENAP';
            $labelUjian = preg_match('/(akhir tahun|\bsat\b)/i', $namaJenis) ? 'NILAI UJIAN (SAT)' : 'NILAI UJIAN';
        } elseif ($mode === 'ganjil' || preg_match('/(akhir semester|\bsas\b|ganjil)/i', $namaJenis)) {
            $labelSts   = 'NILAI STS GANJIL';
            $labelUjian = preg_match('/(akhir semester|\bsas\b)/i', $namaJenis) ? 'NILAI UJIAN (SAS)' : 'NILAI UJIAN';
        } else {
            $labelSts   = 'NILAI STS GANJIL / GENAP';
            $labelUjian = 'NILAI UJIAN';
        }

        return [$labelSts, $labelUjian];
    }

    public function array(): array
    {
        $listSiswa = $this->siswas ?? Siswa::where('kelas_id', $this->kelas->id)
            ->select('id', 'kelas_id', 'nis', 'nama')
            ->orderBy('nama', 'asc')
            ->get();

        $this->jumlahSiswa = $listSiswa->count();
        [$labelSts, $labelUjian] = $this->resolveHeaderSts();

        $namaUjian = $this->jenisUjian->nama_jenis ?? '-';
        $namaMapel = $this->mapel->nama_mapel ?? '-';
        $namaKelas = $this->kelas->nama_kelas ?? '-';
        $namaGuru  = $this->guru->nama ?? '-';

        $rows = [
            ['FORMAT INPUT NILAI & CAPAIAN TP (KURIKULUM MERDEKA)', '', '', '', '', '', '', '', ''],
            ['Jenis Ujian', '', ': ' . $namaUjian, '', '', '', '', '', ''],
            ['Mata Pelajaran', '', ': ' . $namaMapel, '', '', '', '', '', ''],
            ['Kelas', '', ': ' . $namaKelas, '', '', '', '', '', ''],
            ['Guru Pengampu', '', ': ' . $namaGuru, '', '', '', '', '', ''],
            ['*Catatan: Isikan nilai STS Ganjil untuk Sumatif Akhir Semester (SAS), atau nilai STS Genap untuk Sumatif Akhir Tahun (SAT).', '', '', '', '', '', '', '', ''],
            ['Materi TP 1', '', '', '', '', '', '', '', ''],
            ['Materi TP 2', '', '', '', '', '', '', '', ''],
            ['Materi TP 3', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
            ['NO', 'NIS', 'NAMA LENGKAP SISWA', 'TP 1', 'TP 2', 'TP 3', $labelSts, $labelUjian, 'NILAI AKHIR'],
        ];

        $no = 1;
        foreach ($listSiswa as $siswa) {
            $rowNum = 11 + $no;
            $rows[] = [
                $no,
                (string) $siswa->nis,
                strtoupper((string) $siswa->nama),
                null,
                null,
                null,
                null,
                null,
                "=IF(COUNT(D{$rowNum}:H{$rowNum})=0,\"\",ROUND(AVERAGE(D{$rowNum}:H{$rowNum}),0))",
            ];
            $no++;
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 16,
            'C' => 34,
            'D' => 11,
            'E' => 11,
            'F' => 11,
            'G' => 22,
            'H' => 18,
            'I' => 15,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = 11 + max($this->jumlahSiswa, 1);

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('0F172A');
        $sheet->getStyle('A2:C5')->getFont()->setBold(true)->setSize(10);
        $sheet->getStyle('A6')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('475569');

        $sheet->getStyle('A7:B9')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A7:I9')->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '93C5FD']],
            ],
        ]);

        $sheet->getStyle('A11:F11')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $sheet->getStyle('G11')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FACC15']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $sheet->getStyle('H11')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'B45309']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $sheet->getStyle('I11')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '15803D']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        if ($this->jumlahSiswa > 0) {
            $sheet->getStyle("A11:I{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                ],
            ]);
            $sheet->getStyle("A12:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D12:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("I12:I{$lastRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '166534']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
            ]);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:I1');
                foreach ([2, 3, 4, 5] as $r) {
                    $sheet->mergeCells("A{$r}:B{$r}");
                    $sheet->mergeCells("C{$r}:I{$r}");
                }
                $sheet->mergeCells('A6:I6');

                foreach ([7, 8, 9] as $r) {
                    $sheet->mergeCells("A{$r}:B{$r}");
                    $sheet->mergeCells("C{$r}:I{$r}");
                    $sheet->getRowDimension($r)->setRowHeight(20);
                }

                $sheet->getRowDimension(1)->setRowHeight(24);
                $sheet->getRowDimension(11)->setRowHeight(30);
            },
        ];
    }
}