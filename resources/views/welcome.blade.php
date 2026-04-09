@extends('layouts.base-home')

@section('title', 'Home | ' . config('app.name'))

@section('app-name')
<div class="navbar-nav align-items-center">
    <div class="nav-item d-flex align-items-center text-uppercase fw-bold">
        APIK
    </div>
</div>
@endsection

@section('content')
<div class="layout-wrapper layout-content-navbar layout-without-menu">
    <div class="layout-container">
        <!-- Layout container -->
        <div class="layout-page">
            <div class="content-wrapper">
                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row mb-5">
                        <div class="col-md">
                            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                                <ol class="carousel-indicators">
                                    <li data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true"></li>
                                    <li data-bs-target="#carouselExample" data-bs-slide-to="1"></li>
                                    <li data-bs-target="#carouselExample" data-bs-slide-to="2"></li>
                                </ol>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img class="d-block w-100" src="{{ asset('img/carousel/01.webp') }}" alt="Integrasi APIK">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h3>Selamat Datang di APIK</h3>
                                            <p>Platform integrasi untuk mempermudah manajemen kegiatan akademik dan administratif mahasiswa TI FT ULM.</p>
                                        </div>
                                    </div>

                                    <div class="carousel-item">
                                        <img class="d-block w-100" src="{{ asset('img/carousel/02.webp') }}" alt="Sistem Informasi PKL">
                                        {{-- <div class="carousel-caption d-none d-md-block">
                                            <h3>Sistem Informasi PKL</h3>
                                            <p>Proses pendaftaran, unggah surat balasan instansi, serta penentuan dosen pembimbing dan penguji kini dapat dilakukan secara mandiri dan terpantau.</p>
                                        </div> --}}
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block w-100" src="{{ asset('img/carousel/03.webp') }}" alt="Sistem Informasi Skripsi">
                                        {{-- <div class="carousel-caption d-none d-md-block">
                                            <h3>Monitoring Tugas Akhir</h3>
                                            <p>Mahasiswa dapat mengajukan judul, memilih pembimbing, serta memantau jadwal seminar dan progres bimbingan secara transparan melalui sistem.</p>
                                        </div> --}}
                                    </div>
                                </div>

                                <a class="carousel-control-prev" href="#carouselExample" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExample" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <h5 class="pb-1 mb-4">Layanan Aplikasi</h5>
                    <div class="row mb-5 application-card">
                        @if (auth()->user()->isAdmin())
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="card-title">Pengaturan Data</h5>
                                    <h6 class="card-subtitle text-muted">Master Data & Konfigurasi</h6>
                                </div>
                                <img class="w-100 h-px-200 object-fit-cover"
                                src="{{ asset('img/elements/4.jpg') }}"/>                                <div class="card-body">
                                    <p class="card-text">
                                        Kelola basis data mahasiswa, daftar dosen, serta pengaturan periode akademik untuk memastikan sinkronisasi informasi sistem.
                                    </p>
                                    <a href="{{ route('data.dashboard.index') }}" class="btn btn-outline-primary w-100">
                                        Masuk ke Aplikasi
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="card-title">Sistem Informasi PKL</h5>
                                        <h6 class="card-subtitle text-muted">Manajemen Magang Mahasiswa</h6>
                                    </div>
                                    <img class="w-100 h-px-200 object-fit-cover"
                                        src="{{ asset('img/elements/19.jpg') }}"/>
                                    <div class="card-body">
                                        <p class="card-text">
                                            Layanan pendaftaran Praktik Kerja Lapangan, penentuan dosen pembimbing, hingga proses unggah berkas balasan instansi.
                                        </p>
                                        <a href="{{ route('pkl.dashboard.index') }}" class="btn btn-outline-primary w-100">
                                            Masuk ke Aplikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="card-title">Sistem Informasi Skripsi</h5>
                                        <h6 class="card-subtitle text-muted">Tugas Akhir Mahasiswa</h6>
                                    </div>
                                    <img class="w-100 h-px-200 object-fit-cover"
                                        src="{{ asset('img/elements/5.jpg') }}"/>
                                    <div class="card-body">
                                        <p class="card-text">
                                            Digunakan untuk mahasiswa mengajukan judul, memilih dosen pembimbing, serta mengunggah dokumen skripsi.
                                        </p>
                                        <a href="{{ route('ta.dashboard.index') }}" class="btn btn-outline-primary w-100">
                                            Masuk ke Aplikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="card-title">Nonton Seminar</h5>
                                        <h6 class="card-subtitle text-muted">Presensi Peserta Seminar</h6>
                                    </div>
                                    <img class="w-100 h-px-200 object-fit-cover"
                                        src="{{ asset('img/elements/7.jpg') }}"/>
                                    <div class="card-body">
                                        <p class="card-text">
                                            Informasi jadwal seminar mahasiswa dan sistem pendaftaran bagi peserta yang ingin memenuhi syarat kehadiran seminar.
                                        </p>
                                        <a href="{{ route('nonton.index') }}" class="btn btn-outline-primary w-100">
                                            Masuk ke Aplikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="card-title">Sertifikasi</h5>
                                        <h6 class="card-subtitle text-muted">Validasi Kompetensi</h6>
                                    </div>
                                    <img class="w-100 h-px-200 object-fit-cover"
                                        src="{{ asset('img/elements/1.jpg') }}"/>
                                    <div class="card-body">
                                        <p class="card-text">
                                            Pusat pengelolaan sertifikasi keahlian mahasiswa untuk mendukung profil lulusan yang kompeten di bidang teknologi informasi.
                                        </p>
                                        <a href="{{ route('sertifikasi.dashboard.index') }}" class="btn btn-outline-primary w-100">
                                            Masuk ke Aplikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="pb-1 mb-4">Dosen</h5>
                    <div class="row mb-5 lecturer-card">
                        @foreach ($lecturers as $lecturer)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <img class="card-img-top object-fit-cover h-px-200"
                                    src="{{ $lecturer->user->image_profile }}" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $lecturer->user->full_name }}</h5>
                                    <p class="card-text">
                                        <h6 class="text-muted">{{ $lecturer->user->email }}</h6>
                                        @foreach ($lecturer->areas as $area)
                                        <span class="badge bg-primary me-1 text-uppercase text-xs">
                                            {{ $area->name }}
                                        </span>
                                        @endforeach
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<style>
  /* Overlay gelap transparan untuk teks agar terbaca jelas */
  .carousel-caption {
    background: rgba(0, 0, 0, 0.7);
    border-radius: 12px;
    padding: 25px;
    bottom: 50px;
    max-width: 75%;
    margin: 0 auto;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .carousel-caption h3 {
    color: #ffca28; /* Warna kuning agar kontras */
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
  }

  .carousel-caption p {
    color: #ffffff;
    font-size: 1rem;
    line-height: 1.5;
    font-weight: 400;
  }

  .carousel-item img {
    height: 600px !important;
    object-fit: cover;
  }
</style>
<script>
    $(document).ready(function () {

        document.querySelector('.application-card').scrollIntoView({
            behavior: 'smooth'
        });
    })

</script>
@endsection
