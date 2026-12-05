
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPAS - Sistem Informasi Analisis Penyebaran Sampah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #26352d;
            background: #f7faf8;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #12623b;
            font-size: 25px;
            font-weight: bold;
        }

        .logo-icon {
            background: #159957;
            color: white;
            padding: 10px;
            border-radius: 12px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #405248;
            font-weight: 600;
        }

        .btn-login {
            background: #16834e;
            color: white !important;
            padding: 11px 24px;
            border-radius: 8px;
        }

        .hero {
            padding: 90px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            background: linear-gradient(120deg, #e8f7ed, #f8fcf9);
        }

        .hero-content {
            max-width: 620px;
        }

        .hero-label {
            display: inline-block;
            color: #16834e;
            background: #d8f2e2;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 22px;
            color: #174c32;
        }

        .hero h1 span {
            color: #16965a;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #617168;
            margin-bottom: 30px;
        }

        .btn-main {
            display: inline-block;
            background: #16834e;
            color: white;
            text-decoration: none;
            padding: 15px 28px;
            border-radius: 9px;
            font-weight: bold;
        }

        .hero-visual {
            width: 390px;
            height: 330px;
            background: #16834e;
            border-radius: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 110px;
            box-shadow: 0 20px 45px rgba(22,131,78,0.2);
        }

        .section {
            padding: 75px 8%;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            color: #174c32;
            margin-bottom: 15px;
        }

        .section-desc {
            max-width: 700px;
            margin: 0 auto 40px;
            color: #68776e;
            line-height: 1.7;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            text-align: left;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .feature-icon {
            font-size: 38px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            color: #17633d;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #718078;
            line-height: 1.7;
        }

        .about {
            background: #eaf5ed;
        }

        footer {
            padding: 28px 8%;
            background: #124d30;
            color: white;
            text-align: center;
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-wrap: wrap;
                gap: 18px;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding: 60px 6%;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-visual {
                width: 100%;
                max-width: 350px;
                height: 250px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            <span class="logo-icon">♻</span>
            <span>SIPAS</span>
        </div>

        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="{{ route('login') }}" class="btn-login">Login</a>
        </div>
    </nav>

    <section class="hero" id="beranda">
        <div class="hero-content">
            <span class="hero-label">Waste Data Analytics</span>

            <h1>
                Sistem Informasi
                <span>Analisis Penyebaran Sampah</span>
            </h1>

            <p>
                SIPAS merupakan sistem informasi berbasis web
                yang digunakan untuk mengelola data sampah,
                memantau persebaran lokasi sampah, serta
                melakukan analisis pengelompokan menggunakan
                algoritma K-Means.
            </p>

            <a href="{{ route('login') }}" class="btn-main">
                Mulai Sekarang →
            </a>
        </div>

        <div class="hero-visual">
            ♻
        </div>
    </section>

    <section class="section about" id="tentang">
        <h2>Tentang SIPAS</h2>

        <p class="section-desc">
            SIPAS (Sistem Informasi Analisis Penyebaran Sampah)
            dikembangkan untuk membantu pengelolaan informasi
            data sampah melalui teknologi berbasis web.
            Sistem ini menyediakan informasi lokasi dan volume
            sampah serta membantu proses analisis persebaran
            sampah di wilayah DKI Jakarta.
        </p>
    </section>

    <section class="section" id="fitur">
        <h2>Fitur Utama SIPAS</h2>

        <p class="section-desc">
            Berbagai fitur untuk mendukung pengelolaan dan
            analisis data persebaran sampah.
        </p>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Pengelolaan Data Sampah</h3>
                <p>
                    Mengelola informasi dataset sampah,
                    jenis sampah, volume, dan lokasi
                    pengamatan secara terstruktur.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📍</div>
                <h3>Peta Persebaran Sampah</h3>
                <p>
                    Menampilkan persebaran lokasi sampah
                    melalui peta digital berdasarkan
                    koordinat geografis.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Analisis K-Means</h3>
                <p>
                    Melakukan pengelompokan data lokasi
                    sampah berdasarkan variabel koordinat
                    dan volume sampah menggunakan algoritma
                    K-Means.
                </p>
            </div>

        </div>
    </section>

    <footer>
        <strong>SIPAS</strong>
        <p>Sistem Informasi Analisis Penyebaran Sampah</p>
        <p>© 2026 SIPAS. All Rights Reserved.</p>
    </footer>

</body>
</html>
