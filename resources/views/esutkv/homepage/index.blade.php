
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>eSUTKV | Sistem Pengurusan Sukan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: #ffffff;
            padding: 18px 7%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #334155;
        }

        .nav-link {
            color: #334155;
            font-weight: 600;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: #8c9bb2;
        }

        .btn-login {
            background: linear-gradient(100deg, rgba(105, 85, 245, .95), rgba(105, 85, 245, .68));
            color: white;
            border-radius: 8px;
            padding: 10px 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-login:hover {
            background: linear-gradient(100deg, rgba(105, 85, 245, .95), rgba(105, 85, 245, .68));
            color: white;
        }

        /* HERO */
        .hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            color: white;
            padding: 80px 8%;
            background:
                linear-gradient(rgba(15, 23, 42, 0.78),
                rgba(15, 23, 42, 0.78)),
                url('https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=1600')
                center/cover;
        }

        .hero-content {
            max-width: 700px;
        }

        .hero-label {
            display: inline-block;
            background: linear-gradient(100deg, rgba(105, 85, 245, .95), rgba(105, 85, 245, .68));
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: bold;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #e2e8f0;
            margin-bottom: 30px;
        }

        .btn-hero {
            display: inline-block;
            background: linear-gradient(100deg, rgba(105, 85, 245, .95), rgba(105, 85, 245, .68));
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-hero:hover {
            background: #15803d;
            color: white;
        }

        /* SECTION */
        .section {
            padding: 75px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
        }

        .section-title p {
            color: #64748b;
            margin-top: 10px;
        }

        /* INFO CARD */
        .info-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            height: 100%;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .info-icon {
            width: 55px;
            height: 55px;
            background: #dcfce7;
            color: #8c9bb2;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .info-card h5 {
            font-weight: bold;
            margin-bottom: 12px;
        }

        .info-card p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* RUMAH SUKAN */
        .house-card {
            padding: 25px;
            border-radius: 12px;
            color: white;
            text-align: center;
            font-weight: bold;
        }

        .house-red { background: #dc2626; }
        .house-blue { background: #2563eb; }
        .house-yellow { background: #ca8a04; }
        .house-green { background: #15803d; }

        .house-card i {
            font-size: 35px;
            display: block;
            margin-bottom: 12px;
        }

        /* CTA */
        .cta {
            background: linear-gradient(100deg, rgba(105, 85, 245, .95), rgba(105, 85, 245, .68));
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .cta h2 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .cta p {
            color: #dcfce7;
            margin-bottom: 25px;
        }

        .btn-cta {
            display: inline-block;
            background: white;
            color:  #64748b;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        /* FOOTER */
        footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 25px;
            font-size: 14px;
        }

        @media(max-width: 768px) {
            .hero {
                min-height: 480px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .section {
                padding: 55px 6%;
            }

            .navbar {
                padding: 15px 5%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg sticky-top">

        <div class="container-fluid">

            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-trophy-fill"></i>
                eSUTKV
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuNavbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menuNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="#utama">Utama</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#pengenalan">Pengenalan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#rumah-sukan">Rumah Sukan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#modul">Modul</a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Log Masuk
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- HERO SECTION -->
    <section class="hero" id="utama">

        <div class="hero-content">

            <span class="hero-label">
                SISTEM PENGURUSAN SUKAN
            </span>

            <h1>
                eSUTKV
                <br>
                Pengurusan Sukan Lebih Sistematik
            </h1>

            <p>
                Platform digital untuk mengurus acara sukan,
                merekod keputusan pertandingan dan memaparkan
                pungutan mata rumah sukan secara sistematik.
            </p>

            <a href="{{ route('login') }}" class="btn-hero">
                Akses Sistem
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- PENGENALAN -->
    <section class="section" id="pengenalan">

        <div class="section-title">

            <h2>Mengenai eSUTKV</h2>

            <p>
                Pengurusan aktiviti sukan dalam satu platform digital.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <h5>Pengurusan Acara</h5>

                    <p>
                        Mengurus maklumat acara sukan dan
                        merekod keputusan pertandingan.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Pengurusan Peserta</h5>

                    <p>
                        Menyimpan dan mengurus maklumat peserta
                        mengikut rumah sukan masing-masing.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>

                    <h5>Pungutan Mata</h5>

                    <p>
                        Mengira pungutan mata rumah sukan
                        berdasarkan keputusan setiap acara.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- RUMAH SUKAN -->
    <section class="section bg-white" id="rumah-sukan">

        <div class="section-title">

            <h2>Rumah Sukan</h2>

            <p>
                Empat rumah sukan yang mengambil bahagian
                dalam pertandingan.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="house-card house-red">
                    <i class="bi bi-shield-fill"></i>
                    RUMAH ALPHA
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="house-card house-blue">
                    <i class="bi bi-shield-fill"></i>
                    RUMAH BETA
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="house-card house-green">
                    <i class="bi bi-shield-fill"></i>
                    RUMAH GAMMA=
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="house-card house-yellow">
                    <i class="bi bi-shield-fill"></i>
                    RUMAH SIGMA
                </div>
            </div>

        </div>

    </section>


    <!-- MODUL -->
    <section class="section" id="modul">

        <div class="section-title">

            <h2>Modul Sistem</h2>

            <p>
                Kemudahan utama yang disediakan dalam eSUTKV.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-flag"></i>
                    </div>

                    <h5>Sukantara</h5>

                    <p>
                        Merekod pungutan mata setiap rumah sukan
                        berdasarkan penyertaan dalam acara Sukantara.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-award"></i>
                    </div>

                    <h5>Kejohanan</h5>

                    <p>
                        Merekod keputusan atlet berdasarkan
                        kedudukan dan pencapaian pingat.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="info-card">

                    <div class="info-icon">
                        <i class="bi bi-stopwatch"></i>
                    </div>

                    <h5>Merentas Desa</h5>

                    <p>
                        Merekod 20 atlet terawal dan pungutan mata
                        peserta yang menamatkan larian dalam masa ditetapkan.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->
    <section class="cta">

        <h2>Bersedia Menggunakan eSUTKV?</h2>

        <p>
            Log masuk untuk mengakses fungsi pengurusan sukan.
        </p>

        <a href="{{ route('login') }}" class="btn-cta">
            Log Masuk Sekarang
            <i class="bi bi-arrow-right"></i>
        </a>

    </section>


    <!-- FOOTER -->
    <footer>

        <p class="mb-1">
            <strong>eSUTKV</strong> - Sistem Pengurusan Sukan
        </p>

        <p class="mb-0">
            &copy; {{ date('Y') }} Hak Cipta Terpelihara.
        </p>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
