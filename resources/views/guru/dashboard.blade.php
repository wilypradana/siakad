@extends('layouts.admin')

@section('title', 'Portal Guru')

@section('content')

<div class="min-vh-100 pb-5">

    {{-- ========================================================
        WELCOME BANNER
    ========================================================= --}}
    <div class="mb-4 overflow-hidden rounded-4 border shadow-sm"
         style="
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-color: #bfdbfe !important;
            border-radius: 16px !important;
         ">

        <div class="position-relative p-4 p-md-5 text-dark">

            <div class="row align-items-center position-relative z-1">

                <div class="col-lg-8">

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                              style="background: #dbeafe; color: #1e40af;">
                            <i class="fas fa-chalkboard-teacher me-1"></i>
                            PORTAL GURU
                        </span>

                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                              style="background: #d1fae5; color: #065f46;">
                            <span class="me-1">●</span>
                            Sistem Aktif
                        </span>
                    </div>

                    <h3 class="fw-bold mb-2 text-dark" style="letter-spacing: -0.5px;">
                        Selamat Datang,
                        {{ $guru->nama }} 👋
                    </h3>

                    <p class="mb-4 text-muted" style="font-size: 0.95rem;">
                        Kelola ujian, materi e-learning, absen, dan pantau kelengkapan input nilai Anda dalam satu ruang kerja terpadu.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="px-3 py-1.5 rounded-pill shadow-sm bg-white border"
                              style="font-size: 0.85rem; border-color: #cbd5e1 !important; color: #475569;">
                            <i class="fas fa-id-badge me-2 text-primary"></i>
                            NIP: {{ $guru->nip ?? '-' }}
                        </span>

                        <span class="px-3 py-1.5 rounded-pill shadow-sm bg-white border"
                              style="font-size: 0.85rem; border-color: #cbd5e1 !important; color: #475569;">
                            <i class="fas fa-layer-group me-2 text-primary"></i>
                            SIMUBUN Terintegrasi
                        </span>
                    </div>

                </div>

                <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                    <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm border"
                        style="width:140px; height:140px; background: #ffffff; border-color: #bfdbfe !important; color: #2563eb;">
                        <i class="fas fa-chalkboard-teacher" style="font-size:3.5rem; opacity:0.85;"></i>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ========================================================
        ALERT NOTIFIKASI
    ========================================================= --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center mb-4 p-3" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle fs-5 me-3 text-success"></i>
            <div class="fw-medium small">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center mb-4 p-3" style="background-color: #f8d7da; color: #842029;">
            <i class="fas fa-exclamation-circle fs-5 me-3 text-danger"></i>
            <div class="fw-medium small">{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ========================================================
        QUICK ACCESS (Modul Utama)
    ========================================================= --}}
    <div class="d-flex align-items-center justify-content-between mb-3 mt-2">
        <div>
            <div class="text-uppercase fw-bold mb-1" style="font-size:.7rem; letter-spacing:.1em; color: #2563eb;">
                Akses Cepat
            </div>
            <h5 class="fw-bold mb-0 text-dark">Modul Utama</h5>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <a href="{{ route('ujian.index') }}" class="text-decoration-none">
                <div class="h-100 rounded-3 border bg-white shadow-sm p-3.5 position-relative overflow-hidden transition-all"
                    style="border-color: #086aeb !important;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 shadow-sm"
                            style="width:52px; height:52px; background: #f1f3f1; color: #2563eb;">
                            <i class="fas fa-laptop-code fs-5"></i>
                        </div>
                        <div class="ms-3">
                            <div class="small fw-bold text-primary mb-0.5" style="font-size: 0.75rem; letter-spacing: 0.5px;">MODUL UJIAN & CBT</div>
                            <h6 class="fw-bold text-dark mb-1">Portal Ujian Siswa</h6>
                            <p class="text-muted small mb-0" style="font-size: 0.8rem;">Kelola jadwal, bank soal, dan pengawasan ujian.</p>
                        </div>
                        <div class="ms-auto">
                            <div class="d-flex align-items-center justify-content-center rounded-circle border" style="width:32px; height:32px; background:#f8fafc; border-color: #e2e8f0 !important;">
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-6">
            <a href="{{ route('guru.elearning.index') }}" class="text-decoration-none">
                <div class="h-100 rounded-3 border bg-white shadow-sm p-3.5 position-relative overflow-hidden transition-all"
                    style="border-color: #086aeb !important;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 shadow-sm"
                            style="width:52px; height:52px; background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-book-reader fs-5"></i>
                        </div>
                        <div class="ms-3">
                            <div class="small fw-bold text-primary mb-0.5" style="font-size: 0.75rem; letter-spacing: 0.5px;">MODUL BELAJAR DIGITAL</div>
                            <h6 class="fw-bold text-dark mb-1">Portal E-Learning</h6>
                            <p class="text-muted small mb-0" style="font-size: 0.8rem;">Bagikan materi, tugas mandiri, dan rekap belajar.</p>
                        </div>
                        <div class="ms-auto">
                            <div class="d-flex align-items-center justify-content-center rounded-circle border" style="width:32px; height:32px; background:#f8fafc; border-color: #e2e8f0 !important;">
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- ========================================================
        RINGKASAN KELENGKAPAN INPUT NILAI PER JENIS UJIAN
    ========================================================= --}}
    @if(!empty($ringkasanJenis) && count($jadwal_mengajar) > 0)
    <div class="card border shadow-sm rounded-3 mb-4" style="border-color: #e2e8f0 !important;">
        <div class="card-body p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <div class="fw-bold text-dark small">
                    <i class="fas fa-clipboard-check text-primary me-1"></i> Rekap Kelengkapan Input Nilai per Jenis Ujian
                </div>
                <div class="small text-muted" style="font-size: .75rem;">
                    Klik badge ujian pada tabel di bawah untuk langsung membuka form input nilai ujian tersebut.
                </div>
            </div>

            <div class="row g-2">
                @foreach($ringkasanJenis as $rj)
                    @php
                        $semuaBerhasil = $rj['total'] > 0 && $rj['lengkap'] >= $rj['total'];
                        $adaSebagian   = !$semuaBerhasil && $rj['lengkap'] > 0;
                    @endphp
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between rounded-3 border px-3 py-2"
                             style="background: {{ $semuaBerhasil ? '#ecfdf5' : ($adaSebagian ? '#fffbeb' : '#f8fafc') }};
                                    border-color: {{ $semuaBerhasil ? '#a7f3d0' : ($adaSebagian ? '#fde68a' : '#e2e8f0') }} !important;">
                            <div>
                                <div class="fw-bold text-dark" style="font-size: .83rem;">{{ $rj['nama'] }}</div>
                                <div class="text-muted" style="font-size: .73rem;">
                                    {{ $semuaBerhasil ? 'Semua kelas sudah lengkap' : ($rj['total'] - $rj['lengkap']) . ' kelas belum lengkap' }}
                                </div>
                            </div>
                            <span class="badge rounded-pill px-2.5 py-1.5 fw-bold {{ $semuaBerhasil ? 'bg-success' : ($adaSebagian ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ $rj['lengkap'] }} / {{ $rj['total'] }} Kelas
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ========================================================
        DAFTAR KELAS & PEMBELAJARAN
    ========================================================= --}}
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-3">
        <div>
            <div class="text-uppercase fw-bold mb-1" style="font-size:.7rem; letter-spacing:.1em; color: #2563eb;">
                Pembelajaran
            </div>
            <h5 id="mapel-bawah" class="fw-bold mb-1 text-dark">Kelas & Mata Pelajaran</h5>
            <p class="text-muted small mb-0">Daftar kelas mengajar beserta status pengisian nilai tiap jenis ujian.</p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <select id="filterStatusNilaiGuru" class="form-select form-select-sm bg-white shadow-sm rounded-pill px-3" style="width: auto; font-size: .8rem;" onchange="filterBarisMapelGuru(this.value)">
                <option value="semua">Tampilkan: Semua ({{ count($jadwal_mengajar) }})</option>
                <option value="belum_lengkap">Belum Lengkap / Kosong</option>
                <option value="lengkap">Sudah Lengkap Semua Ujian</option>
            </select>
            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-1.5 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDownloadExcelGuru">
                <i class="fas fa-file-excel me-1"></i> Download Format Nilai (Excel)
            </button>
            <span class="badge rounded-pill bg-white text-secondary border shadow-sm px-3 py-2 fw-semibold d-none d-md-inline-block" style="border-color: #e2e8f0 !important;">
                <i class="fas fa-layer-group me-1 text-primary"></i> Total: {{ count($jadwal_mengajar) }} Kelas
            </span>
        </div>
    </div>

    {{-- TABLE KELAS & MAPEL --}}
    <div class="card border shadow-sm rounded-3 overflow-hidden mb-4" style="border-color: #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary" style="border-bottom: 2px solid #e2e8f0; font-size: 0.85rem;">
                    <tr>
                        <th class="border-0 text-center py-3" width="5%">#</th>
                        <th class="border-0 py-3" width="30%">Mata Pelajaran</th>
                        <th class="border-0 py-3" width="15%">Kelas Tujuan</th>
                        <th class="border-0 py-3" width="28%">Status Nilai per Jenis Ujian</th>
                        <th class="border-0 text-center py-3" width="22%">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal_mengajar as $index => $jadwal)
                        <tr class="baris-ajar-guru" data-status-lengkap="{{ $jadwal->semua_jenis_lengkap ? 'lengkap' : 'belum_lengkap' }}">
                            <td class="text-center py-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary fw-bold border" style="width:28px;height:28px;font-size:.8rem; border-color: #cbd5e1 !important;">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 me-3 shadow-sm border" style="width:38px; height:38px; background:#f8fafc; color:#2563eb; border-color: #e2e8f0 !important;">
                                        <i class="fas fa-book small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $jadwal->mapel->nama_mapel }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <i class="fas fa-users me-1" style="font-size: 9px;"></i> {{ $jadwal->total_siswa ?? 0 }} Siswa
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="badge rounded-pill border px-2.5 py-1 fw-medium" style="background-color: #eff6ff; color: #1e40af; border-color: #bfdbfe !important;">
                                    <i class="fas fa-door-open me-1"></i> {{ $jadwal->kelas->nama_kelas }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex flex-wrap gap-1.5">
                                    @foreach($jadwal->status_per_jenis ?? [] as $st)
                                        @php
                                            if ($st['status'] === 'lengkap') {
                                                $bgStyle   = 'background:#d1fae5; color:#065f46; border-color:#6ee7b7;';
                                                $ikon      = 'fa-check-circle';
                                                $ketHover  = 'Lengkap (' . $st['terisi'] . '/' . $st['total'] . ' siswa)';
                                            } elseif ($st['status'] === 'sebagian') {
                                                $bgStyle   = 'background:#fef3c7; color:#92400e; border-color:#fcd34d;';
                                                $ikon      = 'fa-adjust';
                                                $ketHover  = 'Baru sebagian (' . $st['terisi'] . '/' . $st['total'] . ' siswa)';
                                            } else {
                                                $bgStyle   = 'background:#f1f5f9; color:#64748b; border-color:#cbd5e1;';
                                                $ikon      = 'fa-circle';
                                                $ketHover  = 'Belum diinput (0/' . $st['total'] . ' siswa)';
                                            }
                                        @endphp
                                        <a href="{{ route('guru.input_nilai', ['kelas_id' => $jadwal->kelas_id, 'mapel_id' => $jadwal->mapel_id, 'jenis_ujian_id' => $st['jenis_id']]) }}"
                                           class="badge text-decoration-none border px-2 py-1.5 fw-semibold"
                                           style="{{ $bgStyle }} font-size: .73rem;"
                                           title="{{ $st['nama_jenis'] }}: {{ $ketHover }} — Klik untuk membuka">
                                            <i class="fas {{ $ikon }} me-1"></i>{{ $st['nama_jenis'] }}
                                            <span class="opacity-75">({{ $st['terisi'] }}/{{ $st['total'] }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-center py-3">
                                <div class="d-flex justify-content-center gap-1.5">
                                    <a href="{{ route('guru.absensi', ['kelas_id' => $jadwal->kelas_id, 'mapel_id' => $jadwal->mapel_id]) }}" class="btn btn-sm btn-outline-success px-2.5 py-1 fw-semibold d-flex align-items-center" style="font-size: 0.8rem;">
                                        <i class="fas fa-user-check me-1"></i> Absensi
                                    </a>
                                    <a href="{{ route('guru.input_nilai', ['kelas_id' => $jadwal->kelas_id, 'mapel_id' => $jadwal->mapel_id]) }}" class="btn btn-sm btn-primary px-2.5 py-1 fw-semibold d-flex align-items-center" style="font-size: 0.8rem;">
                                        <i class="fas fa-edit me-1"></i> Input Nilai
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center">
                                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle border shadow-sm" style="width:60px; height:60px; background:#f8fafc; color:#94a3b8; border-color: #e2e8f0 !important;">
                                    <i class="fas fa-calendar-times fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark">Belum Ada Jadwal Mengajar</h6>
                                <p class="text-muted small mb-0">Silakan hubungi Admin Kurikulum/Tata Usaha untuk mengatur jadwal.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========================================================
        FOOTER INFO
    ========================================================= --}}
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 rounded-3 border bg-white px-4 py-3 shadow-sm mb-3" style="border-color: #e2e8f0 !important;">
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center justify-content-center rounded-circle me-3 shadow-sm border" style="width:36px; height:36px; background:#f8fafc; color:#10b981; border-color: #e2e8f0 !important;">
                <i class="fas fa-shield-alt small"></i>
            </div>
            <div>
                <div class="fw-bold text-dark small">Portal Guru SIMUBUN</div>
                <div class="text-muted" style="font-size: 0.75rem;">Sistem pengelolaan pembelajaran & akademik berbasis Cloud.</div>
            </div>
        </div>
        <div class="text-muted small fw-medium bg-light rounded-2 px-3 py-1.5 border" style="border-color: #e2e8f0 !important; font-size: 0.75rem;">
            <i class="fas fa-lock text-success me-1"></i> Secured Connection
        </div>
    </div>

</div>

<style>
    .transition-all { transition: all 0.2s ease-in-out; }
    .transition-all:hover { transform: translateY(-2px); }
    .table-hover tbody tr:hover td { background-color: #f8fafc; }
</style>

@php
    $listJenisGuru = $data_jenis ?? \App\Models\JenisUjian::orderBy('id', 'desc')->get();
    $listAjarGuru  = collect($jadwal_mengajar ?? [])
        ->filter(fn($j) => isset($j->kelas, $j->mapel))
        ->unique(fn($j) => $j->kelas_id . '|' . $j->mapel_id)
        ->values();
@endphp

<div class="modal fade" id="modalDownloadExcelGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom">
                <h6 class="modal-title fw-bold text-dark">
                    <i class="fas fa-file-excel text-success me-2"></i> Download Format Input Nilai (Excel)
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('guru.nilai.download_format') }}" method="GET" id="formDownloadExcelGuru">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">1. Pilih Jenis Ujian <span class="text-danger">*</span></label>
                        <select name="jenis_ujian_id" class="form-select shadow-none" required>
                            @foreach($listJenisGuru->sortByDesc('id') as $ju)
                                <option value="{{ $ju->id }}">{{ $ju->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">2. Kelas & Mata Pelajaran</label>
                        <select id="pilih_ajar_guru" class="form-select shadow-none" onchange="setKelasMapelGuru(this.value)">
                            <option value="">-- Semua Kelas & Mapel Saya (Multi-Sheet) --</option>
                            @foreach($listAjarGuru as $ajar)
                                <option value="{{ $ajar->kelas_id }}|{{ $ajar->mapel_id }}">
                                    {{ $ajar->kelas->nama_kelas }} — {{ $ajar->mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="kelas_id" id="guru_dl_kelas_id">
                        <input type="hidden" name="mapel_id" id="guru_dl_mapel_id">
                        <div class="form-text small">
                            Nilai ujian online (CBT) yang sudah masuk otomatis terisi di dalam file Excel.
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-4 fw-semibold">
                        <i class="fas fa-download me-1"></i> Download (.xlsx)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setKelasMapelGuru(val) {
    const kInput = document.getElementById('guru_dl_kelas_id');
    const mInput = document.getElementById('guru_dl_mapel_id');
    if (!val) {
        kInput.value = '';
        mInput.value = '';
        return;
    }
    const parts = val.split('|');
    kInput.value = parts[0] || '';
    mInput.value = parts[1] || '';
}

function filterBarisMapelGuru(mode) {
    document.querySelectorAll('.baris-ajar-guru').forEach(row => {
        const status = row.getAttribute('data-status-lengkap');
        row.style.display = (mode === 'semua' || status === mode) ? '' : 'none';
    });
}
</script>

@endsection