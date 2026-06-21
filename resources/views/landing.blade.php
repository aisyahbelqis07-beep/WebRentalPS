<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Playstation Belqis – Sewa PS Harian & Mingguan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            margin: 0;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            background: rgba(15, 12, 41, 0.97);
            backdrop-filter: blur(10px);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: #6558f5;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
        }

        .brand-text {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, .7) !important;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 14px !important;
            border-radius: 7px;
            transition: background .15s, color .15s;
            text-decoration: none;
        }

        .nav-link-custom:hover {
            color: #fff !important;
            background: rgba(255, 255, 255, .08);
        }

        .btn-login {
            background: #6558f5;
            color: #fff !important;
            font-size: 13.5px;
            font-weight: 500;
            padding: 7px 18px !important;
            border-radius: 8px;
            border: none;
            transition: background .15s;
        }

        .btn-login:hover {
            background: #4d43d4;
            color: #fff !important;
        }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, #0f0c29 0%, #1a1060 50%, #0f0c29 100%);
            min-height: 88vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 60px 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(101, 88, 245, .25) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(101, 88, 245, .2);
            border: 1px solid rgba(101, 88, 245, .4);
            color: #a89ff8;
            font-size: 12.5px;
            font-weight: 500;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 22px;
        }

        .hero-title {
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .hero-title .accent {
            color: #a89ff8;
        }

        .hero-desc {
            font-size: 16px;
            color: rgba(255, 255, 255, .65);
            line-height: 1.7;
            margin-bottom: 32px;
            max-width: 480px;
        }

        .btn-hero-primary {
            background: #6558f5;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px 28px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .15s, transform .15s;
        }

        .btn-hero-primary:hover {
            background: #4d43d4;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-hero-secondary {
            background: transparent;
            color: rgba(255, 255, 255, .8);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 10px;
            padding: 13px 24px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .15s;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            margin-top: 40px;
        }

        .hero-stat-num {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
        }

        .hero-stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, .5);
            margin-top: 2px;
        }

        .hero-img-wrap {
            position: relative;
        }

        .hero-img-wrap img {
            border-radius: 16px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, .5);
            width: 100%;
        }

        .hero-float-card {
            position: absolute;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 12px;
            padding: 10px 16px;
            color: #fff;
            font-size: 12.5px;
        }

        .hero-float-card.top-card {
            top: -16px;
            left: -20px;
        }

        .hero-float-card.bottom-card {
            bottom: -16px;
            right: -20px;
        }

        /* ── FEATURES ── */
        .features-section {
            padding: 80px 0;
            background: #f8f9ff;
        }

        .section-tag {
            display: inline-block;
            background: #eeecff;
            color: #6558f5;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .section-title {
            font-size: clamp(22px, 4vw, 32px);
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }

        .section-sub {
            font-size: 15px;
            color: #8b8fa8;
            max-width: 500px;
            line-height: 1.6;
        }

        .feat-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 24px;
            height: 100%;
            transition: box-shadow .2s, transform .2s;
        }

        .feat-card:hover {
            box-shadow: 0 8px 30px rgba(101, 88, 245, .1);
            transform: translateY(-3px);
        }

        .feat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .feat-title {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .feat-desc {
            font-size: 13.5px;
            color: #8b8fa8;
            line-height: 1.6;
        }

        /* ── PRODUK ── */
        .produk-section {
            padding: 80px 0;
            background: #fff;
        }

        .ps-card {
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
            transition: box-shadow .2s, transform .2s;
            height: 100%;
        }

        .ps-card:hover {
            box-shadow: 0 8px 30px rgba(101, 88, 245, .12);
            transform: translateY(-3px);
        }

        .ps-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            background: #f4f6fa;
        }

        .ps-card-body {
            padding: 16px 18px;
        }

        .ps-type-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 5px;
            background: #eeecff;
            color: #6558f5;
            margin-bottom: 8px;
        }

        .ps-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .ps-price {
            font-size: 18px;
            font-weight: 700;
            color: #6558f5;
        }

        .ps-price-sub {
            font-size: 11px;
            color: #adb0c0;
            margin-bottom: 12px;
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 5px;
            margin-bottom: 14px;
        }

        .status-dot .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-dot.available {
            background: #e6f7ed;
            color: #27a85a;
        }

        .status-dot.available .dot {
            background: #27a85a;
        }

        .status-dot.rented {
            background: #fef0ee;
            color: #e05c42;
        }

        .status-dot.rented .dot {
            background: #e05c42;
        }

        .status-dot.maintenance {
            background: #fef6e4;
            color: #c98a00;
        }

        .status-dot.maintenance .dot {
            background: #c98a00;
        }

        .btn-sewa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #6558f5;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 0;
            width: 100%;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
        }

        .btn-sewa:hover {
            background: #4d43d4;
            color: #fff;
        }

        .btn-sewa.disabled-btn {
            background: #e8eaf0;
            color: #adb0c0;
            cursor: not-allowed;
        }

        /* ── CARA RENTAL ── */
        .cara-section {
            padding: 80px 0;
            background: #f8f9ff;
        }

        .step-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 28px 24px;
            text-align: center;
            height: 100%;
            position: relative;
        }

        .step-num {
            width: 40px;
            height: 40px;
            background: #6558f5;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            margin: 0 auto 16px;
        }

        .step-icon {
            font-size: 32px;
            margin-bottom: 12px;
            color: #6558f5;
        }

        .step-title {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .step-desc {
            font-size: 13px;
            color: #8b8fa8;
            line-height: 1.6;
        }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, #1a1060 0%, #6558f5 100%);
            padding: 70px 0;
            text-align: center;
        }

        .cta-title {
            font-size: 32px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 12px;
        }

        .cta-sub {
            font-size: 15px;
            color: rgba(255, 255, 255, .7);
            margin-bottom: 28px;
        }

        .btn-cta-wa {
            background: #25D366;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px 28px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            transition: background .15s, transform .15s;
        }

        .btn-cta-wa:hover {
            background: #1eb059;
            color: #fff;
            transform: translateY(-2px);
        }

        /* ── FOOTER ── */
        footer {
            background: #0f0c29;
            padding: 50px 0 24px;
        }

        .footer-brand {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }

        .footer-desc {
            font-size: 13px;
            color: rgba(255, 255, 255, .45);
            line-height: 1.7;
            max-width: 260px;
        }

        .footer-heading {
            font-size: 12.5px;
            font-weight: 600;
            color: rgba(255, 255, 255, .5);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .footer-link {
            display: block;
            font-size: 13.5px;
            color: rgba(255, 255, 255, .55);
            text-decoration: none;
            margin-bottom: 8px;
            transition: color .15s;
        }

        .footer-link:hover {
            color: #a89ff8;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, .08);
            margin: 30px 0 20px;
        }

        .footer-copy {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .3);
        }

        .badge-wa {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(37, 211, 102, .15);
            border: 1px solid rgba(37, 211, 102, .3);
            color: #4ade80;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 6px;
            margin-top: 8px;
        }
    </style>
</head>

<body>

    {{-- ══════════════════════════ NAVBAR ══════════════════════════ --}}
    <nav class="navbar-custom">
        <div class="container d-flex align-items-center justify-content-between">

            <a href="/" class="navbar-brand-custom">
                <div class="brand-icon"><i class="ti ti-device-gamepad-2"></i></div>
                <span class="brand-text">GameStation by Bq

                </span>
            </a>

            <div class="d-none d-md-flex align-items-center gap-1">
                <a href="#" class="nav-link-custom">Beranda</a>
                <a href="#produk" class="nav-link-custom">Unit PS</a>
                <a href="#cara-rental" class="nav-link-custom">Cara Rental</a>
                <a href="#kontak" class="nav-link-custom">Kontak</a>
            </div>



        </div>
    </nav>


    {{-- ══════════════════════════ HERO ══════════════════════════ --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="ti ti-sparkles" style="font-size:14px;"></i>
                        #1 Rental PS Terpercaya di Kota
                    </div>

                    <h1 class="hero-title">
                        Sewa Playstation,<br>
                        <span class="accent">Langsung Diantar</span><br>
                        ke Rumah Kamu
                    </h1>

                    <p class="hero-desc">
                        Nikmati gaming tanpa harus beli. Sewa PS3, PS4, atau PS5
                        dengan harga terjangkau, proses mudah, dan diantar dalam
                        1–3 jam ke alamat kamu.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#produk" class="btn-hero-primary">
                            <i class="ti ti-device-gamepad-2" style="font-size:18px;"></i>
                            Lihat Unit Tersedia
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn-hero-secondary">
                            <i class="ti ti-brand-whatsapp" style="font-size:18px;"></i>
                            Hubungi Admin
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <div class="hero-stat-num">{{ $playstations->count() }}+</div>
                            <div class="hero-stat-label">Unit Tersedia</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">500+</div>
                            <div class="hero-stat-label">Pelanggan Puas</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">2 Jam</div>
                            <div class="hero-stat-label">Estimasi Antar</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-img-wrap">
                        <div class="hero-float-card top-card">
                            <div style="font-size:11px; color:rgba(255,255,255,.6); margin-bottom:2px;">Status</div>
                            <div style="font-size:13px; font-weight:600; display:flex; align-items:center; gap:6px;">
                                <span
                                    style="width:8px;height:8px;background:#4ade80;border-radius:50%;display:inline-block;"></span>
                                {{ $playstations->where('status', 'Available')->count() }} Unit Siap Disewa
                            </div>
                        </div>
                        <img src="https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=700&auto=format&fit=crop"
                            alt="PlayStation"
                            style="border-radius:16px; width:100%; box-shadow: 0 30px 80px rgba(0,0,0,.5);">
                        <div class="hero-float-card bottom-card">
                            <div style="font-size:11px; color:rgba(255,255,255,.6); margin-bottom:2px;">Harga mulai dari
                            </div>
                            <div style="font-size:16px; font-weight:700;">Rp 30.000 <span
                                    style="font-size:11px; font-weight:400; color:rgba(255,255,255,.5);">/hari</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ══════════════════════════ KEUNGGULAN ══════════════════════════ --}}
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Kenapa Pilih Kami</span>
                <h2 class="section-title">Rental PS Paling Mudah & Terpercaya</h2>
                <p class="section-sub mx-auto">Pengalaman gaming terbaik tanpa ribet, langsung di rumah kamu.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feat-card">
                        <div class="feat-icon" style="background:#eeecff; color:#6558f5;"><i
                                class="ti ti-truck-delivery"></i></div>
                        <div class="feat-title">Antar ke Rumah</div>
                        <div class="feat-desc">Unit diantar langsung ke alamat kamu dalam 1–3 jam setelah konfirmasi
                            order.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feat-card">
                        <div class="feat-icon" style="background:#e6f7ed; color:#27a85a;"><i
                                class="ti ti-shield-check"></i></div>
                        <div class="feat-title">Unit Terawat</div>
                        <div class="feat-desc">Semua unit dicek dan dibersihkan sebelum dikirim. Garansi berfungsi
                            normal.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feat-card">
                        <div class="feat-icon" style="background:#fef0ee; color:#e05c42;"><i
                                class="ti ti-currency-dollar"></i></div>
                        <div class="feat-title">Harga Terjangkau</div>
                        <div class="feat-desc">Mulai Rp 30.000/hari. Ada paket mingguan lebih hemat hingga 30%.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feat-card">
                        <div class="feat-icon" style="background:#fef6e4; color:#c98a00;"><i class="ti ti-headset"></i>
                        </div>
                        <div class="feat-title">Support 24 Jam</div>
                        <div class="feat-desc">Admin siap membantu via WhatsApp kapan saja ada kendala selama masa
                            sewa.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ══════════════════════════ PRODUK ══════════════════════════ --}}
    <section id="produk" class="produk-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Unit Kami</span>
                <h2 class="section-title">Pilih Unit Playstation</h2>
                <p class="section-sub mx-auto">Semua unit dalam kondisi prima dan siap diantarkan ke lokasi kamu.</p>
            </div>

            <div class="row g-4">
                @forelse ($playstations as $ps)
                    <div class="col-md-4 col-lg-3">
                        <div class="ps-card">

                            @if ($ps->gambar)
                                <img src="{{ asset('storage/' . $ps->gambar) }}" class="ps-card-img"
                                    alt="{{ $ps->nama_unit }}">
                            @else
                                <img src="https://placehold.co/400x300/1a1060/a89ff8?text={{ $ps->tipe_ps }}"
                                    class="ps-card-img" alt="{{ $ps->nama_unit }}">
                            @endif

                            <div class="ps-card-body">
                                <span class="ps-type-badge">{{ $ps->tipe_ps }}</span>
                                <div class="ps-name">{{ $ps->nama_unit }}</div>
                                <div class="ps-price">Rp {{ number_format($ps->harga_sewa_per_hari) }}</div>
                                <div class="ps-price-sub">per hari</div>

                                @if ($ps->status == 'Available')
                                    <div class="status-dot available"><span class="dot"></span> Tersedia</div>
                                    <a href="https://wa.me/6281234567890?text=Halo+admin,+saya+mau+sewa+{{ urlencode($ps->nama_unit) }}"
                                        target="_blank" class="btn-sewa">
                                        <i class="ti ti-brand-whatsapp" style="font-size:16px;"></i>
                                        Sewa Sekarang
                                    </a>
                                @elseif ($ps->status == 'Disewa')
                                    <div class="status-dot rented"><span class="dot"></span> Sedang Disewa</div>
                                    <button class="btn-sewa disabled-btn" disabled>
                                        <i class="ti ti-lock" style="font-size:16px;"></i>
                                        Tidak Tersedia
                                    </button>
                                @else
                                    <div class="status-dot maintenance"><span class="dot"></span> Maintenance</div>
                                    <button class="btn-sewa disabled-btn" disabled>
                                        <i class="ti ti-tools" style="font-size:16px;"></i>
                                        Sedang Maintenance
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="ti ti-device-gamepad-2" style="font-size:48px; color:#e8eaf0;"></i>
                        <p style="color:#adb0c0; margin-top:12px;">Belum ada unit tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    {{-- ══════════════════════════ CARA RENTAL ══════════════════════════ --}}
    <section id="cara-rental" class="cara-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-tag">Cara Rental</span>
                <h2 class="section-title">Mudah, Cukup 4 Langkah</h2>
                <p class="section-sub mx-auto">Proses sewa yang simpel, dalam hitungan menit PS sudah dalam perjalanan
                    ke rumah kamu.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <div class="step-icon"><i class="ti ti-eye"></i></div>
                        <div class="step-title">Pilih Unit</div>
                        <div class="step-desc">Cek unit yang tersedia di halaman ini dan pilih PS sesuai kebutuhan
                            kamu.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <div class="step-icon"><i class="ti ti-brand-whatsapp"></i></div>
                        <div class="step-title">Hubungi Admin</div>
                        <div class="step-desc">Klik tombol Sewa atau hubungi kami via WhatsApp untuk konfirmasi unit
                            dan tanggal sewa.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <div class="step-icon"><i class="ti ti-truck-delivery"></i></div>
                        <div class="step-title">Bayar & Diantar</div>
                        <div class="step-desc">Lakukan pembayaran via transfer dan unit akan langsung dikirim ke alamat
                            kamu.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-num">4</div>
                        <div class="step-icon"><i class="ti ti-device-gamepad-2"></i></div>
                        <div class="step-title">Mainkan!</div>
                        <div class="step-desc">Gaming seharian di rumah. Setelah masa sewa habis, unit kami ambil
                            kembali.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ══════════════════════════ CTA WHATSAPP ══════════════════════════ --}}
    <section class="cta-section" id="kontak">
        <div class="container">
            <div class="hero-badge justify-content-center d-inline-flex mx-auto mb-3"
                style="background:rgba(255,255,255,.1); border-color:rgba(255,255,255,.2); color:rgba(255,255,255,.8);">
                <i class="ti ti-phone" style="font-size:14px;"></i>
                Hubungi Kami Sekarang
            </div>
            <h2 class="cta-title">Mau Sewa PS Hari Ini?</h2>
            <p class="cta-sub">Chat admin sekarang, unit bisa diantar hari ini juga untuk area kota kami.</p>
            <a href="https://wa.me/6281234567890?text=Halo+admin,+saya+mau+tanya+tentang+rental+PS" target="_blank"
                class="btn-cta-wa">
                <i class="ti ti-brand-whatsapp" style="font-size:20px;"></i>
                Chat via WhatsApp
            </a>
        </div>
    </section>


    {{-- ══════════════════════════ FOOTER ══════════════════════════ --}}
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-icon"><i class="ti ti-device-gamepad-2"></i></div>
                        <span class="footer-brand">PS Belqis</span>
                    </div>
                    <p class="footer-desc">Layanan rental PlayStation terpercaya. Unit terawat, pengiriman cepat, harga
                        bersahabat.</p>
                    <div class="badge-wa mt-3">
                        <i class="ti ti-brand-whatsapp" style="font-size:14px;"></i>
                        +62 812-3456-7890
                    </div>
                </div>

                <div class="col-md-2 offset-md-2">
                    <div class="footer-heading">Menu</div>
                    <a href="#" class="footer-link">Beranda</a>
                    <a href="#produk" class="footer-link">Unit PS</a>
                    <a href="#cara-rental" class="footer-link">Cara Rental</a>
                    <a href="#kontak" class="footer-link">Kontak</a>
                </div>

                <div class="col-md-2">
                    <div class="footer-heading">Unit</div>
                    <a href="#produk" class="footer-link">PlayStation 3</a>
                    <a href="#produk" class="footer-link">PlayStation 4</a>
                    <a href="#produk" class="footer-link">PlayStation 5</a>
                </div>

                <div class="col-md-2">
                    <div class="footer-heading">Jam Operasional</div>
                    <p class="footer-link" style="cursor:default;">Senin – Sabtu</p>
                    <p class="footer-link" style="cursor:default;">08.00 – 21.00 WIB</p>
                    <p class="footer-link" style="cursor:default;">Minggu: 09.00 – 18.00</p>
                </div>
            </div>

            <hr class="footer-divider">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <p class="footer-copy mb-0">© {{ date('Y') }} PS Belqis. All rights reserved.</p>
                <a href="/dashboard" class="footer-link mb-0" style="font-size:12px;">
                    <i class="ti ti-lock" style="font-size:13px;"></i> Admin Panel
                </a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
