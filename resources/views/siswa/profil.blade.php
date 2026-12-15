@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Profil Peserta Didik</h4>
            <p class="text-muted small mb-0">Lengkapi pas foto formal dan data kontak Anda untuk keperluan Kartu Pelajar & administrasi sekolah.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- KOLOM KIRI: KARTU PAS FOTO --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 text-center d-flex flex-column align-items-center justify-content-center">

                        <div class="position-relative mb-3"
                             style="width: 135px; height: 175px; border-radius: 12px; overflow: hidden; border: 2px dashed #cbd5e1; background: #f8fafc;">
                            @if($siswa->foto_resolved)
                                <img id="previewFotoSiswa"
                                     src="{{ $siswa->foto_resolved }}"
                                     alt="Pas Foto {{ $siswa->nama }}"
                                     style="width: 100%; height: 100%; object-fit: cover; object-position: center top;">
                            @else
                                <img id="previewFotoSiswa"
                                     src=""
                                     alt="Preview Foto"
                                     class="d-none"
                                     style="width: 100%; height: 100%; object-fit: cover; object-position: center top;">
                                <div id="placeholderFotoSiswa"
                                     class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted p-2">
                                    <i class="fas fa-user-circle fa-3x mb-2 text-secondary"></i>
                                    <span class="fw-semibold" style="font-size: 11px;">Belum Ada Pas Foto</span>
                                </div>
                            @endif
                        </div>

                        <h6 class="fw-bold text-dark mb-1">{{ $siswa->nama }}</h6>
                        <div class="text-muted small mb-2">NIS: <b>{{ $siswa->nis }}</b></div>
                        <span class="badge bg-primary rounded-pill px-3 py-1 mb-3">
                            {{ $siswa->kelas->nama_kelas ?? 'Belum Ada Kelas' }}
                        </span>

                        <div class="w-100 text-start">
                            <label for="inputFotoSiswa" class="form-label small fw-bold text-dark">
                                <i class="fas fa-camera text-primary me-1"></i> Upload / Ganti Pas Foto
                            </label>
                            <input type="file"
                                   id="inputFotoSiswa"
                                   name="foto"
                                   class="form-control form-control-sm"
                                   accept="image/jpeg,image/png,image/jpg"
                                   onchange="previewGambarSiswa(this)">
                            <div class="form-text mt-2" style="font-size: 11px; line-height: 1.4;">
                                <b>Ketentuan Foto Kartu Pelajar:</b><br>
                                • Gunakan pas foto resmi berseragam sekolah (rasio 2×3 atau 3×4).<br>
                                • Wajah terlihat jelas menghadap depan.<br>
                                • Format JPG/PNG, ukuran maksimal <b>2 MB</b>.
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM BIODATA & KEAMANAN AKUN --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fas fa-id-badge text-primary me-2"></i>Data Identitas & Kontak
                        </h6>
                    </div>
                    <div class="card-body p-4">

                        <div class="alert alert-light border small text-muted mb-3">
                            <i class="fas fa-lock text-warning me-1"></i>
                            <b>NIS</b> dan <b>Kelas</b> dikunci sesuai data pokok sekolah. Pastikan penulisan <b>Nama Lengkap</b> sesuai dengan akta kelahiran / ijazah Anda.
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-secondary">NIS</label>
                                <input type="text" class="form-control bg-light fw-bold" value="{{ $siswa->nis }}" readonly>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label small fw-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control fw-bold"
                                       value="{{ old('nama', $siswa->nama) }}"
                                       placeholder="Masukkan nama lengkap sesuai dokumen resmi" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                       value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"
                                       placeholder="Contoh: Bogor">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                       value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Kelas / Rombel</label>
                                <input type="text" class="form-control bg-light" value="{{ $siswa->kelas->nama_kelas ?? '-' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Nomor HP / WhatsApp Siswa</label>
                                <input type="text" name="no_hp" class="form-control"
                                       value="{{ old('no_hp', $siswa->no_hp) }}"
                                       placeholder="Contoh: 081234567890">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Nama Orang Tua / Wali</label>
                                <input type="text" name="nama_ortu" class="form-control text-uppercase"
                                       value="{{ old('nama_ortu', $siswa->nama_ortu) }}"
                                       placeholder="Masukkan nama lengkap Ayah / Ibu / Wali">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Alamat Lengkap Domisili</label>
                                <textarea name="alamat" class="form-control" rows="2"
                                          placeholder="Contoh: Kp. Babakan RT 02/03, Desa Parungpanjang, Kab. Bogor">{{ old('alamat', $siswa->alamat) }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- UBAH PASSWORD (OPSIONAL) --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fas fa-key text-warning me-2"></i>Ubah Password Login <span class="text-muted fw-normal small">(Opsional)</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control"
                                       placeholder="Kosongkan jika tidak ingin mengganti">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Ulangi Password Baru</label>
                                <input type="password" name="password_baru_confirmation" class="form-control"
                                       placeholder="Ketik ulang password baru">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewGambarSiswa(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('previewFotoSiswa');
            const placeholder = document.getElementById('placeholderFotoSiswa');
            img.src = e.target.result;
            img.classList.remove('d-none');
            if (placeholder) {
                placeholder.classList.add('d-none');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection