<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UMKM Mart - Belanja Produk Lokal Berkualitas</title>
    <meta name="description" content="Platform penjualan produk UMKM dengan tampilan modern, responsif, dan siap menampilkan katalog, promo, testimoni, serta fitur belanja lengkap.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --umkm-primary: #c96b18;
            --umkm-secondary: #1f5c4c;
            --umkm-accent: #f6c453;
            --umkm-dark: #1b1b1b;
            --umkm-muted: #6c757d;
            --umkm-soft: #fff8ef;
            --umkm-surface: #ffffff;
            --umkm-border: rgba(31, 92, 76, 0.12);
            --umkm-shadow: 0 20px 45px rgba(27, 27, 27, 0.08);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Poppins", sans-serif;
            color: var(--umkm-dark);
            background:
                radial-gradient(circle at top left, rgba(246, 196, 83, 0.22), transparent 24%),
                radial-gradient(circle at top right, rgba(201, 107, 24, 0.12), transparent 20%),
                linear-gradient(180deg, #fffaf3 0%, #fff 32%, #f9fcfb 100%);
        }

        .section-padding { padding: 88px 0; }
        .navbar {
            backdrop-filter: blur(14px);
            background-color: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid rgba(201, 107, 24, 0.08);
        }

        .navbar-brand-badge,
        .icon-circle,
        .testimonial-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-brand-badge {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--umkm-primary), #f0a84e);
            color: #fff;
            box-shadow: 0 12px 24px rgba(201, 107, 24, 0.25);
        }

        .hero {
            padding-top: 132px;
            padding-bottom: 88px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: auto auto 0 -80px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(31, 92, 76, 0.18), transparent 70%);
            filter: blur(8px);
        }

        .hero-card,
        .info-card,
        .product-card,
        .feature-card,
        .testimonial-card,
        .stats-card,
        .cta-card {
            background: var(--umkm-surface);
            border: 1px solid var(--umkm-border);
            box-shadow: var(--umkm-shadow);
        }

        .hero-card,
        .info-card,
        .feature-card,
        .testimonial-card,
        .stats-card,
        .cta-card {
            border-radius: 24px;
            padding: 1.5rem;
            height: 100%;
        }

        .hero-card {
            border-radius: 28px;
            position: relative;
            overflow: hidden;
        }

        .hero-visual {
            border-radius: 24px;
            background: linear-gradient(145deg, rgba(31, 92, 76, 0.92), rgba(24, 136, 108, 0.88));
            min-height: 100%;
            padding: 1.75rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-visual::before,
        .hero-visual::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .hero-visual::before { width: 220px; height: 220px; top: -80px; right: -60px; }
        .hero-visual::after { width: 170px; height: 170px; bottom: -70px; left: -50px; }

        .section-subtitle {
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--umkm-primary);
        }

        .badge-soft,
        .mini-badge,
        .category-chip {
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-soft {
            padding: 0.7rem 1rem;
            background: rgba(246, 196, 83, 0.18);
            color: #8b5a00;
            font-weight: 600;
        }

        .search-box {
            border-radius: 18px;
            background: #fff;
            padding: 0.75rem;
            box-shadow: 0 16px 32px rgba(27, 27, 27, 0.08);
        }

        .search-box .form-control,
        .search-box .form-select {
            border: 0;
            box-shadow: none;
            min-height: 50px;
        }

        .search-box .vr { opacity: 0.12; }

        .floating-stat {
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(201, 107, 24, 0.15), rgba(246, 196, 83, 0.35));
            color: var(--umkm-primary);
            font-size: 1.35rem;
        }

        .product-card {
            border-radius: 24px;
            overflow: hidden;
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 42px rgba(27, 27, 27, 0.12);
        }

        .product-thumb {
            height: 240px;
            display: flex;
            align-items: end;
            justify-content: start;
            padding: 1.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .product-thumb::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.08), rgba(0, 0, 0, 0.5));
        }

        .product-thumb > * { position: relative; z-index: 1; }
        .bg-snack { background: linear-gradient(135deg, #d9822b, #f3c16d); }
        .bg-fashion { background: linear-gradient(135deg, #145c4d, #2ca58d); }
        .bg-craft { background: linear-gradient(135deg, #7a3d0e, #c96b18); }
        .bg-beauty { background: linear-gradient(135deg, #a33f62, #f59fbc); }

        .mini-badge {
            padding: 0.45rem 0.85rem;
            font-size: 0.82rem;
            font-weight: 600;
            background: var(--umkm-soft);
            color: var(--umkm-primary);
        }

        .category-chip {
            padding: 0.75rem 1rem;
            background-color: #fff;
            border: 1px solid rgba(31, 92, 76, 0.12);
            color: var(--umkm-dark);
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .category-chip:hover {
            background: var(--umkm-secondary);
            color: #fff;
            border-color: var(--umkm-secondary);
        }

        .promo-banner {
            border-radius: 28px;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.2), transparent 24%),
                linear-gradient(130deg, #1f5c4c, #1b7f67 60%, #f1a53e 160%);
            color: #fff;
            overflow: hidden;
        }

        .seller-item {
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .testimonial-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--umkm-primary), #f0a84e);
        }

        .newsletter-input {
            min-height: 54px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .newsletter-input::placeholder { color: rgba(255, 255, 255, 0.72); }
        .newsletter-input:focus {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: none;
        }

        .btn-umkm-primary {
            background: linear-gradient(135deg, var(--umkm-primary), #e39334);
            border: none;
            color: #fff;
            box-shadow: 0 14px 28px rgba(201, 107, 24, 0.24);
        }

        .btn-umkm-primary:hover {
            color: #fff;
            background: linear-gradient(135deg, #b55e12, #d98322);
        }

        .btn-umkm-outline {
            border: 1px solid rgba(31, 92, 76, 0.18);
            color: var(--umkm-secondary);
            background: #fff;
        }

        .btn-umkm-outline:hover {
            background: var(--umkm-secondary);
            color: #fff;
            border-color: var(--umkm-secondary);
        }

        footer { background: #11251f; color: rgba(255, 255, 255, 0.78); }
        footer a { color: rgba(255, 255, 255, 0.78); text-decoration: none; }
        footer a:hover { color: #fff; }

        @media (max-width: 991.98px) {
            .hero { padding-top: 108px; }
            .search-box .vr { display: none; }
        }

        @media (max-width: 767.98px) {
            .section-padding { padding: 68px 0; }
            .hero { padding-bottom: 64px; }
            .display-4 { font-size: 2.25rem; }
            .hero-card, .info-card, .feature-card, .testimonial-card, .stats-card, .cta-card { border-radius: 20px; }
            .product-thumb { height: 210px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3 fw-bold" href="#beranda">
                <span class="navbar-brand-badge"><i class="bi bi-shop"></i></span>
                <span>
                    UMKM Mart
                    <small class="d-block fw-normal text-muted">Pasar Produk Lokal Nusantara</small>
                </span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-3 mb-lg-0 align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#kategori">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#produk">Produk</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#testimoni">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex flex-column flex-lg-row gap-2 ms-lg-3">
                    <a href="#" class="btn btn-umkm-outline rounded-pill px-4">Masuk</a>
                    <a href="#" class="btn btn-umkm-primary rounded-pill px-4">Daftar Seller</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero" id="beranda">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge-soft mb-3">
                        <i class="bi bi-stars"></i>
                        Platform penjualan UMKM yang modern dan siap pakai
                    </span>
                    <h1 class="display-4 fw-bold lh-sm mb-3">Belanja Produk UMKM Lokal dengan Tampilan Profesional dan Pengalaman Belanja yang Nyaman</h1>
                    <p class="lead text-secondary mb-4">Cocok untuk toko UMKM, marketplace lokal, dan katalog produk digital. Halaman ini dirancang lengkap untuk menampilkan promo, kategori, produk unggulan, statistik penjualan, testimoni pelanggan, serta ajakan bergabung sebagai seller.</p>

                    <div class="search-box mb-4">
                        <div class="row g-2 align-items-center">
                            <div class="col-lg-5">
                                <input type="text" class="form-control" placeholder="Cari produk UMKM favorit...">
                            </div>
                            <div class="col-lg-auto d-none d-lg-flex justify-content-center">
                                <div class="vr h-100"></div>
                            </div>
                            <div class="col-lg-4">
                                <select class="form-select">
                                    <option selected>Semua kategori</option>
                                    <option>Makanan & Minuman</option>
                                    <option>Fashion Lokal</option>
                                    <option>Kerajinan</option>
                                    <option>Kecantikan</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <button class="btn btn-umkm-primary w-100 rounded-4 py-3 fw-semibold">
                                    <i class="bi bi-search me-2"></i>Cari Sekarang
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <div class="mini-badge"><i class="bi bi-shield-check"></i> Produk terverifikasi</div>
                        <div class="mini-badge"><i class="bi bi-truck"></i> Pengiriman seluruh Indonesia</div>
                        <div class="mini-badge"><i class="bi bi-credit-card-2-front"></i> Pembayaran lengkap</div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-card">
                        <div class="hero-visual">
                            <div class="row g-3 position-relative">
                                <div class="col-sm-7">
                                    <div class="floating-stat p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-white-50">Omzet bulan ini</small>
                                                <h3 class="fw-bold mb-0">Rp148 Jt</h3>
                                            </div>
                                            <span class="badge rounded-pill text-bg-warning text-dark px-3 py-2">+24%</span>
                                        </div>
                                    </div>
                                    <div class="floating-stat p-3">
                                        <small class="text-white-50">Pesanan aktif</small>
                                        <div class="d-flex align-items-center justify-content-between mt-2">
                                            <h4 class="fw-bold mb-0">1.286</h4>
                                            <i class="bi bi-bag-check fs-3"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="bg-white text-dark rounded-4 p-3 h-100">
                                        <small class="text-muted d-block mb-2">Produk terlaris</small>
                                        <div class="rounded-4 p-3 mb-3" style="background: linear-gradient(135deg, rgba(201,107,24,0.12), rgba(246,196,83,0.28));">
                                            <i class="bi bi-cup-hot fs-1 text-warning"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1">Kopi Gayo Premium</h6>
                                        <p class="small text-muted mb-2">UMKM Aceh Rasa Nusantara</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-success">Rp68.000</span>
                                            <span class="text-warning"><i class="bi bi-star-fill"></i> 4.9</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row g-3">
                                        <div class="col-md-4 col-6">
                                            <div class="floating-stat p-3 text-center">
                                                <h5 class="fw-bold mb-1">500+</h5>
                                                <small class="text-white-50">Seller UMKM</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-6">
                                            <div class="floating-stat p-3 text-center">
                                                <h5 class="fw-bold mb-1">2.000+</h5>
                                                <small class="text-white-50">Produk aktif</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="floating-stat p-3 text-center">
                                                <h5 class="fw-bold mb-1">98%</h5>
                                                <small class="text-white-50">Pelanggan puas</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="info-card">
                        <span class="icon-circle mb-3"><i class="bi bi-grid"></i></span>
                        <h5 class="fw-bold">Kategori Lengkap</h5>
                        <p class="text-secondary mb-0">Dari kuliner, fashion, kerajinan, hingga produk kecantikan lokal.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-card">
                        <span class="icon-circle mb-3"><i class="bi bi-wallet2"></i></span>
                        <h5 class="fw-bold">Checkout Mudah</h5>
                        <p class="text-secondary mb-0">Siap untuk transfer bank, e-wallet, COD, dan pembayaran online.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-card">
                        <span class="icon-circle mb-3"><i class="bi bi-graph-up-arrow"></i></span>
                        <h5 class="fw-bold">Promo Penjualan</h5>
                        <p class="text-secondary mb-0">Cocok menampilkan diskon, produk terlaris, dan kampanye spesial.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-card">
                        <span class="icon-circle mb-3"><i class="bi bi-headset"></i></span>
                        <h5 class="fw-bold">Layanan Cepat</h5>
                        <p class="text-secondary mb-0">Live chat, FAQ, pelacakan pesanan, dan bantuan pelanggan tersedia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" id="kategori">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <p class="section-subtitle mb-2">Kategori Utama</p>
                    <h2 class="fw-bold mb-2">Temukan Produk UMKM Sesuai Kebutuhan</h2>
                    <p class="text-secondary mb-0">Susunan kategori ini cocok untuk home e-commerce UMKM yang ingin langsung mudah dipahami pengunjung.</p>
                </div>
                <a href="#" class="btn btn-umkm-outline rounded-pill px-4">Lihat Semua Kategori</a>
            </div>

            <div class="d-flex flex-wrap gap-3">
                <a href="#" class="category-chip"><i class="bi bi-cup-straw"></i> Makanan & Minuman</a>
                <a href="#" class="category-chip"><i class="bi bi-bag-heart"></i> Fashion Lokal</a>
                <a href="#" class="category-chip"><i class="bi bi-palette"></i> Kerajinan Tangan</a>
                <a href="#" class="category-chip"><i class="bi bi-flower1"></i> Produk Herbal</a>
                <a href="#" class="category-chip"><i class="bi bi-gem"></i> Aksesoris</a>
                <a href="#" class="category-chip"><i class="bi bi-basket2"></i> Sembako Olahan</a>
                <a href="#" class="category-chip"><i class="bi bi-heart-pulse"></i> Kesehatan</a>
                <a href="#" class="category-chip"><i class="bi bi-droplet-half"></i> Kecantikan</a>
            </div>
        </div>
    </section>

    <section class="pb-5" id="produk">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <p class="section-subtitle mb-2">Produk Unggulan</p>
                    <h2 class="fw-bold mb-2">Pilihan Produk Terlaris dari UMKM Pilihan</h2>
                    <p class="text-secondary mb-0">Area ini dapat menampilkan katalog produk utama untuk meningkatkan klik dan konversi penjualan.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#" class="btn btn-sm btn-umkm-outline rounded-pill px-3">Terbaru</a>
                    <a href="#" class="btn btn-sm btn-umkm-outline rounded-pill px-3">Terlaris</a>
                    <a href="#" class="btn btn-sm btn-umkm-outline rounded-pill px-3">Diskon</a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="product-card">
                        <div class="product-thumb bg-snack">
                            <div>
                                <span class="badge text-bg-light text-dark rounded-pill mb-3">Best Seller</span>
                                <h5 class="fw-bold mb-0">Keripik Pisang Cokelat</h5>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-secondary">Snack Nusantara</span>
                                <span class="text-warning"><i class="bi bi-star-fill"></i> 4.8</span>
                            </div>
                            <p class="text-secondary small">Camilan renyah premium, cocok untuk oleh-oleh dan reseller.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <h5 class="fw-bold text-success mb-0">Rp25.000</h5>
                                    <small class="text-decoration-line-through text-muted">Rp32.000</small>
                                </div>
                                <a href="#" class="btn btn-umkm-primary rounded-circle p-3"><i class="bi bi-cart-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="product-card">
                        <div class="product-thumb bg-fashion">
                            <div>
                                <span class="badge text-bg-light text-dark rounded-pill mb-3">Produk Baru</span>
                                <h5 class="fw-bold mb-0">Tas Anyaman Rotan</h5>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-secondary">Fashion Lokal</span>
                                <span class="text-warning"><i class="bi bi-star-fill"></i> 4.9</span>
                            </div>
                            <p class="text-secondary small">Produk handmade elegan dengan sentuhan etnik modern.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <h5 class="fw-bold text-success mb-0">Rp145.000</h5>
                                    <small class="text-muted">Stok terbatas</small>
                                </div>
                                <a href="#" class="btn btn-umkm-primary rounded-circle p-3"><i class="bi bi-cart-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="product-card">
                        <div class="product-thumb bg-craft">
                            <div>
                                <span class="badge text-bg-light text-dark rounded-pill mb-3">Promo Mingguan</span>
                                <h5 class="fw-bold mb-0">Kopi Arabika Sangrai</h5>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-secondary">Minuman Lokal</span>
                                <span class="text-warning"><i class="bi bi-star-fill"></i> 4.7</span>
                            </div>
                            <p class="text-secondary small">Aroma kuat dan rasa kaya, cocok untuk pecinta kopi rumahan.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <h5 class="fw-bold text-success mb-0">Rp68.000</h5>
                                    <small class="text-decoration-line-through text-muted">Rp79.000</small>
                                </div>
                                <a href="#" class="btn btn-umkm-primary rounded-circle p-3"><i class="bi bi-cart-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="product-card">
                        <div class="product-thumb bg-beauty">
                            <div>
                                <span class="badge text-bg-light text-dark rounded-pill mb-3">Favorit Pelanggan</span>
                                <h5 class="fw-bold mb-0">Sabun Herbal Organik</h5>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-secondary">Perawatan Tubuh</span>
                                <span class="text-warning"><i class="bi bi-star-fill"></i> 4.8</span>
                            </div>
                            <p class="text-secondary small">Dibuat dari bahan alami, aman untuk pemakaian harian keluarga.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <h5 class="fw-bold text-success mb-0">Rp35.000</h5>
                                    <small class="text-muted">Gratis ongkir min. 3 pcs</small>
                                </div>
                                <a href="#" class="btn btn-umkm-primary rounded-circle p-3"><i class="bi bi-cart-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="promo-banner p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <p class="section-subtitle text-white-50 mb-2">Promo & Campaign</p>
                        <h2 class="fw-bold mb-3">Naikkan Penjualan Produk UMKM dengan Flash Sale, Voucher, dan Bundling Produk</h2>
                        <p class="mb-4 text-white-50">Bagian ini cocok untuk menonjolkan event bulanan, diskon toko, gratis ongkir, serta kampanye khusus hari besar agar pengunjung segera bertransaksi.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="btn btn-light rounded-pill px-4 fw-semibold">Lihat Promo</a>
                            <a href="#" class="btn btn-outline-light rounded-pill px-4 fw-semibold">Gabung Campaign</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="seller-item p-3">
                                    <small class="text-white-50">Voucher Baru</small>
                                    <h4 class="fw-bold mb-0">25%</h4>
                                    <span class="small">Untuk pembelian pertama</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="seller-item p-3">
                                    <small class="text-white-50">Promo Ongkir</small>
                                    <h4 class="fw-bold mb-0">Gratis</h4>
                                    <span class="small">Min. belanja Rp100rb</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="seller-item p-3">
                                    <small class="text-white-50 d-block mb-2">Seller rekomendasi minggu ini</small>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-bold mb-1">Dapur Rasa Ibu</h6>
                                            <span class="small">Kuliner rumahan premium</span>
                                        </div>
                                        <span class="badge rounded-pill text-bg-warning text-dark px-3 py-2">Top Rated</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding pt-0" id="fitur">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-subtitle mb-2">Fitur Lengkap</p>
                <h2 class="fw-bold mb-3">Siap Mendukung Penjualan, Branding, dan Konversi</h2>
                <p class="text-secondary col-lg-8 mx-auto mb-0">Tampilan home ini dirancang bukan hanya menarik secara visual, tetapi juga lengkap secara struktur untuk website penjualan produk UMKM.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-basket3"></i></span>
                        <h5 class="fw-bold">Katalog Produk Interaktif</h5>
                        <p class="text-secondary mb-0">Mudah menampilkan foto produk, harga, diskon, rating, dan tombol beli.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-megaphone"></i></span>
                        <h5 class="fw-bold">Banner Promo Dinamis</h5>
                        <p class="text-secondary mb-0">Cocok untuk flash sale, promo musiman, dan kampanye produk unggulan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-people"></i></span>
                        <h5 class="fw-bold">Multi Seller UMKM</h5>
                        <p class="text-secondary mb-0">Bisa dikembangkan untuk banyak pelaku UMKM dalam satu platform bersama.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-bar-chart-line"></i></span>
                        <h5 class="fw-bold">Statistik Penjualan</h5>
                        <p class="text-secondary mb-0">Menampilkan angka transaksi, seller aktif, dan performa penjualan toko.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-chat-square-heart"></i></span>
                        <h5 class="fw-bold">Testimoni Pelanggan</h5>
                        <p class="text-secondary mb-0">Meningkatkan kepercayaan pembeli dengan ulasan asli dan rating tinggi.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="feature-card">
                        <span class="icon-circle mb-3"><i class="bi bi-phone"></i></span>
                        <h5 class="fw-bold">Responsif Semua Perangkat</h5>
                        <p class="text-secondary mb-0">Tampil optimal di desktop, tablet, dan smartphone tanpa pecah layout.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card text-center">
                        <h2 class="fw-bold text-success">2.500+</h2>
                        <p class="text-secondary mb-0">Produk aktif dari berbagai kategori unggulan UMKM</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card text-center">
                        <h2 class="fw-bold text-success">580+</h2>
                        <p class="text-secondary mb-0">Seller lokal terdaftar dan siap memasarkan produk</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card text-center">
                        <h2 class="fw-bold text-success">32K+</h2>
                        <p class="text-secondary mb-0">Transaksi pelanggan yang telah berhasil diproses</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card text-center">
                        <h2 class="fw-bold text-success">4.9/5</h2>
                        <p class="text-secondary mb-0">Rata-rata penilaian pelanggan terhadap layanan platform</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding pt-0" id="testimoni">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <p class="section-subtitle mb-2">Testimoni</p>
                    <h2 class="fw-bold mb-2">Apa Kata Pelanggan dan Seller UMKM</h2>
                    <p class="text-secondary mb-0">Section testimoni membantu meningkatkan kepercayaan dan meyakinkan pengunjung untuk mulai belanja.</p>
                </div>
                <a href="#" class="btn btn-umkm-outline rounded-pill px-4">Lihat Ulasan Lainnya</a>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="testimonial-avatar">NA</span>
                            <div>
                                <h6 class="fw-bold mb-0">Nadia Aulia</h6>
                                <small class="text-secondary">Pelanggan tetap</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-3">Produknya beragam, tampilannya enak dilihat, dan proses cari barang jadi jauh lebih mudah. Cocok banget untuk website UMKM yang ingin kelihatan profesional.</p>
                        <span class="text-warning"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i></span>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="testimonial-avatar">RS</span>
                            <div>
                                <h6 class="fw-bold mb-0">Rian Saputra</h6>
                                <small class="text-secondary">Owner produk kopi</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-3">Kalau landing page seperti ini dipakai, produk UMKM langsung terlihat lebih dipercaya. Banner promo dan kartu produknya sangat membantu menaikkan minat beli.</p>
                        <span class="text-warning"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i></span>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="testimonial-avatar">DW</span>
                            <div>
                                <h6 class="fw-bold mb-0">Dewi Wulandari</h6>
                                <small class="text-secondary">Pembeli fashion lokal</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-3">Responsive di HP juga bagus. Navigasinya jelas, kategori mudah dicari, dan tampilan produknya terlihat premium meskipun dijalankan dengan Bootstrap 5.</p>
                        <span class="text-warning"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding pt-0">
        <div class="container">
            <div class="cta-card promo-banner p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <p class="section-subtitle text-white-50 mb-2">Call To Action</p>
                        <h2 class="fw-bold mb-3">Siap Mengembangkan Website Penjualan Produk UMKM Anda?</h2>
                        <p class="text-white-50 mb-0">Halaman home ini sudah lengkap sebagai fondasi awal. Tinggal dihubungkan ke database produk, sistem login, keranjang, checkout, dan dashboard admin atau seller.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="email" class="form-control newsletter-input" placeholder="Masukkan email bisnis Anda">
                            </div>
                            <div class="col-sm-6">
                                <a href="#" class="btn btn-light w-100 rounded-4 py-3 fw-semibold">Mulai Sekarang</a>
                            </div>
                            <div class="col-sm-6">
                                <a href="#" class="btn btn-outline-light w-100 rounded-4 py-3 fw-semibold">Hubungi Admin</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="pt-5 pb-4" id="kontak">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <h4 class="text-white fw-bold">UMKM Mart</h4>
                    <p class="mb-3">Website home penjualan produk UMKM yang responsif, lengkap, dan siap dikembangkan menjadi toko online atau marketplace lokal.</p>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <div class="d-grid gap-2">
                        <a href="#beranda">Beranda</a>
                        <a href="#kategori">Kategori</a>
                        <a href="#produk">Produk</a>
                        <a href="#fitur">Fitur</a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Layanan</h6>
                    <div class="d-grid gap-2">
                        <a href="#">Pusat Bantuan</a>
                        <a href="#">Cara Belanja</a>
                        <a href="#">Metode Pembayaran</a>
                        <a href="#">Pelacakan Pesanan</a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Kontak</h6>
                    <div class="d-grid gap-2">
                        <span><i class="bi bi-geo-alt me-2"></i>Jakarta, Indonesia</span>
                        <span><i class="bi bi-envelope me-2"></i>halo@umkmmart.id</span>
                        <span><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</span>
                    </div>
                </div>
            </div>
            <div class="border-top border-light border-opacity-10 pt-3 d-flex flex-column flex-md-row justify-content-between gap-2">
                <small>&copy; 2026 UMKM Mart. Semua hak dilindungi.</small>
                <small>Dibuat dengan Bootstrap 5 untuk tampilan home UMKM yang modern dan responsif.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
