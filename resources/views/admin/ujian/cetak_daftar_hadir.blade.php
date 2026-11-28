<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir Peserta - {{ $jenisUjian->nama_jenis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .sheet-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto;
            background: #fff;
            padding: 10mm 14mm;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            box-sizing: border-box;
        }
        .tabel-identitas {
            width: 100%;
            margin-bottom: 8px;
            border-collapse: collapse;
        }
        .tabel-identitas td {
            padding: 2px 4px;
            font-size: 11px;
            vertical-align: top;
        }
        .tabel-hadir {
            width: 100%;
            border-collapse: collapse;
        }
        .tabel-hadir th, .tabel-hadir td {
            border: 1px solid #000 !important;
            padding: 3.5px 6px !important;
            font-size: 10.5px !important;
            line-height: 1.15;
            vertical-align: middle !important;
            color: #000 !important;
        }
        .tabel-hadir th {
            background-color: #f1f5f9 !important;
            font-weight: bold;
            text-align: center;
            padding: 5px 6px !important;
            border-bottom: 1.5px solid #000 !important;
        }
        .box-rekap {
            border: 1px solid #000;
            padding: 6px 10px;
            font-size: 10.5px;
            width: 240px;
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 12mm;
            }
            body {
                background: #fff !important;
            }
            .no-print {
                display: none !important;
            }
            .sheet-a4 {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
            }
            .sheet-a4:last-child {
                page-break-after: auto;
                break-after: auto;
            }
            .tabel-hadir th {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

@php
    \Carbon\Carbon::setLocale('id');
    $titimangsaDefault = 'Parungpanjang, ....................................';
@endphp

<!-- PANEL KONTROL ATAS (TIDAK IKUT TERCETAK) -->
<div class="no-print py-2 px-3 bg-white border-bottom shadow-sm mb-3 d-flex justify-content-center align-items-center flex-wrap gap-3">
    <span class="badge bg-dark py-2 px-3 rounded-pill">
        Total Dicetak: {{ count($daftarHalaman) }} Kelas ({{ count($daftarHalaman) }} Lembar A4)
    </span>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Titimangsa:</label>
        <input type="text" class="form-control form-control-sm border-primary shadow-none" style="width: 225px;"
               value="{{ $titimangsaDefault }}" oninput="ubahTitimangsa(this.value)">
    </div>

    <div class="d-flex align-items-center gap-2">
        <label class="fw-bold small text-dark mb-0">Pengawas:</label>
        <input type="text" class="form-control form-control-sm border-secondary shadow-none" style="width: 200px;"
               placeholder="Kosongkan untuk titik-titik..." value="{{ str_contains($namaPengawas, '....') ? '' : $namaPengawas }}"
               oninput="ubahPengawas(this.value)">
    </div>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-primary fw-bold px-4 rounded-pill">
            Cetak Semua Daftar Hadir
        </button>
        <button onclick="window.close()" class="btn btn-sm btn-outline-secondary px-4 rounded-pill">Tutup</button>
    </div>
</div>

@foreach($daftarHalaman as $hal)
    @php
        $kelas = $hal['kelas'];
        $data_siswa = $hal['data_siswa'];
        $namaKelasUpper = strtoupper($kelas->nama_kelas ?? '');
        $isSma = str_contains($namaKelasUpper, 'SMA') || str_contains($namaKelasUpper, 'MIPA') || str_contains($namaKelasUpper, 'IPS') || str_contains($namaKelasUpper, 'FASE E');

        $namaInstansi = $isSma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
        $logoSekolah = $isSma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
    @endphp

    <div class="sheet-a4">
        <!-- KOP SURAT TUNGGAL (LOGO SEKOLAH DI KIRI) -->
        <div class="d-flex align-items-center pb-2 mb-2" style="border-bottom: 2px solid #000;">
            <img src="{{ $logoSekolah }}" alt="Logo Sekolah" style="width: 48px; height: 48px; object-fit: contain; margin-right: 14px;">
            <div class="text-center flex-grow-1" style="line-height: 1.2;">
                <div class="fw-bold" style="font-size: 13px;">DAFTAR HADIR PESERTA {{ strtoupper($jenisUjian->nama_jenis) }}</div>
                <div class="fw-bold" style="font-size: 14px;">{{ $namaInstansi }}</div>
                <div style="font-size: 10.5px;">Tahun Pelajaran {{ $kelas->tahun_ajaran ?? '2026/2027' }}</div>
            </div>
        </div>

        <!-- IDENTITAS KELAS, RUANG, MATA PELAJARAN, DAN PENGAWAS -->
        <table class="tabel-identitas">
            <tr>
                <td width="16%" class="fw-bold">Kelas / Rombel</td>
                <td width="34%">: <strong>{{ $kelas->nama_kelas }}</strong></td>
                <td width="18%" class="fw-bold">Mata Pelajaran</td>
                <td width="32%">: <strong>{{ $hal['namaMapel'] }}</strong> {{ $hal['kodeMapel'] ? "({$hal['kodeMapel']})" : '' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Ruang Ujian</td>
                <td>: {{ $hal['ruangUjian'] }}</td>
                <td class="fw-bold">Hari / Tanggal</td>
                <td>: {{ $hal['hariTanggal'] }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Pengawas Ruang</td>
                <td>: <span class="teks-pengawas fw-semibold">{{ $namaPengawas }}</span></td>
                <td class="fw-bold">Waktu Ujian</td>
                <td>: {{ $hal['waktuUjian'] }}</td>
            </tr>
        </table>

        <!-- TABEL DAFTAR HADIR SISWA (NO, NIS, NAMA, TANDA TANGAN ZIG-ZAG) -->
        <table class="tabel-hadir">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="16%">NIS</th>
                    <th width="46%">Nama Peserta Ujian</th>
                    <th colspan="2" width="32%">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_siswa as $idx => $siswa)
                    @php
                        $nomor = $idx + 1;
                        $isGanjil = ($nomor % 2 === 1);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $nomor }}</td>
                        <td class="text-center">{{ $siswa->nis }}</td>
                        <td class="fw-semibold">{{ strtoupper($siswa->nama) }}</td>
                        <td width="16%" style="font-size: 9px !important;">
                            @if($isGanjil)
                                {{ $nomor }}. ......................
                            @endif
                        </td>
                        <td width="16%" style="font-size: 9px !important;">
                            @if(!$isGanjil)
                                {{ $nomor }}. ......................
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Belum ada data siswa pada kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- REKAP KEHADIRAN & TANDA TANGAN PENGAWAS RUANG -->
        <div class="d-flex justify-content-between align-items-start mt-3" style="page-break-inside: avoid;">
            <div class="box-rekap">
                <div class="fw-bold mb-1 text-decoration-underline">Rekapitulasi Peserta Ujian:</div>
                <table style="width: 100%; font-size: 10.5px;">
                    <tr>
                        <td width="65%">Jumlah Peserta Terdaftar</td>
                        <td>: <strong>{{ count($data_siswa) }}</strong> Siswa</td>
                    </tr>
                    <tr>
                        <td>Jumlah Peserta Hadir</td>
                        <td>: .......... Siswa</td>
                    </tr>
                    <tr>
                        <td>Jumlah Peserta Tidak Hadir</td>
                        <td>: .......... Siswa</td>
                    </tr>
                </table>
            </div>

            <div class="text-center" style="min-width: 210px; font-size: 11px;">
                <div class="teks-titimangsa">{{ $titimangsaDefault }}</div>
                <div>Pengawas Ruang,</div>
                <div style="height: 48px;"></div>
                <div class="fw-bold text-decoration-underline teks-pengawas">{{ $namaPengawas }}</div>
            </div>
        </div>
    </div>
@endforeach

<script>
function ubahTitimangsa(val) {
    document.querySelectorAll('.teks-titimangsa').forEach(el => {
        el.textContent = val;
    });
}
function ubahPengawas(val) {
    const teks = val.trim() !== '' ? val : '........................................';
    document.querySelectorAll('.teks-pengawas').forEach(el => {
        el.textContent = teks;
    });
}
</script>

</body>
</html>