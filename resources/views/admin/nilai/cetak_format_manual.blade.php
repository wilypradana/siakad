<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Format Nilai Manual - {{ $jenisUjian->nama_jenis }}</title>
    <style>
        @page { size: A4 portrait; margin: 8mm 10mm; }

        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e2e8f0;
            color: #111827;
            margin: 0;
            padding: 0 0 24px;
            font-size: 11px;
        }

        /* ===== TOOLBAR (tidak ikut tercetak) ===== */
        .toolbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 10px;
            padding: 10px 16px; background: #fff; border-bottom: 1px solid #cbd5e1;
            box-shadow: 0 2px 6px rgba(0,0,0,.08); margin-bottom: 16px;
        }
        .toolbar .info-badge {
            background: #1e293b; color: #fff; font-size: 12px; font-weight: bold;
            padding: 6px 14px; border-radius: 999px;
        }
        .toolbar label { font-size: 12px; font-weight: bold; color: #334155; }
        .toolbar input[type="text"] {
            border: 1px solid #94a3b8; border-radius: 6px; padding: 6px 10px;
            font-size: 12px; width: 220px;
        }
        .btn { border: 0; border-radius: 6px; padding: 8px 16px; font-weight: bold; font-size: 12px; cursor: pointer; }
        .btn-print { background: #15803d; color: #fff; }
        .btn-close { background: #fff; color: #111827; border: 1px solid #94a3b8; }

        /* ===== LEMBAR KERTAS A4 ===== */
        .sheet {
            width: 190mm;
            min-height: 278mm;
            margin: 0 auto 16px;
            background: #fff;
            padding: 6mm 7mm;
            box-shadow: 0 3px 14px rgba(0,0,0,.12);
            break-after: page;
            page-break-after: always;
            display: flex;
            flex-direction: column;
        }
        .sheet:last-of-type { break-after: auto; page-break-after: auto; }

        /* Kop */
        .kop {
            display: flex; align-items: center; gap: 3.5mm;
            padding-bottom: 2.5mm; border-bottom: 2px solid #111827;
        }
        .kop img { width: 14mm; height: 14mm; object-fit: contain; flex: none; }
        .kop .judul { flex: 1; text-align: center; }
        .kop .t1 { font-size: 10px; font-weight: bold; letter-spacing: 1.5px; color: #475569; }
        .kop .t2 { font-size: 15px; font-weight: bold; line-height: 1.15; }
        .kop .t3 { font-size: 11px; font-weight: bold; margin-top: 1px; text-transform: uppercase; }
        .kop .spacer { width: 14mm; flex: none; }

        /* Identitas Mapel & Guru */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5mm 8mm;
            margin: 2.5mm 0;
            padding: 2mm 3mm;
            border: 1px solid #94a3b8;
            border-radius: 4px;
            background: #f8fafc;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
            font-size: 10.5px;
        }
        .meta-row { display: flex; }
        .meta-lbl { width: 31mm; font-weight: bold; color: #334155; flex: none; }
        .meta-val { font-weight: bold; color: #0f172a; }

        /* Kotak Tulis Materi TP 1 - 3 */
        .tp-box {
            border: 1px solid #64748b;
            border-radius: 4px;
            padding: 1.8mm 2.5mm;
            margin-bottom: 2.5mm;
            font-size: 10px;
        }
        .tp-box-title {
            font-weight: bold;
            margin-bottom: 1.2mm;
            color: #1e293b;
            text-transform: uppercase;
            font-size: 9.5px;
        }
        .tp-line {
            display: flex;
            align-items: flex-end;
            gap: 2mm;
            margin-bottom: 1.4mm;
        }
        .tp-line:last-child { margin-bottom: 0; }
        .tp-line span { width: 13mm; font-weight: bold; flex: none; }
        .tp-line .garis {
            flex: 1;
            border-bottom: 1px dotted #475569;
            height: 4.2mm;
        }

        /* Tabel Nilai */
        table.nilai-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        table.nilai-tbl th, table.nilai-tbl td {
            border: 1px solid #111827;
            padding: 1mm 1.5mm;
        }
        table.nilai-tbl thead th {
            background: #e2e8f0;
            font-weight: bold;
            text-align: center;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        table.nilai-tbl tbody td {
            height: 5.4mm;
        }
        .tc { text-align: center; }
        .fw-b { font-weight: bold; }
        .col-akhir { background: #f8fafc; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        /* Footer Tanda Tangan */
        .ttd-wrap {
            margin-top: auto;
            padding-top: 3mm;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 10px;
        }
        .catatan-operator {
            max-width: 105mm;
            color: #475569;
            font-size: 9.2px;
            line-height: 1.35;
        }
        .ttd-guru {
            width: 65mm;
            text-align: center;
        }
        .ttd-space { height: 14mm; }

        .empty-state {
            width: 190mm; margin: 40px auto; background: #fff; padding: 30px;
            border-radius: 8px; text-align: center; font-size: 14px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet {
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
    $titimangsaDefault = 'Parungpanjang, ' . \Carbon\Carbon::now()->translatedFormat('d F Y');
@endphp

<div class="toolbar no-print">
    <span class="info-badge">Total: {{ $daftarLembar->count() }} Lembar Format Nilai</span>

    <label for="inputTitimangsa">Titimangsa:</label>
    <input type="text" id="inputTitimangsa" value="{{ $titimangsaDefault }}" oninput="ubahTitimangsa(this.value)">

    <button type="button" class="btn btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    <button type="button" class="btn btn-close" onclick="window.close()">Tutup</button>
</div>

@forelse($daftarLembar as $lembar)
    @php
        $kelas        = $lembar['kelas'];
        $mapel        = $lembar['mapel'];
        $siswas       = $lembar['siswas'];
        $nilaiMap     = $lembar['nilai_map'];
        $namaKelas    = strtoupper($kelas->nama_kelas ?? '');
        $isSma        = (bool) preg_match('/\b(SMA|IPA|IPS|MIPA|FASE E)\b/', $namaKelas);
        $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
        $logoSekolah  = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
        $tahunAjaran  = $kelas->tahun_ajaran ?? '2026/2027';
    @endphp

    <div class="sheet">
        <div class="kop">
            <img src="{{ $logoSekolah }}" alt="Logo">
            <div class="judul">
                <div class="t1">FORMAT INPUT NILAI MANUAL GURU</div>
                <div class="t2">{{ $namaInstansi }}</div>
                <div class="t3">{{ $jenisUjian->nama_jenis }} — TAHUN PELAJARAN {{ $tahunAjaran }}</div>
            </div>
            <div class="spacer"></div>
        </div>

        <div class="meta-grid">
            <div class="meta-row">
                <div class="meta-lbl">Mata Pelajaran</div>
                <div class="meta-val">: {{ $mapel->nama_mapel }}</div>
            </div>
            <div class="meta-row">
                <div class="meta-lbl">Kelas</div>
                <div class="meta-val">: {{ $kelas->nama_kelas }} ({{ $siswas->count() }} Siswa)</div>
            </div>
            <div class="meta-row">
                <div class="meta-lbl">Guru Pengampu</div>
                <div class="meta-val">: {{ $lembar['nama_guru'] }}</div>
            </div>
            <div class="meta-row">
                <div class="meta-lbl">Jenis Penilaian</div>
                <div class="meta-val">: {{ $jenisUjian->nama_jenis }}</div>
            </div>
        </div>

        @if($modeKolom === 'dengan_tp')
            <div class="tp-box">
                <div class="tp-box-title">Ringkasan Materi Tujuan Pembelajaran (Diisi Guru untuk Generator Deskripsi Rapor):</div>
                <div class="tp-line"><span>Materi TP 1 :</span><div class="garis"></div></div>
                <div class="tp-line"><span>Materi TP 2 :</span><div class="garis"></div></div>
                <div class="tp-line"><span>Materi TP 3 :</span><div class="garis"></div></div>
            </div>
        @endif

        <table class="nilai-tbl">
            <thead>
                @if($modeKolom === 'dengan_tp')
                    <tr>
                        <th rowspan="2" width="5%">No</th>
                        <th rowspan="2" width="14%">NIS</th>
                        <th rowspan="2">Nama Lengkap Siswa</th>
                        <th colspan="3">Nilai Sumatif Lingkup Materi / TP</th>
                        <th rowspan="2" width="10%">Nilai Ujian</th>
                        <th rowspan="2" width="10%">Nilai Akhir</th>
                    </tr>
                    <tr>
                        <th width="8%">TP 1</th>
                        <th width="8%">TP 2</th>
                        <th width="8%">TP 3</th>
                    </tr>
                @else
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">NIS</th>
                        <th>Nama Lengkap Siswa</th>
                        <th width="12%">Nilai Harian</th>
                        <th width="12%">Nilai Ujian</th>
                        <th width="12%">Nilai Akhir</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse($siswas as $idx => $s)
                    @php
                        $n = $nilaiMap->get($s->id);
                        $vTp1   = ($n && $n->sumatif_1 > 0) ? $n->sumatif_1 : '';
                        $vTp2   = ($n && $n->sumatif_2 > 0) ? $n->sumatif_2 : '';
                        $vTp3   = ($n && $n->sumatif_3 > 0) ? $n->sumatif_3 : '';
                        $vUjian = ($n && $n->nilai_ujian > 0) ? $n->nilai_ujian : '';
                        $vAkhir = ($n && $n->nilai_akhir > 0) ? $n->nilai_akhir : '';
                    @endphp
                    <tr>
                        <td class="tc">{{ $idx + 1 }}</td>
                        <td class="tc">{{ $s->nis }}</td>
                        <td class="fw-b">{{ strtoupper($s->nama) }}</td>

                        @if($modeKolom === 'dengan_tp')
                            <td class="tc">{{ $vTp1 }}</td>
                            <td class="tc">{{ $vTp2 }}</td>
                            <td class="tc">{{ $vTp3 }}</td>
                            <td class="tc fw-b">{{ $vUjian }}</td>
                            <td class="tc fw-b col-akhir">{{ $vAkhir }}</td>
                        @else
                            <td class="tc">{{ $vTp1 }}</td>
                            <td class="tc fw-b">{{ $vUjian }}</td>
                            <td class="tc fw-b col-akhir">{{ $vAkhir }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $modeKolom === 'dengan_tp' ? 8 : 6 }}" class="tc" style="padding: 12px;">
                            Belum ada data siswa di kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrap">
            <div class="catatan-operator">
                <strong>Petunjuk Pengisian Guru:</strong><br>
                1. Tuliskan nilai angka skala 0–100 pada setiap kolom penilaian.<br>
                @if($modeKolom === 'dengan_tp')
                    2. Isikan ringkasan materi TP 1, TP 2, dan TP 3 pada kotak di atas untuk keperluan deskripsi rapor.<br>
                    3. Serahkan lembar yang telah diisi & ditandatangani kepada Admin / Operator SIAKAD.
                @else
                    2. Serahkan lembar yang telah diisi & ditandatangani kepada Admin / Operator SIAKAD.
                @endif
            </div>

            <div class="ttd-guru">
                <div class="teks-titimangsa">{{ $titimangsaDefault }}</div>
                <div>Guru Mata Pelajaran,</div>
                <div class="ttd-space"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $lembar['nama_guru'] }}</div>
                @if(!empty($lembar['nip_guru']) && $lembar['nip_guru'] !== '-')
                    <div>NIP. {{ $lembar['nip_guru'] }}</div>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="empty-state">
        <strong>Data pembelajaran tidak ditemukan.</strong><br><br>
        Pastikan data guru, kelas, dan mata pelajaran sudah diatur pada menu <b>Set Pembelajaran</b> terlebih dahulu.
    </div>
@endforelse

<script>
function ubahTitimangsa(teks) {
    document.querySelectorAll('.teks-titimangsa').forEach(el => {
        el.textContent = teks;
    });
}
</script>

</body>
</html>