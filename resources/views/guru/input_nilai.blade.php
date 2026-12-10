@extends('layouts.admin')

@section('title', 'Input Nilai & Capaian TP')

@section('content')
@php
    $namaJenisAktif = strtolower($jenisAktif->nama_jenis ?? (\App\Models\JenisUjian::find($jenis_terpilih)->nama_jenis ?? ''));
    $isStsMode      = $is_sts ?? (strpos($namaJenisAktif, 'tengah semester') !== false);
    $isSasMode      = $is_sas ?? (bool) preg_match('/(akhir semester|\bsas\b)/i', $namaJenisAktif);
    $isSatMode      = $is_sat ?? (bool) preg_match('/(akhir tahun|\bsat\b)/i', $namaJenisAktif);
    $isSasOrSat     = $isSasMode || $isSatMode;

    $labelStsCol    = $label_kolom_sts ?? ($isSatMode ? 'Nilai STS Genap' : 'Nilai STS Ganjil');
    $labelUjianCol  = $isSasMode ? 'Nilai Ujian (SAS)' : ($isSatMode ? 'Nilai Ujian (SAT)' : 'Nilai Ujian');

    $namaKelas = $kelas->nama_kelas ?? (\App\Models\Kelas::find($kelas_id)->nama_kelas ?? 'Data Kelas');
    $kkm       = (int) ($mapel->kkm ?? 75); // default 75 dari tabel mapels
    $jmlSiswa  = count($data_siswa);
@endphp

<style>
    .inv { --inv-line:#e8edf5; --inv-muted:#64748b; --inv-text:#0f172a; --inv-blue:#2563eb; }

    /* ---------- HEADER ---------- */
    .inv-back { color: var(--inv-muted); text-decoration: none; font-size: .85rem; font-weight: 600; }
    .inv-back:hover { color: var(--inv-blue); }
    .inv-title { font-weight: 700; color: var(--inv-text); letter-spacing: -.3px; }
    .inv-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fff; border: 1px solid var(--inv-line);
        border-radius: 999px; padding: 4px 12px;
        font-size: .8rem; color: var(--inv-muted);
    }
    .inv-chip b { color: var(--inv-text); }

    /* ---------- CARD ---------- */
    .inv-card { background:#fff; border:1px solid var(--inv-line); border-radius:16px; }
    .inv-step {
        font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
        color: var(--inv-blue);
    }

    /* ---------- TAB JENIS UJIAN ---------- */
    .inv-tabs { display:flex; gap:8px; overflow-x:auto; padding-bottom:2px; }
    .inv-tab {
        white-space: nowrap; text-decoration: none;
        padding: 8px 16px; border-radius: 999px;
        border: 1px solid var(--inv-line); background:#fff;
        font-size: .85rem; font-weight: 600; color: var(--inv-muted);
        transition: all .15s;
    }
    .inv-tab:hover { border-color:#93c5fd; color: var(--inv-blue); }
    .inv-tab.aktif { background: var(--inv-blue); border-color: var(--inv-blue); color:#fff; box-shadow: 0 4px 12px rgba(37,99,235,.25); }

    .inv-info {
        display:flex; gap:10px; align-items:flex-start;
        background:#eff6ff; border-radius:12px; padding:10px 14px;
        font-size:.83rem; color:#1e3a8a;
    }
    /* ---------- PASTE EXCEL & NOTEPAD ---------- */
    .inv-num.paste-active,
    .inv-desc.paste-active {
        outline: 2px solid #2563eb !important;
        outline-offset: -2px;
        background: #eff6ff !important;
    }
    .inv-num.paste-success,
    .inv-desc.paste-success {
        background: #d1fae5 !important;
        border-color: #10b981 !important;
        transition: background .6s;
    }
    .inv-num.paste-warn,
    .inv-desc.paste-warn {
        background: #fef3c7 !important;
        border-color: #f59e0b !important;
        transition: background .8s;
    }

    /* ---------- GENERATOR (details) ---------- */
    .inv-gen summary {
        list-style: none; cursor: pointer;
        display:flex; align-items:center; justify-content:space-between; gap:12px;
        padding: 14px 20px;
    }
    .inv-gen summary::-webkit-details-marker { display:none; }
    .inv-gen .chev { transition: transform .2s; color: var(--inv-muted); }
    .inv-gen[open] .chev { transform: rotate(180deg); }
    .inv-gen .isi { padding: 0 20px 20px; border-top: 1px dashed var(--inv-line); padding-top: 16px; }
    .inv-ico { width:36px; height:36px; border-radius:10px; background:#eff6ff; color:var(--inv-blue); display:flex; align-items:center; justify-content:center; }
    .inv-label { font-size:.78rem; font-weight:700; color:#334155; margin-bottom:4px; }
    .inv-field { border-radius:10px; border-color: var(--inv-line); font-size:.86rem; }
    .inv-field:focus { border-color:#93c5fd; box-shadow:0 0 0 3px rgba(37,99,235,.1); }

    /* ---------- TOOLBAR TABEL ---------- */
    .inv-progress { height:8px; background:#eef2f9; border-radius:99px; overflow:hidden; }
    .inv-progress > span { display:block; height:100%; width:0; background:linear-gradient(90deg,#10b981,#34d399); border-radius:99px; transition: width .3s; }
    .inv-legend { font-size:.75rem; color:var(--inv-muted); display:flex; gap:14px; flex-wrap:wrap; }
    .inv-legend i { display:inline-block; width:10px; height:10px; border-radius:3px; margin-right:5px; vertical-align:-1px; }

    /* ---------- TABEL ---------- */
    .inv-wrap { max-height: 66vh; overflow: auto; border-top: 1px solid var(--inv-line); }
    .inv-table { margin:0; font-size:.88rem; min-width: 880px; border-collapse: separate; border-spacing: 0; }
    .inv-table thead { position: sticky; top: 0; z-index: 3; }
    .inv-table th {
        background:#f8fafc; color:#475569;
        font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em;
        padding: 11px 10px; text-align:center; vertical-align: middle;
        border-bottom:1px solid var(--inv-line); border-right:1px solid var(--inv-line);
    }
    .inv-table th.th-tp   { background:#eff6ff; color:#1d4ed8; }
    .inv-table th.th-uji  { background:#fefce8; color:#a16207; }
    .inv-table th.th-akhir{ background:#ecfdf5; color:#047857; }
    .inv-table td { padding:8px 10px; border-bottom:1px solid var(--inv-line); border-right:1px solid #f1f5f9; background:#fff; vertical-align:middle; }
    .inv-table tbody tr:hover td { background:#f8fbff; }
    .inv-table tbody tr.lengkap td.no { color:#10b981; font-weight:700; }

    /* kolom nama menempel saat scroll ke samping */
    .inv-table .st-no   { position:sticky; left:0;    z-index:2; width:48px; min-width:48px; text-align:center; }
    .inv-table .st-nama { position:sticky; left:48px; z-index:2; min-width:210px; box-shadow: 2px 0 4px -2px rgba(15,23,42,.08); }
    .inv-table thead .st-no, .inv-table thead .st-nama { z-index:4; }

    .inv-num {
        width: 74px; text-align:center; font-weight:600;
        border:1px solid var(--inv-line); border-radius:10px;
        padding:6px 4px; background:#f8fafc; font-size:.92rem;
        transition: all .15s;
    }
    .inv-num:hover { background:#fff; }
    .inv-num:focus { outline:0; background:#fff; border-color:#60a5fa; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
    .inv-num.di-bawah { color:#b91c1c; background:#fef2f2; border-color:#fecaca; }
    .inv-num.nilai-salah { color:#fff; background:#ef4444; border-color:#ef4444; }
    .inv-num.sts { background:#fefce8; border-color:#fde68a; }
    .inv-num.uji { background:#fffbeb; border-color:#fde68a; }
    .inv-num.uji:focus, .inv-num.sts:focus { background:#fff; }

    .inv-akhir {
        display:inline-block; min-width:48px; padding:4px 10px; border-radius:999px;
        font-weight:700; font-size:1rem; background:#f1f5f9; color:#64748b;
    }
    .inv-akhir.ok  { background:#d1fae5; color:#065f46; }
    .inv-akhir.low { background:#fee2e2; color:#b91c1c; }

    .inv-desc { font-size:.82rem; border-radius:8px; border:1px solid var(--inv-line); background:#f8fafc; }
    .inv-desc:focus { background:#fff; border-color:#93c5fd; box-shadow:0 0 0 3px rgba(37,99,235,.1); outline:0; }
    .inv-mini-ic { width:22px; text-align:center; flex-shrink:0; }
    .inv-magic {
        border:1px solid var(--inv-line); background:#fff; color:var(--inv-blue);
        border-radius:10px; width:36px; height:36px; flex-shrink:0;
        transition: all .15s;
    }
    .inv-magic:hover { background:var(--inv-blue); color:#fff; border-color:var(--inv-blue); }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance:none; margin:0; }
    input[type=number] { -moz-appearance:textfield; }

    /* ---------- BAR SIMPAN ---------- */
    .inv-savebar {
        position: sticky; bottom: 14px; z-index: 10; margin-top: 16px;
        background: rgba(255,255,255,.95); backdrop-filter: blur(6px);
        border:1px solid var(--inv-line); border-radius:16px;
        box-shadow: 0 10px 30px rgba(15,23,42,.12);
        padding: 12px 18px;
        display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
    }
    .inv-status { font-size:.83rem; color:var(--inv-muted); display:flex; align-items:center; gap:8px; }
    .inv-status .dot { width:9px; height:9px; border-radius:50%; background:#10b981; }
    .inv-status.dirty { color:#b45309; }
    .inv-status.dirty .dot { background:#f59e0b; animation: invPulse 1.2s infinite; }
    @keyframes invPulse { 50% { opacity:.35; } }
    .inv-save {
        border:0; border-radius:12px; padding:10px 26px; font-weight:700; font-size:.92rem;
        color:#fff; background:linear-gradient(135deg,#2563eb,#1d4ed8);
        box-shadow:0 6px 16px rgba(37,99,235,.3); transition: transform .15s;
    }
    .inv-save:hover { transform: translateY(-1px); }
    .inv-save:disabled { opacity:.7; transform:none; }

    /* ---------- TOAST ---------- */
    #invToast { position:fixed; top:80px; right:20px; z-index:2000; display:flex; flex-direction:column; gap:8px; }
    .inv-toast-item {
        background:#0f172a; color:#fff; padding:10px 16px; border-radius:12px;
        font-size:.85rem; box-shadow:0 8px 24px rgba(0,0,0,.2);
        max-width:340px; animation: invIn .25s ease;
    }
    .inv-toast-item.warn { background:#b45309; }
    .inv-toast-item.ok   { background:#047857; }
    @keyframes invIn { from { opacity:0; transform: translateY(-8px); } }
</style>

<div class="inv pb-4">

    {{-- ============================================================
        HEADER
    ============================================================ --}}
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('guru.dashboard') }}" class="inv-back"><i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
            <h3 class="inv-title mt-2 mb-2">Input Nilai</h3>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="inv-chip"><i class="fas fa-book text-primary"></i> <b>{{ $mapel->nama_mapel }}</b></span>
                <span class="inv-chip"><i class="fas fa-door-open text-warning"></i> Kelas <b>{{ $namaKelas }}</b></span>
                <span class="inv-chip"><i class="fas fa-users text-success"></i> <b>{{ $jmlSiswa }}</b> siswa</span>

                {{-- CHIP & INLINE EDITOR KKM MAPEL --}}
                <span class="inv-chip" id="kkmViewBox" style="border-color:#bfdbfe; background:#eff6ff;">
                    <i class="fas fa-bullseye text-primary"></i>
                    <span>KKM: <b id="kkmDisplayText" class="text-primary">{{ $kkm }}</b></span>
                    <button type="button" onclick="bukaEditKkm()" class="btn btn-link p-0 ms-1 text-primary fw-bold text-decoration-none" style="font-size:.78rem;" title="Edit KKM Mata Pelajaran">
                        <i class="fas fa-pen-to-square"></i> Edit
                    </button>
                </span>

                <span class="inv-chip d-none" id="kkmEditBox" style="border-color:#2563eb; background:#fff; box-shadow:0 0 0 3px rgba(37,99,235,.12);">
                    <i class="fas fa-bullseye text-primary"></i>
                    <span class="fw-semibold text-dark">KKM:</span>
                    <input type="number" id="inputKkmMapel" value="{{ $kkm }}" min="0" max="100"
                           class="form-control form-control-sm text-center fw-bold px-1 py-0"
                           style="width:58px; height:24px; border-radius:6px; font-size:.82rem;">
                    <button type="button" id="btnSimpanKkm" onclick="simpanKkmMapel()" class="btn btn-primary btn-sm py-0 px-2 fw-semibold" style="height:24px; font-size:.75rem; border-radius:6px;">
                        Simpan
                    </button>
                    <button type="button" onclick="batalEditKkm()" class="btn btn-light btn-sm py-0 px-2 text-muted" style="height:24px; font-size:.75rem; border-radius:6px;">
                        Batal
                    </button>
                </span>
            </div>
        </div>

        <a href="{{ route('guru.nilai.download_format', [
            'jenis_ujian_id' => $jenis_terpilih,
            'kelas_id'       => $kelas_id,
            'mapel_id'       => $mapel->id,
        ]) }}" class="btn btn-outline-success rounded-pill px-3 fw-semibold bg-white">
            <i class="fas fa-file-excel me-1"></i> Unduh Format Excel
        </a>
    </div>

    {{-- ============================================================
        LANGKAH 1: PILIH JENIS PENILAIAN
    ============================================================ --}}
    <div class="inv-card p-3 p-md-4 mb-3">
        <div class="inv-step mb-2">Langkah 1 · Pilih jenis penilaian</div>
        <div class="inv-tabs mb-3">
            @foreach($data_jenis as $jenis)
                @php $aktif = $jenis_terpilih == $jenis->id; @endphp
                <a href="{{ request()->fullUrlWithQuery(['jenis_ujian_id' => $jenis->id]) }}"
                   class="inv-tab {{ $aktif ? 'aktif' : '' }}">
                    @if($aktif)<i class="fas fa-check-circle me-1"></i>@endif{{ $jenis->nama_jenis }}
                </a>
            @endforeach
        </div>

        <div class="inv-info">
            <i class="fas fa-circle-info mt-1"></i>
            <div>
                @if($isStsMode)
                    <b>Sumatif Tengah Semester (STS)</b> — isi nilai ujian STS saja. Nilainya otomatis dipakai saat mengisi rapor akhir semester.
                @elseif($isSasMode)
                    <b>Sumatif Akhir Semester (SAS)</b> — nilai STS Ganjil terisi otomatis dari ujian STS, tinggal isi nilai TP dan ujian SAS.
                @elseif($isSatMode)
                    <b>Sumatif Akhir Tahun (SAT)</b> — nilai STS Genap terisi otomatis dari ujian STS, tinggal isi nilai TP dan ujian SAT.
                @else
                    <b>Rapor Akhir Semester</b> — isi nilai TP 1–3, nilai ujian, dan deskripsi capaian kompetensi.
                @endif
            </div>
        </div>
    </div>

    {{-- ============================================================
        FORM
    ============================================================ --}}
    <form action="{{ route('guru.simpan_nilai', ['kelas_id' => $kelas_id, 'mapel_id' => $mapel->id]) }}" method="POST" id="formInputNilai">
        @csrf
        <input type="hidden" name="jenis_ujian_id" value="{{ $jenis_terpilih }}">

        {{-- GENERATOR DESKRIPSI (bisa dilipat) --}}
        @if(!$isStsMode)
        <details class="inv-card inv-gen mb-3" open>
            <summary>
                <div class="d-flex align-items-center gap-3">
                    <span class="inv-ico"><i class="fas fa-wand-magic-sparkles"></i></span>
                    <div>
                        <div class="inv-step">Langkah 2 · Opsional</div>
                        <div class="fw-bold text-dark">Isi materi TP untuk deskripsi otomatis</div>
                    </div>
                </div>
                <i class="fas fa-chevron-down chev"></i>
            </summary>

            <div class="isi">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="inv-label">Materi TP 1</div>
                        <input type="text" name="materi_tp1" id="master_tp1"
                               value="{{ old('materi_tp1', $materi_tp1 ?? '') }}"
                               class="form-control inv-field shadow-none" placeholder="Contoh: Mengidentifikasi informasi">
                    </div>
                    <div class="col-md-4">
                        <div class="inv-label">Materi TP 2</div>
                        <input type="text" name="materi_tp2" id="master_tp2"
                               value="{{ old('materi_tp2', $materi_tp2 ?? '') }}"
                               class="form-control inv-field shadow-none" placeholder="Contoh: Mengevaluasi kritik">
                    </div>
                    <div class="col-md-4">
                        <div class="inv-label">Materi TP 3</div>
                        <input type="text" name="materi_tp3" id="master_tp3"
                               value="{{ old('materi_tp3', $materi_tp3 ?? '') }}"
                               class="form-control inv-field shadow-none" placeholder="Contoh: Mengidentifikasi nilai-nilai">
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                    <div class="text-muted" style="font-size:.78rem;">
                        Isi nilai TP siswa dulu, lalu klik tombol di samping. Materi ikut tersimpan saat menekan <b>Simpan</b>.
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold btn-sm" onclick="generateSemuaDeskripsi()">
                        <i class="fas fa-wand-magic-sparkles me-1"></i> Buat Deskripsi Semua Siswa
                    </button>
                </div>
            </div>
        </details>
        @endif

        {{-- TABEL --}}
        <div class="inv-card overflow-hidden">
            <div class="p-3 p-md-4">
                <div class="inv-step mb-2">{{ $isStsMode ? 'Langkah 2' : 'Langkah 3' }} · Isi nilai siswa</div>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div class="flex-grow-1" style="max-width:420px;">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Progres pengisian</span>
                            <span class="fw-bold text-dark"><span id="progTerisi">0</span> / {{ $jmlSiswa }} siswa</span>
                        </div>
                        <div class="inv-progress"><span id="progBar"></span></div>
                    </div>

                    <div class="position-relative" style="min-width:240px;">
                        <i class="fas fa-search position-absolute text-muted" style="left:12px; top:50%; transform:translateY(-50%); font-size:.8rem;"></i>
                        <input type="text" id="cariSiswa" class="form-control inv-field shadow-none ps-5" placeholder="Cari nama atau NIS...">
                    </div>
                </div>

                <div class="inv-legend mt-3">
                    <span><i style="background:#d1fae5;"></i>Nilai ≥ <span id="legendKkmOk">{{ $kkm }}</span></span>
                    <span><i style="background:#fee2e2;"></i>Di bawah <span id="legendKkmLow">{{ $kkm }}</span> (perlu bimbingan)</span>
                    <span><i style="background:#ef4444;"></i>Angka tidak valid (harus 0–100)</span>
                    <span class="d-none d-md-inline"><i class="fas fa-keyboard" style="width:auto;background:none;"></i>Tips: tekan <b>Enter</b> atau panah ↑↓ untuk pindah ke siswa berikutnya</span>
                </div>
            </div>

            <div class="inv-wrap">
                <table class="table inv-table">
                    <thead>
                        <tr>
                            <th rowspan="2" class="st-no">No</th>
                            <th rowspan="2" class="st-nama text-start">Nama Siswa</th>

                            @if(!$isStsMode)
                                <th colspan="3" class="th-tp">Nilai Sumatif (TP)</th>
                            @endif

                            @if($isSasOrSat)
                                <th rowspan="2" class="th-uji">{{ $labelStsCol }}</th>
                                <th rowspan="2" class="th-uji">{{ $labelUjianCol }}</th>
                            @else
                                <th rowspan="2" class="th-uji">Nilai Ujian</th>
                            @endif

                            @if(!$isStsMode)
                                <th rowspan="2" class="th-akhir">Nilai Akhir</th>
                                <th rowspan="2" style="min-width:360px;">Deskripsi Capaian Kompetensi</th>
                            @endif
                        </tr>

                        @if(!$isStsMode)
                        <tr>
                            <th class="th-tp" title="Tujuan Pembelajaran 1">TP 1</th>
                            <th class="th-tp" title="Tujuan Pembelajaran 2">TP 2</th>
                            <th class="th-tp" title="Tujuan Pembelajaran 3">TP 3</th>
                        </tr>
                        @endif
                    </thead>

                    <tbody>
                        @forelse($data_siswa as $index => $siswa)
                        @php
                            $n = $nilai_existing->get($siswa->id);

                            $valSts    = old("nilai.{$siswa->id}.nilai_sts", $n->nilai_sts ?? '');
                            $isAutoSts = false;

                            if ($isSasOrSat && ($valSts === '' || $valSts === null) && isset($sts_existing)) {
                                $recSts = $sts_existing->get($siswa->id);
                                if ($recSts) {
                                    $kandidatSts = $recSts->nilai_ujian ?? $recSts->nilai_akhir;
                                    if ($kandidatSts !== null && $kandidatSts !== '') {
                                        $valSts    = rtrim(rtrim(number_format((float) $kandidatSts, 2, '.', ''), '0'), '.');
                                        $isAutoSts = true;
                                    }
                                }
                            }
                        @endphp

                        <tr class="baris-siswa"
                            data-siswa-id="{{ $siswa->id }}"
                            data-siswa-nama="{{ $siswa->nama }}"
                            data-cari="{{ strtolower($siswa->nama . ' ' . ($siswa->nis ?? '')) }}"
                            data-is-sas-sat="{{ $isSasOrSat ? '1' : '0' }}">

                            <td class="st-no no text-muted">{{ $index + 1 }}</td>

                            <td class="st-nama">
                                <div class="fw-bold text-dark">{{ $siswa->nama }}</div>
                                <div class="text-muted" style="font-size:.74rem;">NIS: {{ $siswa->nis ?? '-' }}</div>
                            </td>

                            @if(!$isStsMode)
                                <td class="text-center">
                                    <input type="number" inputmode="decimal" data-col="tp1" name="nilai[{{ $siswa->id }}][s1]"
                                           class="inv-num nilai-input input-tp1" min="0" max="100" placeholder="-"
                                           value="{{ old("nilai.{$siswa->id}.s1", $n->sumatif_1 ?? '') }}">
                                </td>
                                <td class="text-center">
                                    <input type="number" inputmode="decimal" data-col="tp2" name="nilai[{{ $siswa->id }}][s2]"
                                           class="inv-num nilai-input input-tp2" min="0" max="100" placeholder="-"
                                           value="{{ old("nilai.{$siswa->id}.s2", $n->sumatif_2 ?? '') }}">
                                </td>
                                <td class="text-center">
                                    <input type="number" inputmode="decimal" data-col="tp3" name="nilai[{{ $siswa->id }}][s3]"
                                           class="inv-num nilai-input input-tp3" min="0" max="100" placeholder="-"
                                           value="{{ old("nilai.{$siswa->id}.s3", $n->sumatif_3 ?? '') }}">
                                </td>
                            @else
                                <input type="hidden" name="nilai[{{ $siswa->id }}][s1]" value="0">
                                <input type="hidden" name="nilai[{{ $siswa->id }}][s2]" value="0">
                                <input type="hidden" name="nilai[{{ $siswa->id }}][s3]" value="0">
                            @endif

                            @if($isSasOrSat)
                                <td class="text-center">
                                    <input type="number" inputmode="decimal" step="0.01" data-col="sts" name="nilai[{{ $siswa->id }}][nilai_sts]"
                                           class="inv-num sts nilai-input input-sts" min="0" max="100" placeholder="-"
                                           value="{{ $valSts }}">
                                    @if($isAutoSts)
                                        <div>
                                            <span class="badge bg-warning text-dark mt-1" style="font-size:.62rem;" title="Ditarik otomatis dari {{ $nama_sumber_sts ?? 'STS' }}">Otomatis dari STS</span>
                                        </div>
                                    @endif
                                </td>
                            @endif

                            <td class="text-center">
                                <input type="number" inputmode="decimal" step="0.01" data-col="ujian" name="nilai[{{ $siswa->id }}][ujian]"
                                       class="inv-num uji nilai-input input-ujian" min="0" max="100" placeholder="-"
                                       value="{{ old("nilai.{$siswa->id}.ujian", $n->nilai_ujian ?? '') }}">
                            </td>

                            @if(!$isStsMode)
                                <td class="text-center">
                                    <span class="inv-akhir nilai-akhir-display" id="akhir_{{ $siswa->id }}">{{ $n->nilai_akhir ?? '-' }}</span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-start gap-2">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center gap-1 mb-1">
                                                <span class="inv-mini-ic text-success" title="Capaian tertinggi"><i class="fas fa-arrow-up"></i></span>
                                                <input type="text" data-col="desc1" name="nilai[{{ $siswa->id }}][deskripsi_tercapai]" id="desc_tinggi_{{ $siswa->id }}"
                                                       class="form-control form-control-sm inv-desc desc-input shadow-none"
                                                       value="{{ old("nilai.{$siswa->id}.deskripsi_tercapai", $n->deskripsi_tercapai ?? '') }}"
                                                       placeholder="Menunjukkan penguasaan yang sangat baik dalam...">
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="inv-mini-ic text-danger" title="Perlu bimbingan"><i class="fas fa-arrow-down"></i></span>
                                                <input type="text" data-col="desc2" name="nilai[{{ $siswa->id }}][deskripsi_peningkatan]" id="desc_rendah_{{ $siswa->id }}"
                                                       class="form-control form-control-sm inv-desc desc-input shadow-none"
                                                       value="{{ old("nilai.{$siswa->id}.deskripsi_peningkatan", $n->deskripsi_peningkatan ?? '') }}"
                                                       placeholder="Perlu bimbingan dan peningkatan dalam hal...">
                                            </div>
                                        </div>
                                        <button type="button" class="inv-magic" onclick="generateDeskripsiSiswa({{ $siswa->id }})" title="Buat deskripsi siswa ini">
                                            <i class="fas fa-wand-magic-sparkles"></i>
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $isStsMode ? 4 : ($isSasOrSat ? 9 : 8) }}" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-2x text-primary opacity-25 mb-2"></i>
                                <h6 class="text-dark fw-bold">Belum Ada Data Siswa</h6>
                                <p class="small mb-0">Tidak ada siswa yang terdaftar di kelas ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- BAR SIMPAN MELAYANG --}}
        @if($jmlSiswa > 0)
        <div class="inv-savebar">
            <div class="inv-status" id="statusSimpan">
                <span class="dot"></span>
                <span id="statusTeks">Belum ada perubahan</span>
            </div>
            <button type="submit" class="inv-save" id="btnSimpan">
                <i class="fas fa-save me-2"></i>Simpan Nilai
            </button>
        </div>
        @endif
    </form>
</div>

<div id="invToast"></div>

<script>
let KKM = {{ $kkm }};
const formNilai = document.getElementById('formInputNilai');
let adaPerubahan = false;
let selAktifPaste = null;
let riwayatPaste = [];

const selectorPaste = '.nilai-input, .desc-input';

/* ---------- Tandai Sel Fokus untuk Paste ---------- */
document.addEventListener('focusin', function (e) {
    if (e.target.matches(selectorPaste)) {
        if (selAktifPaste) selAktifPaste.classList.remove('paste-active');
        selAktifPaste = e.target;
        selAktifPaste.classList.add('paste-active');
    }
});

document.addEventListener('focusout', function (e) {
    if (e.target.matches(selectorPaste)) {
        e.target.classList.remove('paste-active');
    }
});

/* ---------- Parser Clipboard Excel & Notepad ---------- */
function parseClipboardGrid(rawText) {
    const teks = rawText.replace(/\r\n/g, '\n').replace(/\r/g, '\n').replace(/\n+$/, '');
    if (!teks) return [];

    // Jika mengandung Tab (\t), parse sebagai TSV Excel (termasuk sel multi-baris dalam tanda kutip)
    if (teks.includes('\t')) {
        const rows = [];
        let row = [];
        let cell = '';
        let inQuotes = false;

        for (let i = 0; i < teks.length; i++) {
            const ch = teks[i];
            const next = teks[i + 1];

            if (inQuotes) {
                if (ch === '"' && next === '"') {
                    cell += '"';
                    i++;
                } else if (ch === '"') {
                    inQuotes = false;
                } else {
                    cell += ch;
                }
            } else {
                if (ch === '"') {
                    inQuotes = true;
                } else if (ch === '\t') {
                    row.push(cell);
                    cell = '';
                } else if (ch === '\n') {
                    row.push(cell);
                    rows.push(row);
                    row = [];
                    cell = '';
                } else {
                    cell += ch;
                }
            }
        }
        row.push(cell);
        rows.push(row);
        return rows;
    }

    // Jika dari Notepad (tanpa Tab): pisahkan per baris lalu deteksi pemisah kolom
    return teks.split('\n').map(line => {
        const trimmed = line.trim();
        if (trimmed === '') return [''];

        if (trimmed.includes(';')) {
            return trimmed.split(';').map(s => s.trim());
        }
        if (trimmed.includes('|')) {
            return trimmed.split('|').map(s => s.trim());
        }

        // Jika baris di Notepad berisi deretan angka dipisah spasi (contoh: "80 85 90")
        const tokens = trimmed.split(/\s+/);
        if (tokens.length > 1 && tokens.every(t => t === '-' || Number.isFinite(Number(t.replace(',', '.'))))) {
            return tokens;
        }

        return [trimmed];
    });
}

function isBarisHeader(rowCells) {
    const nonEmpty = rowCells.map(c => c.trim()).filter(c => c !== '' && c !== '-');
    if (nonEmpty.length === 0) return false;
    // Dianggap header jika tidak ada satu pun sel yang berupa angka valid
    return nonEmpty.every(c => !Number.isFinite(Number(c.replace(',', '.'))));
}

/* ---------- Event Paste Excel / Notepad ---------- */
document.addEventListener('paste', function (e) {
    const target = e.target;
    if (!target.matches(selectorPaste)) return;

    const clipboard = e.clipboardData || window.clipboardData;
    if (!clipboard) return;

    const teks = clipboard.getData('text/plain');
    if (!teks) return;

    const barisData = parseClipboardGrid(teks);
    if (barisData.length === 0) return;

    // Jika hanya 1 sel tunggal tanpa baris baru/tab, tangani normalisasi koma desimal saja
    if (barisData.length === 1 && barisData[0].length === 1 && !/[\t\r\n]/.test(teks)) {
        if (target.classList.contains('nilai-input')) {
            const bersih = barisData[0][0].trim().replace(',', '.');
            const angka = Number(bersih);
            if (Number.isFinite(angka) && angka >= 0 && angka <= 100) {
                e.preventDefault();
                target.value = Math.round(angka * 100) / 100;
                target.dispatchEvent(new Event('input', { bubbles: true }));
                target.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
        return;
    }

    e.preventDefault();

    // Lewati baris pertama otomatis jika yang ter-copy ikut membawa judul kolom (misal: "TP 1")
    let headerDilewati = 0;
    if (target.classList.contains('nilai-input') && barisData.length > 1 && isBarisHeader(barisData[0])) {
        barisData.shift();
        headerDilewati = 1;
    }

    const rowAwal = target.closest('.baris-siswa');
    if (!rowAwal) return;

    // Hanya proses baris siswa yang sedang tampil (aman saat fitur Cari Siswa aktif)
    const semuaBaris = Array.from(document.querySelectorAll('.baris-siswa'))
        .filter(r => r.style.display !== 'none');

    const indexBaris = semuaBaris.indexOf(rowAwal);
    if (indexBaris < 0) return;

    const semuaInputAwal = Array.from(rowAwal.querySelectorAll(selectorPaste));
    const kolomAwal = semuaInputAwal.indexOf(target);
    if (kolomAwal < 0) return;

    const snapshotUndo = [];
    let berhasil = 0;
    let dilewati = 0;

    barisData.forEach((dataBaris, i) => {
        const row = semuaBaris[indexBaris + i];
        if (!row) {
            dilewati += dataBaris.filter(v => v.trim() !== '').length;
            return;
        }

        const inputBaris = Array.from(row.querySelectorAll(selectorPaste));

        dataBaris.forEach((nilaiRaw, j) => {
            const input = inputBaris[kolomAwal + j];
            const value = nilaiRaw.replace(/\u00A0/g, ' ').trim();

            // Abaikan sel kosong atau tanda strip "-" agar tidak menimpa data yang sudah ada
            if (value === '' || value === '-' || value === '—') return;

            if (!input || input.disabled || input.readOnly) {
                dilewati++;
                return;
            }

            if (input.classList.contains('nilai-input')) {
                const angka = Number(value.replace(',', '.'));
                if (!Number.isFinite(angka) || angka < 0 || angka > 100) {
                    input.classList.add('paste-warn');
                    setTimeout(() => input.classList.remove('paste-warn'), 1500);
                    dilewati++;
                    return;
                }

                snapshotUndo.push({ input, oldValue: input.value });
                input.value = Math.round(angka * 100) / 100;
            } else {
                snapshotUndo.push({ input, oldValue: input.value });
                input.value = value;
            }

            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));

            input.classList.add('paste-success');
            setTimeout(() => input.classList.remove('paste-success'), 1200);

            berhasil++;
        });
    });

    if (snapshotUndo.length > 0) {
        riwayatPaste = snapshotUndo;
        document.getElementById('btnUndoPaste')?.classList.remove('d-none');
    }

    setPerubahan(berhasil > 0 || adaPerubahan);
    updateProgress();

    let info = `Tempel selesai: ${berhasil} sel terisi.`;
    if (headerDilewati > 0) info += ` (1 baris judul dilewati)`;
    if (dilewati > 0) info += ` ${dilewati} sel dilewati.`;

    toast(info, berhasil > 0 ? 'ok' : 'warn');
    target.focus();
});

function undoPasteTerakhir() {
    if (!riwayatPaste.length) return;

    riwayatPaste.forEach(({ input, oldValue }) => {
        input.value = oldValue;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    const jumlah = riwayatPaste.length;
    riwayatPaste = [];
    document.getElementById('btnUndoPaste')?.classList.add('d-none');
    updateProgress();
    toast(`Paste dibatalkan (${jumlah} sel dikembalikan seperti semula).`, 'warn');
}

/* ---------- Edit & Simpan KKM Mapel (Inline AJAX) ---------- */
function bukaEditKkm() {
    document.getElementById('kkmViewBox').classList.add('d-none');
    document.getElementById('kkmEditBox').classList.remove('d-none');
    const inp = document.getElementById('inputKkmMapel');
    inp.value = KKM;
    inp.focus();
    inp.select();
}

function batalEditKkm() {
    document.getElementById('kkmEditBox').classList.add('d-none');
    document.getElementById('kkmViewBox').classList.remove('d-none');
}

function terapkanKkmBaru(kkmBaru) {
    KKM = kkmBaru;
    document.getElementById('kkmDisplayText').textContent = KKM;
    const legOk = document.getElementById('legendKkmOk');
    const legLow = document.getElementById('legendKkmLow');
    if (legOk) legOk.textContent = KKM;
    if (legLow) legLow.textContent = KKM;

    document.querySelectorAll('.nilai-input').forEach(warnaiInput);
    document.querySelectorAll('.nilai-akhir-display').forEach(el => {
        const v = parseFloat(el.textContent);
        if (!isNaN(v)) {
            el.className = 'inv-akhir nilai-akhir-display ' + (v >= KKM ? 'ok' : 'low');
        }
    });
}

async function simpanKkmMapel() {
    const inp = document.getElementById('inputKkmMapel');
    const btn = document.getElementById('btnSimpanKkm');
    const nilaiKkm = parseInt(inp.value, 10);

    if (isNaN(nilaiKkm) || nilaiKkm < 0 || nilaiKkm > 100) {
        toast('Nilai KKM harus berupa angka antara 0 sampai 100.', 'warn');
        inp.focus();
        return;
    }

    const teksAsli = btn.textContent;
    btn.disabled = true;
    btn.textContent = '...';

    try {
        const res = await fetch("{{ url('/guru/mapel/' . $mapel->id . '/update-kkm') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ kkm: nilaiKkm })
        });

        const data = await res.json();
        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Gagal menyimpan KKM.');
        }

        terapkanKkmBaru(data.kkm);
        batalEditKkm();
        toast(data.message, 'ok');
    } catch (err) {
        toast(err.message, 'warn');
    } finally {
        btn.disabled = false;
        btn.textContent = teksAsli;
    }
}

document.getElementById('inputKkmMapel')?.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        simpanKkmMapel();
    } else if (e.key === 'Escape') {
        batalEditKkm();
    }
});

/* ---------- Notifikasi kecil (pengganti alert) ---------- */
function toast(pesan, tipe = '') {
    const wadah = document.getElementById('invToast');
    const el = document.createElement('div');
    el.className = 'inv-toast-item ' + tipe;
    el.textContent = pesan;
    wadah.appendChild(el);
    setTimeout(() => el.remove(), 3800);
}

/* ---------- Status simpan ---------- */
function setPerubahan(status) {
    adaPerubahan = status;
    const box = document.getElementById('statusSimpan');
    const teks = document.getElementById('statusTeks');
    if (!box) return;
    box.classList.toggle('dirty', status);
    teks.textContent = status ? 'Ada perubahan yang belum disimpan' : 'Belum ada perubahan';
}

/* ---------- Warna input & progres ---------- */
function warnaiInput(el) {
    const v = parseFloat(el.value);
    const salah = el.value !== '' && (isNaN(v) || v < 0 || v > 100);
    el.classList.toggle('nilai-salah', salah);
    el.classList.toggle('di-bawah', !salah && el.value !== '' && v < KKM);
}

function updateProgress() {
    const rows = document.querySelectorAll('.baris-siswa');
    let lengkap = 0;
    rows.forEach(row => {
        const inputs = row.querySelectorAll('.nilai-input');
        const penuh = inputs.length > 0 && Array.from(inputs).every(i => i.value !== '');
        row.classList.toggle('lengkap', penuh);
        if (penuh) lengkap++;
    });
    const total = rows.length || 1;
    document.getElementById('progTerisi').textContent = lengkap;
    document.getElementById('progBar').style.width = Math.round((lengkap / total) * 100) + '%';
}

/* ---------- 1. Hitung Nilai Akhir ---------- */
function hitungNilaiAkhir(siswaId) {
    const row = document.querySelector(`tr[data-siswa-id="${siswaId}"]`);
    if (!row) return;

    const s1 = parseFloat(row.querySelector('.input-tp1')?.value) || 0;
    const s2 = parseFloat(row.querySelector('.input-tp2')?.value) || 0;
    const s3 = parseFloat(row.querySelector('.input-tp3')?.value) || 0;
    const stsEl = row.querySelector('.input-sts');
    const stsRaw = stsEl ? stsEl.value.trim() : '';
    const ujianRaw = row.querySelector('.input-ujian')?.value ?? '';
    const ujian = parseFloat(ujianRaw) || 0;

    const display = document.getElementById(`akhir_${siswaId}`);
    if (!display) return;

    const kosong = !row.querySelector('.input-tp1')?.value && !row.querySelector('.input-tp2')?.value &&
                   !row.querySelector('.input-tp3')?.value && ujianRaw === '' && stsRaw === '';
    if (kosong) {
        display.textContent = '-';
        display.className = 'inv-akhir nilai-akhir-display';
        return;
    }

    let nilaiAkhir = 0;
    if (stsEl && stsRaw !== '') {
        const stsVal = parseFloat(stsRaw) || 0;
        nilaiAkhir = Math.round((s1 + s2 + s3 + stsVal + ujian) / 5);
    } else {
        const rataSumatif = (s1 + s2 + s3) / 3;
        nilaiAkhir = Math.round((rataSumatif + ujian) / 2);
    }
    display.textContent = nilaiAkhir;
    display.className = 'inv-akhir nilai-akhir-display ' + (nilaiAkhir >= KKM ? 'ok' : 'low');
}

/* ---------- 2. Deskripsi per siswa (mengikuti KKM mapel) ---------- */
function generateDeskripsiSiswa(siswaId, silent = false) {
    const tp1Text = document.getElementById('master_tp1')?.value.trim();
    const tp2Text = document.getElementById('master_tp2')?.value.trim();
    const tp3Text = document.getElementById('master_tp3')?.value.trim();

    if (!tp1Text && !tp2Text && !tp3Text) {
        if (!silent) {
            toast('Isi dulu minimal satu materi TP pada kotak "Langkah 2" di atas.', 'warn');
            document.getElementById('master_tp1')?.focus();
        }
        return false;
    }

    const row = document.querySelector(`tr[data-siswa-id="${siswaId}"]`);
    if (!row) return false;

    const daftarTP = [];
    const val1 = row.querySelector('.input-tp1')?.value;
    const val2 = row.querySelector('.input-tp2')?.value;
    const val3 = row.querySelector('.input-tp3')?.value;

    if (tp1Text && val1 !== '') daftarTP.push({ nilai: parseFloat(val1), materi: tp1Text });
    if (tp2Text && val2 !== '') daftarTP.push({ nilai: parseFloat(val2), materi: tp2Text });
    if (tp3Text && val3 !== '') daftarTP.push({ nilai: parseFloat(val3), materi: tp3Text });

    if (daftarTP.length === 0) {
        if (!silent) toast('Nilai TP siswa ini masih kosong.', 'warn');
        return false;
    }

    daftarTP.sort((a, b) => b.nilai - a.nilai);

    const tertinggi = daftarTP[0];
    const terendah = daftarTP[daftarTP.length - 1];

    let predikatTinggi = 'penguasaan yang baik';
    if (tertinggi.nilai >= 90) predikatTinggi = 'penguasaan yang sangat baik';
    else if (tertinggi.nilai >= 80) predikatTinggi = 'penguasaan yang baik';
    else predikatTinggi = 'pemahaman yang cukup baik';

    const kalimatTinggi = `Menunjukkan ${predikatTinggi} dalam ${tertinggi.materi}.`;

    let kalimatRendah = '';
    if (daftarTP.length === 1 || tertinggi.materi === terendah.materi) {
        kalimatRendah = terendah.nilai < KKM
            ? `Perlu bimbingan dan pendampingan lebih lanjut dalam ${terendah.materi}.`
            : `Pertahankan capaian belajar dalam ${terendah.materi}.`;
    } else {
        kalimatRendah = terendah.nilai < KKM
            ? `Perlu bimbingan dan peningkatan dalam hal ${terendah.materi}.`
            : `Perlu penguatan dan peningkatan lebih lanjut dalam ${terendah.materi}.`;
    }

    const inputTinggi = document.getElementById(`desc_tinggi_${siswaId}`);
    const inputRendah = document.getElementById(`desc_rendah_${siswaId}`);

    [[inputTinggi, kalimatTinggi], [inputRendah, kalimatRendah]].forEach(([el, teks]) => {
        if (!el) return;
        el.value = teks;
        el.style.backgroundColor = '#dbeafe';
        setTimeout(() => el.style.backgroundColor = '', 700);
    });

    setPerubahan(true);
    return true;
}

/* ---------- 3. Deskripsi massal ---------- */
function generateSemuaDeskripsi() {
    const tp1Text = document.getElementById('master_tp1')?.value.trim();
    const tp2Text = document.getElementById('master_tp2')?.value.trim();
    const tp3Text = document.getElementById('master_tp3')?.value.trim();

    if (!tp1Text && !tp2Text && !tp3Text) {
        toast('Isi dulu ringkasan materi TP 1, TP 2, atau TP 3.', 'warn');
        document.getElementById('master_tp1')?.focus();
        return;
    }

    let berhasil = 0;
    document.querySelectorAll('.baris-siswa').forEach(row => {
        if (generateDeskripsiSiswa(row.getAttribute('data-siswa-id'), true)) berhasil++;
    });

    if (berhasil === 0) {
        toast('Belum ada nilai TP yang terisi pada tabel. Isi nilai TP 1–3 dulu ya.', 'warn');
    } else {
        toast(`Deskripsi berhasil dibuat untuk ${berhasil} siswa. Jangan lupa klik Simpan.`, 'ok');
    }
}

/* ---------- Pindah antar siswa dengan keyboard ---------- */
function pindahBaris(el, arah) {
    const row = el.closest('.baris-siswa');
    if (!row) return;
    const kolom = el.dataset.col;
    let target = arah > 0 ? row.nextElementSibling : row.previousElementSibling;
    while (target && (!target.classList.contains('baris-siswa') || target.style.display === 'none')) {
        target = arah > 0 ? target.nextElementSibling : target.previousElementSibling;
    }
    const next = target?.querySelector(`[data-col="${kolom}"]`);
    if (next) {
        next.focus();
        if (next.select) next.select();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'tp_draft_{{ $kelas_id }}_{{ $mapel->id }}_{{ $jenis_terpilih }}';
    const fields = ['master_tp1', 'master_tp2', 'master_tp3'];

    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            if (!el.value.trim() && saved[id]) el.value = saved[id];
            el.addEventListener('input', () => {
                const current = JSON.parse(localStorage.getItem(storageKey) || '{}');
                current[id] = el.value;
                localStorage.setItem(storageKey, JSON.stringify(current));
            });
        });
    } catch (e) {}

    document.querySelectorAll('.nilai-input').forEach(warnaiInput);

    document.querySelectorAll('.baris-siswa[data-is-sas-sat="1"]').forEach(row => {
        const inpSts = row.querySelector('.input-sts');
        if (inpSts && inpSts.value !== '') hitungNilaiAkhir(row.getAttribute('data-siswa-id'));
    });

    document.querySelectorAll('.nilai-akhir-display').forEach(el => {
        const v = parseFloat(el.textContent);
        if (!isNaN(v)) el.classList.add(v >= KKM ? 'ok' : 'low');
    });

    updateProgress();
});

formNilai.addEventListener('input', function (e) {
    const el = e.target;

    if (el.classList.contains('nilai-input')) {
        warnaiInput(el);
        hitungNilaiAkhir(el.closest('.baris-siswa').getAttribute('data-siswa-id'));
        updateProgress();
    }
    if (el.matches('.nilai-input, .desc-input, #master_tp1, #master_tp2, #master_tp3')) {
        setPerubahan(true);
    }
});

formNilai.addEventListener('focusin', function (e) {
    if (e.target.matches('input[type=number]')) e.target.select();
});

formNilai.addEventListener('keydown', function (e) {
    const el = e.target;
    if (!el.matches('input')) return;

    if (e.key === 'Enter' || e.key === 'ArrowDown') {
        e.preventDefault();
        pindahBaris(el, 1);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        pindahBaris(el, -1);
    }
});

document.getElementById('cariSiswa')?.addEventListener('input', function () {
    const kata = this.value.trim().toLowerCase();
    document.querySelectorAll('.baris-siswa').forEach(row => {
        row.style.display = !kata || row.getAttribute('data-cari').includes(kata) ? '' : 'none';
    });
});

const btnSimpan = document.getElementById('btnSimpan');
const labelSimpan = btnSimpan ? btnSimpan.innerHTML : '';

formNilai.addEventListener('submit', function () {
    adaPerubahan = false;
    if (btnSimpan) {
        btnSimpan.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        setTimeout(() => btnSimpan.disabled = true, 0);
    }
});

window.addEventListener('pageshow', function () {
    if (btnSimpan) {
        btnSimpan.disabled = false;
        btnSimpan.innerHTML = labelSimpan;
    }
});

window.addEventListener('beforeunload', function (e) {
    if (adaPerubahan) {
        e.preventDefault();
        e.returnValue = '';
    }
});
</script>
@endsection