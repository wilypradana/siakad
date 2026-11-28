<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujian;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\JenisUjian;
use App\Models\Guru;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JadwalUjianTemplateExport;
use App\Imports\JadwalUjianImport;

class UjianController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data_jenis = \App\Models\JenisUjian::all();
        $data_kelas = \App\Models\Kelas::all(); 
        $data_guru  = \App\Models\Guru::all(); 

        if ($user->role == 'admin') {
            $data_ujian = \App\Models\Ujian::with(['mapel', 'kelas', 'jenisUjian', 'guru'])->orderBy('created_at', 'desc')->get();
            $data_mapel = \App\Models\Mapel::all();
            $jadwal_kertas = \App\Models\JadwalUjianKertas::with(['kelas', 'jenisUjian'])
                                            ->orderBy('tanggal', 'asc')
                                            ->orderBy('jam_mulai', 'asc')
                                            ->get();
            
        } elseif ($user->role == 'guru') {
            $guru_id = \App\Models\Guru::where('user_id', $user->id)->value('id');
            if (!$guru_id) $guru_id = 0; 

            $data_ujian = \App\Models\Ujian::with(['mapel', 'kelas', 'jenisUjian', 'guru'])
                                           ->where('guru_id', $guru_id)
                                           ->orderBy('created_at', 'desc')
                                           ->get();

            
            $mapel_diampu_ids = DB::table('pembelajarans')
                                  ->where('guru_id', $guru_id)
                                  ->pluck('mapel_id')
                                  ->unique();

            $data_mapel = \App\Models\Mapel::whereIn('id', $mapel_diampu_ids)->get();
            
        }

        return view('admin.ujian.index', compact('data_ujian', 'data_jenis', 'data_kelas', 'data_mapel', 'data_guru','jadwal_kertas'));
    }

    public function storeJenis(Request $request)
    {
        $request->validate(['nama_jenis' => 'required']);
        JenisUjian::create($request->all());
        return back()->with('success', 'Jenis Ujian baru berhasil ditambahkan!');
    }

    public function store(Request $request)
    {
        // Validasi diperbarui untuk mengakomodasi metode ujian[cite: 6]
        $data = $request->validate([
            'judul_ujian' => 'required',
            'jenis_ujian_id' => 'required',
            'kelas_id' => 'required|array',
            'mapel_id' => 'required',
            'metode_ujian' => 'required|in:gform,cbt', 
            'link_gform' => 'nullable|url', // Tidak lagi required
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'durasi' => 'required|numeric|min:10',
            'guru_id' => 'nullable'
        ]);

        $guru_id = $request->guru_id;
        if (auth()->user()->role == 'guru') {
            $guru_id = \App\Models\Guru::where('user_id', auth()->id())->value('id');
        }

        // Paksa link_gform menjadi null jika metode yang dipilih adalah cbt
        $link_gform = $request->metode_ujian == 'cbt' ? null : $request->link_gform;

        foreach ($request->kelas_id as $kelas) {
            \App\Models\Ujian::create([
                'judul_ujian' => $request->judul_ujian,
                'jenis_ujian_id' => $request->jenis_ujian_id,
                'kelas_id' => $kelas,
                'mapel_id' => $request->mapel_id,
                'metode_ujian' => $request->metode_ujian,
                'link_gform' => $link_gform, // Variabel yang sudah difilter
                'waktu_mulai' => $request->waktu_mulai,
                'waktu_selesai' => $request->waktu_selesai,
                'durasi' => $request->durasi,
                'guru_id' => $guru_id
            ]);
        }

        return back()->with('success', 'Jadwal Ujian berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        // Validasi diperbarui[cite: 6]
        $data = $request->validate([
            'judul_ujian' => 'required',
            'jenis_ujian_id' => 'required',
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'metode_ujian' => 'required|in:gform,cbt',
            'link_gform' => 'nullable|url', // Tidak lagi required
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'durasi' => 'required|numeric|min:10',
            'guru_id' => 'nullable'
        ]);

        $ujian = Ujian::findOrFail($id);
        
        if (auth()->user()->role == 'guru') {
            $guru_id = \App\Models\Guru::where('user_id', auth()->id())->value('id');
            if ($ujian->guru_id != $guru_id) {
                return back()->with('error', 'Anda tidak berhak mengedit ujian ini.');
            }
        }

        // Hapus link_gform jika guru mengubah metode dari gform menjadi cbt
        $link_gform = $request->metode_ujian == 'cbt' ? null : $request->link_gform;

        $ujian->update([
            'judul_ujian' => $request->judul_ujian,
            'jenis_ujian_id' => $request->jenis_ujian_id,
            'kelas_id' => $request->kelas_id,
            'mapel_id' => $request->mapel_id,
            'metode_ujian' => $request->metode_ujian,
            'link_gform' => $link_gform,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'durasi' => $request->durasi,
            'guru_id' => $request->guru_id ?? $ujian->guru_id
        ]);
        
        return back()->with('success', 'Jadwal Ujian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Ujian::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal ujian berhasil dihapus!');
    }

    public function updateJenis(Request $request, $id)
    {
        $request->validate(['nama_jenis' => 'required']);
        JenisUjian::findOrFail($id)->update($request->all());
        return back()->with('success', 'Jenis Ujian berhasil diperbarui!');
    }

    public function destroyJenis($id)
    {
        \App\Models\JenisUjian::findOrFail($id)->delete();
        return back()->with('success', 'Jenis ujian berhasil dihapus!');
    }

    public function resetStatusUjian(Request $request, $ujian_id)
    {
        $request->validate(['siswa_id' => 'required']);

        // 1. Hapus status selesai & nilai akhir di dashboard
        DB::table('hasil_ujians')
            ->where('ujian_id', $ujian_id)
            ->where('siswa_id', $request->siswa_id)
            ->delete();

        // 2. Hapus rekam jejak jawaban (khusus jika metode CBT)
        DB::table('jawaban_siswas')
            ->where('ujian_id', $ujian_id)
            ->where('siswa_id', $request->siswa_id)
            ->delete();

        // 3. (Opsional) Hapus tabel lama untuk berjaga-jaga
        DB::table('ujian_siswas')
            ->where('ujian_id', $ujian_id)
            ->where('siswa_id', $request->siswa_id)
            ->delete();

        return back()->with('success', 'Akses ujian berhasil di-reset. Siswa kini bisa mengerjakan ulang dari awal!');
    }

    public function bulkDelete(Request $request)
    {
        if ($request->ids) {
            \App\Models\Ujian::whereIn('id', $request->ids)->delete();
            return back()->with('success', count($request->ids) . ' Jadwal ujian berhasil dihapus sekaligus!');
        }
        return back()->with('error', 'Pilih minimal satu jadwal ujian untuk dihapus!');
    }

    public function getKelasByMapel(Request $request)
    {
        $mapel_id = $request->mapel_id;
        $user = auth()->user();

        if ($user->role == 'admin') {
            $kelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        } else {
            $guru_id = \App\Models\Guru::where('user_id', $user->id)->value('id');
            $kelas = \App\Models\Kelas::whereIn('id', function($query) use ($guru_id, $mapel_id) {
                $query->select('kelas_id')
                      ->from('pembelajarans')
                      ->where('guru_id', $guru_id)
                      ->where('mapel_id', $mapel_id);
            })->orderBy('nama_kelas', 'asc')->get();
        }

        return response()->json($kelas);
    }

    public function hasilUjian($id)
    {
        // Ambil data ujian beserta relasi mapel dan kelas
        $ujian = \App\Models\Ujian::with(['mapel', 'kelas'])->findOrFail($id);
        
        // Ambil daftar seluruh siswa di kelas tersebut
        $siswas = \App\Models\Siswa::where('kelas_id', $ujian->kelas_id)->orderBy('nama', 'asc')->get();
        
        // Ambil data hasil ujian dari database, lalu jadikan array dengan key siswa_id agar mudah dicocokkan
        $hasil = \App\Models\HasilUjian::where('ujian_id', $id)->get()->keyBy('siswa_id');

        return view('admin.ujian.hasil', compact('ujian', 'siswas', 'hasil'));
    }
    
    public function toggleStatus($id)
    {
        $ujian = \App\Models\Ujian::findOrFail($id);
        $ujian->is_active = !$ujian->is_active; // Membalikkan status 0/1
        $ujian->save();
        
        $pesan = $ujian->is_active ? 'Akses ujian DIBUKA! Siswa sekarang bisa masuk.' : 'Akses ujian DITUTUP (Dikunci)!';
        return back()->with('success', $pesan);
    }

    public function bulkToggle(Request $request)
    {
        if (!$request->ids) {
            return back()->with('error', 'Pilih minimal satu jadwal ujian dengan mencentang kotaknya!');
        }

        // Ambil status dari parameter URL (1 untuk Buka, 0 untuk Tutup)
        $status = $request->query('status'); 

        \App\Models\Ujian::whereIn('id', $request->ids)->update(['is_active' => $status]);

        $kata = $status == 1 ? 'DIBUKA' : 'DITUTUP';
        return back()->with('success', count($request->ids) . " jadwal ujian berhasil $kata serentak!");
    }

    public function resetSemua($ujian_id)
    {
        // 1. Hapus semua data hasil ujian
        DB::table('hasil_ujians')->where('ujian_id', $ujian_id)->delete();
        // 2. Hapus rekam jejak klik jawaban CBT
        DB::table('jawaban_siswas')->where('ujian_id', $ujian_id)->delete();
        // 3. (Opsional) Bersihkan jejak ujian siswas
        DB::table('ujian_siswas')->where('ujian_id', $ujian_id)->delete();

        return back()->with('success', 'Seluruh data ujian berhasil di-reset. Semua siswa di kelas ini kembali berstatus Belum Mengerjakan!');
    }

    public function tutupPaksa($ujian_id)
    {
        $ujian = \App\Models\Ujian::findOrFail($ujian_id);
        $siswas = \App\Models\Siswa::where('kelas_id', $ujian->kelas_id)->get();
$total_soal = $ujian->soals()->count();
        $hitung_ditutup = 0;

        if ($ujian->metode_ujian == 'cbt' && $total_soal > 0) {
            foreach ($siswas as $siswa) {
                // Cek apakah siswa belum submit (belum punya nilai akhir)
                $sudah_selesai = \App\Models\HasilUjian::where('ujian_id', $ujian_id)
                                    ->where('siswa_id', $siswa->id)->exists();

                if (!$sudah_selesai) {
                    // Tarik paksa jawaban yang ada dan hitung nilainya
                    $jumlah_benar = \App\Models\JawabanSiswa::where('ujian_id', $ujian_id)
                                        ->where('siswa_id', $siswa->id)
                                        ->where('is_benar', 1)->count();
                                        
                    $jumlah_dijawab = \App\Models\JawabanSiswa::where('ujian_id', $ujian_id)
                                        ->where('siswa_id', $siswa->id)->count();

                    $jumlah_salah = $jumlah_dijawab - $jumlah_benar;
                    $nilai_akhir = ($jumlah_benar / $total_soal) * 100;

                    \App\Models\HasilUjian::create([
                        'ujian_id' => $ujian_id, 
                        'siswa_id' => $siswa->id,
                        'jumlah_benar'  => $jumlah_benar,
                        'jumlah_salah'  => $jumlah_salah,
                        'nilai_akhir'   => round($nilai_akhir)
                    ]);
                    $hitung_ditutup++;
                }
            }
        }

        // Kunci (gembok) portal ujian ini dari dashboard
        $ujian->update(['is_active' => 0]);

        return back()->with('success', "Ujian berhasil ditutup paksa! Sebanyak $hitung_ditutup siswa yang masih terjebak/belum klik Selesai telah dinilai secara otomatis.");
    }

    public function syncNilaiRapor($id)
    {
        $ujian = \App\Models\Ujian::findOrFail($id);
        $hasilUjian = \App\Models\HasilUjian::where('ujian_id', $id)->get();

        if ($hasilUjian->isEmpty()) {
            return back()->with('error', 'Belum ada nilai ujian yang selesai dikerjakan untuk disinkronkan.');
        }

        $jumlahTersinkron = 0;

        foreach ($hasilUjian as $hasil) {
            // Cari data nilai rapor yang mungkin sudah diisi TP-nya oleh guru
            $nilaiExisting = \App\Models\Nilai::where('siswa_id', $hasil->siswa_id)
                ->where('mapel_id', $ujian->mapel_id)
                ->where('jenis_ujian_id', $ujian->jenis_ujian_id)
                ->first();

            $s1 = $nilaiExisting->sumatif_1 ?? 0;
            $s2 = $nilaiExisting->sumatif_2 ?? 0;
            $s3 = $nilaiExisting->sumatif_3 ?? 0;
            $nilaiUjianBaru = $hasil->nilai_akhir;

            // Hitung ulang Nilai Akhir Rapor sesuai rumus Kurikulum Merdeka
            $rataSumatif = ($s1 + $s2 + $s3) / 3;
            $nilaiAkhirRapor = round(($rataSumatif + $nilaiUjianBaru) / 2);

            \App\Models\Nilai::updateOrCreate(
                [
                    'siswa_id'       => $hasil->siswa_id,
                    'mapel_id'       => $ujian->mapel_id,
                    'jenis_ujian_id' => $ujian->jenis_ujian_id,
                ],
                [
                    'sumatif_1'   => $s1,
                    'sumatif_2'   => $s2,
                    'sumatif_3'   => $s3,
                    'nilai_ujian' => $nilaiUjianBaru,
                    'nilai_akhir' => $nilaiAkhirRapor,
                ]
            );

            $jumlahTersinkron++;
        }

        return back()->with('success', "Berhasil menyinkronkan {$jumlahTersinkron} nilai siswa ke kolom Nilai Ujian (Rapor)!");
    }

    public function downloadTemplateJadwal()
    {
        return Excel::download(new JadwalUjianTemplateExport, 'Template_Jadwal_Ujian_Kertas.xlsx');
    }

    public function importJadwal(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'file_excel'     => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $timpa = $request->boolean('timpa_jadwal', true);
        $import = new JadwalUjianImport($request->jenis_ujian_id, $timpa);
        Excel::import($import, $request->file('file_excel'));

        $pesan = "Berhasil mengimpor {$import->berhasil} baris jadwal ujian kertas!";
        if (count($import->gagal) > 0) {
            $detailError = implode(' | ', array_slice($import->gagal, 0, 5));
            return back()->with('warning', "{$pesan} Baris dilewati: {$detailError}");
        }

        return back()->with('success', $pesan);
    }

    public function updateJadwalKertas(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required',
            'nama_mapel'  => 'required|string|max:255',
            'ruang'       => 'nullable|string|max:100',
        ]);

        $jadwal = \App\Models\JadwalUjianKertas::findOrFail($id);
        $jadwal->update([
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'nama_mapel'  => $request->nama_mapel,
            'ruang'       => $request->ruang,
        ]);

        return back()->with('success', 'Baris jadwal ujian kertas berhasil diperbarui!');
    }

    public function destroyJadwalKertas($id)
    {
        \App\Models\JadwalUjianKertas::destroy($id);
        return back()->with('success', 'Baris jadwal ujian kertas berhasil dihapus!');
    }

    public function hapusJadwalKertasPerKelas(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required',
            'kelas_id'       => 'required',
        ]);

        $query = \App\Models\JadwalUjianKertas::query();

        if ($request->jenis_ujian_id !== 'all') {
            $query->where('jenis_ujian_id', $request->jenis_ujian_id);
        }

        if ($request->kelas_id !== 'all') {
            $query->where('kelas_id', $request->kelas_id);
        }

        $jumlah = $query->delete();

        return back()->with('success', "Berhasil menghapus {$jumlah} baris jadwal ujian kertas!");
    }
    public function cetakJadwalPanitia(Request $request)
    {
        $request->validate([
            'jenis_ujian_id'  => 'required|exists:jenis_ujians,id',
            'filter_kelompok' => 'required|string',
        ]);

        $jenisUjian = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);
        $filter = $request->filter_kelompok;

        $queryKelas = \App\Models\Kelas::select('kelas.*')
            ->selectSub(function ($q) {
                $q->from('siswas')->whereColumn('siswas.kelas_id', 'kelas.id')->selectRaw('count(*)');
            }, 'siswas_count')
            ->orderBy('nama_kelas', 'asc');

        // Helper kondisi jenjang SMA vs SMK
        $filterJenjangSma = function ($q) {
            $q->where('nama_kelas', 'LIKE', '%SMA%')
              ->orWhere('nama_kelas', 'LIKE', '%MIPA%')
              ->orWhere('nama_kelas', 'LIKE', '%IPS%')
              ->orWhere('nama_kelas', 'LIKE', '%FASE E%');
        };

        $filterJenjangSmk = function ($q) {
            $q->where('nama_kelas', 'NOT LIKE', '%SMA%')
              ->where('nama_kelas', 'NOT LIKE', '%MIPA%')
              ->where('nama_kelas', 'NOT LIKE', '%IPS%')
              ->where('nama_kelas', 'NOT LIKE', '%FASE E%');
        };

        // Helper kondisi tingkat 10, 11, 12
        $filterTingkat = function ($q, $angka, $romawi) {
            $q->where('nama_kelas', 'LIKE', "{$angka} %")
              ->orWhere('nama_kelas', 'LIKE', "{$angka}-%")
              ->orWhere('nama_kelas', 'LIKE', "{$romawi} %")
              ->orWhere('nama_kelas', 'LIKE', "{$romawi}-%");
        };

        switch ($filter) {
            case '10_smk':
                $queryKelas->where(fn($q) => $filterTingkat($q, '10', 'X'))->where($filterJenjangSmk);
                $labelKelompok = 'SMK — TINGKAT X (KELAS 10)';
                break;
            case '11_smk':
                $queryKelas->where(fn($q) => $filterTingkat($q, '11', 'XI'))->where($filterJenjangSmk);
                $labelKelompok = 'SMK — TINGKAT XI (KELAS 11)';
                break;
            case '12_smk':
                $queryKelas->where(fn($q) => $filterTingkat($q, '12', 'XII'))->where($filterJenjangSmk);
                $labelKelompok = 'SMK — TINGKAT XII (KELAS 12)';
                break;
            case '10_sma':
                $queryKelas->where(fn($q) => $filterTingkat($q, '10', 'X'))->where($filterJenjangSma);
                $labelKelompok = 'SMA — TINGKAT X (KELAS 10)';
                break;
            case '11_sma':
                $queryKelas->where(fn($q) => $filterTingkat($q, '11', 'XI'))->where($filterJenjangSma);
                $labelKelompok = 'SMA — TINGKAT XI (KELAS 11)';
                break;
            case '12_sma':
                $queryKelas->where(fn($q) => $filterTingkat($q, '12', 'XII'))->where($filterJenjangSma);
                $labelKelompok = 'SMA — TINGKAT XII (KELAS 12)';
                break;
            case 'sma_all':
                $queryKelas->where($filterJenjangSma);
                $labelKelompok = 'SEMUA TINGKAT SMA (KELAS 10, 11, 12)';
                break;
            case 'smk_all':
                $queryKelas->where($filterJenjangSmk);
                $labelKelompok = 'SEMUA TINGKAT SMK (KELAS 10, 11, 12)';
                break;
            default:
                $labelKelompok = 'SEMUA KELAS (SMA & SMK)';
                break;
        }

        $daftarKelas = $queryKelas->get();
        $kelasIds = $daftarKelas->pluck('id');

        $semuaJadwal = \App\Models\JadwalUjianKertas::where('jenis_ujian_id', $jenisUjian->id)
            ->whereIn('kelas_id', $kelasIds)
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $slotWaktu = [];
        $matriksJadwal = [];

        foreach ($semuaJadwal as $item) {
            $keySlot = $item->tanggal . '|' . substr($item->jam_mulai, 0, 5) . '|' . substr($item->jam_selesai, 0, 5);
            if (!isset($slotWaktu[$keySlot])) {
                $slotWaktu[$keySlot] = [
                    'tanggal'     => $item->tanggal,
                    'jam_mulai'   => substr($item->jam_mulai, 0, 5),
                    'jam_selesai' => substr($item->jam_selesai, 0, 5),
                ];
            }
            $matriksJadwal[$keySlot][$item->kelas_id] = $item;
        }

        ksort($slotWaktu);

        return view('admin.ujian.cetak_jadwal_panitia', compact(
            'jenisUjian',
            'filter',
            'labelKelompok',
            'daftarKelas',
            'slotWaktu',
            'matriksJadwal'
        ));
    }

    public function getSiswaByKelas($kelas_id)
    {
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)
            ->orderBy('nama', 'asc')
            ->get(['id', 'nama', 'nis']);

        return response()->json($siswas);
    }

    public function getJadwalKertasByKelas(Request $request, $kelas_id)
    {
        $query = \App\Models\JadwalUjianKertas::where('kelas_id', $kelas_id)
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc');

        if ($request->filled('jenis_ujian_id')) {
            $query->where('jenis_ujian_id', $request->jenis_ujian_id);
        }

        return response()->json($query->get(['id', 'tanggal', 'jam_mulai', 'jam_selesai', 'nama_mapel', 'kode_mapel', 'ruang']));
    }

    public function cetakDaftarHadir(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'kelas_id'       => 'required',
        ]);

        $jenisUjian = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);
        $targetKelas = $request->kelas_id;

        // 1. Ambil daftar kelas sesuai pilihan tanpa bergantung pada relasi siswas()
        $queryKelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc');

        if ($targetKelas === 'sma') {
            $queryKelas->where(function ($q) {
                $q->where('nama_kelas', 'LIKE', '%SMA%')
                  ->orWhere('nama_kelas', 'LIKE', '%MIPA%')
                  ->orWhere('nama_kelas', 'LIKE', '%IPS%')
                  ->orWhere('nama_kelas', 'LIKE', '%FASE E%');
            });
        } elseif ($targetKelas === 'smk') {
            $queryKelas->where(function ($q) {
                $q->where('nama_kelas', 'NOT LIKE', '%SMA%')
                  ->where('nama_kelas', 'NOT LIKE', '%MIPA%')
                  ->where('nama_kelas', 'NOT LIKE', '%IPS%')
                  ->where('nama_kelas', 'NOT LIKE', '%FASE E%');
            });
        } elseif ($targetKelas !== 'all') {
            $queryKelas->where('id', $targetKelas);
        }

        $daftarKelas = $queryKelas->get();

        // 2. Cek apakah memilih 1 jadwal spesifik (hanya berlaku jika pilih 1 kelas)
        $jadwalTerpilih = ($targetKelas !== 'all' && $targetKelas !== 'sma' && $targetKelas !== 'smk' && $request->filled('jadwal_kertas_id'))
            ? \App\Models\JadwalUjianKertas::find($request->jadwal_kertas_id)
            : null;

        \Carbon\Carbon::setLocale('id');

        $daftarHalaman = $daftarKelas->map(function ($kelas) use ($jadwalTerpilih) {
            // Query langsung ke model Siswa berdasarkan kelas_id
            $dataSiswa = \App\Models\Siswa::where('kelas_id', $kelas->id)
                ->orderBy('nama', 'asc')
                ->get();

            $namaMapel = $jadwalTerpilih ? $jadwalTerpilih->nama_mapel : '........................................';
            $kodeMapel = $jadwalTerpilih->kode_mapel ?? '';
            $ruangUjian = ($jadwalTerpilih && $jadwalTerpilih->ruang && !str_starts_with($jadwalTerpilih->ruang, '='))
                ? $jadwalTerpilih->ruang
                : ('Ruang ' . $kelas->nama_kelas);

            $hariTanggal = $jadwalTerpilih
                ? \Carbon\Carbon::parse($jadwalTerpilih->tanggal)->translatedFormat('l, d F Y')
                : '........................................';
            $waktuUjian = $jadwalTerpilih
                ? (substr($jadwalTerpilih->jam_mulai, 0, 5) . ' - ' . substr($jadwalTerpilih->jam_selesai, 0, 5) . ' WIB')
                : '........................';

            return [
                'kelas'       => $kelas,
                'data_siswa'  => $dataSiswa,
                'namaMapel'   => $namaMapel,
                'kodeMapel'   => $kodeMapel,
                'ruangUjian'  => $ruangUjian,
                'hariTanggal' => $hariTanggal,
                'waktuUjian'  => $waktuUjian,
            ];
        });

        $namaPengawas = $request->nama_pengawas ?: '........................................';

        return view('admin.ujian.cetak_daftar_hadir', compact(
            'jenisUjian',
            'daftarHalaman',
            'namaPengawas'
        ));
    }

    public function cetakLabelRuang(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'kelas_id'       => 'required',
        ]);

        $jenisUjian = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);
        $targetKelas = $request->kelas_id;

        $queryKelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc');

        if ($targetKelas === 'sma') {
            $queryKelas->where(function ($q) {
                $q->where('nama_kelas', 'LIKE', '%SMA%')
                  ->orWhere('nama_kelas', 'LIKE', '%MIPA%')
                  ->orWhere('nama_kelas', 'LIKE', '%IPS%')
                  ->orWhere('nama_kelas', 'LIKE', '%FASE E%');
            });
        } elseif ($targetKelas === 'smk') {
            $queryKelas->where(function ($q) {
                $q->where('nama_kelas', 'NOT LIKE', '%SMA%')
                  ->where('nama_kelas', 'NOT LIKE', '%MIPA%')
                  ->where('nama_kelas', 'NOT LIKE', '%IPS%')
                  ->where('nama_kelas', 'NOT LIKE', '%FASE E%');
            });
        } elseif ($targetKelas !== 'all') {
            $queryKelas->where('id', $targetKelas);
        }

        $daftarKelas = $queryKelas->get();

        $daftarRuang = $daftarKelas->map(function ($kelas, $index) use ($jenisUjian) {
            $siswas = \App\Models\Siswa::where('kelas_id', $kelas->id)
                ->orderBy('nis', 'asc')
                ->get();

            // Ambil nama ruang dari jadwal kertas jika ada, jika tidak pakai default "RUANG {NAMA_KELAS}"
            $jadwalSample = \App\Models\JadwalUjianKertas::where('jenis_ujian_id', $jenisUjian->id)
                ->where('kelas_id', $kelas->id)
                ->first();

            $namaRuang = ($jadwalSample && $jadwalSample->ruang && !str_starts_with($jadwalSample->ruang, '='))
                ? $jadwalSample->ruang
                : ('RUANG ' . $kelas->nama_kelas);

            return [
                'nomor_urut'  => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'kelas'       => $kelas,
                'nama_ruang'  => strtoupper($namaRuang),
                'jumlah'      => $siswas->count(),
                'nis_awal'    => $siswas->first()->nis ?? '-',
                'nis_akhir'   => $siswas->last()->nis ?? '-',
            ];
        });

        return view('admin.ujian.cetak_label_ruang', compact('jenisUjian', 'daftarRuang'));
    }

    public function cetakTataTertib(Request $request)
    {
        $request->validate([
            'jenis_ujian_id' => 'required|exists:jenis_ujians,id',
            'jenjang'        => 'required|in:sma,smk,gabungan',
            'target_tatib'   => 'required|in:peserta,pengawas,semua',
            'mode_ujian'     => 'required|in:offline,cbt',
        ]);

        $jenisUjian  = \App\Models\JenisUjian::findOrFail($request->jenis_ujian_id);
        $jenjang     = $request->jenjang;
        $targetTatib = $request->target_tatib;
        $modeUjian   = $request->mode_ujian;

        return view('admin.ujian.cetak_tata_tertib', compact(
            'jenisUjian',
            'jenjang',
            'targetTatib',
            'modeUjian'
        ));
    }

    public function storeJadwalKertas(Request $request)
{
    $request->validate([
        'jenis_ujian_id' => 'required',
        'nama_mapel'     => 'required|string|max:150',
        'tanggal'        => 'required|date',
        'jam_mulai'      => 'required',
        'jam_selesai'    => 'required',
        'ruang'          => 'nullable|string|max:100',
        'kelas_ids'      => 'required|array|min:1',
    ]);

    foreach ($request->kelas_ids as $kelasId) {
        \App\Models\JadwalUjianKertas::create([
            'jenis_ujian_id' => $request->jenis_ujian_id,
            'kelas_id'       => $kelasId,
            'nama_mapel'     => strtoupper(trim($request->nama_mapel)),
            'tanggal'        => $request->tanggal,
            'jam_mulai'      => $request->jam_mulai,
            'jam_selesai'    => $request->jam_selesai,
            'ruang'          => $request->ruang,
        ]);
    }

    return back()->with('success', 'Jadwal ujian kertas berhasil ditambahkan untuk ' . count($request->kelas_ids) . ' kelas.');
}
    
}