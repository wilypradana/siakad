<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Exception;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas');

        // Filter berdasarkan request kelas_id
        if ($request->filled('filter_kelas')) {
            $query->where('kelas_id', $request->filter_kelas);
        }

        // Angka 50 menunjukkan jumlah data maksimal yang tampil per halaman
        $data_siswa = $query->paginate(50)->withQueryString();
        
        $data_kelas = Kelas::all();
        
        return view('admin.siswa.index', compact('data_siswa', 'data_kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            DB::beginTransaction();
            $user = User::create([
                'name' => $request->nama,
                'username' => $request->nis,
                'email' => $request->nis . '@siswa.com',
                // Password diubah menjadi otomatis menggunakan NIS
                'password' => Hash::make($request->nis),
                'role' => 'siswa',
            ]);

            $nama_foto = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $nama_foto = time() . '_' . $request->nis . '.' . $file->getClientOriginalExtension();
                
                // Perintah ini akan memaksa file masuk ke storage/app/public/siswa
                $file->storeAs('siswa', $nama_foto, 'public'); 
            }

            Siswa::create([
                'user_id'       => $user->id,
                'kelas_id'      => $request->kelas_id,
                'nis'           => $request->nis,
                'nama'          => $request->nama,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_hp'         => $request->no_hp,
                'nama_ortu'     => $request->nama_ortu,
                'alamat'        => $request->alamat,
                'foto'          => $nama_foto,
                'status'        => 'aktif',
                'status_bayar'  => 0,    
                'nomor_kartu'   => ''
            ]);

            DB::commit();
            return back()->with('success', 'Data Siswa berhasil ditambahkan!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal simpan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $siswa = Siswa::findOrFail($id);
            
            // Cek ketersediaan user sebelum update untuk menghindari error
            if ($siswa->user) {
                $siswa->user->update(['name' => $request->nama]);
            }

            $nama_foto = $siswa->foto;
            if ($request->hasFile('foto')) {
                // Perbaikan path saat menghapus foto lama
                if ($siswa->foto && Storage::disk('public')->exists('siswa/' . $siswa->foto)) {
                    Storage::disk('public')->delete('siswa/' . $siswa->foto);
                }
                $file = $request->file('foto');
                $nama_foto = time() . '_' . $siswa->nis . '.' . $file->getClientOriginalExtension();
                $file->storeAs('siswa', $nama_foto, 'public'); 
            }

            // Mempertahankan data lama jika input kosong atau belum ada di form
            $siswa->update([
                'kelas_id'      => $request->kelas_id,
                'nama'          => $request->nama,
                'tempat_lahir'  => $request->has('tempat_lahir') ? ($request->tempat_lahir ?? $siswa->tempat_lahir) : $siswa->tempat_lahir,
                'tanggal_lahir' => $request->has('tanggal_lahir') ? ($request->tanggal_lahir ?? $siswa->tanggal_lahir) : $siswa->tanggal_lahir,
                'no_hp'         => $request->no_hp ?? $siswa->no_hp,
                'nama_ortu'     => $request->nama_ortu ?? $siswa->nama_ortu,
                'alamat'        => $request->alamat ?? $siswa->alamat,
                'status'        => $request->status ?? $siswa->status,
                'foto'          => $nama_foto
            ]);

            DB::commit();
            return back()->with('success', 'Data siswa berhasil diupdate!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $siswa = Siswa::findOrFail($id);

            // 1. Simpan ID user sebelum data siswa dihapus
            $user_id = $siswa->user_id;

            // 2. Hapus file fisik dengan menyebutkan DISK-nya secara spesifik
            if ($siswa->foto) {
                if (Storage::disk('public')->exists('siswa/' . $siswa->foto)) {
                    Storage::disk('public')->delete('siswa/' . $siswa->foto);
                }
            }

            // 3. Hapus data siswa di tabel siswas
            $siswa->delete();

            // 4. Hapus juga data akun login di tabel users
            if ($user_id) {
                User::where('id', $user_id)->delete();
            }

            DB::commit();
            return back()->with('success', 'Data siswa beserta akun login berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
            'kelas_id' => 'required' 
        ]);

        $kelas_id_terpilih = $request->kelas_id;

        if ($request->hasFile('file')) {
            $fileData = fopen($request->file('file')->getPathname(), 'r');
            fgetcsv($fileData); 

            // MULAI TRANSAKSI DATABASE 
            DB::beginTransaction();

            try {
                while (($row = fgetcsv($fileData, 1000, ",")) !== false) {
                    if (count($row) == 1 && strpos($row[0], ';') !== false) {
                        $row = explode(';', $row[0]);
                    }

                    if (isset($row[0]) && isset($row[1]) && trim($row[0]) != '') {
                        $nis = trim($row[0]);
                        $nama = trim($row[1]);

                        $user = User::firstOrCreate(
                            ['username' => $nis], 
                            [
                                'name'     => $nama,
                                'email'    => $nis . '@smk.com', 
                                'password' => bcrypt($nis), 
                                'role'     => 'siswa'
                            ]
                        );

                        Siswa::updateOrCreate(
                            ['nis' => $nis], 
                            [
                                'nama'         => $nama,
                                'kelas_id'     => $kelas_id_terpilih,
                                'user_id'      => $user->id,
                                'status_bayar' => 0,
                                'nomor_kartu'  => ''
                            ]
                        );
                    }
                }
                
                // SIMPAN KE DATABASE SEKALIGUS
                DB::commit();
                
            } catch (\Exception $e) {
                // BATALKAN JIKA ADA ERROR
                DB::rollBack();
                fclose($fileData);
                return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }

            fclose($fileData);
        }
        
        return back()->with('success', 'Data Siswa dan Akun Login berhasil dibuat!');
    }

    public function export()
    {
        // 1. Nama file saat di-download
        $nama_file = 'Data_Siswa_SMK_Mulia_Buana.csv';
        
        // 2. Ambil semua data siswa (urutkan berdasarkan kelas dan nama)
        $data_siswa = Siswa::with('kelas')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->orderBy('kelas.nama_kelas', 'asc')
            ->orderBy('siswas.nama', 'asc')
            ->select('siswas.*')
            ->get();

        // 3. Atur format agar browser tahu ini file CSV yang harus didownload
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$nama_file",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        // 4. Proses penulisan baris per baris ke dalam file
        $callback = function() use($data_siswa) {
            $file = fopen('php://output', 'w');
            
            // Tulis baris Judul (Header) di baris pertama Excel
            fputcsv($file, array('NIS', 'Nama Lengkap Siswa', 'Kelas'));

            // Looping data siswa dari database
            foreach ($data_siswa as $siswa) {
                fputcsv($file, array(
                    $siswa->nis, 
                    $siswa->nama, 
                    $siswa->kelas ? $siswa->kelas->nama_kelas : 'Belum Ada Kelas'
                ));
            }

            fclose($file);
        };

        // 5. Lempar file ke browser untuk di-download
        return response()->stream($callback, 200, $headers);
    }

    public function bulkDelete(Request $request)
    {
        // Cek apakah ada ID yang dikirim dari checkbox
        if ($request->ids) {
            
            // Tambahan kode untuk menghapus User ID dari bulk delete
            $siswas = Siswa::whereIn('id', $request->ids)->get();
            $userIds = $siswas->pluck('user_id')->filter()->toArray();

            // Hapus semua siswa yang dipilih
            Siswa::whereIn('id', $request->ids)->delete();
            
            // Hapus semua user yang terasosiasi
            if (!empty($userIds)) {
                User::whereIn('id', $userIds)->delete();
            }
            
            return back()->with('success', count($request->ids) . ' data siswa beserta akun login berhasil dihapus sekaligus!');
        }

        return back()->with('error', 'Pilih minimal satu siswa untuk dihapus!');
    }

    public function tandaiLunas($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // Generate Kode Unik: MB-ABCDE
        $kodeUnik = "MB" . "-" . strtoupper(Str::random(5));
        
        $siswa->update([
            'status_bayar' => 1,
            'nomor_kartu' => $kodeUnik
        ]);

        return back()->with('success', 'Pembayaran Lunas! Kode Kartu: ' . $kodeUnik);
    }

    public function batalLunas($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // Gunakan petik kosong '' sebagai pengganti null agar tidak error NOT NULL
        $siswa->update([
            'status_bayar' => 0,
            'nomor_kartu' => '' 
        ]);

        return back()->with('success', 'Status pembayaran ' . $siswa->nama . ' berhasil dibatalkan.');
    }

    public function cetakMassal(Request $request)
    {
        $ids = explode(',', $request->ids);
        $jenis_cetak = $request->query('jenis', 'semua');
        
        $query = Siswa::with('kelas')->whereIn('id', $ids);

        // Jika opsi yang dipilih adalah 'lunas', aktifkan filter status_bayar
        if ($jenis_cetak == 'lunas') {
            $query->where('status_bayar', 1);
        }

        $data_siswa = $query->get();

        if ($data_siswa->isEmpty()) {
            return "Gagal: Tidak ada data siswa yang sesuai untuk dicetak (Mungkin yang Anda pilih belum lunas).";
        }

        return view('admin.siswa.cetak_massal', compact('data_siswa'));
    }

    public function bulkLunas(Request $request)
    {
        if ($request->ids) {
            $siswas = Siswa::whereIn('id', $request->ids)->get();
            $jumlah_terupdate = 0;

            foreach ($siswas as $siswa) {
                // Hanya proses yang belum lunas
                if ($siswa->status_bayar == 0) {
                    $kodeUnik = "MB" . "-" . strtoupper(Str::random(5));
                    $siswa->update([
                        'status_bayar' => 1,
                        'nomor_kartu' => $kodeUnik
                    ]);
                    $jumlah_terupdate++;
                }
            }

            return back()->with('success', $jumlah_terupdate . ' data siswa berhasil ditandai lunas secara massal!');
        }

        return back()->with('error', 'Pilih minimal satu siswa!');
    }

    // Sinkronisasi seluruh password siswa lama menjadi NIS
    public function syncPasswordToNis()
    {
        $semua_siswa = Siswa::with('user')->get();
        $jumlah_terupdate = 0;

        foreach ($semua_siswa as $siswa) {
            if ($siswa->user) {
                $siswa->user->update([
                    'password' => Hash::make($siswa->nis)
                ]);
                $jumlah_terupdate++;
            }
        }

        return back()->with('success', $jumlah_terupdate . ' password siswa berhasil disinkronkan menjadi NIS masing-masing!');
    }

    /**
     * Halaman Edit Profil & Foto Mandiri Siswa
     */
    public function profil()
    {
        $siswa = $this->getSiswaLogin();
        $siswa->foto_resolved = $this->resolveFotoSiswa($siswa);

        return view('siswa.profil', compact('siswa'));
    }

    /**
     * Simpan Perubahan Profil & Foto Mandiri Siswa
     */
    public function updateProfil(Request $request)
    {
        $user  = auth()->user();
        $siswa = $this->getSiswaLogin();

        $request->validate([
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date|before:today',
            'no_hp'         => 'nullable|string|max:20',
            'nama_ortu'     => 'nullable|string|max:255',
            'alamat'        => 'nullable|string|max:500',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password_baru' => 'nullable|string|min:6|confirmed',
        ], [
            'tanggal_lahir.date'      => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before'    => 'Tanggal lahir harus sebelum hari ini.',
            'foto.image'              => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'              => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max'                => 'Ukuran foto maksimal 2 MB.',
            'password_baru.min'       => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        try {
            $dataUpdate = [
                'tempat_lahir'  => $request->tempat_lahir ? ucwords(strtolower($request->tempat_lahir)) : null,
                'tanggal_lahir' => $request->tanggal_lahir ?: null,
                'no_hp'         => $request->no_hp,
                'nama_ortu'     => $request->nama_ortu ? strtoupper($request->nama_ortu) : null,
                'alamat'        => $request->alamat,
            ];

            if ($request->hasFile('foto')) {
                if (!empty($siswa->foto)) {
                    $oldClean = preg_replace('#^(public/|storage/)#', '', ltrim($siswa->foto, '/'));
                    if (Storage::disk('public')->exists($oldClean)) {
                        Storage::disk('public')->delete($oldClean);
                    }
                    if (Storage::disk('public')->exists('siswa/' . $oldClean)) {
                        Storage::disk('public')->delete('siswa/' . $oldClean);
                    }
                    if (is_file(public_path(ltrim($siswa->foto, '/')))) {
                        @unlink(public_path(ltrim($siswa->foto, '/')));
                    }
                }

                $pathFoto = $request->file('foto')->store('foto_siswa', 'public');
                $dataUpdate['foto'] = $pathFoto;
            }

            $siswa->update($dataUpdate);

            if ($request->filled('password_baru')) {
                $user->update([
                    'password' => Hash::make($request->password_baru),
                ]);
            }

            return back()->with('success', 'Profil dan foto Anda berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan profil: ' . $e->getMessage());
        }
    }

    private function getSiswaLogin()
    {
        $user  = auth()->user();
        $query = Siswa::with('kelas');

        if (Schema::hasColumn('siswas', 'user_id')) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('nis', $user->username);
            });
        } else {
            $query->where('nis', $user->username);
        }

        return $query->firstOrFail();
    }

    public function cetakKartuDenganJadwal(Request $request)
    {
        $kelasId = $request->kelas_id;
        $jenisUjianId = $request->jenis_ujian_id;

        $jenisUjian = \App\Models\JenisUjian::findOrFail($jenisUjianId);
        
        $querySiswa = Siswa::with('kelas')
            ->where('kelas_id', $request->kelas_id)
            ->orderBy('nama', 'asc');

        if ($request->filled('siswa_id')) {
            $querySiswa->where('id', $request->siswa_id);
        }

        $data_siswa = $querySiswa->get();

        $jadwalPerKelas = \App\Models\JadwalUjianKertas::where('jenis_ujian_id', $jenisUjianId)
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get()
            ->groupBy('kelas_id');

        return view('admin.siswa.cetak_kartu_jadwal', compact('data_siswa', 'jenisUjian', 'jadwalPerKelas'));
    }

    public function cetakKartuPelajar($id)
    {
        $data_siswa = Siswa::with('kelas')
            ->where('id', $id)
            ->get();

        if ($data_siswa->isEmpty()) {
            return back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $data_siswa->each(function ($siswa) {
            $siswa->foto_resolved = $this->resolveFotoSiswa($siswa);
        });

        return view('admin.siswa.cetak_kartu_pelajar', compact('data_siswa'));
    }

    public function cetakKartuPelajarMassal(Request $request)
    {
        $query = Siswa::with('kelas')
            ->orderBy('kelas_id', 'asc')
            ->orderBy('nama', 'asc');

        if ($request->filled('kelas_id') && $request->kelas_id !== 'all') {
            if ($request->kelas_id === 'sma') {
                $query->whereHas('kelas', function ($q) {
                    $q->where('nama_kelas', 'LIKE', '%SMA%')
                      ->orWhere('nama_kelas', 'LIKE', '%MIPA%')
                      ->orWhere('nama_kelas', 'LIKE', '%IPS%')
                      ->orWhere('nama_kelas', 'LIKE', '%FASE E%');
                });
            } elseif ($request->kelas_id === 'smk') {
                $query->whereHas('kelas', function ($q) {
                    $q->where('nama_kelas', 'NOT LIKE', '%SMA%')
                      ->where('nama_kelas', 'NOT LIKE', '%MIPA%')
                      ->where('nama_kelas', 'NOT LIKE', '%IPS%')
                      ->where('nama_kelas', 'NOT LIKE', '%FASE E%');
                });
            } else {
                $query->where('kelas_id', $request->kelas_id);
            }
        }

        $data_siswa = $query->get();

        if ($data_siswa->isEmpty()) {
            return back()->with('error', 'Tidak ada data siswa pada filter yang dipilih.');
        }

        $data_siswa->each(function ($siswa) {
            $siswa->foto_resolved = $this->resolveFotoSiswa($siswa);
        });

        return view('admin.siswa.cetak_kartu_pelajar', compact('data_siswa'));
    }

    private function resolveFotoSiswa($siswa): ?string
    {
        $fotoRaw = trim((string) data_get($siswa, 'foto'));
        if ($fotoRaw === '') {
            return null;
        }

        if (str_starts_with($fotoRaw, 'http://') || str_starts_with($fotoRaw, 'https://') || str_starts_with($fotoRaw, 'data:')) {
            return $fotoRaw;
        }

        $cleanPath      = str_replace('\\', '/', ltrim($fotoRaw, '/\\'));
        $withoutPublic  = preg_replace('#^public/#', '', $cleanPath);
        $withoutStorage = preg_replace('#^storage/#', '', $withoutPublic);
        $fileNameOnly   = basename($cleanPath);

        // 1. Cek langsung di storage/app/public & storage/app (tetap tampil walau belum php artisan storage:link)
        $storageCandidates = array_unique([
            storage_path('app/public/' . $withoutStorage),
            storage_path('app/' . $cleanPath),
            storage_path('app/public/foto_siswa/' . $fileNameOnly),
            storage_path('app/public/siswa/' . $fileNameOnly),
            storage_path('app/public/photos/' . $fileNameOnly),
        ]);

        foreach ($storageCandidates as $absPath) {
            if (is_file($absPath) && is_readable($absPath)) {
                $mime    = @mime_content_type($absPath) ?: 'image/jpeg';
                $rawData = @file_get_contents($absPath);
                if ($rawData !== false) {
                    return 'data:' . $mime . ';base64,' . base64_encode($rawData);
                }
            }
        }

        // 2. Cek di folder public/
        $publicCandidates = array_unique([
            $cleanPath,
            $withoutPublic,
            'storage/' . $withoutStorage,
            'foto_siswa/' . $fileNameOnly,
            'siswa/' . $fileNameOnly,
            'uploads/siswa/' . $fileNameOnly,
            'uploads/foto_siswa/' . $fileNameOnly,
            'images/siswa/' . $fileNameOnly,
            'img/siswa/' . $fileNameOnly,
        ]);

        foreach ($publicCandidates as $relPath) {
            if (is_file(public_path($relPath))) {
                return asset($relPath);
            }
        }

        return null;
    }

    public function exportRekapSiswa()
    {
        $namaFile = 'Rekap_Siswa_Per_Kelas_Mulia_Buana_' . date('Y-m-d') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\RekapSiswaDashboardExport(),
            $namaFile
        );
    }
}