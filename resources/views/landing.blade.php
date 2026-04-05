<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBAJA - Sistem Informasi Pengadaan Barang dan Jasa Provinsi Lampung</title>
    <meta name="description" content="Biro Pengadaan Barang dan Jasa Provinsi Lampung - Transparansi dan Monitoring Pengadaan Pemerintah">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #060b18;
            color: #e8edf5;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 30% 40%, rgba(0,212,255,0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 70% 60%, rgba(123,47,247,0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 90%, rgba(0,255,136,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Animated grid background */
        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,212,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,212,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(60px); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }

        .hero-logo {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            border-radius: 30px;
            overflow: hidden;
            border: 2px solid rgba(0,212,255,0.2);
            box-shadow: 0 0 40px rgba(0,212,255,0.15);
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-logo img { width: 100%; height: 100%; object-fit: contain; padding: 10px; }

        .hero-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 30px;
            background: rgba(0,212,255,0.08);
            border: 1px solid rgba(0,212,255,0.2);
            font-size: 0.75rem;
            font-weight: 600;
            color: #00d4ff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2ff7 50%, #00ff88 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero h2 {
            font-size: 1.3rem;
            font-weight: 400;
            color: #8892a4;
            margin-bottom: 15px;
        }

        .hero-subtitle {
            font-size: 1rem;
            color: #5a6478;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .btn-hero {
            padding: 14px 32px;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #00d4ff, #7b2ff7);
            color: #fff;
            box-shadow: 0 4px 20px rgba(0,212,255,0.3);
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,212,255,0.4);
        }

        .btn-hero-outline {
            background: transparent;
            border: 1px solid rgba(0,212,255,0.3);
            color: #00d4ff;
        }

        .btn-hero-outline:hover {
            background: rgba(0,212,255,0.08);
            border-color: #00d4ff;
        }

        /* Feature Cards */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-card {
            background: rgba(13, 21, 42, 0.6);
            border: 1px solid rgba(0,212,255,0.1);
            border-radius: 18px;
            padding: 28px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .feature-card:hover {
            border-color: rgba(0,212,255,0.3);
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,212,255,0.1);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 18px;
        }

        .feature-card:nth-child(1) .feature-icon { background: rgba(0,212,255,0.12); color: #00d4ff; }
        .feature-card:nth-child(2) .feature-icon { background: rgba(123,47,247,0.12); color: #7b2ff7; }
        .feature-card:nth-child(3) .feature-icon { background: rgba(0,255,136,0.12); color: #00ff88; }
        .feature-card:nth-child(4) .feature-icon { background: rgba(255,140,0,0.12); color: #ff8c00; }

        .feature-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 0.82rem;
            color: #8892a4;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            padding: 40px 20px;
            text-align: center;
            border-top: 1px solid rgba(0,212,255,0.08);
            margin-top: 80px;
        }

        .footer p {
            font-size: 0.8rem;
            color: #5a6478;
        }

        /* Animated particles */
        .particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(0,212,255,0.3);
            border-radius: 50%;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
            .hero h2 { font-size: 1rem; }
            .features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-logo">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/Lampung_coa.png/250px-Lampung_coa.png" alt="Logo Provinsi Lampung">
            </div>

            <span class="hero-badge">Pemerintah Provinsi Lampung</span>

            <h1>SIBAJA</h1>
            <h2>Sistem Informasi Pengadaan Barang dan Jasa</h2>

            <p class="hero-subtitle">
                Platform monitoring dan transparansi pengadaan barang dan jasa
                Pemerintah Provinsi Lampung. Menyajikan data RUP, Tender, Non Tender,
                E-Purchasing, dan Realisasi secara real-time.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('dashboard') }}" class="btn-hero btn-hero-primary">
                    <i class="fas fa-chart-pie"></i> Lihat Dashboard
                </a>
                <a href="{{ route('login') }}" class="btn-hero btn-hero-outline">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>

            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-gavel"></i></div>
                    <h3>Tender & Non Tender</h3>
                    <p>Monitoring pengumuman, kontrak, dan penyelesaian proses tender serta non tender secara transparan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shopping-cart"></i></div>
                    <h3>E-Purchasing</h3>
                    <p>Data e-katalog V5 dan V6 untuk pembelian barang dan jasa melalui sistem elektronik.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-contract"></i></div>
                    <h3>RUP</h3>
                    <p>Rencana Umum Pengadaan - paket penyedia dan swakelola yang terumumkan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-check-double"></i></div>
                    <h3>Realisasi</h3>
                    <p>Tracking realisasi pengadaan swakelola dan non tender untuk akuntabilitas.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Biro Pengadaan Barang dan Jasa - Pemerintah Provinsi Lampung</p>
        <p style="margin-top:5px">SIBAJA v1.0 - Data bersumber dari LKPP (INAPROC)</p>
    </footer>

    <script>
        // Create floating particles
        const container = document.getElementById('particles');
        for (let i = 0; i < 30; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.animationDuration = (Math.random() * 10 + 8) + 's';
            p.style.animationDelay = (Math.random() * 10) + 's';
            p.style.width = (Math.random() * 3 + 1) + 'px';
            p.style.height = p.style.width;
            container.appendChild(p);
        }
    </script>
</body>
</html>
