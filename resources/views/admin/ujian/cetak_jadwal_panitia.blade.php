<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Panitia {{ $labelKelompok }} - {{ $jenisUjian->nama_jenis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .sheet-container {
            width: 287mm;
            margin: 15px auto;
            background: #fff;
            padding: 10mm;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            box-sizing: border-box;
        }
        .tabel-matriks {
            width: 100%;
            border-collapse: collapse;
        }
        .tabel-matriks th, .tabel-matriks td {
            border: 1px solid #000 !important;
            padding: 4px 5px !important;
            font-size: 9.5px !important;
            line-height: 1.2;
            vertical-align: middle !important;
        }
        .tabel-matriks thead th {
            background-color: #1e293b !important;
            color: #fff !important;
            text-align: center;
        }
        .sub-header th {
            background-color: #f1f5f9 !important;
            color: #000 !important;
            font-size: 8.5px !important;
            padding: 2px 4px !important;
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 6mm;
            }
            body {
                background: #fff !important;
            }
            .no-print {
                display: none !important;
            }
            .sheet-container {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .tabel-matriks th, .tabel-matriks td, .tabel-matriks tr {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div class="no-print text-center py-3 bg-white border-bottom shadow-sm mb-3">
    <span class="badge bg-primary me-2 py-2 px-3 rounded-pill">
        Filter Aktif: {{ $labelKelompok }} ({{ count($daftarKelas) }} Kelas)
    </span>
    <button onclick="window.print()" class="btn btn-sm btn-dark fw-bold px-4 rounded-pill">
        Cetak / Simpan PDF (Untuk Share WA Pengawas)
    </button>
    <button onclick="window.close()" class="btn btn-sm btn-outline-secondary px-4 rounded-pill ms-2">Tutup</button>
</div>

<div class="sheet-container">
    @php
        $isSmaOnly = str_contains($filter, 'sma');
        $isSmkOnly = str_contains($filter, 'smk');
        $logoKanan = $isSmaOnly ? asset('images/logo-sma.png') : asset('images/logo-smk.png');
        $namaInstansi = $isSmaOnly
            ? 'SEKOLAH MENENGAH ATAS (SMA) MULIA BUANA'
            : ($isSmkOnly ? 'SEKOLAH MENENGAH KEJURUAN (SMK) MULIA BUANA' : 'SMA & SMK MULIA BUANA');
        $namaKepsek = $isSmaOnly ? 'Marnis, S.Pd.' : 'Khodijah, S.Pd.I';
    @endphp

    <!-- KOP SURAT PANITIA -->
    <div class="d-flex align-items-center justify-content-between pb-2 mb-3" style="border-bottom: 2px solid #000;">
        <img src="{{ asset('images/logo-dinas.png') }}" alt="Logo Dinas" style="width: 48px; height: 48px; object-fit: contain;">
        <div class="text-center flex-grow-1 px-2">
            <div class="fw-bold" style="font-size: 13px;">JADWAL {{ strtoupper($jenisUjian->nama_jenis) }}</div>
            <div class="fw-bold" style="font-size: 13px;">{{ $namaInstansi }}</div>
            <div class="fw-bold" style="font-size: 13px;">{{ $labelKelompok }}</div>
            <div style="font-size: 10px;">Tahun Pelajaran 2026/2027 | Dokumen Panitia & Pengawas Ruang</div>
        </div>
        <img src="{{ $logoKanan }}" alt="Logo Sekolah" style="width: 48px; height: 48px; object-fit: contain;">
    </div>

    <!-- TABEL MATRIKS JADWAL LINTAS KELAS -->
    <table class="tabel-matriks">
        <thead>
            <tr>
                <th rowspan="2" width="13%">Hari / Tanggal</th>
                <th rowspan="2" width="8%">Waktu</th>
                @foreach($daftarKelas as $kls)
                    <th>{{ $kls->nama_kelas }}</th>
                @endforeach
                
            </tr>
            <tr class="sub-header">
                @foreach($daftarKelas as $kls)
                    <th>{{ $kls->siswas_count ?? 0 }} Siswa</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
                \Carbon\Carbon::setLocale('id');
                $paletHari = [
                    1 => '#eff6ff', // Senin - Biru lembut
                    2 => '#f0fdf4', // Selasa - Hijau lembut
                    3 => '#fefce8', // Rabu - Kuning lembut
                    4 => '#fdf2f8', // Kamis - Merah muda lembut
                    5 => '#f3e8ff', // Jumat - Ungu lembut
                    6 => '#fff7ed', // Sabtu - Oranye lembut
                ];

                // Hitung rowspan untuk tanggal yang sama agar tampilan bersih
                $hitungTanggal = [];
                foreach ($slotWaktu as $s) {
                    $hitungTanggal[$s['tanggal']] = ($hitungTanggal[$s['tanggal']] ?? 0) + 1;
                }
                $tanggalSudahDitulis = [];
            @endphp

            @forelse($slotWaktu as $keySlot => $slot)
                @php
                    $tglObj = \Carbon\Carbon::parse($slot['tanggal']);
                    $bgBaris = $paletHari[$tglObj->dayOfWeekIso] ?? '#ffffff';
                    $isBaruHari = !isset($tanggalSudahDitulis[$slot['tanggal']]);
                @endphp
                <tr style="background-color: {{ $bgBaris }}; {{ $isBaruHari ? 'border-top: 1.8px solid #000 !important;' : '' }}">
                    @if($isBaruHari)
                        @php $tanggalSudahDitulis[$slot['tanggal']] = true; @endphp
                        <td rowspan="{{ $hitungTanggal[$slot['tanggal']] }}" class="text-center fw-bold" style="background-color: {{ $bgBaris }};">
                            {{ $tglObj->translatedFormat('l') }}<br>
                            <span style="font-size: 9px; font-weight: normal;">{{ $tglObj->translatedFormat('d M Y') }}</span>
                        </td>
                    @endif

                    <td class="text-center fw-semibold">{{ $slot['jam_mulai'] }}<br>-<br>{{ $slot['jam_selesai'] }}</td>

                    @foreach($daftarKelas as $kls)
                        @php
                            $jadwalCell = $matriksJadwal[$keySlot][$kls->id] ?? null;
                        @endphp
                        <td class="text-center">
                            @if($jadwalCell)
                                <div class="fw-bold">{{ $jadwalCell->nama_mapel }}</div>
                                @if(!empty($jadwalCell->kode_mapel))
                                    <div class="fw-semibold" style="font-size: 8px; color: #1e293b;">
                                        [Kode: {{ $jadwalCell->kode_mapel }}]
                                    </div>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    @endforeach

                    
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($daftarKelas) + 3 }}" class="text-center py-4 text-muted">
                        Belum ada data jadwal ujian kertas untuk kelompok kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- CATATAN & PENGESAHAN PANITIA -->
    <div class="d-flex justify-content-between align-items-start mt-3" style="font-size: 10px;">
        <div style="max-width: 65%;">
            <strong>Panduan Monitoring Panitia & Pengawas:</strong>
            <ol class="mb-0 ps-3" style="font-size: 9.5px;">
                <li>Jumlah naskah soal dan Lembar Jawaban Ujian (LJU) disiapkan sesuai jumlah siswa pada masing-masing kolom kelas ditambah 2 lembar cadangan.</li>
                <li>Pengawas ruang mengambil amplop soal 15 menit sebelum jam ujian dimulai dan mengembalikan amplop LJU tersegel setelah sesi berakhir.</li>
            </ol>
        </div>
        <div class="text-center" style="min-width: 200px;">
            <div>Bogor, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
            <div>Mengetahui, Kepala Sekolah</div>
            <div style="height: 36px;"></div>
            <div class="fw-bold text-decoration-underline">{{ $namaKepsek }}</div>
        </div>
    </div>
</div>

</body>
</html>