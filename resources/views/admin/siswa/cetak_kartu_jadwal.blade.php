<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Ujian & Jadwal - {{ $jenisUjian->nama_jenis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink: #000; --line: #000; --soft: #f3f4f6; }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #e2e8f0;
            color: var(--ink);
            margin: 0;
            padding: 0;
        }

        /* ===== LEMBAR A4 ===== */
        .lembar-a4 {
            width: 200mm;
            height: 287mm;
            margin: 12px auto;
            background: #fff;
            display: grid;
            grid-template-columns: 1fr;
            box-sizing: border-box;
            box-shadow: 0 2px 10px rgba(0,0,0,.12);
        }
        .lembar-a4.per-2 { grid-template-rows: repeat(2, 1fr); --fs: 12px; }
        .lembar-a4.per-3 { grid-template-rows: repeat(3, 1fr); --fs: 10px; }

        /* Slot = ruang 1 kartu + garis potong */
        .slot {
            position: relative;
            padding: 3mm 4mm;
            box-sizing: border-box;
            min-height: 0;
        }
        .slot:not(:last-child) { border-bottom: 1px dashed #64748b; }
        .slot:not(:last-child)::after {
            content: "\2702";
            position: absolute;
            right: 6mm;
            bottom: -9px;
            font-size: 13px;
            color: #64748b;
            background: #fff;
            padding: 0 3px;
            line-height: 1;
        }

        /* ===== KARTU ===== */
        .kartu-box {
            --s: 1;
            border: 1.5px solid var(--line);
            border-radius: 3px;
            padding: 2.5mm 4mm;
            display: flex;
            flex-direction: column;
            height: 100%;
            box-sizing: border-box;
            overflow: hidden;
            background: #fff;
            font-size: calc(var(--fs) * var(--s));
            line-height: 1.25;
        }

        /* Kop */
        .kop {
            display: flex;
            align-items: center;
            gap: 3mm;
            padding-bottom: 1.5mm;
            margin-bottom: 1.8mm;
            border-bottom: 2px solid var(--line);
        }
        .kop img { width: 11mm; height: 11mm; object-fit: contain; }
        .kop .judul { flex: 1; text-align: center; line-height: 1.2; }
        .kop .judul .t1 { font-weight: bold; font-size: 1.1em; letter-spacing: .4px; }
        .kop .judul .t2 { font-weight: bold; font-size: 1.2em; }
        .kop .judul .t3 { font-size: 1em; }
        .kop .spacer { width: 11mm; }

        /* Identitas */
        .tabel-identitas { width: 100%; border-collapse: collapse; margin-bottom: 1.8mm; }
        .tabel-identitas td { padding: .4mm 1mm; font-size: 1em; vertical-align: middle; }
        .tabel-identitas td.lbl { width: 12%; white-space: nowrap; }

        /* Jadwal: flex + grid, hari yang sama digabung (merge) */
        .jadwal {
            --cols: 6% 27% 15% 34% 18%;
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-bottom: 1.8mm;
            border-top: .9px solid var(--line);
            border-left: .9px solid var(--line);
            font-size: .93em;
            line-height: 1.2;
        }
        .jadwal-head, .jadwal-grup {
            display: grid;
            grid-template-columns: var(--cols);
        }
        .jadwal-head > div {
            background: var(--soft);
            font-weight: bold;
            text-align: center;
            padding: .6mm 1.6mm;
            border-right: .9px solid var(--line);
            border-bottom: 1.5px solid var(--line);
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .jadwal-grup { border-bottom: .7px solid var(--line); } /* garis pemisah antar hari lebih tegas */
        .jadwal-grup:last-child { border-bottom: 0; }
        .jadwal-grup > div {
            display: flex;
            align-items: center;
            min-width: 0;
            min-height: 5.4mm;
            padding: .6mm 1.6mm;
            border-right: .9px solid var(--line);
            border-bottom: .9px solid var(--line);
        }
        .jadwal-grup > .k1 { grid-column: 1; justify-content: center; }
        .jadwal-grup > .k2 { grid-column: 2; flex-direction: column; justify-content: center; text-align: center; }
        .jadwal-grup > .k3 { grid-column: 3; justify-content: center; text-align: center; }
        .jadwal-grup > .k4 { grid-column: 4; font-weight: bold; }
        .jadwal-grup > .k5 { grid-column: 5; }
        .jadwal-kosong {
            grid-column: 1 / -1;
            text-align: center;
            padding: 2mm;
            border-right: .9px solid var(--line);
            border-bottom: .9px solid var(--line);
        }

        /* Footer */
        .footer-ttd {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-start; /* catatan sejajar dengan blok panitia (rata atas) */
            gap: 4mm;
            font-size: .95em;
            line-height: 1.2;
        }
        .footer-ttd ol { margin: 0; padding-left: 4.5mm; font-size: .95em; line-height: 1.2; }
        .ttd { text-align: center; min-width: 48mm; }
        .ttd .ruang-ttd { height: 9mm; }

        /* ===== PRINT ===== */
        @media print {
            @page { size: A4 portrait; margin: 5mm; }
            html, body { background: #fff !important; margin: 0 !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .lembar-a4 {
                width: 100%;
                height: 287mm;
                margin: 0 !important;
                box-shadow: none !important;
                break-after: page;
                page-break-after: always;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .lembar-a4:last-of-type { break-after: auto; page-break-after: auto; }
        }
    </style>
</head>
<body>

@php
    \Carbon\Carbon::setLocale('id');
    $titimangsaDefault = 'Parungpanjang, ' . \Carbon\Carbon::now()->translatedFormat('d F Y');

    // Jumlah kartu per lembar: 2 (huruf besar, default) atau 3 (hemat kertas)
    $perLembar = in_array((int) request('per'), [2, 3]) ? (int) request('per') : 2;
@endphp

<!-- PANEL KONTROL (TIDAK IKUT TERCETAK) -->
<div class="no-print py-2 px-3 bg-white border-bottom shadow-sm mb-2 d-flex justify-content-center align-items-center flex-wrap gap-3">
    <span class="badge bg-dark py-2 px-3 rounded-pill">
        @if(count($data_siswa) === 1)
            Cetak Satuan: {{ strtoupper($data_siswa->first()->nama) }} ({{ $data_siswa->first()->kelas->nama_kelas ?? '-' }})
        @else
            {{ $perLembar }} Kartu / Lembar: {{ count($data_siswa) }} Siswa = {{ ceil(count($data_siswa) / $perLembar) }} Lembar A4
        @endif
    </span>

    <div class="btn-group btn-group-sm" role="group" aria-label="Kartu per lembar">
        <a href="{{ request()->fullUrlWithQuery(['per' => 2]) }}"
           class="btn {{ $perLembar === 2 ? 'btn-dark' : 'btn-outline-dark' }}">2 / lembar (besar)</a>
        <a href="{{ request()->fullUrlWithQuery(['per' => 3]) }}"
           class="btn {{ $perLembar === 3 ? 'btn-dark' : 'btn-outline-dark' }}">3 / lembar (hemat)</a>
    </div>

    <div class="d-flex align-items-center gap-2">
        <label for="inputTitimangsa" class="fw-bold small text-dark mb-0">Titimangsa:</label>
        <input type="text" id="inputTitimangsa" class="form-control form-control-sm border-primary shadow-none"
               style="width: 245px;" value="{{ $titimangsaDefault }}" oninput="ubahTitimangsa(this.value)">
    </div>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-primary fw-bold px-4 rounded-pill">Cetak Kartu Ujian</button>
        <button onclick="window.close()" class="btn btn-sm btn-outline-secondary px-4 rounded-pill">Tutup</button>
    </div>
</div>

@foreach($data_siswa->chunk($perLembar) as $kelompok)
    <div class="lembar-a4 per-{{ $perLembar }}">
        @foreach($kelompok as $siswa)
            @php
                $nama_kelas = strtoupper($siswa->kelas->nama_kelas ?? '');
                // Perbaikan: sebelumnya mencocokkan huruf 'E' sehingga hampir semua kelas (mis. "TEKNIK") terbaca SMA.
                // Sesuaikan pola di bawah jika penamaan kelas SMA Anda berbeda.
                $is_sma = (bool) preg_match('/\b(SMA|IPA|IPS|MIPA)\b/', $nama_kelas);

                $nama_instansi = $is_sma ? 'SMAS MULIA BUANA' : 'SMKS MULIA BUANA';
                $tahunAjaran   = $siswa->kelas->tahun_ajaran ?? '2026/2027';
                $logo_sekolah  = $is_sma ? asset('images/logo-sma.png') : asset('images/logo-smk.png');

                $jadwalSiswa = $jadwalPerKelas->get($siswa->kelas_id, collect());
                $ruangRaw    = $jadwalSiswa->first()->ruang ?? '';
                $ruangUjian  = ($ruangRaw !== '' && !str_starts_with($ruangRaw, '='))
                                ? $ruangRaw
                                : ('Ruang ' . ($siswa->kelas->nama_kelas ?? '-'));
            @endphp

            <div class="slot">
                <div class="kartu-box">

                    <!-- KOP -->
                    <div class="kop">
                        <img src="{{ $logo_sekolah }}" alt="Logo">
                        <div class="judul">
                            <div class="t1">KARTU PESERTA {{ strtoupper($jenisUjian->nama_jenis) }}</div>
                            <div class="t2">{{ $nama_instansi }}</div>
                            <div class="t3">Tahun Pelajaran {{ $tahunAjaran }}</div>
                        </div>
                        <div class="spacer"></div>
                    </div>

                    <!-- IDENTITAS -->
                    <table class="tabel-identitas">
                        <tr>
                            <td class="lbl">Nama</td>
                            <td style="width:50%">: <strong>{{ strtoupper($siswa->nama) }}</strong></td>
                            <td class="lbl">Kelas</td>
                            <td>: <strong>{{ $siswa->kelas->nama_kelas ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="lbl">NIS</td>
                            <td>: {{ $siswa->nis }}</td>
                            <td class="lbl">Ruang</td>
                            <td>: {{ $ruangUjian }}</td>
                        </tr>
                    </table>

                    <!-- JADWAL (flex + grid, tanggal yang sama digabung) -->
                    @php $no = 0; @endphp
                    <div class="jadwal">
                        <div class="jadwal-head">
                            <div>No</div>
                            <div>Hari / Tanggal</div>
                            <div>Waktu</div>
                            <div>Mata Pelajaran</div>
                            <div>Paraf Pengawas</div>
                        </div>

                        @forelse($jadwalSiswa->groupBy(fn($i) => \Carbon\Carbon::parse($i->tanggal)->toDateString()) as $tanggal => $itemsHari)
                            @php
                                $tgl = \Carbon\Carbon::parse($tanggal);
                                $jumlah = $itemsHari->count();
                            @endphp
                            <div class="jadwal-grup">
                                {{-- Sel hari/tanggal digabung vertikal sebanyak mapel pada hari itu --}}
                                <div class="k2" style="grid-row: 1 / span {{ $jumlah }};">
                                    <strong>{{ $tgl->translatedFormat('l') }}</strong>
                                    <span>{{ $tgl->translatedFormat('d M Y') }}</span>
                                </div>

                                @foreach($itemsHari as $item)
                                    @php
                                        $no++;
                                        $baris = $loop->iteration;
                                        $jamMulai = substr($item->jam_mulai, 0, 5);
                                        $jamSelesai = substr($item->jam_selesai, 0, 5);
                                    @endphp
                                    <div class="k1" style="grid-row: {{ $baris }};">{{ $no }}</div>
                                    <div class="k3" style="grid-row: {{ $baris }};">{{ $jamMulai }} - {{ $jamSelesai }}</div>
                                    <div class="k4" style="grid-row: {{ $baris }};">{{ $item->nama_mapel }}</div>
                                    <div class="k5" style="grid-row: {{ $baris }};"></div>
                                @endforeach
                            </div>
                        @empty
                            <div class="jadwal-grup">
                                <div class="jadwal-kosong">Jadwal ujian untuk kelas ini belum diunggah.</div>
                            </div>
                        @endforelse
                    </div>

                    <!-- FOOTER -->
                    <div class="footer-ttd">
                        <div style="max-width: 60%;">
                            <strong>Catatan:</strong>
                            <ol>
                                <li>Kartu wajib dibawa selama ujian dan diparaf pengawas ruang.</li>
                                <li>Peserta hadir di ruang ujian 15 menit sebelum ujian dimulai.</li>
                            </ol>
                        </div>
                        <div class="ttd">
                            <div class="teks-titimangsa">{{ $titimangsaDefault }}</div>
                            <div class="fw-bold">Panitia {{ $jenisUjian->nama_jenis }}</div>
                            <div>Tahun Pelajaran {{ $tahunAjaran }}</div>
                            <div class="ruang-ttd"></div>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endforeach

<script>
function ubahTitimangsa(nilaiBaru) {
    document.querySelectorAll('.teks-titimangsa').forEach(el => el.textContent = nilaiBaru);
}

// Auto-fit: jika jadwal terlalu banyak, perkecil huruf kartu seperlunya (min 70%) agar tidak terpotong
function fitKartu() {
    document.querySelectorAll('.kartu-box').forEach(box => {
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