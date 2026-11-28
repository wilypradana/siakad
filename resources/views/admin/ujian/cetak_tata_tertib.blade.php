<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Tata Tertib Ujian - {{ $jenisUjian->nama_jenis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }
        .sheet-portrait {
            width: 210mm;
            height: 296mm;
            margin: 16px auto;
            background: #fff;
            padding: 10mm;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
            box-sizing: border-box;
            overflow: hidden;
        }
        [contenteditable="true"]:hover {
            outline: 1.5px dashed #3b82f6;
            background-color: rgba(59, 130, 246, 0.04);
            cursor: text;
        }
        [contenteditable="true"]:focus {
            outline: 2px solid #2563eb;
            background-color: #eff6ff;
        }

        /* ================= 1. TEMPLATE MODERN POSTER ================= */
        body.tpl-modern .frame-outer {
            width: 100%; height: 100%;
            border: 2px solid var(--aksen);
            border-radius: 14px;
            overflow: hidden;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-modern .kop-box {
            background-color: var(--aksen);
            color: #fff;
            padding: 14px 20px;
            display: flex; align-items: center; gap: 14px;
        }
        body.tpl-modern .kop-box .sub-kop { color: rgba(255,255,255,0.9) !important; }
        body.tpl-modern .kop-box .nama-sekolah { color: #fff !important; }
        body.tpl-modern .logo-wrap {
            background: #fff; border-radius: 10px; padding: 5px;
            display: flex; align-items: center; justify-content: center;
        }
        body.tpl-modern .body-wrap {
            padding: 14px 22px; flex-grow: 1;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-modern .judul-box {
            background-color: var(--bg-soft);
            border-left: 5px solid var(--aksen);
            padding: 9px 14px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 10px;
        }
        body.tpl-modern .judul-box h2 {
            color: var(--aksen); font-size: 18px; font-weight: 900; margin: 0; letter-spacing: 0.5px;
        }
        body.tpl-modern .list-tatib {
            list-style: none; padding: 0; margin: 0;
            display: flex; flex-direction: column; gap: 6.5px;
        }
        body.tpl-modern .list-tatib li {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 12.6px; line-height: 1.42;
            padding: 5px 8px; border-radius: 6px;
            background-color: #f8fafc; border: 1px solid #e2e8f0;
        }
        body.tpl-modern .num-badge {
            min-width: 22px; height: 22px; border-radius: 6px;
            background-color: var(--aksen); color: #fff;
            font-size: 11px; font-weight: 800;
            display: inline-flex; align-items: center; justify-content: center;
            margin-top: 1px;
        }
        body.tpl-modern .footer-bar {
            background-color: #0f172a; color: #fff;
            text-align: center; padding: 8px;
            font-size: 12px; font-weight: 800; letter-spacing: 2.5px;
        }

        /* ================= 2. TEMPLATE KLASIK BINGKAI GANDA ================= */
        body.tpl-klasik .frame-outer {
            width: 100%; height: 100%;
            border: 4px solid var(--aksen);
            padding: 4px; box-sizing: border-box;
        }
        body.tpl-klasik .frame-inner {
            width: 100%; height: 100%;
            border: 1.5px solid var(--aksen);
            padding: 14px 20px; box-sizing: border-box;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-klasik .kop-box {
            display: flex; align-items: center; gap: 14px;
            padding-bottom: 10px; border-bottom: 3px double var(--aksen);
        }
        body.tpl-klasik .nama-sekolah { color: var(--aksen); }
        body.tpl-klasik .body-wrap {
            padding-top: 10px; flex-grow: 1;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-klasik .judul-box {
            text-align: center; margin-bottom: 10px;
        }
        body.tpl-klasik .judul-box h2 {
            font-size: 17px; font-weight: 900; color: #0f172a;
            text-decoration: underline; margin: 0;
        }
        body.tpl-klasik .list-tatib {
            list-style: none; padding: 0; margin: 0;
            display: flex; flex-direction: column; gap: 7px;
        }
        body.tpl-klasik .list-tatib li {
            display: flex; align-items: flex-start; gap: 8px;
            font-size: 12.8px; line-height: 1.45; text-align: justify;
        }
        body.tpl-klasik .num-badge {
            min-width: 20px; font-weight: 800; color: var(--aksen);
        }
        body.tpl-klasik .num-badge::after { content: "."; }
        body.tpl-klasik .footer-bar {
            border-top: 1.5px solid var(--aksen);
            padding-top: 6px; text-align: center;
            font-size: 11px; font-weight: 700; color: var(--aksen); letter-spacing: 1.5px;
        }

        /* ================= 3. TEMPLATE MINIMALIS HEMAT TINTA ================= */
        body.tpl-minimalis .frame-outer {
            width: 100%; height: 100%;
            border: 1.5px solid #cbd5e1;
            border-left: 12px solid var(--aksen);
            padding: 16px 22px; box-sizing: border-box;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-minimalis .kop-box {
            display: flex; align-items: center; gap: 14px;
            padding-bottom: 10px; border-bottom: 1.5px solid #e2e8f0;
        }
        body.tpl-minimalis .nama-sekolah { color: var(--aksen); }
        body.tpl-minimalis .body-wrap {
            padding-top: 10px; flex-grow: 1;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        body.tpl-minimalis .judul-box {
            margin-bottom: 10px;
        }
        body.tpl-minimalis .judul-box h2 {
            font-size: 18px; font-weight: 900; color: #0f172a; margin: 0;
        }
        body.tpl-minimalis .list-tatib {
            list-style: none; padding: 0; margin: 0;
            display: flex; flex-direction: column; gap: 7px;
        }
        body.tpl-minimalis .list-tatib li {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 12.8px; line-height: 1.44;
            padding-bottom: 5px; border-bottom: 1px dashed #e2e8f0;
        }
        body.tpl-minimalis .list-tatib li:last-child { border-bottom: none; }
        body.tpl-minimalis .num-badge {
            min-width: 22px; height: 22px; border-radius: 50%;
            border: 1.5px solid var(--aksen); color: var(--aksen);
            font-size: 11px; font-weight: 800;
            display: inline-flex; align-items: center; justify-content: center;
        }
        body.tpl-minimalis .footer-bar {
            border-top: 1.5px solid #0f172a; padding-top: 6px;
            text-align: center; font-size: 11px; font-weight: 800; letter-spacing: 2px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .sheet-portrait {
                width: 210mm; height: 296mm;
                margin: 0; padding: 8mm;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
            }
            .sheet-portrait:last-child {
                page-break-after: auto;
                break-after: auto;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="tpl-modern">

@php
    if ($jenjang === 'sma') {
        $namaInstansi = 'SMAS MULIA BUANA';
        $warnaAksen   = '#991b1b';
        $bgSoft       = '#fef2f2';
        $logos        = [asset('images/logo-sma.png')];
    } elseif ($jenjang === 'smk') {
        $namaInstansi = 'SMKS MULIA BUANA';
        $warnaAksen   = '#1e3a8a';
        $bgSoft       = '#eff6ff';
        $logos        = [asset('images/logo-smk.png')];
    } else {
        $namaInstansi = 'SMAS & SMKS MULIA BUANA';
        $warnaAksen   = '#0f172a';
        $bgSoft       = '#f1f5f9';
        $logos        = [asset('images/logo-sma.png'), asset('images/logo-smk.png')];
    }

    $aturanPeserta = $modeUjian === 'cbt' ? [
        'Peserta memasuki ruang ujian <b>15 (lima belas) menit</b> sebelum ujian dimulai serta memastikan perangkat (HP/Laptop/Komputer) memiliki daya baterai cukup dan koneksi jaringan stabil.',
        'Peserta wajib mengenakan seragam sekolah sesuai ketentuan hari yang berlaku dengan rapi, sopan, dan lengkap.',
        'Peserta wajib membawa <b>Kartu Peserta Ujian</b> yang memuat <i>Username</i> serta <i>Password</i> login dan meletakkannya di atas meja untuk diperiksa Pengawas Ruang.',
        'Peserta melakukan login ke aplikasi ujian <b>SIMUBUN</b> menggunakan akun masing-masing dan memastikan identitas serta mata pelajaran sudah sesuai sebelum menekan tombol <i>Mulai Ujian</i>.',
        'Selama ujian CBT berlangsung, peserta <b>dilarang keras</b> berpindah tab, membuka aplikasi lain, melakukan <i>split-screen</i>, mengambil tangkapan layar (<i>screenshot</i>), atau membuka catatan dalam bentuk apa pun (aktivitas keluar layar tercatat otomatis oleh sistem).',
        'Peserta dilarang bekerja sama, berkomunikasi dengan peserta lain, atau memberikan akses akun kepada orang lain.',
        'Apabila terjadi kendala teknis pada perangkat atau koneksi jaringan saat ujian berlangsung, peserta segera mengangkat tangan dan melapor kepada Pengawas Ruang / Proktor tanpa membuat kegaduhan.',
        'Peserta wajib memeriksa kembali seluruh jawaban sebelum menekan tombol <b>Selesai / Kumpulkan Ujian</b>.',
        'Peserta yang telah selesai mengumpulkan ujian tetap menjaga ketenangan di dalam ruang ujian sampai Pengawas Ruang memberikan izin keluar.'
    ] : [
        'Peserta memasuki ruang ujian setelah tanda masuk dibunyikan, yakni <b>15 (lima belas) menit</b> sebelum ujian dimulai.',
        'Peserta wajib mengenakan seragam sekolah sesuai ketentuan hari yang berlaku dengan rapi, sopan, dan lengkap.',
        'Peserta wajib membawa <b>Kartu Peserta Ujian</b> dan meletakkannya di atas meja untuk diperiksa oleh Pengawas Ruang.',
        'Peserta menempati tempat duduk sesuai nomor peserta yang telah ditentukan dan dilarang berpindah tempat duduk tanpa seizin Pengawas Ruang.',
        'Peserta hanya diperbolehkan membawa alat tulis (pulpen, pensil, penghapus, penggaris) ke meja ujian; tas, buku, catatan, dan alat komunikasi (<b>HP/Smartwatch</b>) wajib dinonaktifkan dan dikumpulkan di depan kelas.',
        'Peserta mulai mengerjakan soal setelah tanda waktu mulai dibunyikan serta mengisi identitas pada Lembar Jawaban dengan lengkap dan benar.',
        'Selama ujian berlangsung, peserta dilarang bekerja sama, menyontek, meminjam alat tulis, atau berbuat gaduh yang mengganggu ketertiban ruangan.',
        'Peserta yang memerlukan penjelasan teknis dapat bertanya kepada Pengawas Ruang dengan mengacungkan tangan terlebih dahulu.',
        'Peserta yang telah selesai mengerjakan soal sebelum waktu berakhir tidak diperbolehkan meninggalkan ruang ujian sebelum diizinkan oleh Pengawas Ruang.',
        'Setelah tanda waktu selesai dibunyikan, peserta berhenti mengerjakan soal, merapikan lembar jawaban dan naskah soal di atas meja, lalu meninggalkan ruangan dengan tertib.'
    ];

    $aturanPengawas = [
        'Pengawas Ruang hadir di ruang sekretariat panitia <b>30 (tiga puluh) menit</b> sebelum ujian dimulai untuk menerima penjelasan teknis dan mengambil berkas administrasi ruang.',
        'Pengawas Ruang memeriksa kesiapan ruang ujian, kebersihan, denah tempat duduk, serta memastikan tidak terdapat catatan atau coretan materi pelajaran di papan tulis maupun dinding kelas.',
        'Pengawas Ruang mempersilakan peserta memasuki ruangan <b>15 (lima belas) menit</b> sebelum ujian dimulai dan memeriksa kelengkapan seragam serta <b>Kartu Peserta Ujian</b>.',
        'Pengawas Ruang memastikan seluruh tas, buku, catatan, dan alat komunikasi yang tidak digunakan telah dikumpulkan di tempat yang ditentukan sebelum ujian dimulai.',
        'Pengawas Ruang membacakan <b>Tata Tertib Peserta Ujian</b> sebelum pelaksanaan ujian dimulai dan memimpin doa bersama.',
        $modeUjian === 'cbt'
            ? 'Pengawas Ruang menginstruksikan peserta untuk login ke portal ujian <b>SIMUBUN</b>, menyampaikan token ujian (jika diperlukan), dan memastikan seluruh peserta dapat mengakses soal dengan lancar.'
            : 'Pengawas Ruang membagikan naskah soal dan lembar jawaban dalam keadaan tertutup, kemudian mempersilakan peserta memeriksa kelengkapan halaman soal setelah tanda mulai dibunyikan.',
        'Pengawas Ruang mengedarkan <b>Daftar Hadir Peserta Ujian</b> untuk ditandatangani oleh peserta secara bergilir tanpa mengganggu konsentrasi ujian, serta mengisi <b>Berita Acara Pelaksanaan Ujian</b>.',
        'Selama ujian berlangsung, Pengawas Ruang wajib menjaga ketertiban dan ketenangan ruangan, dilarang memberi isyarat atau bantuan jawaban kepada peserta, serta tidak melakukan aktivitas yang mengganggu pengawasan.',
        'Pengawas Ruang mencatat setiap kejadian khusus atau pelanggaran tata tertib yang terjadi selama ujian berlangsung pada Berita Acara Ujian.',
        $modeUjian === 'cbt'
            ? 'Setelah waktu ujian berakhir, Pengawas Ruang memastikan seluruh peserta telah menekan tombol <b>Selesai / Submit</b> pada sistem CBT, mencocokkan jumlah peserta hadir dengan data sistem, lalu menyerahkan berkas ke Panitia.'
            : 'Setelah waktu ujian berakhir, Pengawas Ruang mengumpulkan dan menghitung kembali seluruh lembar jawaban serta naskah soal sesuai jumlah peserta hadir, lalu menyerahkannya kepada Panitia Ujian.'
    ];

    $daftarDokumen = [];
    if ($targetTatib === 'peserta' || $targetTatib === 'semua') {
        $daftarDokumen[] = [
            'judul'  => 'TATA TERTIB PESERTA UJIAN',
            'sub'    => $modeUjian === 'cbt' ? 'PELAKSANAAN UJIAN BERBASIS KOMPUTER (CBT)' : 'PELAKSANAAN UJIAN TERTULIS (KERTAS)',
            'aturan' => $aturanPeserta,
        ];
    }
    if ($targetTatib === 'pengawas' || $targetTatib === 'semua') {
        $daftarDokumen[] = [
            'judul'  => 'TATA TERTIB PENGAWAS RUANG UJIAN',
            'sub'    => $modeUjian === 'cbt' ? 'PENGAWASAN UJIAN BERBASIS KOMPUTER (CBT)' : 'PENGAWASAN UJIAN TERTULIS (KERTAS)',
            'aturan' => $aturanPengawas,
        ];
    }
@endphp

<!-- PANEL KONTROL ATAS (TIDAK IKUT TERCETAK) -->
<div class="no-print py-2 px-3 bg-white border-bottom shadow-sm mb-3 d-flex justify-content-center align-items-center flex-wrap gap-3">
    <span class="badge bg-dark py-2 px-3 rounded-pill">
        Total: {{ count($daftarDokumen) }} Halaman A4
    </span>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Gaya Desain:</label>
        <select class="form-select form-select-sm border-primary fw-semibold shadow-none" style="width: 235px;" onchange="document.body.className = this.value">
            <option value="tpl-modern" selected>1. Modern Poster (Tempel Pintu)</option>
            <option value="tpl-klasik">2. Klasik Bingkai Ganda</option>
            <option value="tpl-minimalis">3. Minimalis (Hemat Tinta)</option>
        </select>
    </div>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Tahun Pelajaran:</label>
        <input type="text" class="form-control form-control-sm border-secondary shadow-none" style="width: 115px;"
               value="2026/2027" oninput="document.querySelectorAll('.teks-tapel').forEach(el => el.textContent = this.value)">
    </div>

    <span class="text-muted small d-none d-md-inline">
        *Klik teks mana pun di kertas untuk mengedit langsung
    </span>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-primary fw-bold px-4 rounded-pill">
            Cetak Tata Tertib
        </button>
        <button onclick="window.close()" class="btn btn-sm btn-outline-secondary px-4 rounded-pill">Tutup</button>
    </div>
</div>

@foreach($daftarDokumen as $doc)
    <div class="sheet-portrait" style="--aksen: {{ $warnaAksen }}; --bg-soft: {{ $bgSoft }};">
        <div class="frame-outer">
            <div class="frame-inner h-100 d-flex flex-column justify-content-between">

                <!-- HEADER / KOP -->
                <div class="kop-box">
                    <div class="d-flex align-items-center gap-2">
                        @foreach($logos as $logoUrl)
                            <div class="logo-wrap">
                                <img src="{{ $logoUrl }}" alt="Logo" style="width: 48px; height: 48px; object-fit: contain;">
                            </div>
                        @endforeach
                    </div>
                    <div class="flex-grow-1">
                        <div class="sub-kop" style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #475569;" contenteditable="true">
                            PANITIA PENYELENGGARA {{ strtoupper($jenisUjian->nama_jenis) }}
                        </div>
                        <div class="nama-sekolah" style="font-size: 20px; font-weight: 900; line-height: 1.15;" contenteditable="true">
                            {{ $namaInstansi }}
                        </div>
                        <div class="sub-kop" style="font-size: 11.5px; font-weight: 600; color: #475569;">
                            TAHUN PELAJARAN <span class="teks-tapel" contenteditable="true">2026/2027</span> • PARUNGPANJANG, BOGOR
                        </div>
                    </div>
                </div>

                <!-- ISI ATURAN -->
                <div class="body-wrap">
                    <div>
                        <div class="judul-box">
                            <h2 contenteditable="true">{{ $doc['judul'] }}</h2>
                            <div style="font-size: 11px; font-weight: 700; color: #475569; margin-top: 2px;" contenteditable="true">
                                {{ $doc['sub'] }}
                            </div>
                        </div>

                        <ol class="list-tatib">
                            @foreach($doc['aturan'] as $idx => $teks)
                                <li>
                                    <span class="num-badge">{{ $idx + 1 }}</span>
                                    <div class="flex-grow-1" contenteditable="true">{!! $teks !!}</div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <!-- TANDA TANGAN PANITIA -->
                    <div class="d-flex justify-content-end mt-2 pt-1">
                        <div style="width: 230px; font-size: 12px; line-height: 1.35;">
                            <div contenteditable="true">Parungpanjang, ....................................</div>
                            <div class="fw-bold" contenteditable="true">Ketua Panitia Ujian,</div>
                            <div style="height: 46px;"></div>
                            <div class="fw-bold text-decoration-underline" contenteditable="true">....................................................</div>
                        </div>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="footer-bar" contenteditable="true">
                    JUJUR • DISIPLIN • BERTANGGUNG JAWAB
                </div>

            </div>
        </div>
    </div>
@endforeach

</body>
</html>