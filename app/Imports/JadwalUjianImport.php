<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use App\Models\JadwalUjianKertas;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;


class JadwalUjianImport implements ToCollection, WithHeadingRow, WithCalculatedFormulas
{
    protected $jenisUjianId;
    protected $timpaJadwal;
    public $berhasil = 0;
    public $gagal = [];

    public function __construct($jenisUjianId, $timpaJadwal = true)
    {
        $this->jenisUjianId = $jenisUjianId;
        $this->timpaJadwal = $timpaJadwal;
    }

    public function collection(Collection $rows)
    {
        $kelasSudahDibersihkan = [];

        foreach ($rows as $index => $row) {
            $baris = $index + 2;
            $namaKelas = trim((string) ($row['nama_kelas'] ?? ''));
            $namaMapel = trim((string) ($row['nama_mapel'] ?? ''));

            if ($namaKelas === '' || $namaMapel === '') {
                continue;
            }

            $kelas = Kelas::whereRaw('LOWER(TRIM(nama_kelas)) = ?', [strtolower($namaKelas)])->first();
            if (!$kelas) {
                $this->gagal[] = "Baris {$baris}: Kelas '{$namaKelas}' tidak ditemukan.";
                continue;
            }

            // Jika opsi timpa dicentang, hapus jadwal kertas lama kelas ini pada jenis ujian terkait sekali saja
            if ($this->timpaJadwal && !isset($kelasSudahDibersihkan[$kelas->id])) {
                JadwalUjianKertas::where('jenis_ujian_id', $this->jenisUjianId)
                    ->where('kelas_id', $kelas->id)
                    ->delete();
                $kelasSudahDibersihkan[$kelas->id] = true;
            }

            try {
                $tglRaw = $row['tanggal_ujian'];
                $tanggal = is_numeric($tglRaw)
                    ? Carbon::instance(Date::excelToDateTimeObject($tglRaw))->format('Y-m-d')
                    : Carbon::parse($tglRaw)->format('Y-m-d');

                $jamMulaiRaw = $row['jam_mulai'] ?? '07:30';
                $jamMulai = is_numeric($jamMulaiRaw)
                    ? Carbon::instance(Date::excelToDateTimeObject($jamMulaiRaw))->format('H:i:s')
                    : Carbon::parse($jamMulaiRaw)->format('H:i:s');

                $jamSelesaiRaw = $row['jam_selesai'] ?? '09:00';
                $jamSelesai = is_numeric($jamSelesaiRaw)
                    ? Carbon::instance(Date::excelToDateTimeObject($jamSelesaiRaw))->format('H:i:s')
                    : Carbon::parse($jamSelesaiRaw)->format('H:i:s');
            } catch (\Exception $e) {
                $this->gagal[] = "Baris {$baris}: Format tanggal/jam tidak valid.";
                continue;
            }

            JadwalUjianKertas::create([
                'jenis_ujian_id' => $this->jenisUjianId,
                'kelas_id'       => $kelas->id,
                'tanggal'        => $tanggal,
                'jam_mulai'      => $jamMulai,
                'jam_selesai'    => $jamSelesai,
                'kode_mapel'     => trim($row['kode_mapel'] ?? ''),
                'nama_mapel'     => $namaMapel,
                'ruang'          => trim((string) ($row['ruang_ujian'] ?? '')) ?: null,
            ]);

            $this->berhasil++;
        }
    }
}