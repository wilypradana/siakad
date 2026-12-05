<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Ujian - {{ $siswa->nama }}</title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }

        :root { --ink: #111827; --muted: #4b5563; --line: #111827; --soft: #f1f5f9; --accent: #1d4ed8; --danger: #b91c1c; }

        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e2e8f0;
            color: var(--ink);
            margin: 0;
            padding: 0 0 24px;
        }

        /* ===== TOOLBAR (tidak ikut tercetak) ===== */
        .toolbar {
            display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 10px;
            padding: 10px 14px; background: #fff; border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 18px;
        }
        .toolbar label { font-size: 12px; font-weight: bold; color: var(--muted); }
        .toolbar select {
            border: 1px solid #9ca3af; border-radius: 6px; padding: 7px 12px;
            font-size: 12px; font-weight: bold; color: var(--ink); background: #fff;
        }
        .btn { border: 0; border-radius: 6px; padding: 8px 18px; font-weight: bold; cursor: pointer; }
        .btn-print { background: #15803d; color: #fff; }
        .btn-close { background: #fff; color: #111827; border: 1px solid #9ca3af; }

        /* ===== KARTU ===== */
        .card {
            width: 160mm;
            margin: 0 auto;
            background: #fff;
            border: 2px solid var(--line);
            border-radius: 4mm;
            padding: 6mm 7mm 5mm;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-size: 12px;
            line-height: 1.3;
        }

        /* Kop */
        .kop { display: flex; align-items: center; gap: 4mm; padding-bottom: 3mm; border-bottom: 2.4px solid var(--line); }
        .kop img { width: 18mm; height: 18mm; object-fit: contain; flex: none; }
        .kop .judul { flex: 1; text-align: center; }
        .kop .t1 { font-size: 11px; font-weight: bold; letter-spacing: 2px; color: var(--muted); }
        .kop .t2 { font-size: 19px; font-weight: bold; line-height: 1.15; }
        .kop .t3 { font-size: 12px; color: var(--muted); }
        .kop .spacer { width: 18mm; flex: none; }

        .pill-wrap { text-align: center; margin: 3.5mm 0 3mm; }
        .jenis-ujian {
            display: inline-block;
            background: var(--ink); color: #fff;
            font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;
            padding: 1.2mm 6mm; border-radius: 99px;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }

        /* Identitas: grid label | nilai */
        .akun {
            display: grid;
            grid-template-columns: max-content 1fr;
            column-gap: 4mm;
            row-gap: 1.2mm;
            padding: 3mm 4mm;
            border: 1px solid var(--line);
            border-radius: 2mm;
        }
        .akun .lbl { font-size: 11px; font-weight: bold; color: var(--muted); letter-spacing: .5px; }
        .akun .val { font-weight: bold; font-size: 13px; }
        .akun .val.mono { font-family: 'Courier New', Courier, monospace; font-size: 14px; letter-spacing: .5px; }
        .akun .val.pass { color: var(--accent); }

        /* Judul seksi */
        .seksi { margin: 4.5mm 0 1.8mm; font-size: 12px; font-weight: bold; letter-spacing: .6px; border-left: 4px solid var(--ink); padding-left: 2.5mm; }

        /* Jadwal: flex + grid, hari yang sama digabung */
        .jadwal {
            --cols: 27% 1fr 23%;
            display: flex; flex-direction: column;
            border-top: 1px solid var(--line); border-left: 1px solid var(--line);
            font-size: 11.5px; line-height: 1.25;
        }
        .jadwal-head, .jadwal-grup { display: grid; grid-template-columns: var(--cols); }
        .jadwal-head > div {
            background: var(--soft); font-weight: bold; text-align: center; padding: 1.2mm 2mm;
            border-right: 1px solid var(--line); border-bottom: 1.5px solid var(--line);
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .jadwal-grup { border-bottom: .8px solid var(--line); break-inside: avoid; page-break-inside: avoid; }
        .jadwal-grup:last-child { border-bottom: 0; }
        .jadwal-grup > div {
            display: flex; align-items: center; min-width: 0; min-height: 7mm; padding: 1mm 2mm;
            border-right: 1px solid var(--line); border-bottom: 1px solid var(--line);
        }
        .jadwal-grup > .k1 { grid-column: 1; flex-direction: column; justify-content: center; text-align: center; }
        .jadwal-grup > .k2 { grid-column: 2; font-weight: bold; }
        .jadwal-grup > .k3 { grid-column: 3; justify-content: center; text-align: center; }
        .jadwal-kosong { grid-column: 1 / -1; text-align: center; padding: 4mm; border-right: 1px solid var(--line); border-bottom: 1px solid var(--line); }

        /* Kode login */
        .kode-area {
            margin-top: 4.5mm;
            border: 1.8px dashed var(--danger);
            border-radius: 2mm;
            text-align: center;
            padding: 2.5mm;
            background: #fff8f8;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .kode-label { font-size: 11px; font-weight: bold; letter-spacing: 1px; }
        .kode-value { font-family: 'Courier New', Courier, monospace; font-size: 26px; font-weight: bold; color: var(--danger); letter-spacing: 3px; line-height: 1.2; }

        .footer { margin-top: 4mm; padding-top: 2.5mm; border-top: 1px solid #d1d5db; font-size: 10.5px; color: var(--muted); text-align: center; line-height: 1.4; }
        .footer small { display: block; margin-top: 1mm; font-size: 9.5px; }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .card { box-shadow: none; }
        }
    </style>
</head>
<body>

@php
    \Carbon\Carbon::setLocale('id');

    // Ambil hanya jenis ujian yang memiliki jadwal ujian ONLINE pada kelas siswa
    $jenisOnlineIds = $siswa
        ? \App\Models\Ujian::where('kelas_id', $siswa->kelas_id)
            ->whereNotNull('jenis_ujian_id')
            ->distinct()
            ->pluck('jenis_ujian_id')
        : collect();

    $semuaJenisUjian = $jenisOnlineIds->isNotEmpty()
        ? \App\Models\JenisUjian::whereIn('id', $jenisOnlineIds)->orderBy('id', 'desc')->get()
        : \App\Models\JenisUjian::orderBy('id', 'desc')->get();

    $jenisTerpilih = null;

    if (isset($jenisUjian) && $jenisUjian) {
        $jenisTerpilih = $jenisUjian;
    } elseif (request()->filled('jenis_ujian_id')) {
        $jenisTerpilih = $semuaJenisUjian->firstWhere('id', (int) request('jenis_ujian_id'))
            ?? \App\Models\JenisUjian::find((int) request('jenis_ujian_id'));
    }

    if (!$jenisTerpilih) {
        $jenisTerpilih = $semuaJenisUjian->first();
    }

    $namaJenisUjian = $jenisTerpilih->nama_jenis ?? 'JENIS UJIAN';
    $ujians         = collect();

    if ($siswa) {
        $queryOnline = \App\Models\Ujian::with('mapel')
            ->where('kelas_id', $siswa->kelas_id)
            ->orderBy('waktu_mulai', 'asc');

        if ($jenisTerpilih) {
            $queryOnline->where('jenis_ujian_id', $jenisTerpilih->id);
        }

        $ujians = $queryOnline->get();
    }

    $namaKelas    = strtoupper($siswa->kelas->nama_kelas ?? '');
    $isSma        = (bool) preg_match('/\b(SMA|IPA|IPS|MIPA)\b/', $namaKelas);
    $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
    $logoSekolah  = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
    $tahunAjaran  = $siswa->kelas->tahun_ajaran ?? '2026/2027';
@endphp

<div class="toolbar no-print">
    @if($semuaJenisUjian->isNotEmpty())
        <form method="GET" action="{{ url()->current() }}" style="display: inline-flex; align-items: center; gap: 6px;">
            <label for="pilih_jenis_ujian">Jenis Ujian:</label>
            <select id="pilih_jenis_ujian" name="jenis_ujian_id" onchange="this.form.submit()">
                @foreach($semuaJenisUjian as $ju)
                    <option value="{{ $ju->id }}" {{ ($jenisTerpilih && $jenisTerpilih->id == $ju->id) ? 'selected' : '' }}>
                        {{ $ju->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </form>
    @endif

    <button class="btn btn-print" onclick="window.print()">Cetak Sekarang</button>
    <button class="btn btn-close" onclick="window.close()">Tutup</button>
</div>

<div class="card">

    <div class="kop">
        <img src="{{ $logoSekolah }}" alt="Logo">
        <div class="judul">
            <div class="t1">KARTU PESERTA UJIAN</div>
            <div class="t2">{{ $namaInstansi }}</div>
            <div class="t3">Tahun Pelajaran {{ $tahunAjaran }}</div>
        </div>
        <div class="spacer"></div>
    </div>

    <div class="pill-wrap"><span class="jenis-ujian">{{ $namaJenisUjian }}</span></div>

    <div class="akun">
        <div class="lbl">NAMA PESERTA</div>
        <div class="val">{{ strtoupper($siswa->nama) }}</div>

        <div class="lbl">KELAS</div>
        <div class="val">{{ $siswa->kelas->nama_kelas ?? '-' }}</div>

        <div class="lbl">NIS / USERNAME</div>
        <div class="val mono">{{ $siswa->nis }}</div>

        <div class="lbl">PASSWORD</div>
        <div class="val mono pass">{{ $siswa->nis }}</div>
    </div>

    {{-- JADWAL UJIAN ONLINE: hari yang sama digabung --}}
    <div class="seksi">JADWAL UJIAN AKTIF</div>
    <div class="jadwal">
        <div class="jadwal-head">
            <div>Hari / Tanggal</div>
            <div>Mata Pelajaran</div>
            <div>Waktu</div>
        </div>

        @forelse($ujians->groupBy(fn($u) => \Carbon\Carbon::parse($u->waktu_mulai)->toDateString()) as $tanggal => $itemsHari)
            @php
                $tgl = \Carbon\Carbon::parse($tanggal);
                $jumlah = $itemsHari->count();
            @endphp
            <div class="jadwal-grup">
                <div class="k1" style="grid-row: 1 / span {{ $jumlah }};">
                    <strong>{{ $tgl->translatedFormat('l') }}</strong>
                    <span>{{ $tgl->translatedFormat('d M Y') }}</span>
                </div>

                @foreach($itemsHari as $u)
                    @php
                        $baris = $loop->iteration;
                        $judul = ($u->judul_ujian && $u->judul_ujian !== '-') ? ' (' . $u->judul_ujian . ')' : '';
                    @endphp
                    <div class="k2" style="grid-row: {{ $baris }};">{{ ($u->mapel->nama_mapel ?? '-') . $judul }}</div>
                    <div class="k3" style="grid-row: {{ $baris }};">
                        {{ \Carbon\Carbon::parse($u->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($u->waktu_selesai)->format('H:i') }}
                    </div>
                @endforeach
            </div>
        @empty
            <div class="jadwal-grup">
                <div class="jadwal-kosong">Belum ada jadwal ujian online untuk kelas ini.</div>
            </div>
        @endforelse
    </div>

    <div class="kode-area">
        <div class="kode-label">KODE LOGIN (SECRET KEY)</div>
        <div class="kode-value">{{ $siswa->nomor_kartu ?? 'BELUM GENERATE' }}</div>
    </div>

    <div class="footer">
        1. Kartu ini wajib dibawa saat pelaksanaan ujian.<br>
        2. Jaga kerahasiaan Kode Login Anda agar tidak digunakan orang lain.
        <small>Dicetak pada: {{ date('d/m/Y H:i:s') }}</small>
    </div>

</div>

</body>
</html>