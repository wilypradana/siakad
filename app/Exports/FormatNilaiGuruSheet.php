<?php

namespace App\Exports;

use App\Models\Guru;
use App\Models\JenisUjian;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FormatNilaiGuruSheet implements FromArray, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected JenisUjian $jenisUjian;
    protected Guru $guru;
    protected Kelas $kelas;
    protected Mapel $mapel;
    protected string $sheetTitle;
    protected int $jumlahSiswa = 0;

    public function __construct(JenisUjian $jenisUjian, Guru $guru, Kelas $kelas, Mapel $mapel, string $sheetTitle)
    {
        $this->jenisUjian = $jenisUjian;
        $this->guru       = $guru;
        $this->kelas      = $kelas;
        $this->mapel      = $mapel;
        $this->sheetTitle = $sheetTitle;
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function array(): array
    {
        $siswas = Siswa::where('kelas_id', $this->kelas->id)
            ->orderBy('nama', 'asc')
            ->get(['id', 'nis', 'nama']);

        $this->jumlahSiswa = $siswas->count();

        // Ambil nilai yang sudah ada (misal dari hasil ujian CBT)
        $nilaiExisting = Nilai::where('jenis_ujian_id', $this->jenisUjian->id)
            ->where('mapel_id', $this->mapel->id)
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        $rows = [
            // Baris 1 - 5: Header Identitas & Metadata ID untuk kebutuhan Import kembali
            ['FORMAT INPUT NILAI & CAPAIAN TP (KURIKULUM MERDEKA)', '', '', '', '', '', '', ''],
            ['Jenis Ujian', ': ' . $this->jenisUjian->nama_jenis, '', '', '', 'ID_JENIS', $this->jenisUjian->id, ''],
            ['Mata Pelajaran', ': ' . $this->mapel->nama_mapel, '', '', '', 'ID_MAPEL', $this->mapel->id, ''],
            ['Kelas', ': ' . $this->kelas->nama_kelas, '', '', '', 'ID_KELAS', $this->kelas->id, ''],
            ['Guru Pengampu', ': ' . $this->guru->nama, '', '', '', 'ID_GURU', $this->guru->id, ''],
            ['', '', '', '', '', '', '', ''],

            // Baris 7 - 9: Ringkasan Materi TP 1 - 3 (disamakan dengan form web guru)
            ['Materi TP 1', '', '', '', '', '', '', ''],
            ['Materi TP 2', '', '', '', '', '', '', ''],
            ['Materi TP 3', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', ''],

            // Baris 11: Header Tabel Siswa
            ['NO', 'NIS', 'NAMA LENGKAP SISWA', 'TP 1', 'TP 2', 'TP 3', 'NILAI UJIAN', 'NILAI AKHIR'],
        ];

        // Baris 12 dst: Daftar Siswa
        foreach ($siswas as $idx => $siswa) {
            $barisExcel = $idx + 12;
            $n = $nilaiExisting->get($siswa->id);

            $rumusNilaiAkhir = "=IF(COUNT(D{$barisExcel}:G{$barisExcel})=0,\"\",ROUND(((IF(COUNT(D{$barisExcel}:F{$barisExcel})>0,AVERAGE(D{$barisExcel}:F{$barisExcel}),0)+N(G{$barisExcel}))/2),0))";

            $rows[] = [
                $idx + 1,
                $siswa->nis,
                strtoupper($siswa->nama),
                ($n && $n->sumatif_1 > 0) ? $n->sumatif_1 : null,
                ($n && $n->sumatif_2 > 0) ? $n->sumatif_2 : null,
                ($n && $n->sumatif_3 > 0) ? $n->sumatif_3 : null,
                ($n && $n->nilai_ujian > 0) ? $n->nilai_ujian : null,
                $rumusNilaiAkhir,
            ];
        }

        // Baris Tanda Tangan di bawah tabel
        $rows[] = ['', '', '', '', '', '', '', ''];
        $rows[] = ['', '', '', '', '', 'Guru Mata Pelajaran,', '', ''];
        $rows[] = ['', '', '', '', '', '', '', ''];
        $rows[] = ['', '', '', '', '', '', '', ''];
        $rows[] = ['', '', '', '', '', $this->guru->nama, '', ''];

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 16,
            'C' => 36,
            'D' => 11,
            'E' => 11,
            'F' => 11,
            'G' => 14,
            'H' => 14,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $barisAkhir = max(12, 11 + $this->jumlahSiswa);

        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('B2:E2');
        $sheet->mergeCells('B3:E3');
        $sheet->mergeCells('B4:E4');
        $sheet->mergeCells('B5:E5');

        // Merge kotak input Materi TP 1 - 3 (Baris 7 - 9)
        foreach ([7, 8, 9] as $r) {
            $sheet->mergeCells("A{$r}:B{$r}");
            $sheet->mergeCells("C{$r}:H{$r}");
            $sheet->getRowDimension($r)->setRowHeight(21);
        }

        $sheet->getStyle('A7:B9')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '93C5FD']]],
        ]);
        $sheet->getStyle('C7:H9')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFFF']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '93C5FD']]],
        ]);

        // Header Tabel (Baris 11)
        $sheet->getStyle('A11:H11')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('G11')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CA8A04');
        $sheet->getStyle('H11')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('15803D');
        $sheet->getRowDimension(11)->setRowHeight(25);

        // Border seluruh tabel siswa
        $sheet->getStyle("A11:H{$barisAkhir}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ]);

        $sheet->getStyle("A12:B{$barisAkhir}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("D12:H{$barisAkhir}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Warna kolom Nilai Akhir (rumus otomatis)
        $sheet->getStyle("H12:H{$barisAkhir}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '166534']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDF4']],
        ]);

        // Metadata ID (F2:G5) dibuat samar agar tidak mengganggu guru
        $sheet->getStyle('F2:G5')->getFont()->getColor()->setRGB('94A3B8');
        $sheet->getStyle('F2:G5')->getFont()->setSize(9);

        // Styling tanda tangan
        $barisTtd = $barisAkhir + 2;
        $sheet->mergeCells("F{$barisTtd}:H{$barisTtd}");
        $sheet->mergeCells('F' . ($barisTtd + 3) . ':H' . ($barisTtd + 3));
        $sheet->getStyle("F{$barisTtd}:H" . ($barisTtd + 3))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . ($barisTtd + 3))->getFont()->setBold(true)->setUnderline(true);

        return [
            1 => ['font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '0F172A']]],
            'A2:A5' => ['font' => ['bold' => true, 'size' => 10]],
            'B2:B5' => ['font' => ['bold' => true, 'size' => 10]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->freezePane('D12');

                if ($this->jumlahSiswa <= 0) {
                    return;
                }

                $barisAkhir = 11 + $this->jumlahSiswa;

                // Validasi angka 0 - 100 pada kolom TP 1, TP 2, TP 3, dan Nilai Ujian (D12:G...)
                $validation = $sheet->getCell('D12')->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Nilai Tidak Valid');
                $validation->setError('Masukkan nilai angka antara 0 sampai 100.');
                $validation->setFormula1('0');
                $validation->setFormula2('100');

                for ($row = 12; $row <= $barisAkhir; $row++) {
                    foreach (['D', 'E', 'F', 'G'] as $col) {
                        $sheet->getCell("{$col}{$row}")->setDataValidation(clone $validation);
                    }
                }
            },
        ];
    }
}