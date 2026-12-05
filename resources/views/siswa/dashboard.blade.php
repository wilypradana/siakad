@extends('layouts.admin')

@section('title', 'Portal Siswa')

@section('content')
@php
    use Carbon\Carbon;
    Carbon::setLocale('id');

    // ===== DATA SISWA (akun yang sedang login) =====
    $siswa = \App\Models\Siswa::with('kelas')->where('user_id', auth()->id())->first();
    $lunas = $siswa && (int) $siswa->status_bayar === 1;

    // ===== KUERI SEKALI SAJA (menggantikan kueri per-baris di dalam loop) =====
    $ujianSelesaiIds = $siswa
        ? \App\Models\HasilUjian::where('siswa_id', $siswa->id)->pluck('ujian_id')->all()
        : [];

    $absensiPerMapel = $siswa
        ? \App\Models\AbsensiSiswa::where('siswa_id', $siswa->id)->get()->groupBy('mapel_id')
        : collect();

    $ujianPerMapel = $siswa
        ? \App\Models\Ujian::where('kelas_id', $siswa->kelas_id)->get()->groupBy('mapel_id')
        : collect();

    $sekarang = now();
    $daftarUjian = collect($ujian_aktif ?? []);
    $daftarMapel = collect($mapel_kelas ?? []);

    // ===== REKAP KEHADIRAN PER MAPEL =====
    $rekapHadir = $daftarMapel->map(function ($mapel) use ($absensiPerMapel) {
        $hitung = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
        foreach ($absensiPerMapel->get($mapel->id, collect()) as $a) {
            // Mendukung 'Hadir'/'hadir'/'H', 'Sakit'/'S', 'Izin'/'I', 'Alfa'/'Alpha'/'A'
            $kode = strtoupper(substr(trim((string) $a->status), 0, 1));
            if (isset($hitung[$kode])) $hitung[$kode]++;
        }
        $total = array_sum($hitung);
        $persen = $total > 0 ? round(($hitung['H'] / $total) * 100) : null;

        return (object) [
            'nama'   => $mapel->nama_mapel,
            'hadir'  => $hitung['H'], 'sakit' => $hitung['S'],
            'izin'   => $hitung['I'], 'alfa'  => $hitung['A'],
            'total'  => $total,
            'persen' => $persen,
            'warna'  => $persen === null ? 'secondary' : ($persen >= 90 ? 'success' : ($persen >= 75 ? 'warning' : 'danger')),
        ];
    });

    // ===== REKAP STATUS UJIAN PER MAPEL =====
    $rekapUjian = $daftarMapel->map(function ($mapel) use ($ujianPerMapel, $ujianSelesaiIds, $sekarang) {
        $u = optional($ujianPerMapel->get($mapel->id))->first();
        $status = 'Belum Ada Jadwal Ujian'; $warna = 'secondary'; $ikon = 'fa-minus-circle';

        if ($u) {
            if (in_array($u->id, $ujianSelesaiIds)) {
                $status = 'Sudah Ujian (Selesai)'; $warna = 'success'; $ikon = 'fa-check-circle';
            } else {
                $mulai = Carbon::parse($u->waktu_mulai);
                $selesai = Carbon::parse($u->waktu_selesai);
                if ($sekarang->between($mulai, $selesai)) {
                    $status = 'Belum Ujian (Sedang Berlangsung)'; $warna = 'primary'; $ikon = 'fa-play-circle';
                } elseif ($sekarang->lt($mulai)) {
                    $status = 'Belum Ujian (Akan Datang)'; $warna = 'warning'; $ikon = 'fa-clock';
                } else {
                    $status = 'Belum Ujian (Waktu Telah Lewat)'; $warna = 'danger'; $ikon = 'fa-exclamation-circle';
                }
            }
        }
        return (object) ['nama' => $mapel->nama_mapel, 'status' => $status, 'warna' => $warna, 'ikon' => $ikon];
    });

    // ===== RINGKASAN =====
    $totalUjian   = $daftarUjian->count();
    $totalSelesai = $daftarUjian->filter(fn($u) => in_array($u->id, $ujianSelesaiIds))->count();
    $adaData      = $rekapHadir->whereNotNull('persen');
    $rataHadir    = $adaData->count() ? round($adaData->avg('persen')) : null;
@endphp

{{-- ================= HERO PROFIL ================= --}}
<div class="pd-hero mb-4">
    <div class="d-flex align-items-center flex-wrap gap-3">
        <div class="pd-avatar"><i class="fas fa-user-graduate"></i></div>
        <div class="flex-grow-1">
            @if($siswa)
                <div class="pd-hello">Halo, {{ $siswa->nama }}! 👋</div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="pd-chip"><i class="fas fa-id-card me-1"></i> NIS: {{ $siswa->nis }}</span>
                    <span class="pd-chip"><i class="fas fa-door-open me-1"></i> Kelas: {{ $siswa->kelas->nama_kelas ?? 'N/A' }}</span>
                    <span class="pd-chip {{ $lunas ? 'pd-chip-ok' : 'pd-chip-warn' }}">
                        <i class="fas {{ $lunas ? 'fa-check-circle' : 'fa-exclamation-circle' }} me-1"></i>
                        Administrasi {{ $lunas ? 'Lunas' : 'Belum Lunas' }}
                    </span>
                </div>
            @else
                <div class="pd-hello">Halo, {{ auth()->user()->name }}! 👋</div>
                <span class="badge bg-danger mt-2">⚠️ Akun belum terhubung ke profil siswa (User ID: {{ auth()->id() }})</span>
            @endif
        </div>
        <div class="text-end d-none d-md-block text-white-50 small">
            <div>{{ $sekarang->isoFormat('dddd, D MMMM YYYY') }}</div>
            <div class="fw-bold text-white fs-5">{{ $sekarang->format('H:i') }} WIB</div>
        </div>
    </div>
</div>

{{-- ================= NOTIFIKASI ================= --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4 pd-round">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4 pd-round">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($siswa)

{{-- ================= RINGKASAN ================= --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="pd-stat">
            <div class="pd-stat-ico bg-primary-subtle text-primary"><i class="fas fa-edit"></i></div>
            <div><div class="pd-stat-num">{{ $totalUjian }}</div><div class="pd-stat-lbl">Ujian Terjadwal</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pd-stat">
            <div class="pd-stat-ico bg-success-subtle text-success"><i class="fas fa-check-double"></i></div>
            <div><div class="pd-stat-num">{{ $totalSelesai }}</div><div class="pd-stat-lbl">Ujian Selesai</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pd-stat">
            <div class="pd-stat-ico bg-warning-subtle text-warning"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="pd-stat-num">{{ max($totalUjian - $totalSelesai, 0) }}</div><div class="pd-stat-lbl">Belum Dikerjakan</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pd-stat">
            <div class="pd-stat-ico bg-info-subtle text-info"><i class="fas fa-user-check"></i></div>
            <div><div class="pd-stat-num">{{ $rataHadir !== null ? $rataHadir . '%' : '-' }}</div><div class="pd-stat-lbl">Rata-rata Kehadiran</div></div>
        </div>
    </div>
</div>

{{-- ================= JADWAL UJIAN + INFO KARTU ================= --}}
<div class="row g-4 mb-4">

    <div class="col-lg-7">
        <div class="pd-card h-100">
            <div class="pd-card-head"><i class="fas fa-edit text-primary me-2"></i>Jadwal Ujian</div>
            <div class="p-3 p-md-4">
                @forelse($daftarUjian as $ujian)
                    @php
                        $mulai   = Carbon::parse($ujian->waktu_mulai);
                        $selesai = Carbon::parse($ujian->waktu_selesai);
                        $berjalan = $sekarang->between($mulai, $selesai);
                        $sudah    = in_array($ujian->id, $ujianSelesaiIds);
                    @endphp

                    <div class="pd-ujian {{ $berjalan ? 'is-live' : '' }}">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="fw-bold">{{ $ujian->mapel->nama_mapel ?? 'Mapel Tidak Diketahui' }}{{ $ujian->judul_ujian != '-' ? ' - ' . $ujian->judul_ujian : '' }}</span>
                                @if($berjalan && !$sudah)<span class="badge bg-success">Sedang Berlangsung</span>@endif
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="fas fa-calendar-alt text-info me-1"></i>{{ $mulai->isoFormat('dddd, D MMMM YYYY') }}
                                <span class="ms-2"><i class="fas fa-clock text-warning me-1"></i>{{ $mulai->format('H:i') }} - {{ $selesai->format('H:i') }} WIB</span>
                            </div>
                        </div>

                        {{-- TOMBOL DINAMIS --}}
                        <div class="ms-md-3 mt-2 mt-md-0">
                            @if($sudah)
                                <button class="btn btn-success btn-sm rounded-pill px-4" disabled>
                                    <i class="fas fa-check-double me-1"></i> Selesai
                                </button>
                            @elseif($berjalan && $lunas)
                                @if($ujian->is_active)
                                    <a href="{{ route('siswa.ujian.kerjakan', $ujian->id) }}" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm pulse-button">
                                        Kerjakan <i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                @else
                                    <button class="btn btn-warning btn-sm rounded-pill px-4 text-dark fw-bold" disabled>
                                        <i class="fas fa-hourglass-half me-1"></i> Menunggu Guru
                                    </button>
                                @endif
                            @else
                                <button class="btn btn-secondary btn-sm rounded-pill px-4" disabled>
                                    <i class="fas fa-lock me-1"></i> Terkunci
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-check fa-2x mb-2 d-block opacity-50"></i>
                        Tidak ada ujian aktif.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="pd-card h-100 d-flex flex-column">
            <div class="pd-card-head"><i class="fas fa-id-card text-primary me-2"></i>Kartu Peserta Ujian</div>
            <div class="p-3 p-md-4 d-flex flex-column justify-content-between flex-grow-1">
                @if($lunas)
                    <div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-check-circle fa-lg text-success me-3 mt-1"></i>
                            <div class="small">
                                <div class="fw-bold text-success mb-1">Administrasi Anda sudah lunas</div>
                                Anda dapat mencetak <b>Kartu Peserta Ujian</b> secara mandiri melalui tombol di bawah ini atau mengambil versi cetak di bagian Administrasi.
                            </div>
                        </div>

                        <div class="p-3 rounded-3 bg-light border small mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Nama Peserta</span>
                                <span class="fw-bold text-dark">{{ $siswa->nama }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">NIS</span>
                                <span class="fw-semibold text-dark">{{ $siswa->nis }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Kelas</span>
                                <span class="fw-semibold text-dark">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    @if(\Illuminate\Support\Facades\Route::has('siswa.cetak_kartu'))
                        <a href="{{ route('siswa.cetak_kartu') }}" target="_blank" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-print me-2"></i> Cetak Kartu Ujian Saya
                        </a>
                    @endif
                @else
                    <div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-exclamation-circle fa-lg text-warning me-3 mt-1"></i>
                            <div class="small">
                                <div class="fw-bold text-dark mb-1">Cetak Kartu Mandiri Belum Tersedia</div>
                                Silakan selesaikan administrasi terlebih dahulu di bagian <b>Tata Usaha (TU)</b> untuk membuka akses cetak mandiri dan mengikuti ujian.
                                <div class="fst-italic text-muted mt-2">Abaikan pesan ini apabila Anda baru saja melunasi dan sedang menunggu pembaruan status dari TU.</div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-secondary w-100 rounded-pill fw-bold" disabled>
                        <i class="fas fa-lock me-2"></i> Cetak Kartu Terkunci
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ================= REKAP KEHADIRAN ================= --}}
<div class="pd-card mb-4">
    <div class="pd-card-head"><i class="fas fa-user-check text-success me-2"></i>Rekap Kehadiran per Mata Pelajaran</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 pd-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Mata Pelajaran</th>
                    <th width="9%" class="text-center">Hadir</th>
                    <th width="9%" class="text-center">Sakit</th>
                    <th width="9%" class="text-center">Izin</th>
                    <th width="9%" class="text-center">Alfa</th>
                    <th width="20%" class="text-center">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapHadir as $i => $r)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="fw-bold">{{ $r->nama }}</td>
                        <td class="text-center"><span class="pd-pill text-success border-success">{{ $r->hadir }}</span></td>
                        <td class="text-center"><span class="pd-pill text-info border-info">{{ $r->sakit }}</span></td>
                        <td class="text-center"><span class="pd-pill text-warning border-warning">{{ $r->izin }}</span></td>
                        <td class="text-center"><span class="pd-pill text-danger border-danger">{{ $r->alfa }}</span></td>
                        <td class="text-center">
                            @if($r->persen !== null)
                                <div class="progress mb-1" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $r->warna }}" style="width: {{ $r->persen }}%;"></div>
                                </div>
                                <small class="fw-bold text-{{ $r->warna }}">{{ $r->persen }}%</small>
                            @else
                                <span class="badge bg-light text-muted border">Belum ada data</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Data mata pelajaran kelas tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================= REKAP STATUS UJIAN ================= --}}
<div class="pd-card mb-4">
    <div class="pd-card-head"><i class="fas fa-tasks text-primary me-2"></i>Rekapitulasi Status Ujian Mata Pelajaran</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 pd-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Mata Pelajaran</th>
                    <th class="text-center">Status Ujian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapUjian as $i => $r)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="fw-bold">{{ $r->nama }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $r->warna }} {{ $r->warna === 'warning' ? 'text-dark' : '' }} px-3 py-2">
                                <i class="fas {{ $r->ikon }} me-1"></i> {{ $r->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted">Data mata pelajaran kelas tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endif

<style>
    .pd-round { border-radius: 12px; }

    /* Hero */
    .pd-hero { border-radius: 16px; padding: 24px 28px; color: #fff; background: linear-gradient(135deg, #1d4ed8, #0891b2); box-shadow: 0 6px 18px rgba(29,78,216,.25); }
    .pd-avatar { width: 72px; height: 72px; border-radius: 50%; background: #fff; color: #1d4ed8; display: flex; align-items: center; justify-content: center; font-size: 32px; box-shadow: 0 3px 10px rgba(0,0,0,.2); flex: none; }
    .pd-hello { font-size: 1.35rem; font-weight: 700; }
    .pd-chip { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.35); padding: 3px 12px; border-radius: 99px; font-size: .85rem; }
    .pd-chip-ok { background: #16a34a; border-color: #16a34a; }
    .pd-chip-warn { background: #f59e0b; border-color: #f59e0b; color: #1f2937; }

    /* Statistik */
    .pd-stat { display: flex; align-items: center; gap: 14px; background: #fff; border-radius: 14px; padding: 16px 18px; box-shadow: 0 1px 6px rgba(0,0,0,.07); height: 100%; }
    .pd-stat-ico { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex: none; }
    .pd-stat-num { font-size: 1.5rem; font-weight: 800; line-height: 1.1; }
    .pd-stat-lbl { font-size: .78rem; color: #6b7280; }

    /* Kartu konten */
    .pd-card { background: #fff; border-radius: 15px; box-shadow: 0 1px 6px rgba(0,0,0,.07); overflow: hidden; }
    .pd-card-head { padding: 16px 22px; font-weight: 700; font-size: 1.05rem; border-bottom: 1px solid #eef2f7; }

    /* Item ujian */
    .pd-ujian { display: flex; flex-direction: column; border: 1px solid #e5e7eb; border-left: 4px solid #9ca3af; border-radius: 10px; padding: 12px 16px; margin-bottom: 12px; background: #fff; }
    .pd-ujian:last-child { margin-bottom: 0; }
    .pd-ujian.is-live { border-left-color: #16a34a; background: #f0fdf4; }
    @media (min-width: 768px) { .pd-ujian { flex-direction: row; align-items: center; } }

    /* Tabel */
    .pd-table thead th { background: #f8fafc; font-size: .78rem; letter-spacing: .5px; text-transform: uppercase; color: #475569; padding: 12px 10px; }
    .pd-pill { display: inline-block; min-width: 38px; padding: 2px 12px; border: 1px solid; border-radius: 99px; font-weight: 600; font-size: .85rem; background: #fff; }

    .pulse-button { animation: pulse 2s infinite; }
    @keyframes pulse {
        0%   { transform: scale(1);    box-shadow: 0 0 0 0 rgba(13, 110, 253, .7); }
        70%  { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
        100% { transform: scale(1);    box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
    }
</style>
@endsection