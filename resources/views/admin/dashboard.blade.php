@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

@php
    use Illuminate\Support\Facades\DB;

    // 1. Data 4 Kartu Utama (kompatibel dengan variabel controller maupun hitung langsung)
    $jumlahGuru  = $total_guru  ?? $guru_count  ?? DB::table('gurus')->count();
    $jumlahSiswa = $total_siswa ?? $siswa_count ?? DB::table('siswas')->count();
    $jumlahKelas = $total_kelas ?? $kelas_count ?? DB::table('kelas')->count();
    $jumlahMapel = $total_mapel ?? $mapel_count ?? DB::table('mapels')->count();

    // 2. Hitung Jumlah Siswa per Kelas secara Real-Time
    $hitungPerKelas = DB::table('siswas')
        ->select('kelas_id', DB::raw('COUNT(*) as total'))
        ->groupBy('kelas_id')
        ->pluck('total', 'kelas_id');

    $semuaKelas = DB::table('kelas')
        ->orderBy('nama_kelas', 'asc')
        ->get();

    // 3. Parsing Otomatis Tingkat (Kelas 10/11/12) & Jurusan dari Nama Kelas
    $rekapKelas = $semuaKelas->map(function ($k) use ($hitungPerKelas) {
        $nama = trim($k->nama_kelas);
        $jml  = (int) ($hitungPerKelas[$k->id] ?? 0);

        if (preg_match('/^(10|X)\b/i', $nama)) {
            $tingkat = 'Kelas 10';
        } elseif (preg_match('/^(11|XI)\b/i', $nama)) {
            $tingkat = 'Kelas 11';
        } elseif (preg_match('/^(12|XII)\b/i', $nama)) {
            $tingkat = 'Kelas 12';
        } else {
            $tingkat = 'Lainnya';
        }

        $tanpaTingkat = preg_replace('/^(10|11|12|XII|XI|X)[\s\-]+/i', '', $nama);
        $jurusan      = strtoupper(trim(preg_replace('/[\s\-]+\d+$/', '', $tanpaTingkat)));
        if ($jurusan === '') {
            $jurusan = strtoupper($nama);
        }

        return [
            'id'           => $k->id,
            'tingkat'      => $tingkat,
            'jurusan'      => $jurusan,
            'nama_kelas'   => $nama,
            'jumlah_siswa' => $jml,
        ];
    })->sort(function ($a, $b) {
        return strnatcmp($a['tingkat'], $b['tingkat'])
            ?: strnatcmp($a['jurusan'], $b['jurusan'])
            ?: strnatcmp($a['nama_kelas'], $b['nama_kelas']);
    })->values();

    // 4. KPI Ringkasan Distribusi Siswa
    $totalSiswaRekap  = $rekapKelas->sum('jumlah_siswa');
    $totalRombelRekap = $rekapKelas->count();
    $rataRataSiswa    = $totalRombelRekap > 0 ? round($totalSiswaRekap / $totalRombelRekap, 1) : 0;
    $kelasTerbanyak   = $rekapKelas->sortByDesc('jumlah_siswa')->first();
    $kelasTersedikit  = $rekapKelas->where('jumlah_siswa', '>', 0)->sortBy('jumlah_siswa')->first()
                        ?? $rekapKelas->sortBy('jumlah_siswa')->first();

    // 5. Rekapitulasi per Tingkat Kelas
    $urutanTingkat = ['Kelas 10', 'Kelas 11', 'Kelas 12'];
    $tingkatEkstra = $rekapKelas->pluck('tingkat')->unique()->diff($urutanTingkat)->values()->all();
    $daftarTingkat = array_merge($urutanTingkat, $tingkatEkstra);

    $rekapTingkat = collect($daftarTingkat)->map(function ($t) use ($rekapKelas, $totalSiswaRekap) {
        $items = $rekapKelas->where('tingkat', $t);
        $siswa = $items->sum('jumlah_siswa');
        return [
            'tingkat'      => $t,
            'jumlah_kelas' => $items->count(),
            'jumlah_siswa' => $siswa,
            'persentase'   => $totalSiswaRekap > 0 ? round(($siswa / $totalSiswaRekap) * 100, 1) : 0,
        ];
    })->filter(fn($row) => $row['jumlah_kelas'] > 0 || in_array($row['tingkat'], $urutanTingkat))->values();

    // 6. Matriks Siswa per Jurusan & Tingkat
    $matriksJurusan = $rekapKelas->groupBy('jurusan')->map(function ($items, $jur) {
        return [
            'jurusan'     => $jur,
            'jml_kelas'   => $items->count(),
            'kelas_10'    => $items->where('tingkat', 'Kelas 10')->sum('jumlah_siswa'),
            'kelas_11'    => $items->where('tingkat', 'Kelas 11')->sum('jumlah_siswa'),
            'kelas_12'    => $items->where('tingkat', 'Kelas 12')->sum('jumlah_siswa'),
            'total_siswa' => $items->sum('jumlah_siswa'),
        ];
    })->sortByDesc('total_siswa')->values();

    $daftarJurusanFilter = $matriksJurusan->pluck('jurusan')->values();
    $maxJurusan          = max(1, (int) $matriksJurusan->max('total_siswa'));

    // 7. Sapaan & tanggal
    $jam   = (int) now()->format('H');
    $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $warnaTingkat   = ['#1e3a8a', '#3b82f6', '#93c5fd', '#cbd5e1'];
@endphp

<style>
    .dsh {
        --dsh-navy: #1e3a8a;
        --dsh-blue: #2563eb;
        --dsh-text: #0f172a;
        --dsh-muted: #64748b;
        --dsh-line: #e8edf5;
        --dsh-bg: #f8fafc;
    }

    /* ---------- HERO ---------- */
    .dsh-hero {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 28px 32px;
        color: #fff;
        background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 65%, #60a5fa 130%);
    }
    .dsh-hero::before,
    .dsh-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        pointer-events: none;
    }
    .dsh-hero::before { width: 260px; height: 260px; right: -70px; top: -110px; }
    .dsh-hero::after  { width: 160px; height: 160px; right: 140px; bottom: -90px; }
    .dsh-hero-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 999px;
        padding: 4px 12px;
        font-size: .72rem; font-weight: 600; letter-spacing: .02em;
    }
    .dsh-hero h2 { font-weight: 700; letter-spacing: -.4px; margin: 10px 0 4px; font-size: 1.65rem; }
    .dsh-hero .sub { opacity: .85; font-size: .88rem; }
    .dsh-hero .btn-hero {
        background: #fff; color: var(--dsh-navy);
        border: 0; border-radius: 999px;
        font-weight: 600; font-size: .85rem; padding: 8px 18px;
        transition: transform .15s, box-shadow .15s;
    }
    .dsh-hero .btn-hero:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(0, 0, 0, .18); color: var(--dsh-navy); }

    /* ---------- STAT CARDS ---------- */
    .dsh-stat {
        background: #fff;
        border: 1px solid var(--dsh-line);
        border-radius: 16px;
        padding: 18px 20px;
        height: 100%;
        display: flex; align-items: center; gap: 16px;
        transition: transform .18s, box-shadow .18s;
    }
    .dsh-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(15, 23, 42, .07); }
    .dsh-stat .ico {
        width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
    }
    .dsh-stat .lbl { font-size: .75rem; color: var(--dsh-muted); font-weight: 600; }
    .dsh-stat .val { font-size: 1.7rem; font-weight: 700; color: var(--dsh-text); line-height: 1.15; }

    /* ---------- CARD UMUM ---------- */
    .dsh-card {
        background: #fff;
        border: 1px solid var(--dsh-line);
        border-radius: 16px;
        overflow: hidden;
    }
    .dsh-card-head {
        padding: 16px 20px 0;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .dsh-card-head h6 { margin: 0; font-weight: 700; color: var(--dsh-text); font-size: .95rem; }
    .dsh-card-head small { color: var(--dsh-muted); }
    .dsh-card-body { padding: 16px 20px 20px; }

    .dsh-section-title { font-size: 1.05rem; font-weight: 700; color: var(--dsh-text); margin: 0; }
    .dsh-section-sub   { font-size: .8rem; color: var(--dsh-muted); }

    /* ---------- STRIP KPI ---------- */
    .dsh-strip {
        background: #fff;
        border: 1px solid var(--dsh-line);
        border-radius: 16px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }
    .dsh-strip > div { padding: 16px 20px; border-right: 1px solid var(--dsh-line); }
    .dsh-strip > div:last-child { border-right: 0; }
    .dsh-strip .lbl { font-size: .72rem; color: var(--dsh-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
    .dsh-strip .val { font-size: 1.4rem; font-weight: 700; color: var(--dsh-text); }
    .dsh-strip .val small { font-size: .8rem; font-weight: 500; color: var(--dsh-muted); }
    .dsh-strip .hint { font-size: .74rem; color: var(--dsh-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 991px) {
        .dsh-strip { grid-template-columns: repeat(2, 1fr); }
        .dsh-strip > div:nth-child(2) { border-right: 0; }
        .dsh-strip > div:nth-child(-n+2) { border-bottom: 1px solid var(--dsh-line); }
    }
    @media (max-width: 575px) {
        .dsh-hero { padding: 22px 20px; }
        .dsh-strip { grid-template-columns: 1fr; }
        .dsh-strip > div { border-right: 0; border-bottom: 1px solid var(--dsh-line); }
        .dsh-strip > div:last-child { border-bottom: 0; }
    }

    /* ---------- LIST TINGKAT ---------- */
    .dsh-legend-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; }
    .dsh-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
    .dsh-legend-row .nm { font-weight: 600; font-size: .86rem; color: var(--dsh-text); }
    .dsh-legend-row .ct { font-size: .75rem; color: var(--dsh-muted); }
    .dsh-legend-row .num { margin-left: auto; text-align: right; font-weight: 700; font-size: .9rem; color: var(--dsh-text); }
    .dsh-legend-row .num small { display: block; font-weight: 500; color: var(--dsh-muted); font-size: .72rem; }

    /* ---------- TABEL ---------- */
    .dsh-table { margin: 0; font-size: .86rem; }
    .dsh-table thead th {
        background: var(--dsh-bg);
        color: var(--dsh-muted);
        font-size: .72rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .05em;
        border-bottom: 1px solid var(--dsh-line);
        padding: 11px 16px;
        white-space: nowrap;
    }
    .dsh-table tbody td { padding: 11px 16px; border-color: var(--dsh-line); vertical-align: middle; }
    .dsh-table tbody tr:hover { background: #f8fbff; }
    .dsh-table tfoot td { padding: 11px 16px; background: var(--dsh-bg); font-weight: 700; color: var(--dsh-navy); border-top: 1px solid var(--dsh-line); }

    .dsh-bar { height: 6px; background: #eef2f9; border-radius: 99px; overflow: hidden; min-width: 70px; }
    .dsh-bar > span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #2563eb, #60a5fa); }

    .dsh-pill {
        display: inline-block; padding: 3px 12px; border-radius: 999px;
        font-size: .78rem; font-weight: 700; border: 1px solid transparent;
    }
    .dsh-tag {
        display: inline-block; padding: 2px 10px; border-radius: 8px;
        background: #eff6ff; color: #1d4ed8; font-size: .76rem; font-weight: 600;
    }

    .dsh-btn-mini {
        font-size: .75rem; font-weight: 600; padding: 4px 11px;
        border-radius: 8px; border: 1px solid var(--dsh-line);
        background: #fff; color: var(--dsh-blue); text-decoration: none;
        transition: all .15s;
    }
    .dsh-btn-mini:hover { background: var(--dsh-blue); border-color: var(--dsh-blue); color: #fff; }
    .dsh-btn-mini.green { color: #059669; }
    .dsh-btn-mini.green:hover { background: #059669; border-color: #059669; color: #fff; }

    .dsh-filter { border-radius: 10px; border-color: var(--dsh-line); font-size: .83rem; }
    .dsh-filter:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(37, 99, 235, .1); }
</style>

<div class="dsh pb-5">

    {{-- ============================================================
        HERO
    ============================================================ --}}
    <div class="dsh-hero mb-4 shadow-sm">
        <div class="position-relative d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="dsh-hero-chip"><i class="fas fa-circle" style="font-size:6px;"></i> Portal Akademik Terintegrasi</span>
                <h2>{{ $sapaan }}, {{ auth()->user()->name ?? 'Admin' }} 👋</h2>
                <div class="sub">
                    <i class="fas fa-school me-1"></i> SMA-SMK Mulia Buana
                    <span class="mx-2">•</span>
                    <i class="fas fa-map-marker-alt me-1"></i> Kec. Parung Panjang, Kab. Bogor
                    <span class="mx-2 d-none d-md-inline">•</span>
                    <span class="d-block d-md-inline mt-1 mt-md-0"><i class="far fa-calendar me-1"></i>{{ $tanggalHariIni }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.dashboard.export_rekap') }}"
                class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="fas fa-file-excel me-1"></i> Download Rekap Data
                </a>
                <a href="{{ route('admin.siswa.index') }}"
                class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold bg-white">
                    <i class="fas fa-users me-1"></i> Kelola Data Siswa
                </a>
            </div>
        </div>
    </div>

    {{-- ============================================================
        1. KARTU RINGKASAN
    ============================================================ --}}
   

    {{-- ============================================================
        2. DISTRIBUSI SISWA
    ============================================================ --}}
    <div class="mb-3">
        <h5 class="dsh-section-title">Distribusi Siswa</h5>
        <div class="dsh-section-sub">Sebaran peserta didik per tingkat, jurusan, dan kelas</div>
    </div>

    <div class="dsh-strip mb-4">
        <div>
            <div class="lbl">Total Siswa</div>
            <div class="val">{{ number_format($totalSiswaRekap, 0, ',', '.') }} <small>siswa</small></div>
        </div>
        <div>
            <div class="lbl">Total Rombel</div>
            <div class="val">{{ $totalRombelRekap }} <small>kelas</small></div>
        </div>
        <div>
            <div class="lbl">Rata-rata / Kelas</div>
            <div class="val">{{ number_format($rataRataSiswa, 1, ',', '.') }} <small>siswa</small></div>
        </div>
        <div>
            <div class="lbl">Terbanyak / Tersedikit</div>
            <div class="val">{{ $kelasTerbanyak['jumlah_siswa'] ?? 0 }} <small>/</small> {{ $kelasTersedikit['jumlah_siswa'] ?? 0 }}</div>
            <div class="hint">{{ $kelasTerbanyak['nama_kelas'] ?? '-' }} • {{ $kelasTersedikit['nama_kelas'] ?? '-' }}</div>
        </div>
    </div>

    {{-- GRAFIK UTAMA + DONUT TINGKAT --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="dsh-card h-100">
                <div class="dsh-card-head">
                    <div>
                        <h6>Komposisi Siswa per Jurusan</h6>
                        <small>Dibagi berdasarkan tingkat kelas</small>
                    </div>
                </div>
                <div class="dsh-card-body">
                    <div style="height: 290px;"><canvas id="chartKomposisiTingkat"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dsh-card h-100">
                <div class="dsh-card-head">
                    <div>
                        <h6>Per Tingkat Kelas</h6>
                        <small>Persentase dari total siswa</small>
                    </div>
                </div>
                <div class="dsh-card-body">
                    <div style="height: 170px;"><canvas id="chartTingkat"></canvas></div>
                    <div class="mt-3">
                        @foreach($rekapTingkat as $i => $rowT)
                            <div class="dsh-legend-row">
                                <span class="dsh-dot" style="background: {{ $warnaTingkat[$i] ?? '#cbd5e1' }};"></span>
                                <div>
                                    <div class="nm">{{ $rowT['tingkat'] }}</div>
                                    <div class="ct">{{ $rowT['jumlah_kelas'] }} kelas</div>
                                </div>
                                <div class="num">
                                    {{ number_format($rowT['jumlah_siswa'], 0, ',', '.') }}
                                    <small>{{ number_format($rowT['persentase'], 1, ',', '.') }}%</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MATRIKS JURUSAN + TOTAL PER JURUSAN --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="dsh-card h-100">
                <div class="dsh-card-head pb-3">
                    <div>
                        <h6>Rekap per Jurusan</h6>
                        <small>Jumlah siswa di setiap tingkat</small>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table dsh-table align-middle">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                <th class="text-center">Kelas</th>
                                <th class="text-end">10</th>
                                <th class="text-end">11</th>
                                <th class="text-end">12</th>
                                <th style="min-width:140px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matriksJurusan as $rowJ)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $rowJ['jurusan'] }}</td>
                                    <td class="text-center">{{ $rowJ['jml_kelas'] }}</td>
                                    <td class="text-end">{{ number_format($rowJ['kelas_10'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($rowJ['kelas_11'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($rowJ['kelas_12'], 0, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-primary" style="min-width:34px;">{{ number_format($rowJ['total_siswa'], 0, ',', '.') }}</span>
                                            <div class="dsh-bar flex-grow-1"><span style="width: {{ round(($rowJ['total_siswa'] / $maxJurusan) * 100) }}%;"></span></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>TOTAL</td>
                                <td class="text-center">{{ $matriksJurusan->sum('jml_kelas') }}</td>
                                <td class="text-end">{{ number_format($matriksJurusan->sum('kelas_10'), 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($matriksJurusan->sum('kelas_11'), 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($matriksJurusan->sum('kelas_12'), 0, ',', '.') }}</td>
                                <td>{{ number_format($matriksJurusan->sum('total_siswa'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="dsh-card h-100">
                <div class="dsh-card-head">
                    <div>
                        <h6>Total Siswa per Jurusan</h6>
                        <small>Diurutkan dari yang terbanyak</small>
                    </div>
                </div>
                <div class="dsh-card-body">
                    <div style="height: 300px;"><canvas id="chartTotalJurusan"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        3. RINCIAN PER KELAS
    ============================================================ --}}
    <div class="dsh-card">
        <div class="p-3 p-md-4 pb-3 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h6 class="fw-bold text-dark mb-1">Rincian Siswa per Kelas</h6>
                <div class="dsh-section-sub">
                    Menampilkan <span id="countKelasTampil" class="fw-bold text-dark">{{ $totalRombelRekap }}</span> kelas dengan total
                    <span id="sumSiswaTampil" class="fw-bold text-primary">{{ number_format($totalSiswaRekap, 0, ',', '.') }}</span> siswa
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="filterTingkatDash" class="form-select form-select-sm dsh-filter shadow-none" style="width: 140px;" onchange="filterTabelKelasDash()">
                    <option value="">Semua Tingkat</option>
                    <option value="Kelas 10">Kelas 10</option>
                    <option value="Kelas 11">Kelas 11</option>
                    <option value="Kelas 12">Kelas 12</option>
                </select>

                <select id="filterJurusanDash" class="form-select form-select-sm dsh-filter shadow-none" style="width: 150px;" onchange="filterTabelKelasDash()">
                    <option value="">Semua Jurusan</option>
                    @foreach($daftarJurusanFilter as $jf)
                        <option value="{{ $jf }}">{{ $jf }}</option>
                    @endforeach
                </select>

                <input type="text" id="searchKelasDash" class="form-control form-control-sm dsh-filter shadow-none" style="width: 180px;"
                       placeholder="Cari nama kelas..." oninput="filterTabelKelasDash()">
            </div>
        </div>

        <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
            <table class="table dsh-table align-middle" id="tabelRekapPerKelas">
                <thead class="position-sticky top-0 z-1">
                    <tr>
                        <th class="text-center" width="6%">No</th>
                        <th width="14%">Tingkat</th>
                        <th width="18%">Jurusan</th>
                        <th width="24%">Nama Kelas</th>
                        <th class="text-center" width="16%">Jumlah Siswa</th>
                        <th class="text-center" width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapKelas as $idx => $kls)
                        @php
                            $jml = $kls['jumlah_siswa'];
                            if ($jml >= 33) {
                                $badgeStyle = 'background:#dbeafe; color:#1e40af; border-color:#bfdbfe;';
                            } elseif ($jml >= 25) {
                                $badgeStyle = 'background:#d1fae5; color:#065f46; border-color:#a7f3d0;';
                            } elseif ($jml > 0) {
                                $badgeStyle = 'background:#fef3c7; color:#92400e; border-color:#fde68a;';
                            } else {
                                $badgeStyle = 'background:#f1f5f9; color:#64748b; border-color:#e2e8f0;';
                            }
                        @endphp
                        <tr class="row-rekap-kelas"
                            data-tingkat="{{ $kls['tingkat'] }}"
                            data-jurusan="{{ $kls['jurusan'] }}"
                            data-nama="{{ strtolower($kls['nama_kelas']) }}"
                            data-jumlah="{{ $jml }}">
                            <td class="text-center text-muted col-no">{{ $idx + 1 }}</td>
                            <td class="text-secondary">{{ $kls['tingkat'] }}</td>
                            <td><span class="dsh-tag">{{ $kls['jurusan'] }}</span></td>
                            <td class="fw-bold text-dark">{{ $kls['nama_kelas'] }}</td>
                            <td class="text-center">
                                <span class="dsh-pill" style="{{ $badgeStyle }}">{{ $jml }} Siswa</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.siswa.index', ['filter_kelas' => $kls['id']]) }}"
                                       class="dsh-btn-mini" title="Lihat Daftar Siswa Kelas Ini">
                                        <i class="fas fa-users me-1"></i>Siswa
                                    </a>
                                    @if(\Illuminate\Support\Facades\Route::has('admin.siswa.cetak_kartu_pelajar_massal'))
                                        <a href="{{ route('admin.siswa.cetak_kartu_pelajar_massal', ['kelas_id' => $kls['id']]) }}"
                                           target="_blank" class="dsh-btn-mini green" title="Cetak Kartu Pelajar Kelas Ini">
                                            <i class="fas fa-id-card me-1"></i>Kartu
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data kelas yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end">TOTAL KESELURUHAN</td>
                        <td class="text-center" id="footerTotalSiswa">{{ number_format($totalSiswaRekap, 0, ',', '.') }} Siswa</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = 'inherit';
    Chart.defaults.color = '#64748b';

    const labelsJurusan = @json($matriksJurusan->pluck('jurusan'));
    const dataTotal     = @json($matriksJurusan->pluck('total_siswa'));
    const dataK10       = @json($matriksJurusan->pluck('kelas_10'));
    const dataK11       = @json($matriksJurusan->pluck('kelas_11'));
    const dataK12       = @json($matriksJurusan->pluck('kelas_12'));
    const labelsTingkat = @json($rekapTingkat->pluck('tingkat'));
    const dataTingkat   = @json($rekapTingkat->pluck('jumlah_siswa'));
    const warnaTingkat  = @json($warnaTingkat);

    const gridColor = '#eef2f9';

    // Grafik 1: Komposisi per jurusan & tingkat (stacked)
    const c1 = document.getElementById('chartKomposisiTingkat');
    if (c1) {
        new Chart(c1, {
            type: 'bar',
            data: {
                labels: labelsJurusan,
                datasets: [
                    { label: 'Kelas 10', data: dataK10, backgroundColor: '#1e3a8a', borderRadius: 4, maxBarThickness: 38 },
                    { label: 'Kelas 11', data: dataK11, backgroundColor: '#3b82f6', borderRadius: 4, maxBarThickness: 38 },
                    { label: 'Kelas 12', data: dataK12, backgroundColor: '#93c5fd', borderRadius: 4, maxBarThickness: 38 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, font: { size: 11 } } }
                },
                scales: {
                    x: { stacked: true, grid: { display: false }, border: { display: false } },
                    y: { stacked: true, beginAtZero: true, grid: { color: gridColor }, border: { display: false } }
                }
            }
        });
    }

    // Grafik 2: Donut per tingkat
    const c2 = document.getElementById('chartTingkat');
    if (c2) {
        new Chart(c2, {
            type: 'doughnut',
            data: {
                labels: labelsTingkat,
                datasets: [{
                    data: dataTingkat,
                    backgroundColor: warnaTingkat,
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: c => ` ${c.label}: ${c.parsed} siswa` } }
                }
            }
        });
    }

    // Grafik 3: Total siswa per jurusan (horizontal)
    const c3 = document.getElementById('chartTotalJurusan');
    if (c3) {
        new Chart(c3, {
            type: 'bar',
            data: {
                labels: labelsJurusan,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: dataTotal,
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                    maxBarThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: c => ` ${c.parsed.x} Siswa` } }
                },
                scales: {
                    x: { beginAtZero: true, grid: { color: gridColor }, border: { display: false } },
                    y: { grid: { display: false }, border: { display: false } }
                }
            }
        });
    }
});

// Filter Tabel Rincian Kelas Secara Real-Time
function filterTabelKelasDash() {
    const tingkat = document.getElementById('filterTingkatDash').value;
    const jurusan = document.getElementById('filterJurusanDash').value;
    const keyword = document.getElementById('searchKelasDash').value.trim().toLowerCase();

    const rows = document.querySelectorAll('.row-rekap-kelas');
    let nomor = 1;
    let totalKelas = 0;
    let totalSiswa = 0;

    rows.forEach(row => {
        const rTingkat = row.getAttribute('data-tingkat');
        const rJurusan = row.getAttribute('data-jurusan');
        const rNama    = row.getAttribute('data-nama');
        const rJumlah  = parseInt(row.getAttribute('data-jumlah'), 10) || 0;

        const cocokTingkat = !tingkat || rTingkat === tingkat;
        const cocokJurusan = !jurusan || rJurusan === jurusan;
        const cocokNama    = !keyword || rNama.includes(keyword);

        if (cocokTingkat && cocokJurusan && cocokNama) {
            row.style.display = '';
            row.querySelector('.col-no').textContent = nomor++;
            totalKelas++;
            totalSiswa += rJumlah;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('countKelasTampil').textContent = totalKelas;
    document.getElementById('sumSiswaTampil').textContent   = totalSiswa.toLocaleString('id-ID');
    document.getElementById('footerTotalSiswa').textContent = totalSiswa.toLocaleString('id-ID') + ' Siswa';
}
</script>
@endsection