{{-- resources/views/home.blade.php --}}

@extends('layouts.app')

@section('content')

{{-- ========================================== --}}
{{-- TOP INFO STRIP --}}
{{-- ========================================== --}}
<div class="top-strip" data-aos="fade-down" data-aos-delay="0">
    <div class="container top-strip-inner">
        <span>
            <i class="fas fa-warehouse"></i> Gudang Pusat: Padang & Sekitarnya
        </span>
        <span class="accent">
            <i class="fas fa-check-circle"></i> Ready Stock — Kirim Hari Ini
        </span>
    </div>
</div>

{{-- ========================================== --}}
{{-- HERO SECTION --}}
{{-- ========================================== --}}
<section class="hero blueprint">
    <div class="container hero-grid">
        <div class="hero-left" data-aos="fade-right" data-aos-delay="100">
            <span class="hero-tag">
                <i class="fas fa-truck"></i> Pengiriman Langsung ke Proyek
            </span>
            <h1>
                Material Bangunan,<br>
                <em>Siap Angkut.</em>
            </h1>
            <p>
                Harga grosir, mutu resmi pabrik, dan armada sendiri untuk 
                kebutuhan proyek kecil sampai skala kontraktor.
            </p>

            {{-- QUICK SEARCH BAR --}}
            <form action="{{ route('products.index') }}" method="GET" class="order-bar">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" placeholder="Cari semen, besi 10mm, cat Dulux..." required>
                <button type="submit">
                    <i class="fas fa-arrow-right"></i> Cari
                </button>
            </form>

            <div class="popular-tags">
                <span class="mono"><i class="fas fa-fire"></i> Populer:</span>
                <a href="{{ route('products.index', ['search' => 'Semen']) }}">Semen</a>
                <a href="{{ route('products.index', ['search' => 'Besi']) }}">Besi</a>
                <a href="{{ route('products.index', ['search' => 'Cat']) }}">Cat</a>
                <a href="{{ route('products.index', ['search' => 'Keramik']) }}">Keramik</a>
            </div>
        </div>

        <div class="hero-panel" data-aos="fade-left" data-aos-delay="200">
            <div class="stamp">
                <i class="fas fa-tag"></i>
            </div>
            <div class="frame">
                <img src="https://images.unsplash.com/photo-1581094288338-2314dddb7ece?w=700&q=80" alt="Promo Material">
                <div class="frame-overlay">
                    <span class="discount-badge"></span>
                </div>
            </div>
            <div class="panel-caption">
                <strong>Paket Renovasi Rumah Minimalis</strong>
                Diskon hingga — keramik &amp; cat interior
                <span class="panel-cta">Lihat Promo <i class="fas fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- SIGNATURE SPEC STRIP --}}
    <div class="spec-strip">
        <div class="container spec-strip-grid">
            <div class="spec-item" data-aos="fade-up" data-aos-delay="0">
                <div class="spec-num">01 / MUTU</div>
                <strong><i class="fas fa-certificate"></i> 100% Original</strong>
                <p>Langsung dari pabrik &amp; distributor resmi</p>
            </div>
            <div class="spec-item" data-aos="fade-up" data-aos-delay="100">
                <div class="spec-num">02 / KIRIM</div>
                <strong><i class="fas fa-truck"></i> Armada Sendiri</strong>
                <p>Jaminan pengiriman tepat waktu</p>
            </div>
            <div class="spec-item" data-aos="fade-up" data-aos-delay="200">
                <div class="spec-num">03 / HITUNG</div>
                <strong><i class="fas fa-calculator"></i> Kalkulator Bahan</strong>
                <p>Bantuan estimasi kebutuhan proyek</p>
            </div>
            <div class="spec-item" data-aos="fade-up" data-aos-delay="300">
                <div class="spec-num">04 / LAYAN</div>
                <strong><i class="fas fa-handshake"></i> B2B &amp; Retail</strong>
                <p>Harga khusus untuk kontraktor</p>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- KATEGORI SECTION --}}
{{-- ========================================== --}}
<section class="kategori">
    <div class="container">
        <div class="sec-head" data-aos="fade-up">
            <div>
                <span class="eyebrow"><i class="fas fa-th-large"></i> Katalog Pilihan</span>
                <h2>Kategori Material Utama</h2>
            </div>
            <a href="{{ route('products.index') }}" class="sec-link">
                Lihat Semua Kategori <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid-kat">
            <a href="{{ route('products.index', ['category' => 'semen']) }}" class="kat-box kat-1" data-aos="zoom-in" data-aos-delay="0">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">01</div>
                    <h3>Semen &amp; Mortar</h3>
                    <span><i class="fas fa-box"></i> 120+ Produk</span>
                </div>
            </a>
            <a href="{{ route('products.index', ['category' => 'besi']) }}" class="kat-box kat-2" data-aos="zoom-in" data-aos-delay="100">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">02</div>
                    <h3>Besi &amp; Steel</h3>
                    <span><i class="fas fa-box"></i> 85+ Produk</span>
                </div>
            </a>
            <a href="{{ route('products.index', ['category' => 'cat']) }}" class="kat-box kat-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">03</div>
                    <h3>Cat &amp; Pelapis</h3>
                    <span><i class="fas fa-box"></i> 200+ Produk</span>
                </div>
            </a>
            <a href="{{ route('products.index', ['category' => 'keramik']) }}" class="kat-box kat-4" data-aos="zoom-in" data-aos-delay="0">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">04</div>
                    <h3>Keramik &amp; Granit</h3>
                    <span><i class="fas fa-box"></i> 150+ Produk</span>
                </div>
            </a>
            <a href="{{ route('products.index', ['category' => 'atap']) }}" class="kat-box kat-5" data-aos="zoom-in" data-aos-delay="100">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">05</div>
                    <h3>Atap &amp; Bajaringan</h3>
                    <span><i class="fas fa-box"></i> 90+ Produk</span>
                </div>
            </a>
            <a href="{{ route('products.index', ['category' => 'sanitari']) }}" class="kat-box kat-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="kat-overlay"></div>
                <div class="kat-content">
                    <div class="kat-index">06</div>
                    <h3>Sanitari &amp; Pipa</h3>
                    <span><i class="fas fa-box"></i> 110+ Produk</span>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- FEATURED PRODUCTS (PRODUK UNGGULAN) --}}
{{-- ========================================== --}}
@php
    $featuredProducts = App\Models\Product::where('is_featured', true)
        ->where('is_active', true)
        ->take(4)
        ->get();
@endphp

@if($featuredProducts->count() > 0)
<section class="featured-products-home">
    <div class="container">
        <div class="featured-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-star"></i> PRODUK UNGGULAN</span>
            <h2>Pilihan <span class="highlight">Terbaik</span> untuk Anda</h2>
            <p>Produk berkualitas dengan harga terbaik dari Jaya Home Inovasi</p>
        </div>

        <div class="featured-grid-home">
            @foreach($featuredProducts as $product)
                <div class="featured-card-home" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="featured-image-home">
                        @if($product->image)
                            @if(filter_var($product->image, FILTER_VALIDATE_URL))
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                @php
                                    $imageName = basename($product->image);
                                    $imagePath = 'images/products/' . $imageName;
                                @endphp
                                <img src="{{ asset($imagePath) }}" alt="{{ $product->name }}" loading="lazy">
                            @endif
                        @else
                            <img src="https://via.placeholder.com/400x300/1a472a/ffffff?text={{ urlencode($product->name) }}" 
                                 alt="{{ $product->name }}">
                        @endif
                        <div class="featured-overlay-home">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn-detail-home">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                        <div class="featured-badge-home">
                            <i class="fas fa-star"></i> Unggulan
                        </div>
                    </div>
                    <div class="featured-info-home">
                        <h3>{{ $product->name }}</h3>
                        @if($product->category)
                            <span class="featured-category-home">
                                <i class="fas fa-tag"></i> {{ $product->category->name }}
                            </span>
                        @endif
                        <p class="featured-desc-home">
                            {{ Str::limit($product->description ?? 'Produk berkualitas untuk kebutuhan bangunan Anda.', 60) }}
                        </p>
                        <div class="featured-footer-home">
                          
                            <a href="{{ route('products.show', $product->slug) }}" class="btn-arrow-home">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="view-all-wrapper" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="btn-view-all">
                Lihat Semua Produk <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ========================================== --}}
{{-- ABOUT SECTION --}}
{{-- ========================================== --}}
<section class="about">
    <div class="container about-grid">
        <div class="about-img" data-aos="fade-right" data-aos-delay="0">
            <img src="https://images.unsplash.com/photo-1618220179428-22790b461013?w=300&q=80" alt="Gudang Jaya Home">
            <div class="exp-badge">
                <h3>10+</h3>
                <p>Tahun Melayani<br>Konstruksi</p>
            </div>
        </div>

        <div class="about-info" data-aos="fade-left" data-aos-delay="100">
            <span class="eyebrow"><i class="fas fa-info-circle"></i> Tentang Jaya Home Inovasi</span>
            <h2>Suplier Terpercaya untuk Segala Skala Proyek</h2>
            <p>
                Dari perbaikan rumah tinggal hingga pembangunan kompleks komersial, 
                kami menyediakan stok lengkap dan siap antar kapan saja.
            </p>

            <div class="checklist">
                <div class="check-item" data-aos="fade-right" data-aos-delay="0">
                    <i class="fas fa-check-circle"></i> 
                    Transaksi aman &amp; opsi bayar COD / tempo proyek
                </div>
                <div class="check-item" data-aos="fade-right" data-aos-delay="100">
                    <i class="fas fa-check-circle"></i> 
                    Ketersediaan barang dijamin selalu ready stock
                </div>
                <div class="check-item" data-aos="fade-right" data-aos-delay="200">
                    <i class="fas fa-check-circle"></i> 
                    Tim konsultan siap bantu hitung RAB
                </div>
            </div>

            <a href="https://wa.me/6285274364777" target="_blank" class="btn-dark" data-aos="fade-up" data-aos-delay="300">
                <i class="fab fa-whatsapp"></i> Hubungi Tim Sales
            </a>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- CTA SECTION --}}
{{-- ========================================== --}}
<section class="cta">
    <div class="container">
        <div class="cta-card" data-aos="zoom-in" data-aos-delay="0">
            <div class="cta-text">
                <span class="cta-badge"><i class="fas fa-rocket"></i> MULAI SEKARANG</span>
                <h2>Siap Mulai Proyek Anda?</h2>
                <p>Dapatkan katalog harga lengkap dan konsultasi kebutuhan material sekarang.</p>
            </div>
            <div class="cta-actions">
                <a href="{{ route('products.index') }}" class="btn-yellow" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-shopping-cart"></i> Mulai Belanja
                </a>
                <a href="https://wa.me/6285274364777" target="_blank" class="btn-outline-light" data-aos="fade-up" data-aos-delay="200">
                    <i class="fab fa-whatsapp"></i> Chat WA
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- GOOGLE FONTS --}}
{{-- ========================================== --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Barlow:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

{{-- ========================================== --}}
{{-- AOS (Animate On Scroll) --}}
{{-- ========================================== --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* ========================================== */
    /* ===== CSS VARIABLES ===== */
    /* ========================================== */
    :root {
        --concrete: #EDEAE2;
        --concrete-dark: #DBD6C9;
        --charcoal: #201E1B;
        --charcoal-light: #3A3530;
        --steel: #3D5266;
        --safety: #FF5A1F;
        --safety-dark: #E04A12;
        --safety-light: #FF7A4A;
        --rebar-line: #B8AF9E;
        --paper: #FFFDF9;
        --shadow: 0 10px 40px rgba(0,0,0,0.08);
        --radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
    }

    h1, h2, h3, h4 {
        font-family: 'Archivo Black', sans-serif;
        text-transform: uppercase;
        letter-spacing: -0.5px;
        line-height: 1.05;
    }

    .mono {
        font-family: 'IBM Plex Mono', monospace;
    }

    .eyebrow {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.75rem;
        color: var(--safety);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        display: block;
        margin-bottom: 8px;
    }

    .eyebrow i {
        margin-right: 4px;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 90, 31, 0.12);
        color: var(--safety);
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 0.4rem 1.2rem;
        border-radius: 50px;
        margin-bottom: 0.75rem;
        border: 1px solid rgba(255, 90, 31, 0.2);
    }

    .section-label i {
        font-size: 0.8rem;
    }

    .highlight {
        color: var(--safety);
    }

    /* ========================================== */
    /* ===== BLUEPRINT BACKDROP ===== */
    /* ========================================== */
    .blueprint {
        background-image:
            linear-gradient(rgba(61,82,102,0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(61,82,102,0.08) 1px, transparent 1px);
        background-size: 28px 28px;
        position: relative;
    }

    /* ========================================== */
    /* ===== TOP STRIP ===== */
    /* ========================================== */
    .top-strip {
        background: var(--charcoal);
        color: var(--concrete);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.72rem;
        letter-spacing: 0.5px;
        padding: 8px 0;
        position: relative;
        z-index: 10;
    }

    .top-strip-inner {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .top-strip .accent {
        color: var(--safety);
    }

    .top-strip i {
        margin-right: 6px;
    }

    /* ========================================== */
    /* ===== HERO SECTION ===== */
    /* ========================================== */
    .hero {
        background: var(--concrete);
        padding: 72px 0 0;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 50%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 90, 31, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 48px;
        align-items: end;
        position: relative;
        z-index: 1;
    }

    /* Hero Left */
    .hero-left {
        animation: fadeInUp 0.6s ease;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--charcoal);
        color: var(--concrete);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 8px 14px;
        margin-bottom: 20px;
        transition: var(--transition);
    }

    .hero-tag:hover {
        background: var(--safety);
        transform: translateY(-2px);
    }

    .hero-tag i {
        color: var(--safety);
    }

    .hero-tag:hover i {
        color: #fff;
    }

    .hero-left h1 {
        font-size: 3.6rem;
        color: var(--charcoal);
        margin-bottom: 20px;
        animation: fadeInUp 0.6s ease 0.1s backwards;
    }

    .hero-left h1 em {
        font-style: normal;
        color: var(--safety);
        position: relative;
    }

    .hero-left h1 em::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--safety);
        opacity: 0.3;
    }

    .hero-left p {
        color: #4a4640;
        font-size: 1.05rem;
        max-width: 480px;
        margin-bottom: 28px;
        animation: fadeInUp 0.6s ease 0.2s backwards;
    }

    /* Order Bar */
    .order-bar {
        display: flex;
        align-items: center;
        background: var(--paper);
        border: 3px solid var(--charcoal);
        padding: 6px;
        margin-bottom: 16px;
        max-width: 520px;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease 0.3s backwards;
    }

    .order-bar:focus-within {
        border-color: var(--safety);
        box-shadow: 0 0 0 4px rgba(255, 90, 31, 0.15);
    }

    .search-icon {
        color: #6b6459;
        padding: 0 12px;
        font-size: 0.9rem;
    }

    .order-bar input {
        border: none;
        outline: none;
        background: transparent;
        padding: 12px 14px 12px 0;
        width: 100%;
        font-family: 'Barlow', sans-serif;
        font-size: 0.95rem;
    }

    .order-bar button {
        background: var(--safety);
        color: #fff;
        border: none;
        padding: 12px 24px;
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .order-bar button:hover {
        background: var(--safety-dark);
        transform: scale(1.02);
    }

    /* Popular Tags */
    .popular-tags {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.75rem;
        color: #6b6459;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        animation: fadeInUp 0.6s ease 0.4s backwards;
    }

    .popular-tags a {
        border: 1px solid var(--rebar-line);
        padding: 4px 10px;
        color: var(--charcoal);
        text-decoration: none;
        transition: var(--transition);
    }

    .popular-tags a:hover {
        background: var(--charcoal);
        color: var(--concrete);
        border-color: var(--charcoal);
        transform: translateY(-2px);
    }

    /* Hero Panel */
    .hero-panel {
        position: relative;
        animation: fadeInUp 0.6s ease 0.2s backwards;
    }

    .hero-panel .frame {
        border: 3px solid var(--charcoal);
        background: var(--charcoal);
        position: relative;
        overflow: hidden;
    }

    .hero-panel img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
        opacity: 0.88;
        transition: var(--transition);
    }

    .hero-panel:hover img {
        transform: scale(1.03);
        opacity: 1;
    }

    .frame-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(32,30,27,0.3) 0%, transparent 50%);
        pointer-events: none;
    }

    .discount-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: var(--safety);
        color: #fff;
        font-family: 'Archivo Black', sans-serif;
        font-size: 1.2rem;
        padding: 8px 14px;
        transform: rotate(5deg);
        box-shadow: 3px 3px 0 var(--charcoal);
        z-index: 2;
    }

    .stamp {
        position: absolute;
        top: -14px;
        left: -14px;
        background: var(--safety);
        color: #fff;
        font-family: 'Archivo Black', sans-serif;
        font-size: 0.85rem;
        padding: 10px 16px;
        transform: rotate(-3deg);
        box-shadow: 4px 4px 0 var(--charcoal);
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .panel-caption {
        background: var(--paper);
        border: 3px solid var(--charcoal);
        border-top: none;
        padding: 16px 18px;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.78rem;
        transition: var(--transition);
    }

    .panel-caption:hover {
        background: var(--concrete);
    }

    .panel-caption strong {
        display: block;
        font-family: 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 4px;
        text-transform: none;
    }

    .panel-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--safety);
        font-weight: 700;
        margin-top: 6px;
        cursor: pointer;
        transition: var(--transition);
    }

    .panel-cta:hover {
        gap: 12px;
        color: var(--safety-dark);
    }

    /* ========================================== */
    /* ===== SPEC STRIP ===== */
    /* ========================================== */
    .spec-strip {
        background: var(--charcoal);
        color: var(--concrete);
        margin-top: 56px;
        position: relative;
        z-index: 1;
    }

    .spec-strip-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }

    .spec-item {
        padding: 26px 24px;
        border-right: 1px solid rgba(255,255,255,0.1);
        transition: var(--transition);
    }

    .spec-item:last-child {
        border-right: none;
    }

    .spec-item:hover {
        background: rgba(255,255,255,0.03);
        transform: translateY(-2px);
    }

    .spec-num {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.7rem;
        color: var(--safety);
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .spec-item strong {
        display: block;
        font-family: 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.02rem;
        margin-bottom: 4px;
    }

    .spec-item strong i {
        color: var(--safety);
        margin-right: 6px;
        font-size: 0.9rem;
    }

    .spec-item p {
        font-size: 0.8rem;
        color: #a8a29a;
    }

    /* ========================================== */
    /* ===== KATEGORI SECTION ===== */
    /* ========================================== */
    .kategori {
        padding: 88px 0;
        background: var(--concrete);
    }

    .sec-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 36px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .sec-head h2 {
        font-size: 2rem;
        color: var(--charcoal);
    }

    .sec-link {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.78rem;
        border-bottom: 2px solid var(--charcoal);
        padding-bottom: 2px;
        color: var(--charcoal);
        text-decoration: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sec-link:hover {
        border-color: var(--safety);
        color: var(--safety);
        gap: 12px;
    }

    .grid-kat {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .kat-box {
        position: relative;
        height: 210px;
        overflow: hidden;
        border: 2px solid var(--charcoal);
        background-size: cover;
        background-position: center;
        text-decoration: none;
        transition: var(--transition);
    }

    .kat-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        border-color: var(--safety);
    }

    .kat-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(0deg, rgba(32,30,27,0.92) 0%, rgba(32,30,27,0.15) 55%);
        transition: var(--transition);
    }

    .kat-box:hover .kat-overlay {
        background: linear-gradient(0deg, rgba(255, 90, 31, 0.85) 0%, rgba(32,30,27,0.3) 55%);
    }

    .kat-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 18px;
        color: #fff;
    }

    .kat-index {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.7rem;
        color: var(--safety);
        margin-bottom: 6px;
        transition: var(--transition);
    }

    .kat-box:hover .kat-index {
        color: #fff;
    }

    .kat-content h3 {
        font-size: 1.15rem;
        margin-bottom: 2px;
    }

    .kat-content span {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.72rem;
        color: #d8d3c8;
    }

    .kat-content span i {
        margin-right: 4px;
    }

    /* Category Backgrounds */
    .kat-1 { background-image: url('https://images.unsplash.com/photo-1581094288338-2314dddb7ece?w=500&q=80'); }
    .kat-2 { background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=500&q=80'); }
    .kat-3 { background-image: url('https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=500&q=80'); }
    .kat-4 { background-image: url('https://images.unsplash.com/photo-1615873968403-89e068629265?w=500&q=80'); }
    .kat-5 { background-image: url('https://images.unsplash.com/photo-1632759145351-1d592919f522?w=500&q=80'); }
    .kat-6 { background-image: url('https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=500&q=80'); }

    /* ========================================== */
    /* ===== FEATURED PRODUCTS HOME ===== */
    /* ========================================== */
    .featured-products-home {
        padding: 5rem 0;
        background: var(--paper);
    }

    .featured-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .featured-header h2 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 0.5rem 0;
    }

    .featured-header h2 .highlight {
        color: var(--safety);
    }

    .featured-header p {
        color: #6b6459;
        font-size: 1rem;
    }

    .featured-grid-home {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .featured-card-home {
        background: var(--concrete);
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
        border: 2px solid var(--charcoal);
    }

    .featured-card-home:hover {
        transform: translateY(-8px);
        border-color: var(--safety);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .featured-image-home {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: var(--charcoal);
    }

    .featured-image-home img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .featured-card-home:hover .featured-image-home img {
        transform: scale(1.05);
    }

    .featured-badge-home {
        position: absolute;
        top: 0.8rem;
        left: 0.8rem;
        background: var(--safety);
        color: #fff;
        padding: 0.2rem 0.8rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .featured-overlay-home {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(32,30,27,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .featured-card-home:hover .featured-overlay-home {
        opacity: 1;
    }

    .btn-detail-home {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--safety);
        color: #fff;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.8rem;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition);
        border: 2px solid var(--safety);
    }

    .btn-detail-home:hover {
        background: transparent;
        color: var(--safety);
        transform: scale(1.05);
    }

    .featured-info-home {
        padding: 1.5rem;
    }

    .featured-info-home h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--charcoal);
        margin-bottom: 0.3rem;
    }

    .featured-category-home {
        display: inline-block;
        font-size: 0.7rem;
        color: var(--safety);
        font-weight: 600;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .featured-category-home i {
        margin-right: 0.2rem;
    }

    .featured-desc-home {
        color: #4a4640;
        font-size: 0.85rem;
        line-height: 1.6;
        margin-bottom: 0.8rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 40px;
    }

    .featured-footer-home {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .featured-price-home {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--safety);
        font-family: 'Archivo Black', sans-serif;
    }

    .btn-arrow-home {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--safety);
        color: #fff;
        text-decoration: none;
        transition: var(--transition);
        border: 2px solid var(--safety);
    }

    .btn-arrow-home:hover {
        background: transparent;
        color: var(--safety);
        transform: scale(1.1);
    }

    .view-all-wrapper {
        text-align: center;
        margin-top: 2.5rem;
    }

    .btn-view-all {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--safety);
        font-weight: 700;
        text-decoration: none;
        padding: 0.6rem 2rem;
        border: 2px solid var(--safety);
        border-radius: 6px;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition);
    }

    .btn-view-all:hover {
        background: var(--safety);
        color: #fff;
        gap: 1rem;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
    }

    /* ========================================== */
    /* ===== ABOUT SECTION ===== */
    /* ========================================== */
    .about {
        padding: 88px 0;
        background: var(--paper);
        border-top: 1px solid var(--rebar-line);
        border-bottom: 1px solid var(--rebar-line);
    }

    .about-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 56px;
        align-items: center;
    }

    .about-img {
        position: relative;
        border: 3px solid var(--charcoal);
        overflow: hidden;
        transition: var(--transition);
    }

    .about-img:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .about-img img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        display: block;
        transition: var(--transition);
    }

    .about-img:hover img {
        transform: scale(1.03);
    }

    .exp-badge {
        position: absolute;
        bottom: -18px;
        right: -18px;
        background: var(--safety);
        color: #fff;
        padding: 18px;
        text-align: center;
        box-shadow: 5px 5px 0 var(--charcoal);
        animation: pulse 2s infinite;
    }

    .exp-badge h3 {
        font-size: 2rem;
    }

    .exp-badge p {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.68rem;
        text-transform: uppercase;
        margin-top: 4px;
    }

    .about-info h2 {
        font-size: 2rem;
        color: var(--charcoal);
        margin-bottom: 16px;
    }

    .about-info p {
        color: #4a4640;
        margin-bottom: 24px;
        line-height: 1.7;
    }

    .checklist {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 28px;
    }

    .check-item {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        font-weight: 600;
        color: var(--charcoal);
        padding: 6px 0;
        transition: var(--transition);
    }

    .check-item:hover {
        padding-left: 8px;
    }

    .check-item i {
        color: var(--safety);
        margin-top: 3px;
        font-size: 1.1rem;
    }

    .btn-dark {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--charcoal);
        color: #fff;
        padding: 14px 26px;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        border: 2px solid var(--charcoal);
    }

    .btn-dark:hover {
        background: var(--safety);
        border-color: var(--safety);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
    }

    /* ========================================== */
    /* ===== CTA SECTION ===== */
    /* ========================================== */
    .cta {
        padding: 72px 0;
        background: var(--concrete);
    }

    .cta-card {
        background: var(--charcoal);
        color: #fff;
        padding: 56px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }

    .cta-card::before {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 120px;
        background: repeating-linear-gradient(-45deg, var(--safety) 0 14px, var(--charcoal) 14px 28px);
        opacity: 0.9;
    }

    .cta-badge {
        display: inline-block;
        background: rgba(255, 90, 31, 0.15);
        color: var(--safety);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 4px 12px;
        border: 1px solid rgba(255, 90, 31, 0.2);
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .cta-text h2 {
        font-size: 1.9rem;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .cta-text p {
        color: #a8a29a;
        position: relative;
        z-index: 1;
    }

    .cta-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .btn-yellow {
        background: var(--safety);
        color: #fff;
        padding: 16px 30px;
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        border: 2px solid var(--safety);
    }

    .btn-yellow:hover {
        background: transparent;
        color: var(--safety);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
    }

    .btn-outline-light {
        background: transparent;
        color: #fff;
        padding: 16px 30px;
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 2px solid rgba(255,255,255,0.2);
        transition: var(--transition);
    }

    .btn-outline-light:hover {
        background: rgba(255,255,255,0.05);
        border-color: var(--safety);
        color: var(--safety);
        transform: translateY(-3px);
    }

    /* ========================================== */
    /* ===== AOS FIX ===== */
    /* ========================================== */
    [data-aos] {
        pointer-events: none;
    }
    [data-aos].aos-animate {
        pointer-events: auto;
    }

    /* ========================================== */
    /* ===== ANIMATIONS ===== */
    /* ========================================== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.03);
        }
    }

    /* ========================================== */
    /* ===== RESPONSIVE STYLES ===== */
    /* ========================================== */

    @media (max-width: 1024px) {
        .hero-left h1 {
            font-size: 2.8rem;
        }

        .grid-kat {
            grid-template-columns: 1fr 1fr;
        }

        .featured-grid-home {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 992px) {
        .hero-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .hero-left h1 {
            font-size: 2.4rem;
        }

        .hero-panel .frame img {
            height: 300px;
        }

        .about-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .about-img img {
            height: 300px;
        }

        .spec-strip-grid {
            grid-template-columns: 1fr 1fr;
        }

        .spec-item {
            border-right: none;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 20px;
        }

        .spec-item:last-child {
            border-bottom: none;
        }

        .cta-card {
            flex-direction: column;
            text-align: center;
            padding: 40px;
        }

        .cta-card::before {
            display: none;
        }

        .cta-actions {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .top-strip-inner {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 4px;
        }

        .hero {
            padding: 40px 0 0;
        }

        .hero-left h1 {
            font-size: 2rem;
        }

        .hero-left p {
            font-size: 0.95rem;
        }

        .order-bar {
            flex-direction: column;
            padding: 8px;
            gap: 8px;
        }

        .order-bar input {
            text-align: center;
            padding: 8px 0;
        }

        .order-bar button {
            width: 100%;
            justify-content: center;
        }

        .search-icon {
            display: none;
        }

        .stamp {
            font-size: 0.7rem;
            padding: 6px 12px;
            top: -10px;
            left: -10px;
        }

        .discount-badge {
            font-size: 0.9rem;
            padding: 4px 10px;
            top: 10px;
            right: 10px;
        }

        .grid-kat {
            grid-template-columns: 1fr;
        }

        .kat-box {
            height: 180px;
        }

        .sec-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .featured-grid-home {
            grid-template-columns: 1fr;
        }

        .featured-image-home {
            height: 200px;
        }

        .about-info h2 {
            font-size: 1.6rem;
        }

        .exp-badge {
            bottom: -12px;
            right: -12px;
            padding: 12px 16px;
        }

        .exp-badge h3 {
            font-size: 1.5rem;
        }

        .cta-card {
            padding: 30px 24px;
        }

        .cta-text h2 {
            font-size: 1.5rem;
        }

        .cta-actions {
            flex-direction: column;
            width: 100%;
        }

        .cta-actions a {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 16px;
        }

        .hero-left h1 {
            font-size: 1.6rem;
        }

        .hero-tag {
            font-size: 0.65rem;
            padding: 6px 10px;
        }

        .popular-tags {
            font-size: 0.65rem;
            gap: 4px;
        }

        .popular-tags a {
            padding: 2px 8px;
            font-size: 0.65rem;
        }

        .spec-strip-grid {
            grid-template-columns: 1fr;
        }

        .spec-item {
            padding: 16px;
            text-align: center;
        }

        .about-img img {
            height: 220px;
        }

        .cta-card {
            padding: 24px 16px;
        }

        .cta-text h2 {
            font-size: 1.3rem;
        }

        .panel-caption {
            font-size: 0.7rem;
            padding: 12px 14px;
        }

        .panel-caption strong {
            font-size: 0.85rem;
        }

        .featured-image-home {
            height: 180px;
        }

        .featured-info-home {
            padding: 1rem;
        }

        .featured-info-home h3 {
            font-size: 0.95rem;
        }

        .featured-desc-home {
            font-size: 0.8rem;
            min-height: 35px;
        }

        .featured-price-home {
            font-size: 1rem;
        }
    }
</style>

{{-- ========================================== --}}
{{-- AOS SCRIPT --}}
{{-- ========================================== --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: false,
        offset: 100,
        easing: 'ease-in-out',
        mirror: true
    });
</script>

@endsection