@extends('layouts.admin')

@section('title', 'Administrasi & Jadwal Ujian Kertas')

@section('content')
{{-- ============================================================
    NAVIGASI SWITCHER ANTAR PORTAL UJIAN (ONLINE vs OFFLINE)
============================================================ --}}
<div class="d-flex flex-wrap gap-2 mb-4 pb-2 border-bottom">
    <a href="{{ url('/admin/ujian') }}" class="btn btn-outline-secondary bg-white btn-sm rounded-pill px-4 py-2 fw-semibold">
        <i class="fas fa-laptop-code me-1 text-primary"></i> Ujian Online (CBT & G-Form)
    </a>
    <a href="{{ route('admin.ujian.kertas') }}" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
        <i class="fas fa-print me-1"></i> Ujian Kertas & Cetak Berkas
    </a>
</div>

{{-- ============================================================
    HEADER HALAMAN UJIAN KERTAS
============================================================ --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1 text-dark">
            <i class="fas fa-print me-2 text-primary"></i> Administrasi & Jadwal Ujian Kertas
        </h3>
        <p class="text-muted small mb-0">Kelola jadwal ujian berbasis kertas (offline) serta cetak kartu peserta, daftar hadir, dan kelengkapan ruang.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-outline-success bg-white btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportJadwal">
            <i class="fas fa-file-excel me-1"></i> Upload Jadwal Excel
        </button>
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwalKertas">
            <i class="fas fa-plus me-1"></i> Tambah Jadwal Manual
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
    PANEL KHUSUS: ADMINISTRASI & CETAK BERKAS UJIAN (6 MENU)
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
    DAFTAR JADWAL UJIAN KERTAS (OFFLINE) DENGAN SERVER-SIDE FILTER
============================================================ --}}
<div class="card border shadow-sm rounded-3 overflow-hidden mb-5" style="border-color: #e2e8f0 !important;">
    <div class="card-header bg-white border-bottom p-3.5 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-dark text-white" style="width: 32px; height: 32px;">
                <i class="fas fa-print small"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">
                    Daftar Jadwal Ujian Kertas (Offline)
                    <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ $jadwal_kertas->total() }} Jadwal</span>
                </h6>
                <div class="text-muted" style="font-size: 0.75rem;">Data jadwal khusus cetak Kartu Peserta Ujian, Daftar Hadir & Paraf Pengawas.</div>
            </div>
        </div>

        <div class="d-flex align-items-center flex-wrap gap-2">
            {{-- Filter Cepat Server-Side (Jenis Ujian & Kelas) --}}
            <form action="{{ route('admin.ujian.kertas') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
                <select name="jenis_ujian_id" id="filter_jenis_ujian_kertas" class="form-select form-select-sm border shadow-none" style="width: 170px; border-radius: 8px;" onchange="this.form.submit()">
                    <option value="">-- Semua Jenis --</option>
                    @foreach($data_jenis as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_ujian_id') == $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
                    @endforeach
                </select>

                <select name="kelas_id" class="form-select form-select-sm border shadow-none" style="width: 170px; border-radius: 8px;" onchange="this.form.submit()">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($data_kelas as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option>
                    @endforeach
                </select>
            </form>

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
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light text-secondary" style="border-bottom: 2px solid #e2e8f0;">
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
                    @forelse($jadwal_kertas as $idx => $jk)
                        @php
                            \Carbon\Carbon::setLocale('id');
                            $tglObj = \Carbon\Carbon::parse($jk->tanggal);
                        @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-muted small">{{ $jadwal_kertas->firstItem() + $idx }}</td>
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
                                    <button type="button" class="btn btn-sm btn-outline-warning px-2 py-1" 
                                            onclick="bukaModalEditKertas({{ $jk->id }}, '{{ $jk->tanggal }}', '{{ substr($jk->jam_mulai, 0, 5) }}', '{{ substr($jk->jam_selesai, 0, 5) }}', '{{ addslashes($jk->kode_mapel ?? '') }}', '{{ addslashes($jk->nama_mapel) }}', '{{ addslashes($jk->ruang ?? '') }}')"
                                            title="Edit Baris">
                                        <i class="fas fa-edit"></i>
                                    </button>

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

    @if($jadwal_kertas->hasPages())
    <div class="card-footer bg-white py-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small text-muted">
            Menampilkan {{ $jadwal_kertas->firstItem() }}–{{ $jadwal_kertas->lastItem() }} dari {{ $jadwal_kertas->total() }} jadwal kertas
        </div>
        <div>
            {{ $jadwal_kertas->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

{{-- ============================================================
    MODALS ADMINISTRASI & JADWAL KERTAS
============================================================ --}}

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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                    <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                <option value="{{ $jenis->id }}" {{ (string) request('jenis_ujian_id') === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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

<!-- MODAL CETAK TATA TERTIB UJIAN -->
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
                                <option value="{{ $jenis->id }}" {{ (string) $jenisAktifId === (string) $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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

<style>
    .table-hover tbody tr:hover td { background-color: #f8fafc; }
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterJenisTabel = document.getElementById('filter_jenis_ujian_kertas');
    const defaultJenisId = @json((string) ($jenisAktifId ?? ''));

    document.querySelectorAll('.modal').forEach(function (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            if (modalEl.id === 'modalHapusKertasMassal') return;

            const jenisTerpilih = (filterJenisTabel && filterJenisTabel.value)
                ? filterJenisTabel.value
                : defaultJenisId;

            if (!jenisTerpilih) return;

            const selectJenisModal = modalEl.querySelector('select[name="jenis_ujian_id"]');
            if (selectJenisModal && selectJenisModal.value !== jenisTerpilih) {
                selectJenisModal.value = jenisTerpilih;
                if (selectJenisModal.id === 'dh_jenis_ujian') {
                    muatMapelDaftarHadir();
                }
            }
        });
    });
});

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

function pilihSemuaKelasManual(status) {
    document.querySelectorAll('.check-kelas-manual').forEach(cb => cb.checked = status);
}

function validasiKelasManual() {
    const terpilih = document.querySelectorAll('.check-kelas-manual:checked').length;
    if (terpilih === 0) {
        alert('Silakan pilih minimal satu kelas terlebih dahulu.');
        return false;
    }
    return true;
}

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
</script>
@endsection