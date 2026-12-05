<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\GuruImport;
use App\Exports\GuruTemplateExport;
use App\Exports\FormatNilaiGuruExport;
use Exception;

class GuruController extends Controller
{
    /**
     * Menampilkan daftar guru (READ)
     */
    public function index()
    {
        $data_guru = Guru::with('user')->latest()->get(); 
        return view('admin.guru.index', compact('data_guru'));
    }

    /**
     * Menyimpan guru baru (CREATE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip'    => 'required|string|max:50|unique:users,username|unique:gurus,nip',
            'nama'   => 'required|string|max:255',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique'   => 'Gagal! NIP/Username sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            // 1. Buat Akun User Login
            $user = User::create([
                'name'     => $request->nama,
                'username' => $request->nip,
                'email'    => $request->nip . '@muliabuana.com',
                'password' => Hash::make($request->nip),
                'role'     => 'guru',
            ]);

            // 2. Buat Data Profil Guru
            Guru::create([
                'user_id'      => $user->id,
                'nip'          => $request->nip,
                'nama'         => $request->nama,
                'no_hp'        => $request->no_hp,
                'alamat'       => $request->alamat,
                'status_aktif' => 1,
            ]);

            DB::commit();
            return back()->with('success', 'Data guru dan akun login berhasil ditambahkan!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal simpan data: ' . $e->getMessage());
        }
    }

    /**
     * Mengupdate data guru (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:255',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // 1. Update profil guru
            $guru->update([
                'nama'   => $request->nama,
                'no_hp'  => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            // 2. Update nama di akun user jika akunnya masih ada
            if ($guru->user) {
                $guru->user->update([
                    'name' => $request->nama,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Data guru berhasil diperbarui!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus guru (DELETE)
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $guru = Guru::findOrFail($id);
            $userId = $guru->user_id;

            // 1. Hapus data profil guru terlebih dahulu
            $guru->delete();

            // 2. Hapus akun user terkait agar NIP/Username bisa dipakai kembali
            if ($userId) {
                User::where('id', $userId)->delete();
            }

            DB::commit();
            return back()->with('success', 'Data guru dan akun login berhasil dihapus!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus data: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ], [
            'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
            'file_excel.mimes'    => 'Format file harus berupa .xlsx, .xls, atau .csv.'
        ]);

        try {
            Excel::import(new GuruImport, $request->file('file_excel'));
            return back()->with('success', 'Data guru massal berhasil di-import!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6'
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.'
        ]);

        try {
            $guru = Guru::findOrFail($id);
            
            if ($guru->user) {
                $guru->user->update([
                    'password' => Hash::make($request->password)
                ]);
                return back()->with('success', 'Password guru ' . $guru->nama . ' berhasil diubah!');
            }
            
            return back()->with('error', 'Gagal: Akun login (User) untuk guru ini tidak ditemukan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function cetakKartu($id)
    {
        $data_guru = Guru::where('id', $id)->get();
        return view('admin.guru.cetak_kartu', compact('data_guru'));
    }

    public function cetakKartuMassal()
    {
        $data_guru = Guru::orderBy('nama', 'asc')->get();
        return view('admin.guru.cetak_kartu', compact('data_guru'));
    }

    public function syncPasswordToNip()
    {
        $semua_guru = Guru::with('user')->get();
        $jumlah_terupdate = 0;

        foreach ($semua_guru as $guru) {
            if ($guru->user) {
                $guru->user->update([
                    'password' => Hash::make($guru->nip)
                ]);
                $jumlah_terupdate++;
            }
        }

        return back()->with('success', $jumlah_terupdate . ' password guru berhasil diseragamkan dan disinkronkan menjadi NIP masing-masing!');
    }

    public function inputAbsensi(Request $request, $kelas_id, $mapel_id)
    {
        $guru = auth()->user()->guru;
        $mapel = \App\Models\Mapel::findOrFail($mapel_id);
        $kelas = \App\Models\Kelas::findOrFail($kelas_id);
        $data_siswa = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama', 'asc')->get();
        
        // Tanggal default hari ini jika tidak dipilih
        $tanggal = $request->tanggal ?? date('Y-m-d');

        // Ambil data absensi yang sudah ada pada tanggal tersebut
        $absensi_existing = \App\Models\AbsensiSiswa::where('kelas_id', $kelas_id)
                            ->where('mapel_id', $mapel_id)
                            ->where('tanggal', $tanggal)
                            ->get()
                            ->keyBy('siswa_id');

        return view('guru.input_absensi', compact('guru', 'mapel', 'kelas', 'data_siswa', 'tanggal', 'absensi_existing'));
    }

    public function simpanAbsensi(Request $request, $kelas_id, $mapel_id)
    {
        $guru = auth()->user()->guru;
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array'
        ]);

        foreach ($request->status as $siswa_id => $status_kehadiran) {
            \App\Models\AbsensiSiswa::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'mapel_id' => $mapel_id,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'kelas_id' => $kelas_id,
                    'guru_id' => $guru->id,
                    'status' => $status_kehadiran
                ]
            );
        }

        return back()->with('success', 'Absensi tanggal ' . $request->tanggal . ' berhasil disimpan!');
    }

    public function downloadFormatNilai(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'kelas_id'       => 'nullable|exists:kelas,id',
            'mapel_id'       => 'nullable|exists:mapels,id',
        ]);

        $guru = \App\Models\Guru::where('user_id', auth()->id())->firstOrFail();
        $jenisUjian = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);

        // Ambil daftar kelas & mapel yang benar-benar diampu guru yang sedang login
        $queryPembelajaran = DB::table('pembelajarans')
            ->where('guru_id', $guru->id);

        if ($request->filled('kelas_id')) {
            $queryPembelajaran->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('mapel_id')) {
            $queryPembelajaran->where('mapel_id', $request->mapel_id);
        }

        $relasi = $queryPembelajaran->select('kelas_id', 'mapel_id')->distinct()->get();

        if ($relasi->isEmpty()) {
            return back()->with('error', 'Data kelas atau mata pelajaran tidak terdaftar pada akun mengajar Anda.');
        }

        $kelasMap = \App\Models\Kelas::whereIn('id', $relasi->pluck('kelas_id'))->get()->keyBy('id');
        $mapelMap = \App\Models\Mapel::whereIn('id', $relasi->pluck('mapel_id'))->get()->keyBy('id');

        $daftarTarget = collect();
        foreach ($relasi as $item) {
            $kelas = $kelasMap->get($item->kelas_id);
            $mapel = $mapelMap->get($item->mapel_id);
            if ($kelas && $mapel) {
                $daftarTarget->push(['kelas' => $kelas, 'mapel' => $mapel]);
            }
        }

        $daftarTarget = $daftarTarget->sortBy([
            fn($a, $b) => strcmp($a['kelas']->nama_kelas, $b['kelas']->nama_kelas),
            fn($a, $b) => strcmp($a['mapel']->nama_mapel, $b['mapel']->nama_mapel),
        ])->values();

        $slugJenis = Str::slug($jenisUjian->nama_jenis, '_');
        if ($daftarTarget->count() === 1) {
            $satu      = $daftarTarget->first();
            $slugKelas = Str::slug($satu['kelas']->nama_kelas, '_');
            $slugMapel = Str::slug($satu['mapel']->nama_mapel, '_');
            $namaFile  = "Format_Nilai_{$slugJenis}_{$slugKelas}_{$slugMapel}.xlsx";
        } else {
            $slugGuru = Str::slug($guru->nama, '_');
            $namaFile = "Format_Nilai_{$slugJenis}_{$slugGuru}_Semua_Kelas.xlsx";
        }

        return Excel::download(new FormatNilaiGuruExport($jenisUjian, $guru, $daftarTarget), $namaFile);
    }
    public function inputNilai(Request $request, $kelas_id, $mapel_id)
    {
        $mapel      = \App\Models\Mapel::findOrFail($mapel_id);
        $kelas      = \App\Models\Kelas::findOrFail($kelas_id);
        $data_jenis = \App\Models\JenisUjian::orderBy('id', 'asc')->get();

        $jenis_terpilih = $request->query('jenis_ujian_id') ?? ($data_jenis->first()->id ?? null);
        $jenisAktif     = $data_jenis->firstWhere('id', $jenis_terpilih) ?? $data_jenis->first();
        $jenis_terpilih = $jenisAktif->id ?? $jenis_terpilih;

        $namaJenisLower = strtolower(trim((string) ($jenisAktif->nama_jenis ?? '')));
        $is_sts         = (bool) preg_match('/(tengah semester|\bsts\b)/i', $namaJenisLower);
        $is_sas         = (bool) preg_match('/(akhir semester|\bsas\b)/i', $namaJenisLower);
        $is_sat         = (bool) preg_match('/(akhir tahun|\bsat\b)/i', $namaJenisLower);

        $data_siswa = \App\Models\Siswa::where('kelas_id', $kelas_id)
            ->orderBy('nama', 'asc')
            ->get();

        $siswaIds = $data_siswa->pluck('id');

        // Ambil nilai yang sudah ada pada jenis ujian aktif
        $nilai_existing = \App\Models\Nilai::where('mapel_id', $mapel_id)
            ->where('jenis_ujian_id', $jenis_terpilih)
            ->whereIn('siswa_id', $siswaIds)
            ->get()
            ->keyBy('siswa_id');

        // Cari jenis ujian STS padanan (STS Ganjil untuk SAS, STS Genap untuk SAT)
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
                $sts_existing    = \App\Models\Nilai::where('mapel_id', $mapel_id)
                    ->where('jenis_ujian_id', $jenisStsPadanan->id)
                    ->whereIn('siswa_id', $siswaIds)
                    ->get()
                    ->keyBy('siswa_id');
            }
        }

        // Ambil teks Materi TP 1-3 yang tersimpan agar tidak hilang saat reload
        $sampleNilai = $nilai_existing->first(function ($item) {
            return !empty($item->materi_tp1) || !empty($item->materi_tp2) || !empty($item->materi_tp3);
        }) ?? $nilai_existing->first();

        $materi_tp1 = $sampleNilai->materi_tp1 ?? '';
        $materi_tp2 = $sampleNilai->materi_tp2 ?? '';
        $materi_tp3 = $sampleNilai->materi_tp3 ?? '';

        return view('guru.input_nilai', compact(
            'kelas_id',
            'kelas',
            'mapel',
            'data_jenis',
            'jenis_terpilih',
            'jenisAktif',
            'is_sts',
            'is_sas',
            'is_sat',
            'label_kolom_sts',
            'nama_sumber_sts',
            'data_siswa',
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

        $jenisUjianId = $request->jenis_ujian_id;
        $jenisUjian   = \App\Models\JenisUjian::findOrFail($jenisUjianId);
        $namaLower    = strtolower(trim((string) $jenisUjian->nama_jenis));

        $isSts      = (bool) preg_match('/(tengah semester|\bsts\b)/i', $namaLower);
        $isSasOrSat = (bool) preg_match('/(akhir semester|\bsas\b|akhir tahun|\bsat\b)/i', $namaLower);

        $hasColSts      = \Illuminate\Support\Facades\Schema::hasColumn('nilais', 'nilai_sts');
        $hasColMateriTp = \Illuminate\Support\Facades\Schema::hasColumn('nilais', 'materi_tp1');

        $materiTp1 = trim((string) $request->input('materi_tp1', ''));
        $materiTp2 = trim((string) $request->input('materi_tp2', ''));
        $materiTp3 = trim((string) $request->input('materi_tp3', ''));

        DB::beginTransaction();
        try {
            foreach ($request->nilai as $siswaId => $row) {
                $s1       = isset($row['s1']) && $row['s1'] !== '' ? (float) $row['s1'] : 0;
                $s2       = isset($row['s2']) && $row['s2'] !== '' ? (float) $row['s2'] : 0;
                $s3       = isset($row['s3']) && $row['s3'] !== '' ? (float) $row['s3'] : 0;
                $nilaiSts = isset($row['nilai_sts']) && $row['nilai_sts'] !== '' ? (float) $row['nilai_sts'] : null;
                $ujian    = isset($row['ujian']) && $row['ujian'] !== '' ? (float) $row['ujian'] : 0;

                if ($isSts) {
                    $nilaiAkhir = round($ujian);
                } elseif ($isSasOrSat && $nilaiSts !== null) {
                    // Selaras dengan rumus Excel: rata-rata TP1, TP2, TP3, Nilai STS, dan Nilai Ujian
                    $komponen   = [$s1, $s2, $s3, $nilaiSts, $ujian];
                    $nilaiAkhir = round(array_sum($komponen) / count($komponen));
                } else {
                    $rataSumatif = ($s1 + $s2 + $s3) / 3;
                    $nilaiAkhir  = round(($rataSumatif + $ujian) / 2);
                }

                $dataUpdate = [
                    'sumatif_1'             => $s1,
                    'sumatif_2'             => $s2,
                    'sumatif_3'             => $s3,
                    'nilai_ujian'           => $ujian,
                    'nilai_akhir'           => $nilaiAkhir,
                    'deskripsi_tercapai'    => $row['deskripsi_tercapai'] ?? null,
                    'deskripsi_peningkatan' => $row['deskripsi_peningkatan'] ?? null,
                ];

                if ($hasColSts) {
                    $dataUpdate['nilai_sts'] = $isSasOrSat ? $nilaiSts : null;
                }

                if ($hasColMateriTp) {
                    $dataUpdate['materi_tp1'] = $materiTp1 !== '' ? $materiTp1 : null;
                    $dataUpdate['materi_tp2'] = $materiTp2 !== '' ? $materiTp2 : null;
                    $dataUpdate['materi_tp3'] = $materiTp3 !== '' ? $materiTp3 : null;
                }

                \App\Models\Nilai::updateOrCreate(
                    [
                        'siswa_id'       => $siswaId,
                        'mapel_id'       => $mapel_id,
                        'jenis_ujian_id' => $jenisUjianId,
                    ],
                    $dataUpdate
                );
            }

            DB::commit();

            return redirect(url("/guru/input-nilai/{$kelas_id}/{$mapel_id}?jenis_ujian_id={$jenisUjianId}"))
                ->with('success', 'Data nilai dan materi TP berhasil disimpan!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan nilai: ' . $e->getMessage());
        }
    }
}