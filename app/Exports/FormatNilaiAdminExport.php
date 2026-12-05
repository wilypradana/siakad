<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatNilaiAdminExport implements WithMultipleSheets
{
    protected $jenisUjian;
    protected Collection $daftarTarget;
    protected Collection $siswaByKelas;
    protected ?string $overrideSts;

    public function __construct($jenisUjian, Collection $daftarTarget, Collection $siswaByKelas, ?string $overrideSts = null)
    {
        $this->jenisUjian   = $jenisUjian;
        $this->daftarTarget = $daftarTarget;
        $this->siswaByKelas = $siswaByKelas;
        $this->overrideSts  = $overrideSts;
    }

    public function sheets(): array
    {
        if (!class_exists(FormatNilaiSheet::class, false)) {
            $sheetPath = __DIR__ . '/FormatNilaiSheet.php';
            if (is_file($sheetPath)) {
                require_once $sheetPath;
            }
        }

        $sheets = [];

        foreach ($this->daftarTarget as $target) {
            $listSiswa = $this->siswaByKelas->get($target['kelas']->id, collect());

            $sheets[] = new FormatNilaiSheet(
                $this->jenisUjian,
                $target['kelas'],
                $target['mapel'],
                $target['guru'] ?? null,
                $this->overrideSts,
                $listSiswa
            );
        }

        return $sheets;
    }
}