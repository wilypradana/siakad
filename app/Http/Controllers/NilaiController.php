<?php

namespace App\Http\Controllers;

use App\Models\JenisUjian;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $data_siswa = Siswa::orderBy('nama', 'asc')->get();
        $data_mapel = Mapel::orderBy('nama_mapel', 'asc')->get();
        $data_jenis = JenisUjian::orderBy('id', 'asc')->get();
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        // Hanya proses pencarian jika admin sudah memilih minimal satu filter
        if ($request->filled('kelas_id') || $request->filled('mapel_id') || $request->filled('jenis_ujian_id')) {
            $query = Nilai::with(['siswa.kelas', 'mapel', 'jenisUjian']);

            if ($request->filled('kelas_id')) {
                $query->whereHas('siswa', function ($q) use ($request) {
                    $q->where('kelas_id', $request->kelas_id);
                });
            }

            if ($request->filled('mapel_id')) {
                $query->where('mapel_id', $request->mapel_id);
            }

            if ($request->filled('jenis_ujian_id')) {
                $query->where('jenis_ujian_id', $request->jenis_ujian_id);
            }

            $data_nilai = $query->get()
                ->sortBy(fn($item) => strtolower($item->siswa->nama ?? ''))
                ->values();
        } else {
            // Kosongkan data jika halaman baru saja dibuka
            $data_nilai = collect();
        }

        return view('admin.nilai.index', compact(
            'data_nilai',
            'data_siswa',
            'data_mapel',
            'data_jenis',
            'data_kelas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'              => 'required|exists:siswas,id',
            'mapel_id'              => 'required|exists:mapels,id',
            'jenis_ujian_id'        => 'required|exists:jenis_ujians,id',
            'sumatif_1'             => 'nullable|numeric|min:0|max:100',
            'sumatif_2'             => 'nullable|numeric|min:0|max:100',
            'sumatif_3'             => 'nullable|numeric|min:0|max:100',
            'nilai_sts'             => 'nullable|numeric|min:0|max:100',
            'nilai_ujian'           => 'nullable|numeric|min:0|max:100',
            'deskripsi_tercapai'    => 'nullable|string',
            'deskripsi_peningkatan' => 'nullable|string',
        ]);

        $payload = $this->susunPayloadNilai($request);

        // Gunakan updateOrCreate agar tidak terjadi duplikasi nilai pada siswa, mapel, & jenis ujian yang sama
        Nilai::updateOrCreate(
            [
                'siswa_id'       => $request->siswa_id,
                'mapel_id'       => $request->mapel_id,
                'jenis_ujian_id' => $request->jenis_ujian_id,
            ],
            $payload
        );

        return back()->with('success', 'Data Nilai berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id'              => 'required|exists:siswas,id',
            'mapel_id'              => 'required|exists:mapels,id',
            'jenis_ujian_id'        => 'required|exists:jenis_ujians,id',
            'sumatif_1'             => 'nullable|numeric|min:0|max:100',
            'sumatif_2'             => 'nullable|numeric|min:0|max:100',
            'sumatif_3'             => 'nullable|numeric|min:0|max:100',
            'nilai_sts'             => 'nullable|numeric|min:0|max:100',
            'nilai_ujian'           => 'nullable|numeric|min:0|max:100',
            'deskripsi_tercapai'    => 'nullable|string',
            'deskripsi_peningkatan' => 'nullable|string',
        ]);

        $nilai = Nilai::findOrFail($id);

        $payload = array_merge([
            'siswa_id'       => $request->siswa_id,
            'mapel_id'       => $request->mapel_id,
            'jenis_ujian_id' => $request->jenis_ujian_id,
        ], $this->susunPayloadNilai($request));

        $nilai->update($payload);

        return back()->with('success', 'Data Nilai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Nilai::destroy($id);
        return back()->with('success', 'Data Nilai berhasil dihapus!');
    }

    public function cetakFormatManual(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'mode_target'    => 'required|in:guru,kelas_semua_mapel,kelas_satu_mapel',
            'guru_id'        => 'required_if:mode_target,guru|nullable|exists:gurus,id',
            'kelas_id'       => 'required_if:mode_target,kelas_semua_mapel,kelas_satu_mapel|nullable|exists:kelas,id',
            'mapel_id'       => 'required_if:mode_target,kelas_satu_mapel|nullable|exists:mapels,id',
            'mode_kolom'     => 'nullable|in:dengan_tp,tanpa_tp',
        ]);

        $jenisUjian   = JenisUjian::findOrFail($request->jenis_ujian_id);
        $modeKolom    = $request->input('mode_kolom', 'dengan_tp');
        $isiNilaiAda  = $request->boolean('isi_nilai_ada', true);
        $daftarLembar = collect();

        if ($request->mode_target === 'guru') {
            $guru = \App\Models\Guru::findOrFail($request->guru_id);

            $relasi = DB::table('pembelajarans')
                ->where('guru_id', $guru->id)
                ->select('kelas_id', 'mapel_id')
                ->distinct()
                ->get();

            $kelasMap = Kelas::whereIn('id', $relasi->pluck('kelas_id'))->get()->keyBy('id');
            $mapelMap = Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');

            foreach ($relasi as $item) {
                $kelas = $kelasMap->get($item->kelas_id);
                $mapel = $mapelMap->get($item->mapel_id);
                if (!$kelas || !$mapel) continue;

                $daftarLembar->push([
                    'kelas'      => $kelas,
                    'mapel'      => $mapel,
                    'nama_guru'  => $guru->nama,
                    'nip_guru'   => $guru->nip ?? '-',
                ]);
            }

            $daftarLembar = $daftarLembar->sortBy([
                fn($a, $b) => strcmp($a['kelas']->nama_kelas, $b['kelas']->nama_kelas),
                fn($a, $b) => strcmp($a['mapel']->nama_mapel, $b['mapel']->nama_mapel),
            ])->values();
        } else {
            $kelas = Kelas::findOrFail($request->kelas_id);

            $queryPembelajaran = DB::table('pembelajarans')
                ->where('kelas_id', $kelas->id);

            if ($request->mode_target === 'kelas_satu_mapel') {
                $queryPembelajaran->where('mapel_id', $request->mapel_id);
            }

            $relasi = $queryPembelajaran->select('mapel_id', 'guru_id')->distinct()->get();

            if ($relasi->isNotEmpty()) {
                $mapelMap = Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');
                $guruMap  = \App\Models\Guru::whereIn('id', $relasi->pluck('guru_id')->filter())->get()->keyBy('id');

                foreach ($relasi as $item) {
                    $mapel = $mapelMap->get($item->mapel_id);
                    if (!$mapel) continue;
                    $guru = $item->guru_id ? $guruMap->get($item->guru_id) : null;

                    $daftarLembar->push([
                        'kelas'     => $kelas,
                        'mapel'     => $mapel,
                        'nama_guru' => $guru->nama ?? '........................................',
                        'nip_guru'  => $guru->nip ?? '-',
                    ]);
                }

                $daftarLembar = $daftarLembar->sortBy(fn($item) => $item['mapel']->nama_mapel)->values();
            } elseif ($request->mode_target === 'kelas_satu_mapel') {
                $mapel = Mapel::findOrFail($request->mapel_id);
                $daftarLembar->push([
                    'kelas'     => $kelas,
                    'mapel'     => $mapel,
                    'nama_guru' => '........................................',
                    'nip_guru'  => '-',
                ]);
            }
        }

        // Lengkapi daftar siswa & nilai yang sudah tersimpan (opsional)
        $daftarLembar = $daftarLembar->map(function ($lembar) use ($jenisUjian, $isiNilaiAda) {
            $siswas = Siswa::where('kelas_id', $lembar['kelas']->id)
                ->orderBy('nama', 'asc')
                ->get(['id', 'nis', 'nama']);

            $nilaiMap = collect();
            if ($isiNilaiAda && $siswas->isNotEmpty()) {
                $nilaiMap = Nilai::where('jenis_ujian_id', $jenisUjian->id)
                    ->where('mapel_id', $lembar['mapel']->id)
                    ->whereIn('siswa_id', $siswas->pluck('id'))
                    ->get()
                    ->keyBy('siswa_id');
            }

            $lembar['siswas']    = $siswas;
            $lembar['nilai_map'] = $nilaiMap;

            return $lembar;
        });

        return view('admin.nilai.cetak_format_manual', compact(
            'jenisUjian',
            'daftarLembar',
            'modeKolom',
            'isiNilaiAda'
        ));
    }

    public function downloadFormatAdmin(Request $request)
    {
        @set_time_limit(120);
        @ini_set('memory_limit', '256M');

        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'kelas_id'       => 'nullable|exists:kelas,id',
            'mapel_id'       => 'nullable|exists:mapels,id',
            'jenis_sts'      => 'nullable|in:ganjil,genap',
        ]);

        // Cegah download ratusan sheet sekaligus yang membuat server lambat
        if (!$request->filled('kelas_id') && !$request->filled('mapel_id')) {
            return back()->with('error', 'Pilih minimal salah satu filter (Kelas atau Mata Pelajaran) agar file Excel cepat diunduh.');
        }

        $jenisUjian = JenisUjian::findOrFail($request->jenis_ujian_id);

        $queryPembelajaran = DB::table('pembelajarans');

        if ($request->filled('kelas_id')) {
            $queryPembelajaran->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('mapel_id')) {
            $queryPembelajaran->where('mapel_id', $request->mapel_id);
        }

        $relasi = $queryPembelajaran
            ->select('kelas_id', 'mapel_id', 'guru_id')
            ->distinct()
            ->get();

        $daftarTarget = collect();

        if ($relasi->isNotEmpty()) {
            $kelasMap = Kelas::whereIn('id', $relasi->pluck('kelas_id'))->get()->keyBy('id');
            $mapelMap = Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');
            $guruMap  = \App\Models\Guru::whereIn('id', $relasi->pluck('guru_id')->filter())->get()->keyBy('id');

            foreach ($relasi as $item) {
                $kelas = $kelasMap->get($item->kelas_id);
                $mapel = $mapelMap->get($item->mapel_id);
                $guru  = $guruMap->get($item->guru_id);

                if ($kelas && $mapel) {
                    $daftarTarget->push([
                        'kelas' => $kelas,
                        'mapel' => $mapel,
                        'guru'  => $guru,
                    ]);
                }
            }
        } elseif ($request->filled('kelas_id') && $request->filled('mapel_id')) {
            $daftarTarget->push([
                'kelas' => Kelas::findOrFail($request->kelas_id),
                'mapel' => Mapel::findOrFail($request->mapel_id),
                'guru'  => null,
            ]);
        }

        if ($daftarTarget->isEmpty()) {
            return back()->with('error', 'Data tidak ditemukan. Pastikan Set Pembelajaran untuk kelas/mapel tersebut sudah diatur.');
        }

        $daftarTarget = $daftarTarget->sortBy([
            fn($a, $b) => strnatcmp($a['kelas']->nama_kelas, $b['kelas']->nama_kelas),
            fn($a, $b) => strcmp($a['mapel']->nama_mapel, $b['mapel']->nama_mapel),
        ])->values();

        // Ambil seluruh siswa yang dibutuhkan dalam 1 KALI QUERY saja (anti N+1)
        $kelasIds     = $daftarTarget->pluck('kelas.id')->unique()->values();
        $siswaByKelas = Siswa::whereIn('kelas_id', $kelasIds)
            ->select('id', 'kelas_id', 'nis', 'nama')
            ->orderBy('nama', 'asc')
            ->get()
            ->groupBy('kelas_id');

        $slugJenis = Str::slug($jenisUjian->nama_jenis, '_');
        if ($daftarTarget->count() === 1) {
            $satu      = $daftarTarget->first();
            $slugKelas = Str::slug($satu['kelas']->nama_kelas, '_');
            $slugMapel = Str::slug($satu['mapel']->nama_mapel, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugKelas}_{$slugMapel}.xlsx";
        } elseif ($request->filled('kelas_id')) {
            $slugKelas = Str::slug($daftarTarget->first()['kelas']->nama_kelas, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugKelas}_Semua_Mapel.xlsx";
        } else {
            $slugMapel = Str::slug($daftarTarget->first()['mapel']->nama_mapel, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugMapel}_Semua_Kelas.xlsx";
        }

        return Excel::download(
            new \App\Exports\FormatNilaiAdminExport($jenisUjian, $daftarTarget, $siswaByKelas, $request->jenis_sts),
            $namaFile
        );
    }

    private function susunPayloadNilai(Request $request): array
    {
        $payload = [
            'sumatif_1'   => $request->filled('sumatif_1') ? (float) $request->sumatif_1 : 0,
            'sumatif_2'   => $request->filled('sumatif_2') ? (float) $request->sumatif_2 : 0,
            'sumatif_3'   => $request->filled('sumatif_3') ? (float) $request->sumatif_3 : 0,
            'nilai_ujian' => $request->filled('nilai_ujian') ? (float) $request->nilai_ujian : 0,
            'nilai_akhir' => $this->hitungNilaiAkhirAdmin($request),
        ];

        if (Schema::hasColumn('nilais', 'nilai_sts')) {
            $payload['nilai_sts'] = $request->filled('nilai_sts') ? (float) $request->nilai_sts : null;
        }
        if (Schema::hasColumn('nilais', 'deskripsi_tercapai')) {
            $payload['deskripsi_tercapai'] = $request->deskripsi_tercapai;
        }
        if (Schema::hasColumn('nilais', 'deskripsi_peningkatan')) {
            $payload['deskripsi_peningkatan'] = $request->deskripsi_peningkatan;
        }

        return $payload;
    }

    private function hitungNilaiAkhirAdmin(Request $request): int
    {
        $s1    = (float) ($request->sumatif_1 ?? 0);
        $s2    = (float) ($request->sumatif_2 ?? 0);
        $s3    = (float) ($request->sumatif_3 ?? 0);
        $ujian = (float) ($request->nilai_ujian ?? 0);

        $jenis     = JenisUjian::find($request->jenis_ujian_id);
        $namaJenis = strtolower($jenis->nama_jenis ?? '');

        if (strpos($namaJenis, 'tengah semester') !== false) {
            return (int) round($ujian);
        }

        if ($request->filled('nilai_sts')) {
            $sts = (float) $request->nilai_sts;
            return (int) round(($s1 + $s2 + $s3 + $sts + $ujian) / 5);
        }

        $rataSumatif = ($s1 + $s2 + $s3) / 3;
        return (int) round(($rataSumatif + $ujian) / 2);
    }
}