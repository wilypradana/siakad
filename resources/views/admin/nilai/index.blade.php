@extends('layouts.admin')

@section('title', 'Manajemen Nilai Kurikulum Merdeka')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Nilai</h2>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahNilai">
        <i class="fas fa-plus me-1"></i> Input Nilai Baru
    </button>
    <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDownloadFormatAdmin">
    <i class="fas fa-file-excel me-1"></i> Download Format Nilai (Kosong)
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- FORM FILTER -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body bg-light">
        <form action="{{ route('admin.nilai.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary small">Filter Kelas</label>
                <select name="kelas_id" class="form-select shadow-sm">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($data_kelas as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold text-secondary small">Filter Mata Pelajaran</label>
                <select name="mapel_id" class="form-select shadow-sm">
                    <option value="">-- Semua Mata Pelajaran --</option>
                    @foreach($data_mapel as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary shadow-sm w-100 fw-bold">
                    <i class="fas fa-filter me-1"></i> Tampilkan
                </button>
            </div>
            <button type="button" class="btn btn-outline-primary bg-white btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCetakFormatNilaiManual">
                <i class="fas fa-file-signature me-1"></i> Format Nilai Manual (Guru)
            </button>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Ujian</th>
                        <th class="text-center">S1</th>
                        <th class="text-center">S2</th>
                        <th class="text-center">S3</th>
                        <th class="text-center">Nilai Ujian</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_nilai as $index => $nilai)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $nilai->siswa->nama ?? '-' }}</td>
                        <td>{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $nilai->jenisUjian->nama_jenis ?? '-' }}</span></td>
                        <td class="text-center">{{ $nilai->sumatif_1 }}</td>
                        <td class="text-center">{{ $nilai->sumatif_2 }}</td>
                        <td class="text-center">{{ $nilai->sumatif_3 }}</td>
                        <td class="text-center bg-light">{{ $nilai->nilai_ujian }}</td>
                        <td class="text-center fw-bold text-primary fs-5">{{ $nilai->nilai_akhir }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalEditNilai{{ $nilai->id }}"><i class="fas fa-edit"></i></button>
                            <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data nilai ini?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEditNilai{{ $nilai->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content text-start">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title text-dark"><i class="fas fa-edit me-2"></i>Edit Nilai</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body row g-3">
                                        <div class="col-md-12 mb-2">
                                            <label>Jenis Ujian/Rapor <span class="text-danger">*</span></label>
                                            <select name="jenis_ujian_id" class="form-select" required>
                                                @foreach($data_jenis as $jenis)
                                                    <option value="{{ $jenis->id }}" {{ $nilai->jenis_ujian_id == $jenis->id ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label>Pilih Siswa</label>
                                            <select name="siswa_id" class="form-select" required>
                                                @foreach($data_siswa as $siswa)
                                                    <option value="{{ $siswa->id }}" {{ $nilai->siswa_id == $siswa->id ? 'selected' : '' }}>{{ $siswa->nis }} - {{ $siswa->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Pilih Mata Pelajaran</label>
                                            <select name="mapel_id" class="form-select" required>
                                                @foreach($data_mapel as $mapel)
                                                    <option value="{{ $mapel->id }}" {{ $nilai->mapel_id == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12"><hr class="my-1"></div>
                                        <div class="col-md-3">
                                            <label>Sumatif 1</label>
                                            <input type="number" name="sumatif_1" class="form-control text-center" value="{{ $nilai->sumatif_1 }}" min="0" max="100">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Sumatif 2</label>
                                            <input type="number" name="sumatif_2" class="form-control text-center" value="{{ $nilai->sumatif_2 }}" min="0" max="100">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Sumatif 3</label>
                                            <input type="number" name="sumatif_3" class="form-control text-center" value="{{ $nilai->sumatif_3 }}" min="0" max="100">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Nilai Ujian</label>
                                            <input type="number" name="nilai_ujian" class="form-control text-center fw-bold bg-light" value="{{ $nilai->nilai_ujian }}" min="0" max="100">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-warning text-dark fw-bold">Update Nilai</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">Data nilai tidak ditemukan untuk filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Nilai -->
<div class="modal fade" id="modalTambahNilai" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Input Rekap Nilai Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-12 mb-2">
                        <label>Jenis Ujian/Rapor <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select" required>
                            <option value="">-- Pilih Jenis Ujian --</option>
                            @foreach($data_jenis as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Pilih Siswa</label>
                        <select name="siswa_id" class="form-select" required>
                            <option value="">-- Cari Nama Siswa --</option>
                            @foreach($data_siswa as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nis }} - {{ $siswa->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Pilih Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($data_mapel as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12"><hr class="my-1"></div>
                    <p class="text-muted small mb-0"><i class="fas fa-info-circle"></i> Masukkan rentang nilai (0-100). Sistem akan menghitung Nilai Akhir otomatis.</p>
                    <div class="col-md-3">
                        <label>Sumatif 1</label>
                        <input type="number" name="sumatif_1" class="form-control text-center" value="0" min="0" max="100">
                    </div>
                    <div class="col-md-3">
                        <label>Sumatif 2</label>
                        <input type="number" name="sumatif_2" class="form-control text-center" value="0" min="0" max="100">
                    </div>
                    <div class="col-md-3">
                        <label>Sumatif 3</label>
                        <input type="number" name="sumatif_3" class="form-control text-center" value="0" min="0" max="100">
                    </div>
                    <div class="col-md-3">
                        <label>Nilai Ujian</label>
                        <input type="number" name="nilai_ujian" class="form-control text-center fw-bold bg-light" value="0" min="0" max="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan & Hitung Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@php
    $listJenisManual = \App\Models\JenisUjian::orderBy('id', 'desc')->get();
    $listGuruManual  = \App\Models\Guru::orderBy('nama', 'asc')->get();
    $listKelasManual = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
    $listMapelManual = \App\Models\Mapel::orderBy('nama_mapel', 'asc')->get();
@endphp

<!-- MODAL CETAK / UNDUH FORMAT NILAI MANUAL UNTUK GURU -->
<div class="modal fade" id="modalCetakFormatNilaiManual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark">
                    <i class="fas fa-file-signature text-primary me-2"></i> Unduh / Cetak Format Nilai Manual Guru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.nilai.cetak_format_manual') }}" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">1. Pilih Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($listJenisManual as $ju)
                                <option value="{{ $ju->id }}">{{ $ju->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">2. Cetak Berdasarkan <span class="text-danger">*</span></label>
                        <select name="mode_target" id="fnm_mode_target" class="form-select shadow-none" required onchange="aturTargetFormatManual(this.value)">
                            <option value="guru">Per Guru Pengampu (Semua Kelas & Mapel Guru Tersebut)</option>
                            <option value="kelas_semua_mapel">Per Kelas (Semua Mata Pelajaran di Kelas Tersebut)</option>
                            <option value="kelas_satu_mapel">Per Kelas & 1 Mata Pelajaran Tertentu</option>
                        </select>
                    </div>

                    <div class="mb-3" id="fnm_blok_guru">
                        <label class="form-label small fw-bold text-dark">Pilih Nama Guru <span class="text-danger">*</span></label>
                        <select name="guru_id" id="fnm_guru_id" class="form-select shadow-none" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($listGuruManual as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="fnm_blok_kelas" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Pilih Kelas <span class="text-danger">*</span></label>
                        <select name="kelas_id" id="fnm_kelas_id" class="form-select shadow-none">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($listKelasManual as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="fnm_blok_mapel" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Pilih Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="mapel_id" id="fnm_mapel_id" class="form-select shadow-none">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($listMapelManual as $m)
                                <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">3. Format Kolom Penilaian</label>
                        <select name="mode_kolom" class="form-select shadow-none">
                            <option value="dengan_tp">Lengkap Dengan TP (Kotak Materi TP 1–3 + Nilai TP 1–3 + Nilai Ujian)</option>
                            <option value="tanpa_tp">Ringkas Tanpa TP (Nilai Harian + Nilai Ujian + Nilai Akhir)</option>
                        </select>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="isi_nilai_ada" value="1" id="fnm_isi_nilai" checked>
                        <label class="form-check-label small text-muted" for="fnm_isi_nilai">
                            Tampilkan otomatis nilai ujian CBT / nilai yang sudah masuk di sistem (kosongkan jika ingin blanko kosong murni)
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">
                        <i class="fas fa-print me-1"></i> Buka Format & Unduh PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function aturTargetFormatManual(mode) {
    const blokGuru  = document.getElementById('fnm_blok_guru');
    const blokKelas = document.getElementById('fnm_blok_kelas');
    const blokMapel = document.getElementById('fnm_blok_mapel');

    const selGuru  = document.getElementById('fnm_guru_id');
    const selKelas = document.getElementById('fnm_kelas_id');
    const selMapel = document.getElementById('fnm_mapel_id');

    blokGuru.style.display  = (mode === 'guru') ? 'block' : 'none';
    blokKelas.style.display = (mode !== 'guru') ? 'block' : 'none';
    blokMapel.style.display = (mode === 'kelas_satu_mapel') ? 'block' : 'none';

    selGuru.required  = (mode === 'guru');
    selKelas.required = (mode !== 'guru');
    selMapel.required = (mode === 'kelas_satu_mapel');
}
</script>

@php
    $listJenisUjianAdmin = \App\Models\JenisUjian::orderBy('id', 'asc')->get();
    $listKelasAdmin      = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
    $listMapelAdmin      = \App\Models\Mapel::orderBy('nama_mapel', 'asc')->get();
@endphp

<div class="modal fade" id="modalDownloadFormatAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark">
                    <i class="fas fa-file-excel text-success me-2"></i> Download Format Nilai Excel (Kosong)
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.nilai.download_format') }}" method="GET" onsubmit="return cekFilterDownloadAdmin(this)">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            <option value="">-- Pilih Jenis Ujian --</option>
                            @foreach($listJenisUjianAdmin as $ju)
                                <option value="{{ $ju->id }}">{{ $ju->nama_jenis }}</option>
                            @endforeach
                        </select>
                        <div class="form-text small">
                            • <b>Sumatif Akhir Semester (SAS)</b> → otomatis kolom <b>NILAI STS GANJIL</b>.<br>
                            • <b>Sumatif Akhir Tahun (SAT)</b> → otomatis kolom <b>NILAI STS GENAP</b>.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Kolom Nilai STS (Opsional / Otomatis)</label>
                        <select name="jenis_sts" class="form-select shadow-none">
                            <option value="">Otomatis Sesuai Jenis Ujian (SAS = Ganjil, SAT = Genap)</option>
                            <option value="ganjil">Paksa Tampilkan: NILAI STS GANJIL (untuk SAS)</option>
                            <option value="genap">Paksa Tampilkan: NILAI STS GENAP (untuk SAT)</option>
                        </select>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fas fa-bolt me-1"></i> Pilih <b>Kelas</b> (untuk mengunduh semua mapel di kelas tersebut) <b>atau</b> pilih <b>Mata Pelajaran</b> (untuk mengunduh semua kelas pada mapel tersebut) agar file langsung terunduh dalam 1–2 detik.
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Pilih Kelas</label>
                            <select name="kelas_id" id="dlKelasAdmin" class="form-select shadow-none">
                                <option value="">-- Semua Kelas --</option>
                                @foreach($listKelasAdmin as $kls)
                                    <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Pilih Mata Pelajaran</label>
                            <select name="mapel_id" id="dlMapelAdmin" class="form-select shadow-none">
                                <option value="">-- Semua Mapel --</option>
                                @foreach($listMapelAdmin as $mpl)
                                    <option value="{{ $mpl->id }}">{{ $mpl->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitDlAdmin" class="btn btn-sm btn-success rounded-pill px-4 fw-semibold">
                        <i class="fas fa-download me-1"></i> Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function cekFilterDownloadAdmin(form) {
    const kelas = document.getElementById('dlKelasAdmin').value;
    const mapel = document.getElementById('dlMapelAdmin').value;

    if (!kelas && !mapel) {
        alert('Silakan pilih minimal salah satu: Kelas atau Mata Pelajaran agar proses download cepat.');
        return false;
    }

    const btn = document.getElementById('btnSubmitDlAdmin');
    const teksAsli = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyiapkan...';

    setTimeout(() => {
        btn.innerHTML = teksAsli;
        const modalEl = document.getElementById('modalDownloadFormatAdmin');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
        }
    }, 1800);

    return true;
}
</script>