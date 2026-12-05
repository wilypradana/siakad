<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapDataSiswaSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected int $lastRow = 4;

    public function title(): string
    {
        return 'Data Siswa';
    }

    public function array(): array
    {
        $siswas = DB::table('siswas')
            ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->select(
                'siswas.nis',
                'siswas.nama',
                'siswas.status',
                'kelas.nama_kelas'
            )
            ->orderBy('kelas.nama_kelas', 'asc')
            ->orderBy('siswas.nama', 'asc')
            ->get();

        $rows = [
            ['DAFTAR PESERTA DIDIK AKTIF — SMA-SMK MULIA BUANA'],
            ['Total Peserta Didik: ' . $siswas->count() . ' Siswa'],
            [''],
            ['No', 'NIS', 'Nama Lengkap', 'Kelas', 'Tingkat', 'Jurusan / Program', 'Status'],
        ];

        $no = 1;
        foreach ($siswas as $s) {
            $namaKelas = trim((string) ($s->nama_kelas ?? '-'));

            if (preg_match('/^(10|X)\b/i', $namaKelas)) {
                $tingkat = 'Kelas 10';
            } elseif (preg_match('/^(11|XI)\b/i', $namaKelas)) {
                $tingkat = 'Kelas 11';
            } elseif (preg_match('/^(12|XII)\b/i', $namaKelas)) {
                $tingkat = 'Kelas 12';
            } else {
                $tingkat = 'Lainnya';
            }

            $tanpaTingkat = preg_replace('/^(10|11|12|XII|XI|X)[\s\-]+/i', '', $namaKelas);
            $jurusan      = strtoupper(trim(preg_replace('/[\s\-]+\d+$/', '', $tanpaTingkat)));
            if ($jurusan === '' || $namaKelas === '-') {
                $jurusan = strtoupper($namaKelas);
            }

            $rows[] = [
                $no++,
                (string) ($s->nis ?? '-'),
                $s->nama ?? '-',
                $namaKelas,
                $tingkat,
                $jurusan,
                strtoupper((string) ($s->status ?? 'AKTIF')),
            ];
        }

        $this->lastRow = count($rows);

        return $rows;
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('1E3A8A');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('64748B');

        $sheet->getStyle('A4:G4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        if ($this->lastRow >= 4) {
            $sheet->getStyle("A4:G{$this->lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'CBD5E1'],
                    ],
                ],
            ]);
            $sheet->getStyle("A5:A{$this->lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G5:G{$this->lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        return [];
    }
}