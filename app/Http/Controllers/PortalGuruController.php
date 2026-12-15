<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Guru;
use App\Models\Pembelajaran;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\AbsensiSiswa;
use App\Models\JenisUjian;
use Exception;

class PortalGuruController extends Controller
{
    public function dashboard()
    {
        $guru = Guru::where('user_id', Auth::id())->first();

        if (!$guru) {
            return redirect('/')->with('error', 'Profil guru tidak ditemukan.');
        }

        $jadwal_mengajar = Pembelajaran::with(['mapel', 'kelas'])
            ->where('guru_id', $guru->id)
            ->select('mapel_id', 'kelas_id')
            ->distinct()
            ->get()
            ->filter(fn($j) => $j->mapel && $j->kelas)
            ->sortBy([
                fn($a, $b) => strcmp($a->mapel->nama_mapel, $b->mapel->nama_mapel),
                fn($a, $b) => strnatcmp($a->kelas->nama_kelas, $b->kelas->nama_kelas),
            ])
            ->values();

        $data_jenis = JenisUjian::orderBy('id', 'asc')->get();
        $kelasIds   = $jadwal_mengajar->pluck('kelas_id')->unique()->values();
        $mapelIds   = $jadwal_mengajar->pluck('mapel_id')->unique()->values();

        // Hitung total siswa per kelas
        $siswaPerKelas = $kelasIds->isNotEmpty()
            ? Siswa::whereIn('kelas_id', $kelasIds)
                ->selectRaw('kelas_id, COUNT(*) as total')
                ->groupBy('kelas_id')
                ->pluck('total', 'kelas_id')
            : collect();

        // Hitung jumlah siswa yang nilainya sudah terisi per (kelas, mapel, jenis_ujian)
        $rekapTerisiMap = [];
        if ($kelasIds->isNotEmpty() && $mapelIds->isNotEmpty()) {
            $hasColSts = Schema::hasColumn('nilais', 'nilai_sts');
            $kondisiTerisi = $hasColSts
                ? '(nilais.sumatif_1 > 0 OR nilais.sumatif_2 > 0 OR nilais.sumatif_3 > 0 OR COALESCE(nilais.nilai_sts, 0) > 0 OR nilais.nilai_ujian > 0 OR nilais.nilai_akhir > 0)'
                : '(nilais.sumatif_1 > 0 OR nilais.sumatif_2 > 0 OR nilais.sumatif_3 > 0 OR nilais.nilai_ujian > 0 OR nilais.nilai_akhir > 0)';

            $rows = DB::table('nilais')
                ->join('siswas', 'nilais.siswa_id', '=', 'siswas.id')
                ->whereIn('siswas.kelas_id', $kelasIds)
                ->whereIn('nilais.mapel_id', $mapelIds)
                ->whereRaw($kondisiTerisi)
                ->selectRaw('siswas.kelas_id, nilais.mapel_id, nilais.jenis_ujian_id, COUNT(DISTINCT nilais.siswa_id) as terisi')
                ->groupBy('siswas.kelas_id', 'nilais.mapel_id', 'nilais.jenis_ujian_id')
                ->get();

            foreach ($rows as $r) {
                $rekapTerisiMap["{$r->kelas_id}_{$r->mapel_id}_{$r->jenis_ujian_id}"] = (int) $r->terisi;
            }
        }

        // Susun status per baris & ringkasan kelengkapan per jenis ujian
        $ringkasanJenis = [];
        foreach ($data_jenis as $ju) {
            $ringkasanJenis[$ju->id] = [
                'id'      => $ju->id,
                'nama'    => $ju->nama_jenis,
                'lengkap' => 0,
                'total'   => $jadwal_mengajar->count(),
            ];
        }

        foreach ($jadwal_mengajar as $jadwal) {
            $totalSiswa = (int) ($siswaPerKelas[$jadwal->kelas_id] ?? 0);
            $statusPerJenis = [];
            $semuaJenisLengkap = $data_jenis->isNotEmpty();

            foreach ($data_jenis as $ju) {
                $terisi = $rekapTerisiMap["{$jadwal->kelas_id}_{$jadwal->mapel_id}_{$ju->id}"] ?? 0;

                if ($totalSiswa > 0 && $terisi >= $totalSiswa) {
                    $status = 'lengkap';
                    $ringkasanJenis[$ju->id]['lengkap']++;
                } elseif ($terisi > 0) {
                    $status = 'sebagian';
                    $semuaJenisLengkap = false;
                } else {
                    $status = 'kosong';
                    $semuaJenisLengkap = false;
                }

                $statusPerJenis[] = [
                    'jenis_id'   => $ju->id,
                    'nama_jenis' => $ju->nama_jenis,
                    'terisi'     => $terisi,
                    'total'      => $totalSiswa,
                    'status'     => $status,
                ];
            }

            $jadwal->total_siswa         = $totalSiswa;
            $jadwal->status_per_jenis    = $statusPerJenis;
            $jadwal->semua_jenis_lengkap = $semuaJenisLengkap;
        }

        return view('guru.dashboard', compact(
            'guru',
            'jadwal_mengajar',
            'data_jenis',
            'ringkasanJenis'
        ));
    }

    public function inputNilai(Request $request, $kelas_id, $mapel_id)
    {
        $guru       = Guru::where('user_id', Auth::id())->first();
        $mapel      = Mapel::findOrFail($mapel_id);
        $kelas      = Kelas::findOrFail($kelas_id);
        $data_siswa = Siswa::where('kelas_id', $kelas_id)->orderBy('nama', 'asc')->get();

        $data_jenis     = JenisUjian::orderBy('id', 'asc')->get();
        $jenis_terpilih = $request->query('jenis_ujian_id') ?? ($data_jenis->first()->id ?? null);
        $jenisAktif     = $data_jenis->firstWhere('id', $jenis_terpilih) ?? $data_jenis->first();
        $jenis_terpilih = $jenisAktif->id ?? $jenis_terpilih;

        $namaJenisLower = strtolower(trim((string) ($jenisAktif->nama_jenis ?? '')));
        $is_sts         = (bool) preg_match('/(tengah semester|\bsts\b)/i', $namaJenisLower);
        $is_sas         = (bool) preg_match('/(akhir semester|\bsas\b)/i', $namaJenisLower);
        $is_sat         = (bool) preg_match('/(akhir tahun|\bsat\b)/i', $namaJenisLower);

        $siswaIds = $data_siswa->pluck('id');

        // Nilai yang sudah tersimpan pada jenis ujian aktif
        $nilai_existing = Nilai::where('jenis_ujian_id', $jenis_terpilih)
            ->where('mapel_id', $mapel_id)
            ->whereIn('siswa_id', $siswaIds)
            ->get()
            ->keyBy('siswa_id');

        // Tarik otomatis nilai dari ujian STS Ganjil (untuk SAS) atau STS Genap (untuk SAT)
        $sts_existing    = collect();
        $label_kolom_sts = null;
        $nama_sumber_sts = null;

        if ($is_sas || $is_sat) {
            $label_kolom_sts = $is_sat ? 'Nilai STS Genap' : 'Nilai STS Ganjil';

            $jenisStsPadanan = $data_jenis->first(function ($ju) use ($is_sat) {
                $n = strtolower($ju->nama_jenis);
                $cocokSts = (bool) preg_match('/(tengah semester|\bsts\b)/i', $n);
                if (!$cocokSts) {
                    return false;
                }
                return $is_sat
                    ? (bool) preg_match('/genap/i', $n)
                    : !preg_match('/genap/i', $n);
            });

            if ($jenisStsPadanan && $siswaIds->isNotEmpty()) {
                $nama_sumber_sts = $jenisStsPadanan->nama_jenis;
                $sts_existing    = Nilai::where('jenis_ujian_id', $jenisStsPadanan->id)
                    ->where('mapel_id', $mapel_id)
                    ->whereIn('siswa_id', $siswaIds)
                    ->get()
                    ->keyBy('siswa_id');
            }
        }

        // Ambil teks Materi TP 1-3 yang pernah disimpan agar tidak hilang setelah reload
        $sampleNilai = $nilai_existing->first(function ($item) {
            return !empty($item->materi_tp1) || !empty($item->materi_tp2) || !empty($item->materi_tp3);
        }) ?? $nilai_existing->first();

        $materi_tp1 = $sampleNilai->materi_tp1 ?? '';
        $materi_tp2 = $sampleNilai->materi_tp2 ?? '';
        $materi_tp3 = $sampleNilai->materi_tp3 ?? '';

        return view('guru.input_nilai', compact(
            'guru',
            'kelas',
            'mapel',
            'data_siswa',
            'data_jenis',
            'jenis_terpilih',
            'jenisAktif',
            'kelas_id',
            'is_sts',
            'is_sas',
            'is_sat',
            'label_kolom_sts',
            'nama_sumber_sts',
            'nilai_existing',
            'sts_existing',
            'materi_tp1',
            'materi_tp2',
            'materi_tp3'
        ));
    }

    public function simpanNilai(Request $request, $kelas_id, $mapel_id)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'nilai'          => 'required|array',
        ]);

        $jenis_ujian = JenisUjian::findOrFail($request->jenis_ujian_id);
        $namaLower   = strtolower(trim((string) $jenis_ujian->nama_jenis));

        $is_sts      = (bool) preg_match('/(tengah semester|\bsts\b)/i', $namaLower);
        $is_sas_sat  = (bool) preg_match('/(akhir semester|\bsas\b|akhir tahun|\bsat\b)/i', $namaLower);

        $hasColSts      = Schema::hasColumn('nilais', 'nilai_sts');
        $hasColMateriTp = Schema::hasColumn('nilais', 'materi_tp1');

        $materiTp1 = trim((string) $request->input('materi_tp1', ''));
        $materiTp2 = trim((string) $request->input('materi_tp2', ''));
        $materiTp3 = trim((string) $request->input('materi_tp3', ''));

        DB::beginTransaction();
        try {
            foreach ($request->nilai as $siswa_id => $skor) {
                $s1       = isset($skor['s1']) && $skor['s1'] !== '' ? (float) $skor['s1'] : 0;
                $s2       = isset($skor['s2']) && $skor['s2'] !== '' ? (float) $skor['s2'] : 0;
                $s3       = isset($skor['s3']) && $skor['s3'] !== '' ? (float) $skor['s3'] : 0;
                $nilaiSts = isset($skor['nilai_sts']) && $skor['nilai_sts'] !== '' ? (float) $skor['nilai_sts'] : null;
                $ujian    = isset($skor['ujian']) && $skor['ujian'] !== '' ? (float) $skor['ujian'] : 0;

                $deskripsi_tercapai    = $skor['deskripsi_tercapai'] ?? null;
                $deskripsi_peningkatan = $skor['deskripsi_peningkatan'] ?? null;

                if ($is_sts) {
                    $nilai_akhir = round($ujian);
                } elseif ($is_sas_sat && $nilaiSts !== null) {
                    // Selaras dengan format Excel: rata-rata TP1, TP2, TP3, Nilai STS, dan Nilai Ujian
                    $nilai_akhir = round(($s1 + $s2 + $s3 + $nilaiSts + $ujian) / 5);
                } else {
                    $jml_sumatif = ($s1 + $s2 + $s3) / 3;
                    $nilai_akhir = round(($jml_sumatif + $ujian) / 2);
                }

                // Assign langsung ke instance model agar kolom baru tetap tersimpan tanpa terblokir $fillable
                $nilai = Nilai::firstOrNew([
                    'siswa_id'       => $siswa_id,
                    'mapel_id'       => $mapel_id,
                    'jenis_ujian_id' => $request->jenis_ujian_id,
                ]);

                $nilai->sumatif_1             = $s1;
                $nilai->sumatif_2             = $s2;
                $nilai->sumatif_3             = $s3;
                $nilai->nilai_ujian           = $ujian;
                $nilai->nilai_akhir           = $nilai_akhir;
                $nilai->deskripsi_tercapai    = $deskripsi_tercapai;
                $nilai->deskripsi_peningkatan = $deskripsi_peningkatan;

                if ($hasColSts) {
                    $nilai->nilai_sts = $is_sas_sat ? $nilaiSts : null;
                }

                if ($hasColMateriTp) {
                    $nilai->materi_tp1 = $materiTp1 !== '' ? $materiTp1 : null;
                    $nilai->materi_tp2 = $materiTp2 !== '' ? $materiTp2 : null;
                    $nilai->materi_tp3 = $materiTp3 !== '' ? $materiTp3 : null;
                }

                $nilai->save();
            }

            DB::commit();

            return redirect(url("/guru/input-nilai/{$kelas_id}/{$mapel_id}?jenis_ujian_id={$request->jenis_ujian_id}"))
                ->with('success', 'Nilai dan Deskripsi TP ' . $jenis_ujian->nama_jenis . ' berhasil disimpan!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan nilai: ' . $e->getMessage());
        }
    }

    public function inputAbsensi(Request $request, $kelas_id, $mapel_id)
    {
        $guru       = auth()->user()->guru;
        $mapel      = Mapel::findOrFail($mapel_id);
        $kelas      = Kelas::findOrFail($kelas_id);
        $data_siswa = Siswa::where('kelas_id', $kelas_id)->orderBy('nama', 'asc')->get();

        $tanggal = $request->tanggal ?? date('Y-m-d');

        $absensi_existing = AbsensiSiswa::where('kelas_id', $kelas_id)
            ->where('mapel_id', $mapel_id)
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.input_absensi', compact('guru', 'mapel', 'kelas', 'data_siswa', 'tanggal', 'absensi_existing'));
    }

    public function simpanAbsensi(Request $request, $kelas_id, $mapel_id)
    {
        $guru = Guru::where('user_id', Auth::id())->first();

        if (!$guru) {
            return back()->with('error', 'Profil guru tidak ditemukan.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'status'  => 'required|array',
        ]);

        foreach ($request->status as $siswa_id => $status_kehadiran) {
            AbsensiSiswa::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'mapel_id' => $mapel_id,
                    'tanggal'  => $request->tanggal,
                ],
                [
                    'kelas_id' => $kelas_id,
                    'guru_id'  => $guru->id,
                    'status'   => $status_kehadiran,
                ]
            );
        }

        return back()->with('success', 'Absensi tanggal ' . $request->tanggal . ' berhasil disimpan!');
    }
    public function updateKkmMapel(Request $request, $mapel_id)
    {
        $request->validate([
            'kkm' => 'required|integer|min:0|max:100',
        ]);

        if (!Schema::hasColumn('mapels', 'kkm')) {
            return response()->json([
                'success' => false,
                'message' => 'Kolom kkm belum ditambahkan pada tabel mapels di database.',
            ], 500);
        }

        $mapel = Mapel::findOrFail($mapel_id);
        $mapel->kkm = (int) $request->kkm;
        $mapel->save();

        return response()->json([
            'success' => true,
            'kkm'     => $mapel->kkm,
            'message' => "KKM {$mapel->nama_mapel} berhasil disimpan menjadi {$mapel->kkm}.",
        ]);
    }
}