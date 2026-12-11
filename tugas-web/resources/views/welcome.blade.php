<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BuildPro - Company Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .project-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .project-card {
            transition: transform 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background:#173b57">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                BUILDPRO CONSTRUCTION
            </a>

            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">
                Login Admin
            </a>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="py-5 text-white"
        style="background:linear-gradient(120deg,#173b57,#34799a)">

        <div class="container py-5">

            <span class="fw-bold text-uppercase">
                Membangun dengan kualitas dan kepercayaan
            </span>

            <h1 class="display-4 fw-bold mt-2">
                Solusi Pembangunan Proyek yang Terencana dan Terpercaya.
            </h1>

            <p class="lead col-lg-8">
                Kami menghadirkan layanan pembangunan dan pengelolaan proyek
                dengan mengutamakan kualitas pekerjaan, ketepatan waktu,
                keselamatan, dan kepuasan klien.
            </p>

            <a href="#proyek" class="btn btn-light rounded-pill px-4">
                Lihat Proyek Kami
            </a>

        </div>
    </header>

    <!-- TENTANG PERUSAHAAN -->
    <section class="container py-5">

        <div class="row g-4">

            <div class="col-md-4">
                <h4 class="fw-bold">Tentang Perusahaan</h4>
                <p>
                    BuildPro adalah contoh perusahaan di bidang kontraktor
                    dan pembangunan yang berkomitmen memberikan hasil
                    pekerjaan berkualitas.
                </p>
            </div>

            <div class="col-md-4">
                <h4 class="fw-bold">Visi</h4>
                <p>
                    Menjadi mitra pembangunan yang profesional,
                    terpercaya, dan berorientasi pada kualitas.
                </p>
            </div>

            <div class="col-md-4">
                <h4 class="fw-bold">Layanan</h4>
                <p>
                    Pembangunan gedung, renovasi, pekerjaan konstruksi,
                    dan pengelolaan proyek.
                </p>
            </div>

        </div>
    </section>

    <!-- PORTOFOLIO PROYEK -->
    <section id="proyek" class="bg-light py-5">

        <div class="container">

            <h2 class="fw-bold mb-4">Portofolio Proyek</h2>

            <div class="row g-4">

                <!-- GAMBAR MANUAL 1 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/01_Gedung_Perusahaan.png') }}"
                             class="project-img"
                             alt="Gedung Perusahaan">

                        <div class="card-body">
                            <h5 class="fw-bold">Gedung Perusahaan</h5>
                            <p class="text-muted">
                                Proyek pembangunan gedung perusahaan modern.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GAMBAR MANUAL 2 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/02_Pembangunan_Gedung.png') }}"
                             class="project-img"
                             alt="Pembangunan Gedung">

                        <div class="card-body">
                            <h5 class="fw-bold">Pembangunan Gedung</h5>
                            <p class="text-muted">
                                Dokumentasi pekerjaan pembangunan gedung.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GAMBAR MANUAL 3 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/03_Pengawas_Proyek.png') }}"
                             class="project-img"
                             alt="Pengawas Proyek">

                        <div class="card-body">
                            <h5 class="fw-bold">Pengawas Proyek</h5>
                            <p class="text-muted">
                                Pengawasan dan perencanaan pekerjaan konstruksi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GAMBAR MANUAL 4 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/04_Perlatan_Konstruksi.png') }}"
                             class="project-img"
                             alt="Peralatan Konstruksi">

                        <div class="card-body">
                            <h5 class="fw-bold">Peralatan Konstruksi</h5>
                            <p class="text-muted">
                                Peralatan pendukung pekerjaan pembangunan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GAMBAR MANUAL 5 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/05_Pembangunan_Jalan.png') }}"
                             class="project-img"
                             alt="Pembangunan Jalan">

                        <div class="card-body">
                            <h5 class="fw-bold">Pembangunan Jalan</h5>
                            <p class="text-muted">
                                Proyek pembangunan dan perbaikan infrastruktur jalan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GAMBAR MANUAL 6 -->
                <div class="col-md-4">
                    <div class="card project-card h-100 shadow-sm border-0">
                        <img src="{{ asset('assets/images/06_Perumahan.png') }}"
                             class="project-img"
                             alt="Pembangunan Perumahan">

                        <div class="card-body">
                            <h5 class="fw-bold">Pembangunan Perumahan</h5>
                            <p class="text-muted">
                                Proyek pembangunan kawasan perumahan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- DATA PROYEK DARI DATABASE -->
                @foreach($projects as $project)

                    <div class="col-md-4">

                        <div class="card project-card h-100 shadow-sm border-0">

                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     class="project-img"
                                     alt="{{ $project->name }}">
                            @endif

                            <div class="card-body">

                                <span class="badge text-bg-primary">
                                    {{ $project->status }}
                                </span>

                                <h5 class="mt-2 fw-bold">
                                    {{ $project->name }}
                                </h5>

                                <p class="text-muted mb-1">
                                    {{ $project->location }}
                                </p>

                                <small>
                                    Klien: {{ $project->client }}
                                </small>

                                <p class="mt-2">
                                    {{ $project->description }}
                                </p>

                            </div>
                        </div>

                    </div>

                @endforeach

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-white text-center p-4"
        style="background:#173b57">

        © {{ date('Y') }} BuildPro Construction - Company Profile

    </footer>

</body>
</html>