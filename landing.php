<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasKita - Aplikasi Manajemen Kas Sekolah</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #850a0a 0%, #e70a0a 100%);
            color: white;
            border-radius: 20px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>');
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translateX(-100%) translateY(-100%) rotate(0deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: #850a0a;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .feature {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3em;
            margin-bottom: 20px;
            color: #850a0a;
        }

        .feature h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }

        .feature p {
            color: #666;
            line-height: 1.6;
        }

        .about-section {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 50px;
        }

        .about-section h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .about-section p {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.1em;
            color: #666;
            line-height: 1.8;
        }

        /* FOOTER BARU */
        .footer {
            text-align: center;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .footer a {
            color: #850a0a;
            font-weight: bold;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .footer .social p {
            margin: 8px 0;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>💰 KasKita</h1>
                <p>Sistem Manajemen Kas Sekolah Modern untuk Administrasi yang Lebih Efisien dan Transparan</p>
                <a href="login.php" class="cta-button">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke KasKita
                </a>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="feature">
                <div class="feature-icon">📊</div>
                <h3>Transaksi Kas Real-time</h3>
                <p>Catat pemasukan dan pengeluaran kas sekolah secara real-time dengan kategori yang jelas. Pantau saldo kas kapan saja dengan mudah.</p>
            </div>

            <div class="feature">
                <div class="feature-icon">👥</div>
                <h3>Manajemen Siswa & Tunggakan</h3>
                <p>Kelola data siswa dan pantau tunggakan pembayaran kas secara sistematis. Mudah melacak siapa yang sudah membayar.</p>
            </div>

            <div class="feature">
                <div class="feature-icon">📈</div>
                <h3>Rekap Bulanan Otomatis</h3>
                <p>Dapatkan laporan rekap bulanan secara otomatis. Analisis keuangan sekolah dengan data akurat dan terstruktur.</p>
            </div>

            <div class="feature">
                <div class="feature-icon">🔐</div>
                <h3>Aman & Terproteksi</h3>
                <p>Sistem login yang aman untuk melindungi data keuangan sekolah. Hanya admin yang berwenang yang dapat mengakses.</p>
            </div>

            <div class="feature">
                <div class="feature-icon">📱</div>
                <h3>Interface Modern</h3>
                <p>Desain antarmuka yang modern dan responsive. Mudah digunakan di berbagai perangkat, mulai dari desktop hingga mobile.</p>
            </div>

            <div class="feature">
                <div class="feature-icon">⚡</div>
                <h3>Cepat & Efisien</h3>
                <p>Proses-input data yang cepat dan akurat. Mengurangi kesalahan manusia dalam pengelolaan keuangan sekolah.</p>
            </div>
        </section>

        <!-- About Section -->
        <section class="about-section">
            <h2>Tentang KasKita</h2>
            <p>KasKita adalah solusi manajemen kas sekolah yang dirancang khusus untuk memudahkan administrasi keuangan di lingkungan pendidikan. Dengan fitur-fitur canggih dan interface yang user-friendly, KasKita membantu sekolah mengelola pemasukan dan pengeluaran kas secara transparan dan efisien.</p>
            <br>
            <p>Aplikasi ini cocok digunakan oleh bendahara sekolah, kepala sekolah, dan staf administrasi untuk melacak semua transaksi kas, mengelola data siswa, serta menghasilkan laporan keuangan yang akurat. KasKita hadir untuk membawa transformasi digital dalam pengelolaan keuangan sekolah modern.</p>
        </section>

        <!-- Footer Baru -->
        <footer class="footer">
            <p>&copy; 2025 KasKita - Aplikasi Manajemen Kas Sekolah.</p>

            <div class="social">
                <p>📞 WhatsApp: 
                    <a href="https://wa.me/6281234567890" target="_blank">+62 851-9814-3940</a>
                </p>

                <p>📷 Instagram: 
                    <a href="https://instagram.com/akun_anda" target="_blank">@snttiaramelia</a>
                </p>

            
            </div>
        </footer>

    </div>
</body>
</html>
