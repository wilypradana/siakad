@extends('layouts.admin')

@section('title', 'Manajemen Portal Ujian')

@section('content')
{{-- ============================================================
    HEADER UTAMA PORTAL UJIAN (FOKUS PADA AKSI JADWAL & JENIS)
============================================================ --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1 text-dark">
            <i class="fas fa-laptop-code me-2 text-primary"></i> Portal Ujian (G-Form & CBT)
        </h3>
        <p class="text-muted small mb-0">Kelola jadwal ujian, jenis ujian, serta pemantauan akses siswa.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->role == 'admin')
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJenis">
                <i class="fas fa-tags me-1"></i> Buat Jenis Ujian
            </button>
        @endif
        
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUjian">
            <i class="fas fa-plus me-1"></i> Buat Jadwal Ujian
        </button>
    </div>
</div>

{{-- ALERT NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 p-3" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 p-3" role="alert" style="background-color: #f8d7da; color: #842029;">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
    </div>
@endif

{{-- ============================================================
    PANEL KHUSUS: ADMINISTRASI & CETAK BERKAS UJIAN
    (Grid 2x3 simetris untuk seluruh menu administrasi ujian)
============================================================ --}}
<div class="card border shadow-sm rounded-3 mb-4 overflow-hidden" style="border-color: #e2e8f0 !important;">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary" style="width: 34px; height: 34px;">
                <i class="fas fa-folder-open"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Administrasi & Cetak Berkas Ujian</h6>
                <div class="text-muted" style="font-size: 0.76rem;">Pusat unggah jadwal ujian kertas serta pencetakan kartu, daftar hadir, cover ruang, tata tertib, dan jadwal panitia.</div>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1 rounded-pill" style="font-size: 0.72rem;">
            <i class="fas fa-print me-1 text-primary"></i> 6 Menu Administrasi
        </span>
    </div>

    <div class="card-body p-3 p-md-4 bg-light bg-opacity-50">
        <div class="row g-3">
            {{-- 1. Upload Jadwal Ujian Excel --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalImportJadwal">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #dcfce7; color: #15803d;">
                        <i class="fas fa-file-excel fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Upload Jadwal Excel</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Import jadwal ujian offline</div>
                    </div>
                </button>
            </div>

            {{-- 2. Cetak Kartu + Jadwal --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalCetakKartuJadwal">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #dbeafe; color: #1d4ed8;">
                        <i class="fas fa-id-card fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Cetak Kartu + Jadwal</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Kartu peserta & paraf pengawas</div>
                    </div>
                </button>
            </div>

            {{-- 3. Cetak Daftar Hadir --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalCetakDaftarHadir">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #e0e7ff; color: #4338ca;">
                        <i class="fas fa-user-check fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Cetak Daftar Hadir</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Presensi per / semua kelas</div>
                    </div>
                </button>
            </div>

            {{-- 4. Cover Pintu Ruang --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalCetakLabelRuang">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #f1f5f9; color: #0f172a;">
                        <i class="fas fa-door-open fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Cover Pintu Ruang</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Label nomor ruang (8 desain)</div>
                    </div>
                </button>
            </div>

            {{-- 5. Cetak Tata Tertib Ujian --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalCetakTataTertib">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #ffe4e6; color: #be123c;">
                        <i class="fas fa-gavel fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Cetak Tata Tertib</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Tatib peserta & pengawas</div>
                    </div>
                </button>
            </div>

            {{-- 6. Cetak Jadwal Panitia --}}
            <div class="col-12 col-sm-6 col-lg-4">
                <button type="button" class="btn btn-white w-100 h-100 text-start p-3 rounded-3 border bg-white shadow-sm d-flex align-items-center gap-3 admin-menu-card"
                        data-bs-toggle="modal" data-bs-target="#modalCetakJadwalPanitia">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: #fef3c7; color: #b45309;">
                        <i class="fas fa-clipboard-list fs-5"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark small text-truncate">Cetak Jadwal Panitia</div>
                        <div class="text-muted text-truncate" style="font-size: 0.73rem;">Rekap jadwal pengawas</div>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
    DATA MASTER JENIS UJIAN (KHUSUS ADMIN)
============================================================ --}}
@if(auth()->user()->role == 'admin')
<div class="card border shadow-sm rounded-3 mb-4" style="border-color: #e2e8f0 !important;">
    <div class="card-header bg-white pt-4 pb-3 border-bottom d-flex align-items-center">
        <h5 class="fw-bold text-dark mb-0 fs-6"><i class="fas fa-tags me-2 text-primary"></i> Data Master Jenis Ujian</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary" style="border-bottom: 2px solid #e2e8f0; font-size: 0.85rem;">
                    <tr>
                        <th class="py-3 ps-4" width="8%">No</th>
                        <th class="py-3">Nama Jenis Ujian</th>
                        <th class="py-3 text-center pe-4" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_jenis as $index => $jenis)
                    <tr>
                        <td class="ps-4 text-muted fw-medium">{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $jenis->nama_jenis }}</td>
                        <td class="text-center pe-4">
                            <button type="button" class="btn btn-sm btn-outline-warning border-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditJenis{{ $jenis->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 px-2" data-bs-toggle="modal" data-bs-target="#modalHapusJenis{{ $jenis->id }}" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Edit Jenis -->
                    <div class="modal fade" id="modalEditJenis{{ $jenis->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                                <div class="modal-header bg-light border-bottom">
                                    <h5 class="modal-title fw-bold text-dark fs-6">Edit Jenis Ujian</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('ujian.jenis.update', $jenis->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body text-start">
                                        <label class="fw-bold small text-dark mb-1">Nama Jenis Ujian</label>
                                        <input type="text" name="nama_jenis" class="form-control" value="{{ $jenis->nama_jenis }}" required style="border-radius: 8px;">
                                    </div>
                                    <div class="modal-footer bg-light border-top">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Hapus Jenis -->
                    <div class="modal fade" id="modalHapusJenis{{ $jenis->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                                <div class="modal-header bg-danger text-white border-0">
                                    <h5 class="modal-title fw-bold fs-6">Hapus Jenis Ujian</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-start text-dark">
                                    Yakin ingin menghapus jenis ujian <b>{{ $jenis->nama_jenis }}</b>?
                                </div>
                                <div class="modal-footer bg-light border-top">
                                    <form action="{{ route('ujian.jenis.destroy', $jenis->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-semibold">Ya, Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-4 small">Belum ada jenis ujian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ============================================================
    DAFTAR JADWAL UJIAN AKTIF (ONLINE CBT / G-FORM)
============================================================ --}}
<div class="card border shadow-sm rounded-3 mb-5" style="border-color: #e2e8f0 !important;">
    <!-- FORM HAPUS MASSAL -->
    <form action="{{ route('ujian.bulkDelete') }}" method="POST">
        @csrf
        
        <div class="card-header bg-white pt-4 pb-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h5 class="fw-bold text-dark mb-0 fs-6"><i class="fas fa-list me-2 text-primary"></i> Daftar Jadwal Ujian Aktif</h5>
            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" formaction="{{ route('ujian.bulkToggle', ['status' => 1]) }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="fas fa-lock-open me-1"></i> Buka Terpilih
                </button>
                <button type="submit" formaction="{{ route('ujian.bulkToggle', ['status' => 0]) }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold text-dark shadow-sm">
                    <i class="fas fa-lock me-1"></i> Tutup Terpilih
                </button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold shadow-sm" onclick="return confirm('Yakin ingin menghapus semua jadwal ujian yang diceklis?')">
                    <i class="fas fa-trash-alt me-1"></i> Hapus Terpilih
                </button>
            </div>
        </div>

        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle w-100 mb-0" id="tableUjian" style="font-size: 0.88rem;">
                    <thead class="table-light text-secondary" style="border-bottom: 2px solid #e2e8f0;">
                        <tr>
                            <th width="3%" class="text-center">
                                <input type="checkbox" id="checkAll" class="form-check-input" style="cursor: pointer;">
                            </th>
                            <th width="4%" class="text-center">No</th>
                            <th width="20%">Judul & Jenis Ujian</th>
                            <th width="15%">Mata Pelajaran</th>
                            <th width="10%">Kelas</th>
                            <th width="16%">Waktu Pelaksanaan</th>
                            <th width="14%">Guru</th>
                            <th width="9%" class="text-center">Status</th>
                            <th width="9%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_ujian as $index => $ujian)
                            @php
                                $sekarang = \Carbon\Carbon::now();
                                $mulai = \Carbon\Carbon::parse($ujian->waktu_mulai);
                                $selesai = \Carbon\Carbon::parse($ujian->waktu_selesai);
                                
                                if ($sekarang->lt($mulai)) { $status = 'Akan Datang'; $badge = 'bg-secondary'; } 
                                elseif ($sekarang->between($mulai, $selesai)) { $status = 'Sedang Berjalan'; $badge = 'bg-success blink'; } 
                                else { $status = 'Selesai'; $badge = 'bg-danger'; }
                            @endphp
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="ids[]" value="{{ $ujian->id }}" class="form-check-input check-item" style="cursor: pointer;">
                            </td>
                            <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 mb-1 px-2 py-0.5" style="font-size: 10px;">{{ $ujian->jenisUjian->nama_jenis ?? 'Umum' }}</span><br>
                                <span class="fw-bold text-dark">{{ $ujian->judul_ujian }}</span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $ujian->mapel->nama_mapel }}</td>
                            <td><span class="badge rounded-pill border px-2.5 py-1" style="background-color: #eff6ff; color: #1e40af; border-color: #bfdbfe !important;">{{ $ujian->kelas->nama_kelas }}</span></td>
                            <td style="font-size: 0.8rem;">
                                <i class="fas fa-play-circle text-success me-1"></i> {{ $mulai->format('d/m/Y H:i') }} <br>
                                <i class="fas fa-stop-circle text-danger me-1"></i> {{ $selesai->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <span class="text-uppercase small text-muted fw-semibold" style="font-size: 0.78rem;">{{ $ujian->guru->nama ?? 'Admin' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badge }} px-2.5 py-1">{{ $status }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @if($ujian->is_active)
                                        <a href="{{ route('ujian.toggle_status', $ujian->id) }}" class="btn btn-sm btn-danger text-white px-2 py-1" title="Kunci Akses">
                                            <i class="fas fa-lock fa-xs"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('ujian.toggle_status', $ujian->id) }}" class="btn btn-sm btn-success text-white px-2 py-1 pulse-button" title="Mulai Ujian">
                                            <i class="fas fa-lock-open fa-xs"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.soal.index', $ujian->id) }}" class="btn btn-sm btn-success text-white px-2 py-1" title="Kelola Soal CBT">
                                        <i class="fas fa-list-ol fa-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.ujian.hasil', $ujian->id) }}" class="btn btn-sm btn-primary text-white px-2 py-1" title="Rekap Nilai Siswa">
                                        <i class="fas fa-chart-bar fa-xs"></i>  
                                    </a>
                                    <a href="{{ $ujian->link_gform }}" target="_blank" class="btn btn-sm btn-outline-primary px-2 py-1" title="Cek Link">
                                        <i class="fas fa-external-link-alt fa-xs"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-info text-white px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalResetSiswa{{ $ujian->id }}" title="Reset Ujian Siswa">
                                        <i class="fas fa-sync-alt fa-xs"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning text-dark px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalEditUjian{{ $ujian->id }}" title="Edit">
                                        <i class="fas fa-edit fa-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

{{-- ============================================================
    BAGIAN KHUSUS: DAFTAR JADWAL UJIAN KERTAS (OFFLINE)
============================================================ --}}
<div class="card border shadow-sm rounded-3 overflow-hidden mt-4 mb-5" style="border-color: #e2e8f0 !important;">
    <div class="card-header bg-white border-bottom p-3.5 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 32px; height: 32px;">
                <i class="fas fa-print small"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Jadwal Ujian Kertas (Offline)</h6>
                <div class="text-muted" style="font-size: 0.75rem;">Data jadwal khusus cetak Kartu Peserta Ujian, Daftar Hadir & Paraf Pengawas.</div>
            </div>
        </div>

        <div class="d-flex align-items-center flex-wrap gap-2">
            {{-- Filter Cepat Kelas --}}
            <select id="filterKelasKertas" class="form-select form-select-sm border shadow-none" style="width: 180px; border-radius: 8px;" onchange="filterTabelKertas()">
                <option value="">-- Semua Kelas --</option>
                @foreach($data_kelas as $kls)
                    <option value="{{ strtolower($kls->nama_kelas) }}">{{ $kls->nama_kelas }}</option>
                @endforeach
            </select>

            {{-- Tombol Tambah Jadwal Manual --}}
            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwalKertas">
                <i class="fas fa-plus me-1"></i> Tambah Jadwal Manual
            </button>

            {{-- Tombol Hapus Massal Per Kelas --}}
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalHapusKertasMassal">
                <i class="fas fa-trash-alt me-1"></i> Bersihkan Jadwal
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
            <table class="table table-hover align-middle mb-0" id="tabelJadwalKertas" style="font-size: 0.88rem;">
                <thead class="table-light text-secondary position-sticky top-0 z-1" style="border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="ps-4 py-3" width="4%">No</th>
                        <th class="py-3" width="13%">Kelas</th>
                        <th class="py-3" width="16%">Jenis Ujian</th>
                        <th class="py-3" width="16%">Hari / Tanggal</th>
                        <th class="py-3 text-center" width="12%">Waktu</th>
                        <th class="py-3 text-center" width="10%">Kode Mapel</th>
                        <th class="py-3" width="14%">Mata Pelajaran</th>
                        <th class="py-3 text-center" width="7%">Ruang</th>
                        <th class="py-3 text-center pe-4" width="8%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal_kertas ?? [] as $idx => $jk)
                        @php
                            \Carbon\Carbon::setLocale('id');
                            $tglObj = \Carbon\Carbon::parse($jk->tanggal);
                        @endphp
                        <tr class="baris-kertas" data-kelas="{{ strtolower($jk->kelas->nama_kelas ?? '') }}">
                            <td class="ps-4 fw-bold text-muted small">{{ $idx + 1 }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2.5 py-1 rounded-pill fw-semibold">
                                    {{ $jk->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $jk->jenisUjian->nama_jenis ?? '-' }}</td>
                            <td class="fw-medium text-dark">{{ $tglObj->translatedFormat('l, d M Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1" style="font-family: monospace;">
                                    {{ substr($jk->jam_mulai, 0, 5) }} - {{ substr($jk->jam_selesai, 0, 5) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if(!empty($jk->kode_mapel))
                                    <span class="badge bg-secondary bg-opacity-10 text-dark border px-2 py-1" style="font-family: monospace;">
                                        {{ $jk->kode_mapel }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">{{ $jk->nama_mapel }}</td>
                            <td class="text-center text-muted small">{{ $jk->ruang ?? '-' }}</td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Tombol Edit Baris --}}
                                    <button type="button" class="btn btn-sm btn-outline-warning px-2 py-1" 
                                            onclick="bukaModalEditKertas({{ $jk->id }}, '{{ $jk->tanggal }}', '{{ substr($jk->jam_mulai, 0, 5) }}', '{{ substr($jk->jam_selesai, 0, 5) }}', '{{ addslashes($jk->kode_mapel ?? '') }}', '{{ addslashes($jk->nama_mapel) }}', '{{ addslashes($jk->ruang ?? '') }}')"
                                            title="Edit Baris">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    {{-- Tombol Hapus Baris --}}
                                    <form action="{{ route('admin.ujian.destroy_jadwal_kertas', $jk->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal mapel {{ $jk->nama_mapel }} ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus Baris">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted small">
                                <i class="fas fa-calendar-times fa-2x opacity-25 mb-2 text-secondary"></i>
                                <p class="mb-0">Belum ada jadwal ujian kertas. Gunakan tombol <b>Tambah Jadwal Manual</b> atau menu <b>Upload Jadwal Excel</b> di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ============================================================
    KUMPULAN SEMUA MODAL (TERJAGA UTUH)
============================================================ --}}

<!-- MODAL TAMBAH JENIS UJIAN -->
<div class="modal fade" id="modalTambahJenis" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="fas fa-tags me-2 text-primary"></i>Tambah Jenis Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('ujian.jenis.store') }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="fw-bold small text-dark mb-1">Nama Jenis Ujian <span class="text-danger">*</span></label>
                        <input type="text" name="nama_jenis" class="form-control" placeholder="Contoh: Sumatif Tengah Semester Genap" required style="border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold"><i class="fas fa-save me-1"></i> Simpan Jenis</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT DAN RESET UJIAN AKTIF -->
@foreach($data_ujian as $ujian)
    <div class="modal fade" id="modalEditUjian{{ $ujian->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow text-start" style="border-radius: 14px;">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark fs-6"><i class="fas fa-edit me-2 text-primary"></i>Edit Jadwal Ujian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('ujian.update', $ujian->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold">Jenis Ujian</label>
                            <select name="jenis_ujian_id" class="form-select form-select-sm" required style="border-radius: 8px;">
                                @foreach($data_jenis as $jenis)
                                    <option value="{{ $jenis->id }}" {{ $ujian->jenis_ujian_id == $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Judul Ujian Khusus</label>
                            <input type="text" name="judul_ujian" class="form-control form-control-sm" value="{{ $ujian->judul_ujian }}" required style="border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select form-select-sm" required style="border-radius: 8px;">
                                @foreach($data_mapel as $mapel)
                                    <option value="{{ $mapel->id }}" {{ $ujian->mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Kelas Peserta</label>
                            <select name="kelas_id" class="form-select form-select-sm" required style="border-radius: 8px;">
                                @foreach($data_kelas as $kelas)
                                    <option value="{{ $kelas->id }}" {{ $ujian->kelas_id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        @if(auth()->user()->role == 'admin')
                        <div class="col-md-12">
                            <label class="small fw-bold">Guru Pengawas/Pembuat (Khusus Admin)</label>
                            <select name="guru_id" class="form-select form-select-sm" style="border-radius: 8px;">
                                <option value="">-- Ujian Umum / Dibuat Admin --</option>
                                @foreach($data_guru as $guru)
                                    <option value="{{ $guru->id }}" {{ $ujian->guru_id == $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-md-12">
                            <label class="small fw-bold">Metode Ujian <span class="text-danger">*</span></label>
                            <select name="metode_ujian" class="form-select form-select-sm select-metode-edit" data-id="{{ $ujian->id }}" required style="border-radius: 8px;">
                                <option value="gform" {{ $ujian->metode_ujian == 'gform' ? 'selected' : '' }}>Google Form</option>
                                <option value="cbt" {{ $ujian->metode_ujian == 'cbt' ? 'selected' : '' }}>CBT Lokal (Bank Soal)</option>
                            </select>
                        </div>

                        <div class="col-md-12 kotak-link-edit-{{ $ujian->id }}" style="{{ $ujian->metode_ujian == 'cbt' ? 'display: none;' : '' }}">
                            <label class="small fw-bold">Link Google Form <span class="text-danger">*</span></label>
                            <input type="url" name="link_gform" id="input_link_gform_edit_{{ $ujian->id }}" class="form-control form-control-sm" value="{{ $ujian->link_gform }}" style="border-radius: 8px;">
                        </div>
                        <div class="col-md-12">
                            <label class="small fw-bold">Durasi Ujian (Menit) <span class="text-danger">*</span></label>
                            <input type="number" name="durasi" class="form-control form-control-sm" value="{{ $ujian->durasi }}" required style="border-radius: 8px;">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="small fw-bold">Waktu Mulai</label>
                            <input type="datetime-local" name="waktu_mulai" class="form-control form-control-sm" value="{{ \Carbon\Carbon::parse($ujian->waktu_mulai)->format('Y-m-d\TH:i') }}" required style="border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold">Waktu Selesai</label>
                            <input type="datetime-local" name="waktu_selesai" class="form-control form-control-sm" value="{{ \Carbon\Carbon::parse($ujian->waktu_selesai)->format('Y-m-d\TH:i') }}" required style="border-radius: 8px;">
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 fw-semibold text-dark">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalResetSiswa{{ $ujian->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow text-start" style="border-radius: 14px;">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark fs-6"><i class="fas fa-sync-alt me-2 text-primary"></i>Reset Ujian Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('ujian.reset_siswa', $ujian->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning small border-0 py-2 mb-3 rounded-3" style="background-color: #fffbeb; color: #92400e;">
                            Pilih siswa yang mengalami kendala (tidak sengaja ter-submit/keluar) untuk mereset statusnya.
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small text-dark mb-1">Pilih Siswa</label>
                            <select name="siswa_id" class="form-select form-select-sm" required style="border-radius: 8px;">
                                <option value="">-- Cari Nama Siswa --</option>
                                @foreach(\App\Models\Siswa::where('kelas_id', $ujian->kelas_id)->orderBy('nama', 'asc')->get() as $s)
                                    <option value="{{ $s->id }}">{{ $s->nis }} - {{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info btn-sm rounded-pill px-4 fw-semibold text-white"><i class="fas fa-check me-1"></i> Reset Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- MODAL TAMBAH UJIAN -->
<div class="modal fade" id="modalTambahUjian" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="fas fa-plus-circle me-2 text-primary"></i>Buat Jadwal Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('ujian.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="small fw-bold">Jenis Ujian</label>
                        <select name="jenis_ujian_id" class="form-select form-select-sm" required style="border-radius: 8px;">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Judul Ujian Khusus</label>
                        <input type="text" name="judul_ujian" class="form-control form-control-sm" placeholder="Contoh: Susulan TKJ" required style="border-radius: 8px;">
                    </div>
                    
                    <div class="col-md-12">
                        <label class="small fw-bold">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="mapel_id" id="mapel_select" class="form-select form-select-sm" required style="border-radius: 8px;">
                            <option value="">-- Pilih Mapel Terlebih Dahulu --</option>
                            @foreach($data_mapel as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="fw-bold small text-primary">Kelas Peserta Ujian <span class="text-danger">*</span></label>
                        <p class="text-muted small mb-1" style="font-size: 0.75rem;">Pilih kelas yang akan mengikuti ujian. Daftar kelas menyesuaikan Mapel yang dipilih.</p>
                        
                        <div class="border p-3 rounded bg-light" style="max-height: 150px; overflow-y: auto; border-radius: 8px;" id="container_kelas">
                            <div class="text-center text-muted small py-2">
                                Silakan pilih Mata Pelajaran terlebih dahulu.
                            </div>
                        </div>
                    </div>                    
                    
                    @if(auth()->user()->role == 'admin')
                    <div class="col-md-12">
                        <label class="small fw-bold">Guru Pengawas/Pembuat (Khusus Admin)</label>
                        <select name="guru_id" class="form-select form-select-sm" style="border-radius: 8px;">
                            <option value="">-- Ujian Umum / Dibuat Admin --</option>
                            @foreach($data_guru as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-md-12">
                        <label class="small fw-bold">Metode Ujian <span class="text-danger">*</span></label>
                        <select name="metode_ujian" id="pilih_metode_tambah" class="form-select form-select-sm fw-bold text-primary" required style="border-radius: 8px;">
                            <option value="gform">Google Form</option>
                            <option value="cbt">CBT Lokal (Bank Soal)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="small fw-bold">Durasi Ujian (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="durasi" class="form-control form-control-sm" placeholder="Contoh: 60" value="{{ $ujian->durasi ?? '' }}" required style="border-radius: 8px;">
                    </div>

                    <div class="col-md-12" id="kotak_link_gform_tambah">
                        <label class="small fw-bold">Link Google Form <span class="text-danger">*</span></label>
                        <input type="url" name="link_gform" id="input_link_gform_tambah" class="form-control form-control-sm" placeholder="https://docs.google.com/forms/..." style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" class="form-control form-control-sm" required style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Waktu Selesai</label>
                        <input type="datetime-local" name="waktu_selesai" class="form-control form-control-sm" required style="border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL UPLOAD JADWAL UJIAN KERTAS -->
<div class="modal fade" id="modalImportJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-file-excel text-success me-2"></i> Upload Jadwal Ujian Kertas (Offline)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.import_jadwal') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 small mb-3" style="background-color: #eff6ff; color: #1e40af;">
                        <i class="fas fa-info-circle me-1"></i> Jadwal ini khusus untuk pencetakan <b>Kartu Ujian Kertas (Offline)</b> dan tidak memengaruhi daftar ujian CBT online. Penulisan nama mapel bebas sesuai jadwal sekolah.
                        <div class="mt-2">
                            <a href="{{ route('admin.ujian.template_jadwal') }}" class="btn btn-sm btn-outline-primary rounded-pill fw-semibold">
                                <i class="fas fa-download me-1"></i> Download Template Excel
                            </a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Pilih Jenis Ujian</label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            <option value="">-- Pilih Jenis Ujian --</option>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">File Excel Jadwal (.xlsx / .xls)</label>
                        <input type="file" name="file_excel" class="form-control shadow-none" accept=".xlsx,.xls,.csv" required>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="timpa_jadwal" value="1" id="checkTimpa" checked>
                        <label class="form-check-label small text-muted" for="checkTimpa">
                            Ganti/timpa jadwal ujian kertas lama untuk kelas yang ada di file Excel ini
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-4 fw-semibold">
                        <i class="fas fa-upload me-1"></i> Import Jadwal Kertas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL FILTER CETAK KARTU UJIAN DENGAN JADWAL -->
<div class="modal fade" id="modalCetakKartuJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-print text-primary me-2"></i> Cetak Kartu Ujian & Jadwal</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.siswa.cetak_kartu_jadwal') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Pilih Jenis Ujian</label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Pilih Kelas</label>
                        <select name="kelas_id" id="pilihKelasCetakKartu" class="form-select shadow-none" required onchange="muatSiswaUntukCetak(this.value)">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($data_kelas as $kls)
                                <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Target Siswa <span class="text-muted fw-normal">(Opsional)</span></label>
                        <select name="siswa_id" id="pilihSiswaCetakKartu" class="form-select shadow-none">
                            <option value="">-- Semua Siswa di Kelas Ini --</option>
                        </select>
                        <div class="form-text small">Biarkan default untuk mencetak satu kelas, atau pilih satu nama siswa untuk cetak satuan.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Buka Halaman Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH MANUAL JADWAL UJIAN KERTAS -->
<div class="modal fade" id="modalTambahJadwalKertas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Jadwal Ujian Kertas (Manual)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/admin/ujian/jadwal-kertas') }}" method="POST" onsubmit="return validasiKelasManual()">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Jenis Ujian <span class="text-danger">*</span></label>
                            <select name="jenis_ujian_id" class="form-select shadow-none" required>
                                <option value="">-- Pilih Jenis Ujian --</option>
                                @foreach($data_jenis as $jenis)
                                    <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kode Mapel</label>
                            <input type="text" name="kode_mapel" class="form-control shadow-none" placeholder="Contoh: MTK-10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="nama_mapel" class="form-control shadow-none" placeholder="Contoh: MATEMATIKA" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Ujian <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">Ruang</label>
                            <input type="text" name="ruang" class="form-control shadow-none" placeholder="Opsional">
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-dark mb-0">Target Kelas <span class="text-danger">*</span></label>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size: 0.72rem;" onclick="pilihSemuaKelasManual(true)">Pilih Semua</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size: 0.72rem;" onclick="pilihSemuaKelasManual(false)">Reset</button>
                            </div>
                        </div>
                        <div class="border rounded-3 p-3 bg-light" style="max-height: 170px; overflow-y: auto;">
                            <div class="row g-2">
                                @foreach($data_kelas as $kls)
                                    <div class="col-6 col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input check-kelas-manual" type="checkbox" name="kelas_ids[]" value="{{ $kls->id }}" id="jk_kelas_{{ $kls->id }}">
                                            <label class="form-check-label small fw-semibold text-dark" for="jk_kelas_{{ $kls->id }}">
                                                {{ $kls->nama_kelas }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-text small">Bisa mencentang satu kelas atau beberapa kelas sekaligus untuk jadwal yang sama.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">
                        <i class="fas fa-save me-1"></i> Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT BARIS JADWAL KERTAS -->
<div class="modal fade" id="modalEditJadwalKertas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-edit text-warning me-2"></i> Edit Baris Jadwal Ujian Kertas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditJadwalKertas" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode Mapel</label>
                            <input type="text" name="kode_mapel" id="edit_jk_kode_mapel" class="form-control shadow-none" placeholder="Opsional">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="nama_mapel" id="edit_jk_mapel" class="form-control shadow-none" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" id="edit_jk_tanggal" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="edit_jk_mulai" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="edit_jk_selesai" class="form-control shadow-none" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Ruang Ujian (Opsional)</label>
                        <input type="text" name="ruang" id="edit_jk_ruang" class="form-control shadow-none" placeholder="Contoh: Ruang 01">
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS MASSAL JADWAL KERTAS PER KELAS -->
<div class="modal fade" id="modalHapusKertasMassal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-danger"><i class="fas fa-trash-alt me-2"></i> Bersihkan Jadwal Ujian Kertas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.hapus_jadwal_kertas_kelas') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus seluruh jadwal kertas pada pilihan tersebut?');">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Jenis Ujian</label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            <option value="all">-- Semua Jenis Ujian --</option>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Target Kelas</label>
                        <select name="kelas_id" class="form-select shadow-none" required>
                            <option value="all">-- Hapus Semua Kelas --</option>
                            @foreach($data_kelas as $kls)
                                <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-semibold">Hapus Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL FILTER CETAK JADWAL PANITIA & PENGAWAS -->
<div class="modal fade" id="modalCetakJadwalPanitia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-clipboard-list text-primary me-2"></i> Cetak Rekap Jadwal Panitia & Pengawas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.cetak_jadwal_panitia') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jenis Ujian</label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Kelompok Kelas yang Dicetak</label>
                        <select name="filter_kelompok" class="form-select shadow-none" required>
                            <optgroup label="SMK Mulia Buana">
                                <option value="10_smk">SMK — Kelas 10 Saja</option>
                                <option value="11_smk">SMK — Kelas 11 Saja</option>
                                <option value="12_smk">SMK — Kelas 12 Saja</option>
                                <option value="smk_all">SMK — Semua Tingkat (10, 11, 12)</option>
                            </optgroup>
                            <optgroup label="SMA Mulia Buana">
                                <option value="10_sma">SMA — Kelas 10 Saja</option>
                                <option value="11_sma">SMA — Kelas 11 Saja</option>
                                <option value="12_sma">SMA — Kelas 12 Saja</option>
                                <option value="sma_all">SMA — Semua Tingkat (10, 11, 12)</option>
                            </optgroup>
                        </select>
                        <div class="form-text small">Kelas SMA dan SMK dipisahkan otomatis sesuai jenjang dan tingkatnya.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Tampilkan & Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CETAK DAFTAR HADIR PESERTA UJIAN -->
<div class="modal fade" id="modalCetakDaftarHadir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-user-check text-primary me-2"></i> Cetak Daftar Hadir Peserta Ujian</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.cetak_daftar_hadir') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" id="dh_jenis_ujian" class="form-select shadow-none" required onchange="muatMapelDaftarHadir()">
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Pilih Kelas <span class="text-danger">*</span></label>
                        <select name="kelas_id" id="dh_kelas_id" class="form-select shadow-none" required onchange="muatMapelDaftarHadir()">
                            <option value="all">-- Cetak Semua Kelas (SMA & SMK) --</option>
                            <option value="smk">-- Semua Kelas SMK Saja --</option>
                            <option value="sma">-- Semua Kelas SMA Saja --</option>
                            <optgroup label="Pilih Kelas Satuan">
                                @foreach($data_kelas as $kls)
                                    <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3" id="blok_mapel_daftar_hadir" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Mata Pelajaran (Dari Jadwal Kertas)</label>
                        <select name="jadwal_kertas_id" id="dh_jadwal_kertas_id" class="form-select shadow-none">
                            <option value="">-- Kosongkan / Isi Manual di Lembar Cetak --</option>
                        </select>
                        <div class="form-text small">Jika dipilih, hari, tanggal, jam, ruang, dan nama mapel terisi otomatis.</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Nama Pengawas Ruang <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="nama_pengawas" class="form-control shadow-none" placeholder="Kosongkan jika diisi tulisan tangan pengawas">
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Tampilkan & Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CETAK COVER / LABEL PINTU RUANG UJIAN -->
<div class="modal fade" id="modalCetakLabelRuang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-door-open text-primary me-2"></i> Cetak Cover Pintu Ruang Ujian</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.cetak_label_ruang') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Target Ruang / Kelas <span class="text-danger">*</span></label>
                        <select name="kelas_id" class="form-select shadow-none" required>
                            <option value="all">-- Cetak Semua Ruang (SMA & SMK) --</option>
                            <option value="smk">-- Semua Ruang SMK Saja --</option>
                            <option value="sma">-- Semua Ruang SMA Saja --</option>
                            <optgroup label="Pilih Ruang / Kelas Satuan">
                                @foreach($data_kelas as $kls)
                                    <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-dark rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Tampilkan & Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CETAK TATA TERTIB UJIAN (BARU) -->
<div class="modal fade" id="modalCetakTataTertib" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark"><i class="fas fa-gavel text-danger me-2"></i> Cetak Tata Tertib Pelaksanaan Ujian</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ujian.cetak_tata_tertib') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Unit Sekolah <span class="text-danger">*</span></label>
                        <select name="jenjang" class="form-select shadow-none" required>
                            <option value="smk">SMKS MULIA BUANA (SMK)</option>
                            <option value="sma">SMAS MULIA BUANA (SMA)</option>
                            <option value="gabungan">SMAS & SMKS MULIA BUANA (Gabungan)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Dokumen yang Dicetak <span class="text-danger">*</span></label>
                        <select name="target_tatib" class="form-select shadow-none" required>
                            <option value="semua">Cetak Keduanya (Tata Tertib Peserta & Pengawas)</option>
                            <option value="peserta">Tata Tertib Peserta Ujian Saja</option>
                            <option value="pengawas">Tata Tertib Pengawas Ruang Saja</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Mode Pelaksanaan Ujian <span class="text-danger">*</span></label>
                        <select name="mode_ujian" class="form-select shadow-none" required>
                            <option value="offline">Ujian Berbasis Kertas (Offline)</option>
                            <option value="cbt">Ujian Berbasis Komputer / HP (CBT Online)</option>
                        </select>
                        <div class="form-text small">Poin aturan otomatis menyesuaikan antara ujian kertas atau ujian CBT digital.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Tampilkan & Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================
    STYLING & JAVASCRIPT INTERAKTIF
============================================================ --}}
<style>
    .blink { animation: blinker 1.5s linear infinite; }
    @keyframes blinker { 50% { opacity: 0; } }
    .table-hover tbody tr:hover td { background-color: #f8fafc; }

    /* Efek Hover Kartu Menu Administrasi */
    .admin-menu-card {
        transition: all 0.2s ease;
        border-color: #e2e8f0 !important;
    }
    .admin-menu-card:hover {
        transform: translateY(-2px);
        border-color: #93c5fd !important;
        background-color: #f8fafc !important;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06) !important;
    }
</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
// Muat daftar siswa berdasarkan kelas untuk cetak kartu ujian
function muatSiswaUntukCetak(kelasId) {
    const selectSiswa = document.getElementById('pilihSiswaCetakKartu');
    selectSiswa.innerHTML = '<option value="">Memuat daftar siswa...</option>';

    if (!kelasId) {
        selectSiswa.innerHTML = '<option value="">-- Semua Siswa di Kelas Ini --</option>';
        return;
    }

    fetch(`/admin/ujian/siswa-by-kelas/${kelasId}`)
        .then(res => res.json())
        .then(data => {
            let opsi = '<option value="">-- Semua Siswa di Kelas Ini --</option>';
            data.forEach(s => {
                opsi += `<option value="${s.id}">${s.nama} (${s.nis})</option>`;
            });
            selectSiswa.innerHTML = opsi;
        })
        .catch(() => {
            selectSiswa.innerHTML = '<option value="">-- Semua Siswa di Kelas Ini --</option>';
        });
}

// Muat jadwal mapel kertas untuk cetak daftar hadir satuan
function muatMapelDaftarHadir() {
    const kelasId = document.getElementById('dh_kelas_id').value;
    const jenisEl = document.getElementById('dh_jenis_ujian');
    const jenisId = jenisEl ? jenisEl.value : '';
    const blokMapel = document.getElementById('blok_mapel_daftar_hadir');
    const selectMapel = document.getElementById('dh_jadwal_kertas_id');

    if (!kelasId || kelasId === 'all' || kelasId === 'smk' || kelasId === 'sma') {
        blokMapel.style.display = 'none';
        selectMapel.innerHTML = '<option value="">-- Kosongkan / Isi Manual di Lembar Cetak --</option>';
        return;
    }

    blokMapel.style.display = 'block';
    selectMapel.innerHTML = '<option value="">Memuat jadwal mapel...</option>';

    fetch(`/admin/ujian/jadwal-kertas-by-kelas/${kelasId}?jenis_ujian_id=${jenisId}`)
        .then(res => res.json())
        .then(data => {
            let opsi = '<option value="">-- Kosongkan / Isi Manual di Lembar Cetak --</option>';
            data.forEach(item => {
                const kode = item.kode_mapel ? `[${item.kode_mapel}] ` : '';
                const jam = `${item.jam_mulai.substring(0,5)}-${item.jam_selesai.substring(0,5)}`;
                opsi += `<option value="${item.id}">${kode}${item.nama_mapel} (${item.tanggal} | ${jam})</option>`;
            });
            selectMapel.innerHTML = opsi;
        })
        .catch(() => {
            selectMapel.innerHTML = '<option value="">-- Kosongkan / Isi Manual di Lembar Cetak --</option>';
        });
}

// Filter cepat tabel jadwal ujian kertas
function filterTabelKertas() {
    const filter = document.getElementById('filterKelasKertas').value.toLowerCase();
    document.querySelectorAll('.baris-kertas').forEach(row => {
        const kelasRow = row.getAttribute('data-kelas');
        row.style.display = (!filter || kelasRow === filter) ? '' : 'none';
    });
}

// Pilih semua / reset checkbox kelas pada modal tambah manual jadwal kertas
function pilihSemuaKelasManual(status) {
    document.querySelectorAll('.check-kelas-manual').forEach(cb => cb.checked = status);
}

// Validasi minimal 1 kelas dipilih pada tambah manual jadwal kertas
function validasiKelasManual() {
    const terpilih = document.querySelectorAll('.check-kelas-manual:checked').length;
    if (terpilih === 0) {
        alert('Silakan pilih minimal satu kelas terlebih dahulu.');
        return false;
    }
    return true;
}

// Buka modal edit baris jadwal kertas (termasuk kode_mapel)
function bukaModalEditKertas(id, tanggal, mulai, selesai, kodeMapel, mapel, ruang) {
    const form = document.getElementById('formEditJadwalKertas');
    form.action = `/admin/ujian/jadwal-kertas/${id}`;
    document.getElementById('edit_jk_tanggal').value = tanggal;
    document.getElementById('edit_jk_mulai').value = mulai;
    document.getElementById('edit_jk_selesai').value = selesai;
    document.getElementById('edit_jk_kode_mapel').value = kodeMapel || '';
    document.getElementById('edit_jk_mapel').value = mapel;
    document.getElementById('edit_jk_ruang').value = ruang;

    new bootstrap.Modal(document.getElementById('modalEditJadwalKertas')).show();
}

$(document).ready(function() {
    var table = $('#tableUjian').DataTable({
        "language": {
            "search": "Cari Guru / Mapel / Kelas:",
            "lengthMenu": "Tampilkan _MENU_ jadwal",
            "zeroRecords": "Jadwal ujian tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ jadwal",
            "infoEmpty": "Menampilkan 0 data",
            "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
        },
        "pageLength": 15,
        "ordering": true,
        "columnDefs": [
            { "orderable": false, "targets": [0, 8] }
        ]
    });

    $('#checkAll').on('click', function() {
        var isChecked = this.checked;
        $('.check-item', table.rows({ filter: 'applied' }).nodes()).prop('checked', isChecked);
    });

    $('#mapel_select').on('change', function() {
        var mapel_id = $(this).val();
        var container = $('#container_kelas');

        if(mapel_id) {
            container.html('<div class="text-center text-muted small py-2"><i class="fas fa-spinner fa-spin me-2"></i>Memuat daftar kelas...</div>');
            
            $.ajax({
                url: "{{ route('ujian.get_kelas') }}",
                type: "GET",
                data: { mapel_id: mapel_id },
                success: function(data) {
                    if(data.length > 0) {
                        var html = '<div class="row">';
                        $.each(data, function(key, kelas) {
                            html += '<div class="col-md-4 mb-2">';
                            html += '<div class="form-check">';
                            html += '<input class="form-check-input" type="checkbox" name="kelas_id[]" value="'+kelas.id+'" id="ujian_kelas_'+kelas.id+'" checked>';
                            html += '<label class="form-check-label fw-bold small" for="ujian_kelas_'+kelas.id+'">'+kelas.nama_kelas+'</label>';
                            html += '</div></div>';
                        });
                        html += '</div>';
                        container.html(html);
                    } else {
                        container.html('<div class="text-center text-danger small py-2">Tidak ada kelas untuk mapel ini. Pastikan Set Pembelajaran sudah diisi.</div>');
                    }
                },
                error: function() {
                    container.html('<div class="text-center text-danger small py-2">Gagal mengambil data kelas dari server.</div>');
                }
            });
        } else {
            container.html('<div class="text-center text-muted small py-2">Silakan pilih Mata Pelajaran terlebih dahulu.</div>');
        }
    });
});

$('#pilih_metode_tambah').on('change', function() {
    if ($(this).val() == 'gform') {
        $('#kotak_link_gform_tambah').slideDown();
        $('#input_link_gform_tambah').prop('required', true);
    } else {
        $('#kotak_link_gform_tambah').slideUp();
        $('#input_link_gform_tambah').prop('required', false).val('');
    }
});

$('.select-metode-edit').on('change', function() {
    var id = $(this).data('id');
    if ($(this).val() == 'gform') {
        $('.kotak-link-edit-' + id).slideDown();
        $('#input_link_gform_edit_' + id).prop('required', true);
    } else {
        $('.kotak-link-edit-' + id).slideUp();
        $('#input_link_gform_edit_' + id).prop('required', false);
    }
});
</script>
@endsection