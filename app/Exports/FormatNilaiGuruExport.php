<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FormatNilaiGuruExport implements WithMultipleSheets
{
    protected $jenisUjian;
    protected $guru;
    protected Collection $daftarTarget;
    protected ?string $overrideSts;

    public function __construct($jenisUjian, $guru, Collection $daftarTarget, ?string $overrideSts = null)
    {
        $this->jenisUjian   = $jenisUjian;
        $this->guru         = $guru;
        $this->daftarTarget = $daftarTarget;
        $this->overrideSts  = $overrideSts;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->daftarTarget as $target) {
            $sheets[] = new FormatNilaiSheet(
                $this->jenisUjian,
                $target['kelas'],
                $target['mapel'],
                $target['guru'] ?? $this->guru,
                $this->overrideSts
            );
        }

        return $sheets;
    }
}