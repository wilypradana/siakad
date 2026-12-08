@extends('layouts.admin')

@section('title', 'Manajemen Nilai Kurikulum Merdeka')

@section('content')
@php
    $listJenisAll = $data_jenis ?? \App\Models\JenisUjian::orderBy('id', 'asc')->get();
    $listKelasAll = $data_kelas ?? \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
    $listMapelAll = $data_mapel ?? \App\Models\Mapel::orderBy('nama_mapel', 'asc')->get();
    $listGuruAll  = \App\Models\Guru::orderBy('nama', 'asc')->get();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="mb-0 fw-bold">Manajemen Nilai</h2>
        <p class="text-muted mb-0 small">Rekapitulasi, input, dan administrasi format nilai Kurikulum Merdeka.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahNilai">
            <i class="fas fa-plus me-1"></i> Input Nilai Baru
        </button>
        <button type="button" class="btn btn-success rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDownloadFormatAdmin">
            <i class="fas fa-file-excel me-1"></i> Format Excel (Kosong)
        </button>
        <button type="button" class="btn btn-outline-primary bg-white rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCetakFormatNilaiManual">
            <i class="fas fa-file-signature me-1"></i> Format Manual (Guru)
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 10px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="border-radius: 10px;">
        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- FORM FILTER -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body bg-light" style="border-radius: 12px;">
        <form action="{{ route('admin.nilai.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small mb-1">Filter Kelas</label>
                <select name="kelas_id" class="form-select shadow-sm">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($listKelasAll as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary small mb-1">Filter Mata Pelajaran</label>
                <select name="mapel_id" class="form-select shadow-sm">
                    <option value="">-- Semua Mata Pelajaran --</option>
                    @foreach($listMapelAll as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-secondary small mb-1">Filter Jenis Ujian</label>
                <select name="jenis_ujian_id" class="form-select shadow-sm">
                    <option value="">-- Semua Jenis Ujian --</option>
                    @foreach($listJenisAll as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_ujian_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary shadow-sm w-100 fw-bold">
                    <i class="fas fa-filter me-1"></i> Tampilkan
                </button>
                @if(request()->hasAny(['kelas_id', 'mapel_id', 'jenis_ujian_id']))
                    <a href="{{ route('admin.nilai.index') }}" class="btn btn-outline-secondary bg-white shadow-sm" title="Reset Filter">
                        <i class="fas fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- TABEL REKAP NILAI -->
<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center py-3" width="4%">No</th>
                        <th class="py-3">Nama Siswa</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Jenis Ujian</th>
                        <th class="text-center py-3">TP 1</th>
                        <th class="text-center py-3">TP 2</th>
                        <th class="text-center py-3">TP 3</th>
                        <th class="text-center py-3">STS</th>
                        <th class="text-center py-3">Ujian</th>
                        <th class="text-center py-3">Nilai Akhir</th>
                        <th class="text-center py-3" width="11%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_nilai as $index => $nilai)
                    @php
                        $kkmMapel   = (int) ($nilai->mapel->kkm ?? 75);
                        $nilaiAkhir = $nilai->nilai_akhir;
                        $isTuntas   = is_numeric($nilaiAkhir) && $nilaiAkhir >= $kkmMapel;
                    @endphp
                    <tr>
                        <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $nilai->siswa->nama ?? '-' }}</div>
                            <div class="text-muted" style="font-size: .76rem;">
                                NIS: {{ $nilai->siswa->nis ?? '-' }}
                                @if(isset($nilai->siswa->kelas->nama_kelas))
                                    · <span class="fw-semibold text-primary">{{ $nilai->siswa->kelas->nama_kelas }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $nilai->mapel->nama_mapel ?? '-' }}</div>
                            <span class="badge bg-light text-secondary border" style="font-size: .68rem;">KKM: {{ $kkmMapel }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-25 text-dark border border-info border-opacity-50">
                                {{ $nilai->jenisUjian->nama_jenis ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">{{ $nilai->sumatif_1 ?? '-' }}</td>
                        <td class="text-center">{{ $nilai->sumatif_2 ?? '-' }}</td>
                        <td class="text-center">{{ $nilai->sumatif_3 ?? '-' }}</td>
                        <td class="text-center bg-warning bg-opacity-10">{{ $nilai->nilai_sts ?? '-' }}</td>
                        <td class="text-center bg-light fw-semibold">{{ $nilai->nilai_ujian ?? '-' }}</td>
                        <td class="text-center">
                            @if($nilaiAkhir !== null && $nilaiAkhir !== '')
                                <span class="badge rounded-pill px-3 py-2 fs-6 {{ $isTuntas ? 'bg-success bg-opacity-15 text-success' : 'bg-danger bg-opacity-15 text-danger' }}"
                                      style="{{ $isTuntas ? 'background-color:#d1fae5 !important; color:#065f46 !important;' : 'background-color:#fee2e2 !important; color:#b91c1c !important;' }}">
                                    {{ $nilaiAkhir }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm shadow-sm">
                                <button type="button"
                                        class="btn btn-warning text-dark btn-edit-nilai"
                                        title="Edit Nilai"
                                        data-update-url="{{ route('nilai.update', $nilai->id) }}"
                                        data-jenis-id="{{ $nilai->jenis_ujian_id }}"
                                        data-siswa-id="{{ $nilai->siswa_id }}"
                                        data-siswa-label="{{ ($nilai->siswa->nis ?? '-') . ' - ' . ($nilai->siswa->nama ?? '-') }}"
                                        data-mapel-id="{{ $nilai->mapel_id }}"
                                        data-s1="{{ $nilai->sumatif_1 ?? '' }}"
                                        data-s2="{{ $nilai->sumatif_2 ?? '' }}"
                                        data-s3="{{ $nilai->sumatif_3 ?? '' }}"
                                        data-sts="{{ $nilai->nilai_sts ?? '' }}"
                                        data-ujian="{{ $nilai->nilai_ujian ?? '' }}"
                                        data-desc-tinggi="{{ $nilai->deskripsi_tercapai ?? '' }}"
                                        data-desc-rendah="{{ $nilai->deskripsi_peningkatan ?? '' }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Nilai" onclick="return confirm('Yakin ingin menghapus data nilai {{ $nilai->siswa->nama ?? 'ini' }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-5">
                            <i class="fas fa-folder-open fa-2x opacity-25 mb-2"></i>
                            <div class="fw-semibold">Data nilai tidak ditemukan untuk filter ini.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- =====================================================================
     MODAL 1: INPUT NILAI BARU
===================================================================== -->
<div class="modal fade" id="modalTambahNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Input Rekap Nilai Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenis Ujian / Rapor <span class="text-danger">*</span></label>
                            <select name="jenis_ujian_id" id="add_jenis_id" class="form-select" required onchange="hitungPreviewAdmin('add')">
                                <option value="">-- Pilih Jenis Ujian --</option>
                                @foreach($listJenisAll as $jenis)
                                    <option value="{{ $jenis->id }}" data-nama="{{ strtolower($jenis->nama_jenis) }}">
                                        {{ $jenis->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mapel_id" id="add_mapel_id" class="form-select" required onchange="hitungPreviewAdmin('add')">
                                <option value="" data-kkm="75">-- Pilih Mata Pelajaran --</option>
                                @foreach($listMapelAll as $mapel)
                                    <option value="{{ $mapel->id }}" data-kkm="{{ $mapel->kkm ?? 75 }}">
                                        {{ $mapel->nama_mapel }} (KKM: {{ $mapel->kkm ?? 75 }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter cepat siswa agar tidak scroll ribuan nama -->
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Filter Kelas Siswa</label>
                            <select id="add_filter_kelas_siswa" class="form-select form-select-sm bg-light" onchange="filterOpsiSiswaTambah()">
                                <option value="">Semua Kelas</option>
                                @foreach($listKelasAll as $kls)
                                    <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Cari Nama / NIS Siswa</label>
                            <input type="text" id="add_cari_siswa" class="form-control form-control-sm bg-light" placeholder="Ketik nama atau NIS untuk menyaring..." oninput="filterOpsiSiswaTambah()">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Pilih Siswa <span class="text-danger">*</span></label>
                            <select name="siswa_id" id="add_siswa_id" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Rentang nilai 0–100. Untuk mode <b>STS</b>, cukup isi kolom <b>Nilai Ujian</b>.</span>
                            <span class="badge bg-light text-dark border px-3 py-2" id="add_preview_box">
                                KKM: <b id="add_kkm_lbl">75</b> · Estimasi Nilai Akhir: <b id="add_akhir_lbl" class="fs-6">-</b>
                            </span>
                        </div>

                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 1 (TP 1)</label>
                            <input type="number" step="0.01" name="sumatif_1" id="add_s1" class="form-control text-center" placeholder="0" min="0" max="100" oninput="hitungPreviewAdmin('add')">
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 2 (TP 2)</label>
                            <input type="number" step="0.01" name="sumatif_2" id="add_s2" class="form-control text-center" placeholder="0" min="0" max="100" oninput="hitungPreviewAdmin('add')">
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 3 (TP 3)</label>
                            <input type="number" step="0.01" name="sumatif_3" id="add_s3" class="form-control text-center" placeholder="0" min="0" max="100" oninput="hitungPreviewAdmin('add')">
                        </div>
                        <div class="col-6 col-md" id="add_wrap_sts">
                            <label class="form-label small fw-bold text-warning-emphasis">Nilai STS</label>
                            <input type="number" step="0.01" name="nilai_sts" id="add_sts" class="form-control text-center bg-warning bg-opacity-10" placeholder="Kosong jika bukan SAS/SAT" min="0" max="100" oninput="hitungPreviewAdmin('add')">
                        </div>
                        <div class="col-12 col-md">
                            <label class="form-label small fw-bold text-primary">Nilai Ujian</label>
                            <input type="number" step="0.01" name="nilai_ujian" id="add_ujian" class="form-control text-center fw-bold bg-light" placeholder="0" min="0" max="100" oninput="hitungPreviewAdmin('add')">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-success">Deskripsi Capaian Tertinggi (Opsional)</label>
                            <input type="text" name="deskripsi_tercapai" class="form-control form-control-sm" placeholder="Menunjukkan penguasaan yang baik dalam...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-danger">Deskripsi Perlu Bimbingan (Opsional)</label>
                            <input type="text" name="deskripsi_peningkatan" class="form-control form-control-sm" placeholder="Perlu bimbingan dan peningkatan dalam hal...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="fas fa-save me-1"></i> Simpan & Hitung Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =====================================================================
     MODAL 2: EDIT NILAI (TUNGGAL & RINGAN)
===================================================================== -->
<div class="modal fade" id="modalEditNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 text-start">
            <div class="modal-header bg-warning border-0">
                <h5 class="modal-title text-dark fw-bold"><i class="fas fa-edit me-2"></i>Edit Nilai Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditNilaiAdmin" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Jenis Ujian / Rapor <span class="text-danger">*</span></label>
                            <select name="jenis_ujian_id" id="edit_jenis_id" class="form-select" required onchange="hitungPreviewAdmin('edit')">
                                @foreach($listJenisAll as $jenis)
                                    <option value="{{ $jenis->id }}" data-nama="{{ strtolower($jenis->nama_jenis) }}">
                                        {{ $jenis->nama_jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Siswa <span class="text-danger">*</span></label>
                            <select name="siswa_id" id="edit_siswa_id" class="form-select" required>
                                @foreach($data_siswa as $siswa)
                                    <option value="{{ $siswa->id }}">{{ $siswa->nis }} - {{ $siswa->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mapel_id" id="edit_mapel_id" class="form-select" required onchange="hitungPreviewAdmin('edit')">
                                @foreach($listMapelAll as $mapel)
                                    <option value="{{ $mapel->id }}" data-kkm="{{ $mapel->kkm ?? 75 }}">
                                        {{ $mapel->nama_mapel }} (KKM: {{ $mapel->kkm ?? 75 }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="text-muted small">Perubahan komponen nilai otomatis menghitung ulang <b>Nilai Akhir</b>.</span>
                            <span class="badge bg-light text-dark border px-3 py-2" id="edit_preview_box">
                                KKM: <b id="edit_kkm_lbl">75</b> · Estimasi Nilai Akhir: <b id="edit_akhir_lbl" class="fs-6">-</b>
                            </span>
                        </div>

                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 1 (TP 1)</label>
                            <input type="number" step="0.01" name="sumatif_1" id="edit_s1" class="form-control text-center" min="0" max="100" oninput="hitungPreviewAdmin('edit')">
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 2 (TP 2)</label>
                            <input type="number" step="0.01" name="sumatif_2" id="edit_s2" class="form-control text-center" min="0" max="100" oninput="hitungPreviewAdmin('edit')">
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold">Sumatif 3 (TP 3)</label>
                            <input type="number" step="0.01" name="sumatif_3" id="edit_s3" class="form-control text-center" min="0" max="100" oninput="hitungPreviewAdmin('edit')">
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small fw-bold text-warning-emphasis">Nilai STS</label>
                            <input type="number" step="0.01" name="nilai_sts" id="edit_sts" class="form-control text-center bg-warning bg-opacity-10" min="0" max="100" oninput="hitungPreviewAdmin('edit')">
                        </div>
                        <div class="col-12 col-md">
                            <label class="form-label small fw-bold text-primary">Nilai Ujian</label>
                            <input type="number" step="0.01" name="nilai_ujian" id="edit_ujian" class="form-control text-center fw-bold bg-light" min="0" max="100" oninput="hitungPreviewAdmin('edit')">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-success">Deskripsi Capaian Tertinggi</label>
                            <input type="text" name="deskripsi_tercapai" id="edit_desc_tinggi" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-danger">Deskripsi Perlu Bimbingan</label>
                            <input type="text" name="deskripsi_peningkatan" id="edit_desc_rendah" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold">
                        <i class="fas fa-save me-1"></i> Update Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =====================================================================
     MODAL 3: CETAK / UNDUH FORMAT NILAI MANUAL UNTUK GURU
===================================================================== -->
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
                            @foreach($listJenisAll->sortByDesc('id') as $ju)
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
                            @foreach($listGuruAll as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="fnm_blok_kelas" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Pilih Kelas <span class="text-danger">*</span></label>
                        <select name="kelas_id" id="fnm_kelas_id" class="form-select shadow-none">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($listKelasAll as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="fnm_blok_mapel" style="display: none;">
                        <label class="form-label small fw-bold text-dark">Pilih Mata Pelajaran <span class="text-danger">*</span></label>
                        <select name="mapel_id" id="fnm_mapel_id" class="form-select shadow-none">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($listMapelAll as $m)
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

<!-- =====================================================================
     MODAL 4: DOWNLOAD FORMAT NILAI EXCEL (KOSONG)
===================================================================== -->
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
                            @foreach($listJenisAll as $ju)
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
                                @foreach($listKelasAll as $kls)
                                    <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Pilih Mata Pelajaran</label>
                            <select name="mapel_id" id="dlMapelAdmin" class="form-select shadow-none">
                                <option value="">-- Semua Mapel --</option>
                                @foreach($listMapelAll as $mpl)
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

@php
    $daftarSiswaJson = $data_siswa->map(function ($s) {
        return [
            'id'       => $s->id,
            'kelas_id' => (string) ($s->kelas_id ?? ''),
            'label'    => ($s->nis ?? '-') . ' - ' . $s->nama,
            'cari'     => strtolower(($s->nis ?? '') . ' ' . $s->nama),
        ];
    })->values();
@endphp

<script>
/* ---------- Data Siswa untuk Filter Cepat di Modal Tambah ---------- */
const DAFTAR_SISWA_ADMIN = {!! json_encode($daftarSiswaJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

function filterOpsiSiswaTambah() {
    const kelasId = document.getElementById('add_filter_kelas_siswa')?.value || '';
    const kata    = (document.getElementById('add_cari_siswa')?.value || '').trim().toLowerCase();
    const select  = document.getElementById('add_siswa_id');
    if (!select) return;

    const terpilihSebelumnya = select.value;
    select.innerHTML = '<option value="">-- Pilih Siswa --</option>';

    DAFTAR_SISWA_ADMIN.forEach(s => {
        const cocokKelas = !kelasId || s.kelas_id === kelasId;
        const cocokKata  = !kata || s.cari.includes(kata);
        if (cocokKelas && cocokKata) {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.label;
            if (String(s.id) === String(terpilihSebelumnya)) opt.selected = true;
            select.appendChild(opt);
        }
    });
}

/* ---------- Kalkulator Pratinjau Nilai Akhir & KKM ---------- */
function hitungPreviewAdmin(prefix) {
    const mapelSel = document.getElementById(`${prefix}_mapel_id`);
    const jenisSel = document.getElementById(`${prefix}_jenis_id`);
    const kkm      = parseInt(mapelSel?.selectedOptions[0]?.dataset?.kkm || '75', 10);
    const namaJenis = jenisSel?.selectedOptions[0]?.dataset?.nama || '';

    const kkmLbl   = document.getElementById(`${prefix}_kkm_lbl`);
    const akhirLbl = document.getElementById(`${prefix}_akhir_lbl`);
    if (kkmLbl) kkmLbl.textContent = kkm;
    if (!akhirLbl) return;

    const s1Raw    = document.getElementById(`${prefix}_s1`)?.value ?? '';
    const s2Raw    = document.getElementById(`${prefix}_s2`)?.value ?? '';
    const s3Raw    = document.getElementById(`${prefix}_s3`)?.value ?? '';
    const stsRaw   = document.getElementById(`${prefix}_sts`)?.value ?? '';
    const ujianRaw = document.getElementById(`${prefix}_ujian`)?.value ?? '';

    if (s1Raw === '' && s2Raw === '' && s3Raw === '' && stsRaw === '' && ujianRaw === '') {
        akhirLbl.textContent = '-';
        akhirLbl.className = 'fs-6 text-muted';
        return;
    }

    const s1    = parseFloat(s1Raw) || 0;
    const s2    = parseFloat(s2Raw) || 0;
    const s3    = parseFloat(s3Raw) || 0;
    const ujian = parseFloat(ujianRaw) || 0;

    let nilaiAkhir = 0;
    if (namaJenis.includes('tengah semester')) {
        nilaiAkhir = Math.round(ujian);
    } else if (stsRaw.trim() !== '') {
        const sts = parseFloat(stsRaw) || 0;
        nilaiAkhir = Math.round((s1 + s2 + s3 + sts + ujian) / 5);
    } else {
        const rataSumatif = (s1 + s2 + s3) / 3;
        nilaiAkhir = Math.round((rataSumatif + ujian) / 2);
    }

    akhirLbl.textContent = nilaiAkhir;
    akhirLbl.className = 'fs-6 ' + (nilaiAkhir >= kkm ? 'text-success' : 'text-danger');
}

/* ---------- Buka Modal Edit Tunggal ---------- */
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-edit-nilai');
    if (!btn) return;

    const form = document.getElementById('formEditNilaiAdmin');
    form.action = btn.dataset.updateUrl;

    document.getElementById('edit_jenis_id').value    = btn.dataset.jenisId || '';
    document.getElementById('edit_siswa_id').value    = btn.dataset.siswaId || '';
    document.getElementById('edit_mapel_id').value    = btn.dataset.mapelId || '';
    document.getElementById('edit_s1').value          = btn.dataset.s1 ?? '';
    document.getElementById('edit_s2').value          = btn.dataset.s2 ?? '';
    document.getElementById('edit_s3').value          = btn.dataset.s3 ?? '';
    document.getElementById('edit_sts').value         = btn.dataset.sts ?? '';
    document.getElementById('edit_ujian').value       = btn.dataset.ujian ?? '';
    document.getElementById('edit_desc_tinggi').value = btn.dataset.descTinggi ?? '';
    document.getElementById('edit_desc_rendah').value = btn.dataset.descRendah ?? '';

    hitungPreviewAdmin('edit');

    const modalEl = document.getElementById('modalEditNilai');
    if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
});

/* ---------- Modal Format Nilai Manual Guru ---------- */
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

/* ---------- Modal Download Format Excel ---------- */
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

document.addEventListener('DOMContentLoaded', function () {
    filterOpsiSiswaTambah();
});
</script>
@endsection