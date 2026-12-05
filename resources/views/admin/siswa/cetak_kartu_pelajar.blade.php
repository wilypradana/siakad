<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Pelajar ({{ count($data_siswa) }} Siswa)</title>
    <style>
        @page { size: A4 portrait; margin: 7mm; }

        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #e2e8f0;
            color: #0f172a;
        }

        /* ===== TOOLBAR (tidak ikut tercetak) ===== */
        .toolbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 10px;
            padding: 10px 14px; background: #fff; border-bottom: 1px solid #cbd5e1;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }
        .badge-count {
            background: #0f172a; color: #fff; font-size: 12px; font-weight: bold;
            padding: 6px 14px; border-radius: 999px;
        }
        .seg { display: inline-flex; border: 1px solid #1e3a8a; border-radius: 6px; overflow: hidden; }
        .seg a {
            padding: 6px 12px; font-size: 12px; color: #1e3a8a; text-decoration: none;
            border-right: 1px solid #1e3a8a; font-weight: bold;
        }
        .seg a:last-child { border-right: 0; }
        .seg a.on { background: #1e3a8a; color: #fff; }
        .toolbar input[type="text"] {
            border: 1px solid #94a3b8; border-radius: 6px; padding: 6px 10px;
            font-size: 12px; width: 190px;
        }
        .btn { border: 0; border-radius: 6px; padding: 8px 16px; font-weight: bold; font-size: 12px; cursor: pointer; }
        .btn-print { background: #15803d; color: #fff; }
        .btn-close { background: #fff; color: #0f172a; border: 1px solid #94a3b8; }

        /* ===== LEMBAR A4 ===== */
        .page-a4 {
            width: 196mm;
            min-height: 283mm;
            margin: 12px auto;
            background: #fff;
            padding: 4mm;
            box-shadow: 0 2px 10px rgba(0,0,0,.12);
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: max-content;
            gap: 3mm 5mm;
            justify-items: center;
            break-after: page;
            page-break-after: always;
        }
        .page-a4:last-of-type { break-after: auto; page-break-after: auto; }

        /* Slot Potong CR80 (85.6mm x 54mm) */
        .cut-box {
            padding: 1mm;
            border: 1px dashed #94a3b8;
            border-radius: 3mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* ===== DESAIN KARTU CR80 ===== */
        .id-card {
            width: 85.6mm;
            height: 54mm;
            border-radius: 2.5mm;
            overflow: hidden;
            position: relative;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            display: flex;
            flex-direction: column;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Tema Warna SMK (Biru) vs SMA (Hijau Emerald) */
        .theme-smk { --primary: #1e3a8a; --secondary: #2563eb; --soft: #eff6ff; --accent: #f59e0b; }
        .theme-sma { --primary: #065f46; --secondary: #059669; --soft: #ecfdf5; --accent: #eab308; }

        /* Header Kop Kartu */
        .card-head {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            padding: 1.8mm 2.8mm;
            display: flex;
            align-items: center;
            gap: 2mm;
            border-bottom: 1.5px solid var(--accent);
        }
        .card-head img {
            width: 8.5mm;
            height: 8.5mm;
            object-fit: contain;
            background: #fff;
            border-radius: 50%;
            padding: 0.5mm;
            flex: none;
        }
        .card-head .kop-txt { flex: 1; text-align: center; line-height: 1.12; }
        .card-head .k1 { font-size: 6.2pt; letter-spacing: 0.8px; opacity: 0.92; font-weight: bold; }
        .card-head .k2 { font-size: 8.8pt; font-weight: bold; letter-spacing: 0.3px; }
        .card-head .k3 { font-size: 5.5pt; opacity: 0.9; }

        .sub-banner {
            background: var(--soft);
            color: var(--primary);
            text-align: center;
            font-size: 6.8pt;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 0.7mm 0;
            border-bottom: 0.6px solid #cbd5e1;
        }

        /* Body Sisi Depan */
        .card-body {
            flex: 1;
            display: flex;
            gap: 2.5mm;
            padding: 2mm 2.8mm 1.5mm;
            align-items: stretch;
        }

        /* Kotak Foto 2x3 cm */
        .foto-box {
            width: 19mm;
            height: 24.5mm;
            border: 1px solid #94a3b8;
            border-radius: 1.5mm;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: none;
            align-self: center;
        }
        .foto-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }
        .foto-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #64748b;
            font-size: 5.5pt;
            line-height: 1.2;
            padding: 1mm;
        }
        .foto-placeholder .inisial {
            width: 9mm; height: 9mm; border-radius: 50%;
            background: var(--primary); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 8.5pt; margin: 0 auto 1mm;
        }

        /* Tabel Biodata */
        .bio {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
        }
        .bio-nama {
            font-size: 8.2pt;
            font-weight: bold;
            color: var(--primary);
            line-height: 1.15;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0.7mm;
            margin-bottom: 0.7mm;
            text-transform: uppercase;
            word-break: break-word;
        }
        .bio-grid {
            display: grid;
            grid-template-columns: 16.5mm 2mm 1fr;
            row-gap: 0.5mm;
            font-size: 6.2pt;
            line-height: 1.16;
        }
        .bio-lbl { color: #475569; font-weight: bold; }
        .bio-val { color: #0f172a; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .bio-val-wrap {
            color: #0f172a;
            font-weight: bold;
            white-space: normal;
            word-break: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .nis-strip {
            margin-top: auto;
            background: var(--soft);
            border: 0.7px dashed var(--secondary);
            border-radius: 1mm;
            padding: 0.5mm 1.5mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 6pt;
        }
        .nis-strip code {
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            font-size: 7.2pt;
            color: var(--primary);
            letter-spacing: 0.6px;
        }

        /* Footer Sisi Depan */
        .card-foot {
            background: var(--primary);
            color: #fff;
            font-size: 5.4pt;
            padding: 0.8mm 2.8mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ===== SISI BELAKANG KARTU ===== */
        .back-body {
            flex: 1;
            padding: 2mm 3mm 1.5mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-size: 5.8pt;
            line-height: 1.28;
        }
        .back-title {
            font-weight: bold;
            color: var(--primary);
            font-size: 6.4pt;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 0.6mm;
            margin-bottom: 1mm;
        }
        .back-rules {
            margin: 0;
            padding-left: 3.2mm;
            color: #1e293b;
        }
        .back-rules li { margin-bottom: 0.6mm; }

        .back-sign-area {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 1mm;
        }
        .valid-box {
            font-size: 5.4pt;
            color: #475569;
            background: var(--soft);
            padding: 1mm 1.5mm;
            border-radius: 1mm;
            border-left: 2px solid var(--secondary);
            max-width: 42mm;
        }
        .kepsek-sign {
            text-align: center;
            font-size: 5.6pt;
            line-height: 1.15;
            min-width: 34mm;
        }
        .kepsek-space { height: 6.5mm; }
        .kepsek-nama {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }

        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .page-a4 {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

@php
    \Carbon\Carbon::setLocale('id');

    $modeCetak    = request('mode', 'depan_belakang');
    $perHalaman   = $modeCetak === 'depan_belakang' ? 5 : 10;
    $halamanSiswa = $data_siswa->chunk($perHalaman);

    $titimangsaDefault = 'Parungpanjang, ' . \Carbon\Carbon::now()->translatedFormat('d F Y');
    $kepsekSmkDefault  = 'Kepala SMKS Mulia Buana';
    $kepsekSmaDefault  = 'Kepala SMAS Mulia Buana';
@endphp

<div class="toolbar no-print">
    <span class="badge-count">{{ count($data_siswa) }} Siswa ({{ $halamanSiswa->count() }} Lembar A4)</span>

    <div class="seg">
        <a href="{{ request()->fullUrlWithQuery(['mode' => 'depan_belakang']) }}"
           class="{{ $modeCetak === 'depan_belakang' ? 'on' : '' }}">Depan + Belakang</a>
        <a href="{{ request()->fullUrlWithQuery(['mode' => 'depan_saja']) }}"
           class="{{ $modeCetak === 'depan_saja' ? 'on' : '' }}">Depan Saja (10/A4)</a>
    </div>

    <input type="text" id="inp_titimangsa" value="{{ $titimangsaDefault }}" placeholder="Titimangsa"
           oninput="document.querySelectorAll('.js-titimangsa').forEach(e => e.textContent = this.value)">

    <input type="text" id="inp_kepsek_smk" value="{{ $kepsekSmkDefault }}" placeholder="Nama Kepsek SMK"
           oninput="document.querySelectorAll('.js-kepsek-smk').forEach(e => e.textContent = this.value)">

    <input type="text" id="inp_kepsek_sma" value="{{ $kepsekSmaDefault }}" placeholder="Nama Kepsek SMA"
           oninput="document.querySelectorAll('.js-kepsek-sma').forEach(e => e.textContent = this.value)">

    <button type="button" class="btn btn-print" onclick="window.print()">Cetak Kartu Pelajar</button>
    <button type="button" class="btn btn-close" onclick="window.close()">Tutup</button>
</div>

@foreach ($halamanSiswa as $kelompok)
    <div class="page-a4">
        @foreach ($kelompok as $siswa)
            @php
                $namaKelas    = strtoupper($siswa->kelas->nama_kelas ?? '');
                $isSma        = (bool) preg_match('/\b(SMA|IPA|IPS|MIPA|FASE E)\b/', $namaKelas);
                $themeClass   = $isSma ? 'theme-sma' : 'theme-smk';
                $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
                $logoSekolah  = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
                $tahunAjaran  = $siswa->kelas->tahun_ajaran ?? '2026/2027';

                $nisn        = data_get($siswa, 'nisn') ?: '-';
                $tempatLahir = trim((string) data_get($siswa, 'tempat_lahir'));
                $tempatLahir = $tempatLahir !== '' ? ucwords(strtolower($tempatLahir)) : '';
                $tglLahirRaw = trim((string) data_get($siswa, 'tanggal_lahir'));
                $tglLahirFmt = '';

                if ($tglLahirRaw !== '' && $tglLahirRaw !== '0000-00-00') {
                    try {
                        $tglLahirFmt = \Carbon\Carbon::parse($tglLahirRaw)->locale('id')->translatedFormat('d F Y');
                    } catch (\Throwable $e) {
                        $tglLahirFmt = $tglLahirRaw;
                    }
                }

                if ($tempatLahir !== '' && $tglLahirFmt !== '') {
                    $ttl = $tempatLahir . ', ' . $tglLahirFmt;
                } elseif ($tempatLahir !== '') {
                    $ttl = $tempatLahir;
                } elseif ($tglLahirFmt !== '') {
                    $ttl = $tglLahirFmt;
                } else {
                    $ttl = '-';
                }

                $alamat  = trim((string) data_get($siswa, 'alamat')) ?: 'Parungpanjang, Kab. Bogor';
                $fotoUrl = $siswa->foto_resolved ?? null;

                $kataNama = preg_split('/\s+/', trim($siswa->nama));
                $inisial  = strtoupper(substr($kataNama[0] ?? 'S', 0, 1) . substr($kataNama[1] ?? '', 0, 1));
            @endphp

            {{-- ================= SISI DEPAN ================= --}}
            <div class="cut-box">
                <div class="id-card {{ $themeClass }}">
                    <div class="card-head">
                        <img src="{{ $logoSekolah }}" alt="Logo" onerror="this.style.display='none'">
                        <div class="kop-txt">
                            <div class="k1">YAYASAN PENDIDIKAN MULIA BUANA</div>
                            <div class="k2">{{ $namaInstansi }}</div>
                            <div class="k3">Jl. Raya Parungpanjang, Kab. Bogor — Jawa Barat</div>
                        </div>
                    </div>

                    <div class="sub-banner">KARTU TANDA PELAJAR</div>

                    <div class="card-body">
                        <div class="foto-box">
                            @if ($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="Foto {{ $siswa->nama }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif
                            <div class="foto-placeholder" style="{{ $fotoUrl ? 'display:none;' : 'display:flex;' }}">
                                <div class="inisial">{{ $inisial }}</div>
                                <div>PAS FOTO<br>2 × 3 cm</div>
                            </div>
                        </div>

                        <div class="bio">
                            <div class="bio-nama">{{ $siswa->nama }}</div>

                            <div class="bio-grid">
                                <div class="bio-lbl">NIS / NISN</div>
                                <div>:</div>
                                <div class="bio-val">{{ $siswa->nis }} / {{ $nisn }}</div>

                                <div class="bio-lbl">Kelas</div>
                                <div>:</div>
                                <div class="bio-val">{{ $siswa->kelas->nama_kelas ?? '-' }}</div>

                                <div class="bio-lbl">TTL</div>
                                <div>:</div>
                                <div class="bio-val-wrap">{{ $ttl }}</div>

                                <div class="bio-lbl">Alamat</div>
                                <div>:</div>
                                <div class="bio-val-wrap">{{ $alamat }}</div>
                            </div>

                            <div class="nis-strip">
                                <span>ID PELAJAR</span>
                                <code>{{ $siswa->nis }}</code>
                            </div>
                        </div>
                    </div>

                    <div class="card-foot">
                        <span>TP. {{ $tahunAjaran }}</span>
                        <span>Berlaku Selama Menjadi Siswa</span>
                    </div>
                </div>
            </div>

            {{-- ================= SISI BELAKANG ================= --}}
            @if ($modeCetak === 'depan_belakang')
                <div class="cut-box">
                    <div class="id-card {{ $themeClass }}">
                        <div class="card-head">
                            <img src="{{ $logoSekolah }}" alt="Logo" onerror="this.style.display='none'">
                            <div class="kop-txt">
                                <div class="k1">KETENTUAN KARTU PELAJAR</div>
                                <div class="k2">{{ $namaInstansi }}</div>
                            </div>
                        </div>

                        <div class="back-body">
                            <div>
                                <div class="back-title">Tata Tertib Penggunaan Kartu</div>
                                <ol class="back-rules">
                                    <li>Kartu ini adalah identitas resmi peserta didik <b>{{ $namaInstansi }}</b>.</li>
                                    <li>Wajib dibawa selama mengikuti kegiatan belajar mengajar dan ujian sekolah.</li>
                                    <li>Tidak boleh dipinjamkan atau dipindahtangankan kepada orang lain.</li>
                                    <li>Apabila menemukan kartu ini, mohon dikembalikan ke Tata Usaha {{ $namaInstansi }}.</li>
                                </ol>
                            </div>

                            <div class="back-sign-area">
                                <div class="valid-box">
                                    <b>Masa Berlaku:</b><br>
                                    Selama terdaftar sebagai siswa aktif {{ $namaInstansi }}.
                                </div>

                                <div class="kepsek-sign">
                                    <div class="js-titimangsa">{{ $titimangsaDefault }}</div>
                                    <div>Kepala Sekolah,</div>
                                    <div class="kepsek-space"></div>
                                    <div class="kepsek-nama {{ $isSma ? 'js-kepsek-sma' : 'js-kepsek-smk' }}">
                                        {{ $isSma ? $kepsekSmaDefault : $kepsekSmkDefault }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-foot">
                            <span>SIAKAD SIMUBUN</span>
                            <span>{{ $siswa->nis }}</span>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endforeach

</body>
</html>