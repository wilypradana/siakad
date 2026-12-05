<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RekapSiswaDashboardExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $hitungPerKelas = DB::table('siswas')
            ->select('kelas_id', DB::raw('COUNT(*) as total'))
            ->groupBy('kelas_id')
            ->pluck('total', 'kelas_id');

        $semuaKelas = DB::table('kelas')
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $rekapKelas = $semuaKelas->map(function ($k) use ($hitungPerKelas) {
            $nama = trim($k->nama_kelas);
            $jml  = (int) ($hitungPerKelas[$k->id] ?? 0);

            if (preg_match('/^(10|X)\b/i', $nama)) {
                $tingkat = 'Kelas 10';
            } elseif (preg_match('/^(11|XI)\b/i', $nama)) {
                $tingkat = 'Kelas 11';
            } elseif (preg_match('/^(12|XII)\b/i', $nama)) {
                $tingkat = 'Kelas 12';
            } else {
                $tingkat = 'Lainnya';
            }

            $tanpaTingkat = preg_replace('/^(10|11|12|XII|XI|X)[\s\-]+/i', '', $nama);
            $jurusan      = strtoupper(trim(preg_replace('/[\s\-]+\d+$/', '', $tanpaTingkat)));
            if ($jurusan === '') {
                $jurusan = strtoupper($nama);
            }

            return [
                'id'           => $k->id,
                'tingkat'      => $tingkat,
                'jurusan'      => $jurusan,
                'nama_kelas'   => $nama,
                'jumlah_siswa' => $jml,
            ];
        })->sort(function ($a, $b) {
            return strnatcmp($a['tingkat'], $b['tingkat'])
                ?: strnatcmp($a['jurusan'], $b['jurusan'])
                ?: strnatcmp($a['nama_kelas'], $b['nama_kelas']);
        })->values();

        return [
            new RekapRingkasanSheet($rekapKelas),
            new RekapPerKelasSheet($rekapKelas),
            new RekapDataSiswaSheet(),
        ];
    }
}