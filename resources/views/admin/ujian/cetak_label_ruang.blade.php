<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cover Pintu Ruang Ujian - {{ $jenisUjian->nama_jenis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }
        .sheet-landscape {
            width: 297mm;
            height: 209mm;
            margin: 15px auto;
            background: #fff;
            padding: 8mm;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            box-sizing: border-box;
            overflow: hidden;
        }

        .meta-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; }
        .meta-val { font-size: 19px; font-weight: 800; color: #0f172a; margin-top: 2px; }

        /* ================= 1. MODERN POSTER ================= */
        .tpl-modern .wrap-modern {
            width: 100%; height: 100%; border: 2px solid #cbd5e1; border-radius: 16px;
            overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;
        }
        .tpl-modern .header-modern {
            background-color: var(--aksen); color: #fff; padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .tpl-modern .body-modern {
            padding: 18px 28px; display: flex; align-items: center; gap: 24px; flex-grow: 1;
        }
        .tpl-modern .badge-nomor-besar {
            background-color: var(--bg-soft); border: 3px solid var(--aksen); color: var(--aksen);
            border-radius: 18px; min-width: 210px; padding: 18px 16px; text-align: center;
        }
        .tpl-modern .kartu-info-row { display: flex; gap: 14px; padding: 0 28px 16px 28px; }
        .tpl-modern .kartu-info {
            flex: 1; background: #f8fafc; border: 1.5px solid #cbd5e1;
            border-radius: 10px; padding: 10px 14px; text-align: center;
        }
        .tpl-modern .footer-modern {
            background-color: #0f172a; color: #f8fafc; text-align: center; padding: 10px;
            font-size: 16px; font-weight: 800; letter-spacing: 5px;
        }

        /* ================= 2. KLASIK BINGKAI GANDA ================= */
        .tpl-klasik .bingkai-luar { width: 100%; height: 100%; border: 4px solid var(--aksen); padding: 5px; box-sizing: border-box; }
        .tpl-klasik .bingkai-dalam {
            width: 100%; height: 100%; border: 1.5px solid var(--aksen); padding: 14px 24px;
            box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
        }
        .tpl-klasik .kotak-ruang {
            border: 3px solid var(--aksen); background-color: var(--bg-soft);
            border-radius: 14px; padding: 16px 24px; text-align: center;
        }
        .tpl-klasik .judul-ruang { font-size: 54px; font-weight: 900; letter-spacing: 2px; line-height: 1.1; color: var(--aksen); margin: 0; }
        .tpl-klasik .sub-kelas { font-size: 24px; font-weight: 700; margin-top: 6px; color: #0f172a; }
        .tpl-klasik .tabel-meta { width: 100%; border-collapse: collapse; }
        .tpl-klasik .tabel-meta td { border: 1.5px solid var(--aksen); padding: 8px 12px; text-align: center; }
        .tpl-klasik .banner-tenang {
            background-color: var(--aksen); color: #fff; text-align: center; padding: 9px;
            font-size: 17px; font-weight: 800; letter-spacing: 4px; border-radius: 6px;
        }

        /* ================= 3. MINIMALIS HEMAT TINTA ================= */
        .tpl-minimalis .wrap-min {
            width: 100%; height: 100%; border: 1.5px solid #94a3b8; border-left: 16px solid var(--aksen);
            padding: 20px 30px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
        }
        .tpl-minimalis .judul-min { font-size: 62px; font-weight: 900; color: #0f172a; letter-spacing: 1px; line-height: 1.05; margin: 0; }
        .tpl-minimalis .pill-kelas {
            display: inline-block; border: 2.5px solid var(--aksen); color: var(--aksen);
            font-size: 24px; font-weight: 800; padding: 6px 24px; border-radius: 50px; margin-top: 10px;
        }
        .tpl-minimalis .footer-min {
            border-top: 2px dashed #94a3b8; padding-top: 12px;
            display: flex; justify-content: space-between; align-items: center;
        }

        /* ================= 4. SPLIT SIDEBAR (2 KOLOM) ================= */
        .tpl-split .wrap-split {
            width: 100%; height: 100%; border: 2px solid #0f172a; border-radius: 14px;
            overflow: hidden; display: flex; box-sizing: border-box;
        }
        .tpl-split .sidebar-kiri {
            width: 32%; background-color: var(--aksen); color: #fff; padding: 24px 18px;
            display: flex; flex-direction: column; justify-content: space-between; align-items: center; text-align: center;
        }
        .tpl-split .konten-kanan {
            width: 68%; padding: 22px 28px; display: flex; flex-direction: column; justify-content: space-between;
        }

        /* ================= 5. EKSEKUTIF ELEGAN (AKSEN EMAS) ================= */
        .tpl-eksekutif .wrap-eks {
            width: 100%; height: 100%; border: 6px solid #1e293b; outline: 2px solid #d97706; outline-offset: -12px;
            padding: 22px 32px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
            background: #fffbeb;
        }
        .tpl-eksekutif .garis-emas { height: 3px; background: linear-gradient(90deg, transparent, #d97706, transparent); border: none; }

        /* ================= 6. BADGE LINGKARAN / MEDALI ================= */
        .tpl-lingkaran .wrap-ling {
            width: 100%; height: 100%; border: 2.5px solid var(--aksen); border-radius: 18px;
            padding: 18px 28px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
            text-align: center;
        }
        .tpl-lingkaran .circle-no {
            width: 130px; height: 130px; border-radius: 50%; background-color: var(--aksen); color: #fff;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            box-shadow: 0 0 0 6px #fff, 0 0 0 9px var(--aksen); margin: 0 auto;
        }

        /* ================= 7. INDUSTRIAL / TECH GRID ================= */
        .tpl-tech .wrap-tech {
            width: 100%; height: 100%; border: 3px solid #0f172a;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 16px 16px;
            padding: 18px 24px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
        }
        .tpl-tech .card-tech {
            background: #fff; border: 2.5px solid #0f172a; box-shadow: 6px 6px 0px var(--aksen);
            padding: 16px 24px;
        }

        /* ================= 8. TIPOGRAFI SUPER BESAR ================= */
        .tpl-raksasa .wrap-rak {
            width: 100%; height: 100%; border: 4px solid #0f172a;
            padding: 16px 24px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;
            text-align: center;
        }
        .tpl-raksasa .teks-raksasa {
            font-size: 76px; font-weight: 900; color: var(--aksen); line-height: 1; letter-spacing: -1px;
        }

        @media print {
            @page { size: A4 landscape; margin: 0; }
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .sheet-landscape {
                width: 297mm; height: 209mm; margin: 0; padding: 8mm;
                box-shadow: none; page-break-after: always; break-after: page;
            }
            .sheet-landscape:last-child { page-break-after: auto; break-after: auto; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>
<body class="tpl-modern">

<!-- PANEL KONTROL ATAS (TIDAK IKUT TERCETAK) -->
<div class="no-print py-2 px-3 bg-white border-bottom shadow-sm mb-3 d-flex justify-content-center align-items-center flex-wrap gap-3">
    <span class="badge bg-dark py-2 px-3 rounded-pill">
        Total: {{ count($daftarRuang) }} Ruang
    </span>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Pilih Desain (8 Template):</label>
        <select id="pilihTemplate" class="form-select form-select-sm border-primary fw-semibold shadow-none" style="width: 270px;" onchange="gantiTemplate(this.value)">
            <option value="tpl-modern" selected>1. Modern Poster (Header Kontras)</option>
            <option value="tpl-klasik">2. Klasik Bingkai Ganda</option>
            <option value="tpl-minimalis">3. Minimalis (Hemat Tinta)</option>
            <option value="tpl-split">4. Split Sidebar (Dua Kolom)</option>
            <option value="tpl-eksekutif">5. Eksekutif Elegan (Aksen Emas)</option>
            <option value="tpl-lingkaran">6. Badge Lingkaran / Medali</option>
            <option value="tpl-tech">7. Industrial / Tech Grid</option>
            <option value="tpl-raksasa">8. Tipografi Super Besar (Jarak Jauh)</option>
        </select>
    </div>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Tahun Pelajaran:</label>
        <input type="text" class="form-control form-control-sm border-secondary shadow-none" style="width: 115px;"
               value="2026/2027" oninput="document.querySelectorAll('.teks-tapel').forEach(el => el.textContent = this.value)">
    </div>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-primary fw-bold px-4 rounded-pill">
            Cetak Semua Cover Ruang
        </button>
        <button onclick="window.close()" class="btn btn-sm btn-outline-secondary px-4 rounded-pill">Tutup</button>
    </div>
</div>

@foreach($daftarRuang as $item)
    @php
        $kelas = $item['kelas'];
        $namaKelasUpper = strtoupper($kelas->nama_kelas ?? '');
        $isSma = str_contains($namaKelasUpper, 'SMA') || str_contains($namaKelasUpper, 'MIPA') || str_contains($namaKelasUpper, 'IPS') || str_contains($namaKelasUpper, 'FASE E');

        $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
        $logoSekolah  = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
        $warnaAksen   = $isSma ? '#991b1b' : '#1e3a8a';
        $bgSoft       = $isSma ? '#fef2f2' : '#eff6ff';
    @endphp

    <div class="sheet-landscape" style="--aksen: {{ $warnaAksen }}; --bg-soft: {{ $bgSoft }};">

        <!-- 1. MODERN POSTER -->
        <div class="view-tpl view-tpl-modern h-100">
            <div class="wrap-modern">
                <div class="header-modern">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white rounded-3 p-1.5 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                            <img src="{{ $logoSekolah }}" alt="Logo" style="width: 52px; height: 52px; object-fit: contain;">
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; opacity: 0.9; letter-spacing: 1px;">
                                {{ strtoupper($jenisUjian->nama_jenis) }} • TP <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span>
                            </div>
                            <div style="font-size: 30px; font-weight: 900; letter-spacing: 0.5px; line-height: 1.15;">{{ $namaInstansi }}</div>
                        </div>
                    </div>
                    <span class="bg-white fw-bold px-3 py-1 rounded-pill" style="color: var(--aksen); font-size: 14px;">UNIT {{ $isSma ? 'SMA' : 'SMK' }}</span>
                </div>

                <div class="body-modern">
                    <div class="badge-nomor-besar">
                        <div style="font-size: 13px; font-weight: 800; letter-spacing: 1.5px;">NOMOR RUANG</div>
                        <div style="font-size: 80px; font-weight: 900; line-height: 1.05;">{{ $item['nomor_urut'] }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size: 14px; font-weight: 700; color: #64748b; letter-spacing: 1px;">LOKASI UJIAN</div>
                        <div style="font-size: 46px; font-weight: 900; color: #0f172a; line-height: 1.1; margin: 4px 0 10px 0;">{{ $item['nama_ruang'] }}</div>
                        <div class="d-inline-block px-3 py-1 rounded-2 fw-bold" style="background-color: var(--bg-soft); color: var(--aksen); font-size: 20px; border: 1.5px solid var(--aksen);">
                            KELAS : {{ strtoupper($kelas->nama_kelas) }}
                        </div>
                    </div>
                </div>

                <div class="kartu-info-row">
                    <div class="kartu-info"><div class="meta-label">Jumlah Peserta</div><div class="meta-val">{{ $item['jumlah'] }} SISWA</div></div>
                    <div class="kartu-info"><div class="meta-label">Rentang NIS Peserta</div><div class="meta-val">{{ $item['nis_awal'] }} s.d. {{ $item['nis_akhir'] }}</div></div>
                </div>

                <div class="footer-modern">HARAP TENANG • UJIAN SEDANG BERLANGSUNG</div>
            </div>
        </div>

        <!-- 2. KLASIK BINGKAI GANDA -->
        <div class="view-tpl view-tpl-klasik h-100" style="display: none;">
            <div class="bingkai-luar">
                <div class="bingkai-dalam">
                    <div class="d-flex align-items-center pb-2" style="border-bottom: 3px solid var(--aksen);">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 68px; height: 68px; object-fit: contain; margin-right: 16px;">
                        <div class="flex-grow-1 text-center">
                            <div style="font-size: 14px; font-weight: 700; letter-spacing: 1px; color: #334155;">PANITIA PENYELENGGARA {{ strtoupper($jenisUjian->nama_jenis) }}</div>
                            <div style="font-size: 26px; font-weight: 900; color: var(--aksen); line-height: 1.15;">{{ $namaInstansi }}</div>
                            <div style="font-size: 13px; font-weight: 600; color: #334155;">TAHUN PELAJARAN <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span></div>
                        </div>
                        <span class="px-3 py-2 rounded-3 text-white fw-bold" style="background-color: var(--aksen); font-size: 15px;">{{ $isSma ? 'SMA' : 'SMK' }}</span>
                    </div>
                    <div class="kotak-ruang my-2">
                        <div class="judul-ruang">{{ $item['nama_ruang'] }}</div>
                        <div class="sub-kelas">KELAS PESERTA : {{ strtoupper($kelas->nama_kelas) }}</div>
                    </div>
                    <table class="tabel-meta">
                        <tr>
                            <td width="33%"><div class="meta-label">Jumlah Peserta</div><div class="meta-val">{{ $item['jumlah'] }} SISWA</div></td>
                            <td width="34%"><div class="meta-label">Nomor Induk Siswa (NIS)</div><div class="meta-val">{{ $item['nis_awal'] }} s.d. {{ $item['nis_akhir'] }}</div></td>
                            <td width="33%"><div class="meta-label">Kode / No. Ruang</div><div class="meta-val">R-{{ $item['nomor_urut'] }}</div></td>
                        </tr>
                    </table>
                    <div class="banner-tenang">HARAP TENANG — SEDANG BERLANGSUNG UJIAN</div>
                </div>
            </div>
        </div>

        <!-- 3. MINIMALIS HEMAT TINTA -->
        <div class="view-tpl view-tpl-minimalis h-100" style="display: none;">
            <div class="wrap-min">
                <div class="d-flex justify-content-between align-items-center pb-3" style="border-bottom: 2px solid #e2e8f0;">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 58px; height: 58px; object-fit: contain;">
                        <div>
                            <div style="font-size: 30px; font-weight: 900; color: var(--aksen); line-height: 1.1;">{{ $namaInstansi }}</div>
                            <div style="font-size: 18px; font-weight: 600; color: #475569;">{{ strtoupper($jenisUjian->nama_jenis) }} • TP <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span></div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="meta-label">Kode Ruang</div>
                        <div style="font-size: 72px; font-weight: 900; color: var(--aksen); line-height: 1;">R-{{ $item['nomor_urut'] }}</div>
                    </div>
                </div>
                <div class="my-auto py-3">
                    <div style="font-size: 14px; font-weight: 700; color: #64748b; letter-spacing: 2px; margin-bottom: 4px;">RUANG PELAKSANAAN UJIAN</div>
                    <div class="judul-min">{{ $item['nama_ruang'] }}</div>
                    <div class="pill-kelas">KELAS PESERTA : {{ strtoupper($kelas->nama_kelas) }}</div>
                </div>
                <div class="footer-min">
                    <div class="d-flex gap-4">
                        <div><div class="meta-label">Jumlah Peserta</div><div class="meta-val">{{ $item['jumlah'] }} Siswa</div></div>
                        <div style="border-left: 1.5px solid #cbd5e1; padding-left: 20px;"><div class="meta-label">Rentang NIS</div><div class="meta-val">{{ $item['nis_awal'] }} s.d. {{ $item['nis_akhir'] }}</div></div>
                    </div>
                    <div class="px-3 py-2 rounded-2 fw-bold" style="border: 2px solid #0f172a; font-size: 14px; letter-spacing: 2px;">HARAP TENANG — SEDANG UJIAN</div>
                </div>
            </div>
        </div>

        <!-- 4. SPLIT SIDEBAR (2 KOLOM) -->
        <div class="view-tpl view-tpl-split h-100" style="display: none;">
            <div class="wrap-split">
                <div class="sidebar-kiri">
                    <div class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 84px; height: 84px;">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 64px; height: 64px; object-fit: contain;">
                    </div>
                    <div>
                        <div style="font-size: 20px; letter-spacing: 2px; opacity: 0.85; font-weight: 700;">NOMOR RUANG</div>
                        <div style="font-size: 108px; font-weight: 900; line-height: 1;">{{ $item['nomor_urut'] }}</div>
                    </div>
                    <div class="w-100 pt-2" style="border-top: 1px solid rgba(255,255,255,0.3);">
                        <div style="font-size: 15px; font-weight: 800;">{{ $namaInstansi }}</div>
                        <div style="font-size: 12px; opacity: 0.9;">TP <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span></div>
                    </div>
                </div>
                <div class="konten-kanan">
                    <div>
                        <span class="badge text-uppercase px-3 py-1 rounded-pill" style="background-color: var(--bg-soft); color: var(--aksen); font-size: 13px;">
                            {{ $jenisUjian->nama_jenis }}
                        </span>
                    </div>
                    <div>
                        <div style="font-size: 52px; font-weight: 900; color: #0f172a; line-height: 1.05;">{{ $item['nama_ruang'] }}</div>
                        <div style="font-size: 24px; font-weight: 700; color: var(--aksen); margin-top: 8px;">
                            KELAS : {{ strtoupper($kelas->nama_kelas) }}
                        </div>
                    </div>
                    <div>
                        <div class="row g-2 mb-3">
                            <div class="col-5">
                                <div class="p-2.5 rounded-3 border bg-light text-center">
                                    <div class="meta-label">Jumlah Peserta</div>
                                    <div class="meta-val">{{ $item['jumlah'] }} Siswa</div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="p-2.5 rounded-3 border bg-light text-center">
                                    <div class="meta-label">Rentang NIS</div>
                                    <div class="meta-val">{{ $item['nis_awal'] }} – {{ $item['nis_akhir'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-2 rounded-2 fw-bold text-white" style="background-color: #0f172a; letter-spacing: 3px; font-size: 14px;">
                            HARAP TENANG • SEDANG UJIAN
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. EKSEKUTIF ELEGAN (AKSEN EMAS) -->
        <div class="view-tpl view-tpl-eksekutif h-100" style="display: none;">
            <div class="wrap-eks">
                <div class="d-flex align-items-center justify-content-between">
                    <img src="{{ $logoSekolah }}" alt="Logo" style="width: 64px; height: 64px; object-fit: contain;">
                    <div class="text-center">
                        <div style="font-size: 13px; font-weight: 800; color: #b45309; letter-spacing: 2px;">{{ strtoupper($jenisUjian->nama_jenis) }}</div>
                        <div style="font-size: 26px; font-weight: 900; color: #1e293b;">{{ $namaInstansi }}</div>
                        <div style="font-size: 12px; font-weight: 700; color: #64748b;">TAHUN PELAJARAN <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span></div>
                    </div>
                    <div class="px-3 py-2 text-center rounded-2" style="background: #1e293b; color: #fbbf24;">
                        <div style="font-size: 10px; font-weight: 700;">RUANG</div>
                        <div style="font-size: 22px; font-weight: 900; line-height: 1;">{{ $item['nomor_urut'] }}</div>
                    </div>
                </div>

                <hr class="garis-emas my-1">

                <div class="text-center my-auto">
                    <div style="font-size: 56px; font-weight: 900; color: #1e293b; letter-spacing: 1px; line-height: 1.1;">{{ $item['nama_ruang'] }}</div>
                    <div class="d-inline-block mt-2 px-4 py-1.5 rounded-pill fw-bold" style="background: #1e293b; color: #fbbf24; font-size: 20px;">
                        KELAS PESERTA : {{ strtoupper($kelas->nama_kelas) }}
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-around text-center py-2 mb-2 rounded-3" style="background: #fff; border: 1.5px solid #d97706;">
                        <div><div class="meta-label">Jumlah Peserta</div><div class="meta-val">{{ $item['jumlah'] }} SISWA</div></div>
                        <div style="border-left: 1px solid #fcd34d;"></div>
                        <div><div class="meta-label">Nomor Induk Siswa</div><div class="meta-val">{{ $item['nis_awal'] }} s.d. {{ $item['nis_akhir'] }}</div></div>
                    </div>
                    <div class="text-center fw-bold" style="color: #92400e; font-size: 14px; letter-spacing: 4px;">
                        — HARAP TENANG, UJIAN SEDANG BERLANGSUNG —
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. BADGE LINGKARAN / MEDALI -->
        <div class="view-tpl view-tpl-lingkaran h-100" style="display: none;">
            <div class="wrap-ling">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2 text-start">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 52px; height: 52px; object-fit: contain;">
                        <div>
                            <div class="fw-bold" style="font-size: 18px; color: var(--aksen); line-height: 1.1;">{{ $namaInstansi }}</div>
                            <div class="small text-muted fw-semibold">{{ $jenisUjian->nama_jenis }} (<span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span>)</div>
                        </div>
                    </div>
                    <span class="badge px-3 py-2 rounded-pill text-white" style="background-color: var(--aksen); font-size: 13px;">
                        {{ $item['jumlah'] }} PESERTA
                    </span>
                </div>

                <div class="my-auto">
                    <div class="circle-no mb-3">
                        <span style="font-size: 11px; font-weight: 700; letter-spacing: 1px;">RUANG</span>
                        <span style="font-size: 48px; font-weight: 900; line-height: 1;">{{ $item['nomor_urut'] }}</span>
                    </div>
                    <div style="font-size: 46px; font-weight: 900; color: #0f172a; line-height: 1.1;">{{ $item['nama_ruang'] }}</div>
                    <div style="font-size: 22px; font-weight: 700; color: var(--aksen); margin-top: 4px;">
                        KELAS : {{ strtoupper($kelas->nama_kelas) }}
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 2px solid var(--aksen);">
                    <div class="fw-bold small text-dark">NIS: {{ $item['nis_awal'] }} s.d. {{ $item['nis_akhir'] }}</div>
                    <div class="fw-bold small" style="color: var(--aksen); letter-spacing: 2px;">HARAP TENANG — SEDANG UJIAN</div>
                </div>
            </div>
        </div>

        <!-- 7. INDUSTRIAL / TECH GRID -->
        <div class="view-tpl view-tpl-tech h-100" style="display: none;">
            <div class="wrap-tech">
                <div class="d-flex justify-content-between align-items-center bg-white border border-2 border-dark px-3 py-2">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 48px; height: 48px; object-fit: contain;">
                        <div>
                            <div class="fw-black" style="font-size: 20px; font-weight: 900; line-height: 1.1;">{{ $namaInstansi }}</div>
                            <div style="font-size: 12px; font-family: monospace; font-weight: 700; color: var(--aksen);">
                                // {{ strtoupper($jenisUjian->nama_jenis) }} • TP <span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span>
                            </div>
                        </div>
                    </div>
                    <div style="font-family: monospace; font-size: 24px; font-weight: 900; background: #0f172a; color: #fff; padding: 4px 14px;">
                        #R-{{ $item['nomor_urut'] }}
                    </div>
                </div>

                <div class="card-tech my-auto">
                    <div style="font-family: monospace; font-size: 13px; font-weight: 700; color: var(--aksen);">[LOKASI_RUANG_UJIAN]</div>
                    <div style="font-size: 52px; font-weight: 900; color: #0f172a; line-height: 1.1; margin: 4px 0;">{{ $item['nama_ruang'] }}</div>
                    <div style="font-size: 22px; font-weight: 800; color: #334155;">ROMBEL / KELAS : {{ strtoupper($kelas->nama_kelas) }}</div>
                </div>

                <div class="d-flex justify-content-between align-items-center bg-white border border-2 border-dark px-3 py-2">
                    <div style="font-family: monospace; font-size: 15px; font-weight: 800;">
                        PESERTA: {{ $item['jumlah'] }} SISWA | NIS: {{ $item['nis_awal'] }}..{{ $item['nis_akhir'] }}
                    </div>
                    <div class="px-3 py-1 text-white fw-bold" style="background: var(--aksen); font-size: 13px; letter-spacing: 2px;">
                        HARAP TENANG
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. TIPOGRAFI SUPER BESAR (JARAK JAUH) -->
        <div class="view-tpl view-tpl-raksasa h-100" style="display: none;">
            <div class="wrap-rak">
                <div class="d-flex justify-content-between align-items-center pb-2" style="border-bottom: 3px solid #0f172a;">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $logoSekolah }}" alt="Logo" style="width: 44px; height: 44px; object-fit: contain;">
                        <span class="fw-bold" style="font-size: 18px;">{{ $namaInstansi }}</span>
                    </div>
                    <span class="fw-bold" style="font-size: 15px; color: #475569;">{{ strtoupper($jenisUjian->nama_jenis) }} (<span class="teks-tapel">{{ $kelas->tahun_ajaran ?? '2026/2027' }}</span>)</span>
                </div>

                <div class="my-auto">
                    <div class="teks-raksasa">{{ $item['nama_ruang'] }}</div>
                    <div style="font-size: 34px; font-weight: 900; color: #0f172a; margin-top: 8px; letter-spacing: 1px;">
                        {{ strtoupper($kelas->nama_kelas) }}
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 3px solid #0f172a; font-size: 18px; font-weight: 800;">
                    <span>{{ $item['jumlah'] }} SISWA</span>
                    <span>NIS: {{ $item['nis_awal'] }} – {{ $item['nis_akhir'] }}</span>
                    <span style="color: var(--aksen);">HARAP TENANG</span>
                </div>
            </div>
        </div>

    </div>
@endforeach

<script>
function gantiTemplate(namaTpl) {
    document.body.className = namaTpl;
    document.querySelectorAll('.view-tpl').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.view-' + namaTpl).forEach(el => el.style.display = 'block');
}
</script>

</body>
</html>