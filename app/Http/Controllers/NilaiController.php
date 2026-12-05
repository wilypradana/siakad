<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\JenisUjian;
use App\Models\Kelas; // Tambahkan model Kelas

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $data_siswa = Siswa::all();
        $data_mapel = Mapel::all();
        $data_jenis = JenisUjian::all();
        $data_kelas = Kelas::all(); 

        // Hanya proses pencarian jika admin sudah memilih filter
        if ($request->filled('kelas_id') || $request->filled('mapel_id')) {
            $query = Nilai::with(['siswa', 'mapel', 'jenisUjian']);

            if ($request->filled('kelas_id')) {
                $query->whereHas('siswa', function($q) use ($request) {
                    $q->where('kelas_id', $request->kelas_id);
                });
            }

            if ($request->filled('mapel_id')) {
                $query->where('mapel_id', $request->mapel_id);
            }

            $data_nilai = $query->get();
        } else {
            // Kosongkan data jika halaman baru saja dibuka
            $data_nilai = collect(); 
        }

        return view('admin.nilai.index', compact('data_nilai', 'data_siswa', 'data_mapel', 'data_jenis', 'data_kelas'));
    }

    public function store(Request $request)
    {
        // Rumus Kurikulum Merdeka
        $s1 = $request->sumatif_1 ?? 0;
        $s2 = $request->sumatif_2 ?? 0;
        $s3 = $request->sumatif_3 ?? 0;
        $ujian = $request->nilai_ujian ?? 0;

        $jml_sumatif = ($s1 + $s2 + $s3) / 3;
        $nilai_akhir = round(($jml_sumatif + $ujian) / 2);

        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mapel_id' => $request->mapel_id,
            'jenis_ujian_id' => $request->jenis_ujian_id,
            'sumatif_1' => $s1,
            'sumatif_2' => $s2,
            'sumatif_3' => $s3,
            'nilai_ujian' => $ujian,
            'nilai_akhir' => $nilai_akhir
        ]);

        return back()->with('success', 'Data Nilai berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $s1 = $request->sumatif_1 ?? 0;
        $s2 = $request->sumatif_2 ?? 0;
        $s3 = $request->sumatif_3 ?? 0;
        $ujian = $request->nilai_ujian ?? 0;

        $jml_sumatif = ($s1 + $s2 + $s3) / 3;
        $nilai_akhir = round(($jml_sumatif + $ujian) / 2);

        $nilai->update([
            'siswa_id' => $request->siswa_id,
            'mapel_id' => $request->mapel_id,
            'jenis_ujian_id' => $request->jenis_ujian_id,
            'sumatif_1' => $s1,
            'sumatif_2' => $s2,
            'sumatif_3' => $s3,
            'nilai_ujian' => $ujian,
            'nilai_akhir' => $nilai_akhir
        ]);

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

        $jenisUjian   = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);
        $modeKolom    = $request->input('mode_kolom', 'dengan_tp');
        $isiNilaiAda  = $request->boolean('isi_nilai_ada', true);
        $daftarLembar = collect();

        if ($request->mode_target === 'guru') {
            $guru = \App\Models\Guru::findOrFail($request->guru_id);

            $relasi = \Illuminate\Support\Facades\DB::table('pembelajarans')
                ->where('guru_id', $guru->id)
                ->select('kelas_id', 'mapel_id')
                ->distinct()
                ->get();

            $kelasMap = \App\Models\Kelas::whereIn('id', $relasi->pluck('kelas_id'))->get()->keyBy('id');
            $mapelMap = \App\Models\Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');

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
            $kelas = \App\Models\Kelas::findOrFail($request->kelas_id);

            $queryPembelajaran = \Illuminate\Support\Facades\DB::table('pembelajarans')
                ->where('kelas_id', $kelas->id);

            if ($request->mode_target === 'kelas_satu_mapel') {
                $queryPembelajaran->where('mapel_id', $request->mapel_id);
            }

            $relasi = $queryPembelajaran->select('mapel_id', 'guru_id')->distinct()->get();

            if ($relasi->isNotEmpty()) {
                $mapelMap = \App\Models\Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');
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
                $mapel = \App\Models\Mapel::findOrFail($request->mapel_id);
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
            $siswas = \App\Models\Siswa::where('kelas_id', $lembar['kelas']->id)
                ->orderBy('nama', 'asc')
                ->get(['id', 'nis', 'nama']);

            $nilaiMap = collect();
            if ($isiNilaiAda && $siswas->isNotEmpty()) {
                $nilaiMap = \App\Models\Nilai::where('jenis_ujian_id', $jenisUjian->id)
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

        $jenisUjian = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);

        $queryPembelajaran = \Illuminate\Support\Facades\DB::table('pembelajarans');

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
            $kelasMap = \App\Models\Kelas::whereIn('id', $relasi->pluck('kelas_id'))->get()->keyBy('id');
            $mapelMap = \App\Models\Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');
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
                'kelas' => \App\Models\Kelas::findOrFail($request->kelas_id),
                'mapel' => \App\Models\Mapel::findOrFail($request->mapel_id),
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
        $siswaByKelas = \App\Models\Siswa::whereIn('kelas_id', $kelasIds)
            ->select('id', 'kelas_id', 'nis', 'nama')
            ->orderBy('nama', 'asc')
            ->get()
            ->groupBy('kelas_id');

        $slugJenis = \Illuminate\Support\Str::slug($jenisUjian->nama_jenis, '_');
        if ($daftarTarget->count() === 1) {
            $satu      = $daftarTarget->first();
            $slugKelas = \Illuminate\Support\Str::slug($satu['kelas']->nama_kelas, '_');
            $slugMapel = \Illuminate\Support\Str::slug($satu['mapel']->nama_mapel, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugKelas}_{$slugMapel}.xlsx";
        } elseif ($request->filled('kelas_id')) {
            $slugKelas = \Illuminate\Support\Str::slug($daftarTarget->first()['kelas']->nama_kelas, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugKelas}_Semua_Mapel.xlsx";
        } else {
            $slugMapel = \Illuminate\Support\Str::slug($daftarTarget->first()['mapel']->nama_mapel, '_');
            $namaFile  = "Format_Kosong_Nilai_{$slugJenis}_{$slugMapel}_Semua_Kelas.xlsx";
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\FormatNilaiAdminExport($jenisUjian, $daftarTarget, $siswaByKelas, $request->jenis_sts),
            $namaFile
        );
    }
}