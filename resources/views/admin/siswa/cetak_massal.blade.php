<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Peserta - Massal</title>
    <style>
        @page { size: A4 portrait; margin: 5mm; }

        :root { --ink: #111827; --muted: #4b5563; --line: #111827; --cut: #94a3b8; --soft: #f1f5f9; --accent: #1d4ed8; --danger: #b91c1c; }

        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #e2e8f0; color: var(--ink); }

        /* ===== TOOLBAR (tidak ikut tercetak) ===== */
        .toolbar {
            display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 12px;
            padding: 10px 14px; background: #fff; border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0,0,0,.06); position: sticky; top: 0; z-index: 50;
        }
        .badge { background: #111827; color: #fff; font-size: 12px; font-weight: bold; padding: 6px 14px; border-radius: 999px; }
        .seg { display: inline-flex; border: 1px solid #111827; border-radius: 6px; overflow: hidden; }
        .seg a { padding: 5px 11px; font-size: 12px; color: #111827; text-decoration: none; border-right: 1px solid #111827; }
        .seg a:last-child { border-right: 0; }
        .seg a.on { background: #111827; color: #fff; font-weight: bold; }
        .btn-print { background: #15803d; color: #fff; border: 0; border-radius: 6px; padding: 8px 18px; font-weight: bold; cursor: pointer; }

        /* ===== LEMBAR A4 ===== */
        .page-wrapper {
            width: 200mm;
            height: 287mm;
            margin: 12px auto;
            background: #fff;
            display: grid;
            box-shadow: 0 2px 10px rgba(0,0,0,.12);
            break-after: page;
            page-break-after: always;
        }
        .page-wrapper:last-of-type { break-after: auto; page-break-after: auto; }

        /* Slot: garis potong putus-putus mengelilingi tiap kartu */
        .slot { padding: 1.6mm; border: 1px dashed var(--cut); min-width: 0; min-height: 0; }

        /* ===== KARTU ===== */
        .card-ujian {
            --s: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.2mm;
            padding: 2mm 2.4mm;
            border: 1.4px solid var(--line);
            border-radius: 2.5mm;
            overflow: hidden;
            background: #fff;
            font-size: calc(var(--fs) * var(--s));
            line-height: 1.2;
        }

        .kop { display: flex; align-items: center; gap: 2mm; padding-bottom: 1.2mm; border-bottom: 1.6px solid var(--line); }
        .kop img { width: 9mm; height: 9mm; object-fit: contain; flex: none; }
        .kop .judul { flex: 1; text-align: center; }
        .kop .t1 { font-size: .82em; font-weight: bold; letter-spacing: 1px; color: var(--muted); }
        .kop .t2 { font-size: 1.12em; font-weight: bold; line-height: 1.1; }
        .kop .t3 { font-size: .82em; color: var(--muted); }

        .pill-wrap { text-align: center; }
        .jenis-ujian {
            display: inline-block; max-width: 100%;
            font-size: .88em; font-weight: bold; text-transform: uppercase; letter-spacing: .6px;
            background: var(--ink); color: #fff; padding: .6mm 3mm; border-radius: 99px;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }

        /* Data akun: grid label | nilai (kolom label sejajar) */
        .akun { display: grid; grid-template-columns: max-content 1fr; column-gap: 1.6mm; row-gap: .5mm; align-items: baseline; }
        .akun .lbl { font-size: .82em; font-weight: bold; color: var(--muted); letter-spacing: .4px; }
        .akun .val { font-weight: bold; word-break: break-word; }
        .akun .val.mono { font-family: 'Courier New', Courier, monospace; font-size: 1.08em; letter-spacing: .3px; }
        .akun .val.pass { color: var(--accent); }

        .kode-area {
            margin-top: auto;
            border: 1.3px dashed var(--danger);
            border-radius: 1.5mm;
            text-align: center;
            padding: 1mm 1mm 1.2mm;
        }
        .kode-label { font-size: .72em; font-weight: bold; letter-spacing: .5px; color: var(--ink); }
        .kode-val { font-family: 'Courier New', Courier, monospace; font-size: 1.5em; font-weight: bold; color: var(--danger); letter-spacing: 1.5px; line-height: 1.15; }

        .footer-note { font-size: .7em; text-align: center; color: var(--muted); line-height: 1.2; }

        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .page-wrapper { width: 100%; margin: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

@php
    $siswaPertama = $data_siswa->first();
    $namaJenisUjian = 'UJIAN AKADEMIK';

    if ($siswaPertama) {
        $ujian = \App\Models\Ujian::with('jenisUjian')->where('kelas_id', $siswaPertama->kelas_id)->first();
        if ($ujian && $ujian->jenisUjian) {
            $namaJenisUjian = $ujian->jenisUjian->nama_jenis;
        }
    }

    // Pilihan jumlah kartu per lembar: [kolom, baris, ukuran font dasar (px)]
    $opsi = [
        8  => [2, 4, 12],
        10 => [2, 5, 11],
        12 => [3, 4, 10.5],
        15 => [3, 5, 9.5],
    ];
    $perLembar = array_key_exists((int) request('per'), $opsi) ? (int) request('per') : 15;
    [$kolom, $baris, $fontDasar] = $opsi[$perLembar];

    $halamanSiswa = $data_siswa->chunk($perLembar);
@endphp

<div class="toolbar no-print">
    <span class="badge">{{ count($data_siswa) }} Kartu = {{ ceil(count($data_siswa) / $perLembar) }} Lembar A4</span>

    <div class="seg" aria-label="Kartu per lembar">
        @foreach(array_keys($opsi) as $n)
            <a href="{{ request()->fullUrlWithQuery(['per' => $n]) }}" class="{{ $perLembar === $n ? 'on' : '' }}">{{ $n }} / lembar</a>
        @endforeach
    </div>

    <button onclick="window.print()" class="btn-print">Cetak Kartu</button>
</div>

@foreach($halamanSiswa as $siswaSatuHalaman)
    <div class="page-wrapper"
         style="grid-template-columns: repeat({{ $kolom }}, 1fr); grid-template-rows: repeat({{ $baris }}, 1fr); --fs: {{ $fontDasar }}px;">

        @foreach($siswaSatuHalaman as $siswa)
            @php
                $namaKelas   = strtoupper($siswa->kelas->nama_kelas ?? '');
                $isSma       = (bool) preg_match('/\b(SMA|IPA|IPS|MIPA)\b/', $namaKelas);
                $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
                $logoSekolah = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
                $tahunAjaran = $siswa->kelas->tahun_ajaran ?? '2026/2027';
            @endphp

            <div class="slot">
                <div class="card-ujian">
                    <div class="kop">
                        <img src="{{ $logoSekolah }}" alt="Logo">
                        <div class="judul">
                            <div class="t1">KARTU PESERTA</div>
                            <div class="t2">{{ $namaInstansi }}</div>
                            <div class="t3">Tahun Pelajaran {{ $tahunAjaran }}</div>
                        </div>
                    </div>

                    <div class="pill-wrap"><span class="jenis-ujian">{{ $namaJenisUjian }}</span></div>

                    <div class="akun">
                        <div class="lbl">NAMA</div>
                        <div class="val">{{ strtoupper($siswa->nama) }}</div>

                        <div class="lbl">KELAS</div>
                        <div class="val">{{ $siswa->kelas->nama_kelas ?? '-' }}</div>

                        <div class="lbl">USERNAME</div>
                        <div class="val mono">{{ $siswa->nis }}</div>

                        <div class="lbl">PASSWORD</div>
                        <div class="val mono pass">{{ $siswa->nis }}</div>
                    </div>

                    <div class="kode-area">
                        <div class="kode-label">KODE VERIFIKASI (PADA SOAL UJIAN)</div>
                        <div class="kode-val">{{ $siswa->nomor_kartu ?? 'N/A' }}</div>
                    </div>

                    <div class="footer-note">
                        Username menggunakan NIS masing-masing. Simpan kartu ini, jangan sampai hilang atau rusak.
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endforeach

<script>
// Auto-fit: perkecil huruf kartu seperlunya (min 70%) jika isi melebihi tinggi kartu
function fitKartu() {
    document.querySelectorAll('.card-ujian').forEach(box => {
        let s = 1;
        box.style.setProperty('--s', s);
        while (box.scrollHeight > box.clientHeight + 1 && s > 0.7) {
            s = Math.round((s - 0.03) * 100) / 100;
            box.style.setProperty('--s', s);
        }
    });
}
window.addEventListener('load', fitKartu);
window.addEventListener('beforeprint', fitKartu);
</script>

</body>
</html>