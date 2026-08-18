{{-- resources/views/products/index.blade.php --}}

@extends('layouts.app')

@section('content')

{{-- ========================================== --}}
{{-- TOP INFO STRIP --}}
{{-- ========================================== --}}
<div class="top-strip" data-aos="fade-down" data-aos-delay="0">
    <div class="container top-strip-inner">
        <span>
            <i class="fas fa-boxes"></i> Katalog Produk Lengkap — 7 Kategori Utama
        </span>
        <span class="accent">
            <i class="fas fa-check-circle"></i> Ready Stock — Kirim Hari Ini
        </span>
    </div>
</div>

{{-- ========================================== --}}
{{-- BANNER PRODUK --}}
{{-- ========================================== --}}
<section class="products-banner blueprint">
    <div class="banner-overlay"></div>
    <div class="container">
        <div class="banner-content" data-aos="fade-up">
            <div class="banner-badge">
                <i class="fas fa-store"></i> 
                <span>Katalog Material Bangunan</span>
            </div>
            <h1>
                Produk <span class="highlight">Material Bangunan</span>
            </h1>
            <p>
                Temukan berbagai produk berkualitas untuk kebutuhan 
                konstruksi, renovasi, dan interior rumah Anda
            </p>
            <div class="banner-stats">
                <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                    <span class="number" data-count="{{ $products->count() }}">0</span>
                    <span class="label">Total Produk</span>
                </div>
                <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                    <span class="number" data-count="{{ $categories->count() }}">0</span>
                    <span class="label">Kategori</span>
                </div>
                <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                    <span class="number" data-count="{{ $featuredProducts->count() }}">0</span>
                    <span class="label">Unggulan</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- PRODUCTS SECTION --}}
{{-- ========================================== --}}
<section class="products-section">
    <div class="container">
        
        {{-- Filter & Toolbar --}}
        <div class="products-toolbar" data-aos="fade-up">
            <div class="toolbar-left">
                <div class="category-filter">
                    <button class="filter-btn {{ !request('category') ? 'active' : '' }}" 
                            onclick="window.location.href='{{ route('products.index') }}'">
                        <i class="fas fa-th-list"></i> Semua
                    </button>
                    @foreach($categories as $cat)
                        <button class="filter-btn {{ request('category') == $cat->slug ? 'active' : '' }}"
                                onclick="window.location.href='{{ route('products.index', ['category' => $cat->slug]) }}'">
                            @if($cat->icon)
                                <i class="{{ $cat->icon }}"></i>
                            @else
                                <i class="fas fa-tag"></i>
                            @endif
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="toolbar-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <form action="{{ route('products.index') }}" method="GET" id="searchForm">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" 
                               name="search" 
                               placeholder="Cari produk..." 
                               value="{{ request('search') }}"
                               onchange="this.form.submit()">
                    </form>
                </div>
                
                <div class="sort-box">
                    <form action="{{ route('products.index') }}" method="GET" id="sortForm">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <select name="sort" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                <i class="fas fa-clock"></i> Terbaru
                            </option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                <i class="fas fa-arrow-up"></i> Harga Terendah
                            </option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                <i class="fas fa-arrow-down"></i> Harga Tertinggi
                            </option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
                                <i class="fas fa-sort-alpha-up"></i> Nama A-Z
                            </option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        {{-- Active Filter Info --}}
        @if(request('category') || request('search'))
            <div class="filter-info" data-aos="fade-up">
                <span>
                    <i class="fas fa-filter"></i>
                    Filter aktif:
                    @if(request('category'))
                        <span class="filter-tag">
                            <i class="fas fa-tag"></i>
                            {{ $activeCategory ? $activeCategory->name : request('category') }}
                            <a href="{{ route('products.index', array_merge(request()->except('category'))) }}">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                    @endif
                    @if(request('search'))
                        <span class="filter-tag">
                            <i class="fas fa-search"></i>
                            "{{ request('search') }}"
                            <a href="{{ route('products.index', array_merge(request()->except('search'))) }}">
                                <i class="fas fa-times"></i>
                            </a>
                        </span>
                    @endif
                </span>
                <span class="result-count">
                    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} 
                        dari {{ $products->total() }} produk
                    @else
                        Menampilkan {{ $products->count() }} produk
                    @endif
                </span>
            </div>
        @endif

        {{-- Products Grid --}}
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card" data-category="{{ $product->category_id }}" 
                         data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        @if($product->is_featured)
                            <div class="product-badge featured">
                                <i class="fas fa-star"></i> Unggulan
                            </div>
                        @endif
                        
                        <div class="product-image">
                            @if($product->image)
                                @if(filter_var($product->image, FILTER_VALIDATE_URL))
                                    <img src="{{ $product->image }}" 
                                         alt="{{ $product->name }}" 
                                         loading="lazy">
                                @else
                                    @php
                                        $imageName = basename($product->image);
                                        $imagePath = 'images/products/' . $imageName;
                                    @endphp
                                    <img src="{{ asset($imagePath) }}" 
                                         alt="{{ $product->name }}" 
                                         loading="lazy">
                                @endif
                            @else
                                <img src="https://via.placeholder.com/300x300/1a472a/ffffff?text={{ urlencode($product->name) }}" 
                                     alt="{{ $product->name }}">
                            @endif
                            
                            <div class="product-actions">
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="action-btn" 
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="action-btn" 
                                        onclick="addToWishlist({{ $product->id }})" 
                                        title="Tambahkan ke Wishlist">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="action-btn" 
                                        onclick="quickView({{ $product->id }})" 
                                        title="Quick View">
                                    <i class="fas fa-expand"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="product-info">
                            @if($product->category)
                                <span class="product-category">
                                    @php
                                        $icons = [
                                            'material-bangunan' => '🏗️',
                                            'atap-penutup' => '🏠',
                                            'cat' => '🎨',
                                            'keramik' => '🧱',
                                            'sanitary' => '🚽',
                                        ];
                                    @endphp
                                    {{ $icons[$product->category->slug] ?? '' }}
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            
                            <h3>
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <p class="product-description">
                                {{ Str::limit($product->description ?? '', 80) }}
                            </p>
                            
                            <div class="product-footer">
                                <span class="product-stock {{ ($product->stock ?? 'Tersedia') == 'Tersedia' ? 'in-stock' : 'out-stock' }}">
                                    <i class="fas fa-circle"></i> {{ $product->stock ?? 'Tersedia' }}
                                </span>
                            </div>
                            
                            <a href="{{ route('products.show', $product->slug) }}" class="btn-detail">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="pagination-wrapper" data-aos="fade-up">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="empty-products" data-aos="fade-up">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3>Tidak ada produk ditemukan</h3>
                <p>
                    @if(request('search'))
                        Tidak ada produk dengan kata kunci "{{ request('search') }}"
                    @elseif(request('category'))
                        Belum ada produk di kategori ini
                    @else
                        Belum ada produk yang tersedia
                    @endif
                </p>
                <a href="{{ route('products.index') }}" class="btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Semua Produk
                </a>
            </div>
        @endif
    </div>
</section>

{{-- ========================================== --}}
{{-- FEATURED PRODUCTS --}}
{{-- ========================================== --}}
@if($featuredProducts->count() > 0)
<section class="featured-products">
    <div class="container">
        <div class="featured-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-star"></i> REKOMENDASI</span>
            <h2>Produk <span class="highlight">Unggulan</span> Kami</h2>
            <p>Pilihan terbaik untuk kebutuhan bangunan Anda</p>
        </div>

        <div class="featured-grid">
            @foreach($featuredProducts as $product)
                <div class="featured-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="featured-image">
                        @if($product->image)
                            @if(filter_var($product->image, FILTER_VALIDATE_URL))
                                <img src="{{ $product->image }}" 
                                     alt="{{ $product->name }}" 
                                     loading="lazy">
                            @else
                                @php
                                    $imageName = basename($product->image);
                                    $imagePath = 'images/products/' . $imageName;
                                @endphp
                                <img src="{{ asset($imagePath) }}" 
                                     alt="{{ $product->name }}" 
                                     loading="lazy">
                            @endif
                        @else
                            <img src="https://via.placeholder.com/400x300/1a472a/ffffff?text={{ urlencode($product->name) }}" 
                                 alt="{{ $product->name }}">
                        @endif
                        <div class="featured-overlay">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn-primary">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                    <div class="featured-info">
                        <h3>{{ $product->name }}</h3>
                        @if($product->category)
                            <span class="featured-category">
                                <i class="fas fa-tag"></i> {{ $product->category->name }}
                            </span>
                        @endif
                        {{-- Harga disembunyikan --}}
                        {{-- <span class="featured-price">{{ $product->formatted_price ?? 'Rp 0' }}</span> --}}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================================== --}}
{{-- CTA BANNER --}}
{{-- ========================================== --}}
<section class="cta-banner">
    <div class="container">
        <div class="cta-card" data-aos="zoom-in">
            <div class="cta-text">
                <span class="cta-badge"><i class="fas fa-headset"></i> BUTUH BANTUAN?</span>
                <h3>Butuh Bantuan Memilih Produk?</h3>
                <p>Tim kami siap membantu Anda memilih produk yang tepat</p>
            </div>
            <div class="cta-buttons">
                <a href="https://wa.me/6281234567890" target="_blank" class="btn-primary" data-aos="fade-up" data-aos-delay="100">
                    <i class="fab fa-whatsapp"></i> Chat via WA
                </a>
                <a href="#" class="btn-secondary" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-phone-alt"></i> Hubungi Kami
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

    .highlight {
        color: var(--safety);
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
    /* ===== BLUEPRINT BACKDROP ===== */
    /* ========================================== */
    .blueprint {
        background-image:
            linear-gradient(rgba(61,82,102,0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(61,82,102,0.08) 1px, transparent 1px);
        background-size: 28px 28px;
    }

    /* ========================================== */
    /* ===== PRODUCTS BANNER ===== */
    /* ========================================== */
    .products-banner {
        position: relative;
        padding: 4rem 2rem;
        background: var(--concrete);
        overflow: hidden;
    }

    .products-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 50%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 90, 31, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .banner-overlay {
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(255, 90, 31, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(255, 90, 31, 0.02) 0%, transparent 50%);
        pointer-events: none;
    }

    .banner-content {
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .banner-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--charcoal);
        color: var(--concrete);
        padding: 0.4rem 1.2rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 1rem;
        font-family: 'IBM Plex Mono', monospace;
        transition: var(--transition);
    }

    .banner-badge:hover {
        background: var(--safety);
        transform: translateY(-2px);
    }

    .banner-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 1rem 0;
    }

    .banner-content h1 .highlight {
        color: var(--safety);
    }

    .banner-content p {
        font-size: 1.15rem;
        color: #4a4640;
        max-width: 700px;
        margin: 0 auto 2rem;
        line-height: 1.8;
    }

    .banner-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        padding-top: 2rem;
        border-top: 2px solid var(--rebar-line);
    }

    .banner-stats .stat-item {
        text-align: center;
    }

    .banner-stats .number {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--safety);
        font-family: 'Archivo Black', sans-serif;
    }

    .banner-stats .label {
        color: #6b6459;
        font-size: 0.8rem;
        font-weight: 500;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ========================================== */
    /* ===== PRODUCTS SECTION ===== */
    /* ========================================== */
    .products-section {
        padding: 3rem 2rem;
        background: var(--paper);
    }

    /* Toolbar */
    .products-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        background: var(--concrete);
        padding: 1rem 1.5rem;
        border-radius: var(--radius);
        border: 2px solid var(--charcoal);
    }

    .toolbar-left {
        flex: 1;
        min-width: 200px;
    }

    .category-filter {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 0.4rem 1rem;
        border: 2px solid var(--charcoal);
        border-radius: 6px;
        background: transparent;
        color: var(--charcoal);
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-btn:hover {
        border-color: var(--safety);
        color: var(--safety);
        transform: translateY(-2px);
    }

    .filter-btn.active {
        background: var(--safety);
        border-color: var(--safety);
        color: #fff;
    }

    .filter-btn i {
        margin-right: 0.3rem;
    }

    .toolbar-right {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-box {
        display: flex;
        align-items: center;
        background: var(--paper);
        border: 2px solid var(--charcoal);
        border-radius: 6px;
        padding: 0.3rem 1rem;
        transition: var(--transition);
    }

    .search-box:focus-within {
        border-color: var(--safety);
        box-shadow: 0 0 0 3px rgba(255, 90, 31, 0.15);
    }

    .search-box i {
        color: #6b6459;
        margin-right: 0.5rem;
    }

    .search-box form {
        display: flex;
        align-items: center;
    }

    .search-box input {
        border: none;
        background: transparent;
        padding: 0.5rem 0;
        outline: none;
        font-size: 0.9rem;
        width: 200px;
        color: var(--charcoal);
        font-family: 'Barlow', sans-serif;
    }

    .search-box input::placeholder {
        color: #6b6459;
    }

    .sort-box select {
        padding: 0.5rem 1rem;
        border: 2px solid var(--charcoal);
        border-radius: 6px;
        background: var(--paper);
        font-size: 0.8rem;
        color: var(--charcoal);
        cursor: pointer;
        outline: none;
        transition: var(--transition);
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sort-box select:hover,
    .sort-box select:focus {
        border-color: var(--safety);
    }

    /* Filter Info */
    .filter-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 1rem;
        background: var(--concrete);
        border-radius: 6px;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 0.5rem;
        border: 1px solid var(--rebar-line);
    }

    .filter-info span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        color: #6b6459;
        font-size: 0.85rem;
        font-family: 'IBM Plex Mono', monospace;
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: var(--paper);
        color: var(--charcoal);
        padding: 0.2rem 0.8rem;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.8rem;
        border: 1px solid var(--rebar-line);
    }

    .filter-tag a {
        color: var(--safety);
        text-decoration: none;
        transition: var(--transition);
    }

    .filter-tag a:hover {
        color: var(--safety-dark);
        transform: scale(1.1);
    }

    .result-count {
        color: #6b6459;
        font-size: 0.8rem;
        font-family: 'IBM Plex Mono', monospace;
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .product-card {
        background: var(--paper);
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
        border: 2px solid var(--charcoal);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        border-color: var(--safety);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        z-index: 1;
        padding: 0.3rem 1rem;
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

    .product-badge.featured {
        background: var(--safety);
        color: #fff;
    }

    .product-image {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: var(--concrete);
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-actions {
        position: absolute;
        top: 1rem;
        right: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        opacity: 0;
        transform: translateX(20px);
        transition: var(--transition);
    }

    .product-card:hover .product-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 2px solid var(--charcoal);
        background: var(--paper);
        color: var(--charcoal);
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn:hover {
        background: var(--safety);
        border-color: var(--safety);
        color: #fff;
        transform: scale(1.1);
    }

    .product-info {
        padding: 1.5rem;
    }

    .product-category {
        color: var(--safety);
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-family: 'IBM Plex Mono', monospace;
    }

    .product-info h3 {
        margin: 0.5rem 0;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .product-info h3 a {
        color: var(--charcoal);
        text-decoration: none;
        transition: var(--transition);
    }

    .product-info h3 a:hover {
        color: var(--safety);
    }

    .product-description {
        color: #4a4640;
        font-size: 0.85rem;
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .product-stock {
        font-size: 0.7rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .product-stock i {
        font-size: 0.5rem;
    }

    .in-stock {
        color: #22c55e;
    }

    .out-stock {
        color: #ef4444;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--safety);
        font-weight: 700;
        text-decoration: none;
        transition: var(--transition);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid transparent;
        padding-bottom: 2px;
    }

    .btn-detail:hover {
        gap: 1rem;
        border-color: var(--safety);
    }

    /* Empty State */
    .empty-products {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--concrete);
        border-radius: var(--radius);
        border: 2px solid var(--charcoal);
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--rebar-line);
        margin-bottom: 1rem;
    }

    .empty-products h3 {
        font-size: 1.5rem;
        color: var(--charcoal);
        margin-bottom: 0.5rem;
        font-family: 'Archivo Black', sans-serif;
    }

    .empty-products p {
        color: #6b6459;
        margin-bottom: 1.5rem;
        font-family: 'Barlow', sans-serif;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--safety);
        color: #fff;
        padding: 0.8rem 2rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 700;
        transition: var(--transition);
        border: 2px solid var(--safety);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary:hover {
        background: transparent;
        color: var(--safety);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
    }

    /* ========================================== */
    /* ===== FEATURED PRODUCTS ===== */
    /* ========================================== */
    .featured-products {
        padding: 4rem 2rem;
        background: var(--concrete);
        border-top: 1px solid var(--rebar-line);
        border-bottom: 1px solid var(--rebar-line);
    }

    .featured-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .featured-header h2 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--charcoal);
        margin-bottom: 0.5rem;
    }

    .featured-header h2 .highlight {
        color: var(--safety);
    }

    .featured-header p {
        color: #6b6459;
        font-size: 1.05rem;
    }

    .featured-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .featured-card {
        background: var(--paper);
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
        border: 2px solid var(--charcoal);
    }

    .featured-card:hover {
        transform: translateY(-8px);
        border-color: var(--safety);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .featured-image {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: var(--concrete);
    }

    .featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .featured-card:hover .featured-image img {
        transform: scale(1.05);
    }

    .featured-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(32,30,27,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .featured-card:hover .featured-overlay {
        opacity: 1;
    }

    .featured-overlay .btn-primary {
        background: var(--safety);
        color: #fff;
        padding: 0.6rem 1.5rem;
        font-size: 0.8rem;
    }

    .featured-overlay .btn-primary:hover {
        background: transparent;
        color: var(--safety);
    }

    .featured-info {
        padding: 1.5rem;
        text-align: center;
    }

    .featured-info h3 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--charcoal);
        margin-bottom: 0.3rem;
    }

    .featured-category {
        display: block;
        font-size: 0.75rem;
        color: #6b6459;
        margin-bottom: 0.5rem;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .featured-category i {
        margin-right: 0.2rem;
    }

    /* ========================================== */
    /* ===== CTA BANNER ===== */
    /* ========================================== */
    .cta-banner {
        padding: 3rem 2rem;
        background: var(--charcoal);
    }

    .cta-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1280px;
        margin: 0 auto;
        gap: 2rem;
        flex-wrap: wrap;
        color: #fff;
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
        padding: 0.3rem 1rem;
        border: 1px solid rgba(255, 90, 31, 0.2);
        margin-bottom: 0.5rem;
    }

    .cta-text h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        font-family: 'Archivo Black', sans-serif;
        text-transform: uppercase;
    }

    .cta-text p {
        color: #94a3b8;
        font-size: 1rem;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: transparent;
        color: #fff;
        padding: 0.8rem 2rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        border: 2px solid rgba(255,255,255,0.2);
        transition: var(--transition);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-secondary:hover {
        background: rgba(255,255,255,0.05);
        border-color: var(--safety);
        color: var(--safety);
        transform: translateY(-3px);
    }

    /* ========================================== */
    /* ===== PAGINATION ===== */
    /* ========================================== */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    .pagination-wrapper nav {
        display: flex;
        gap: 0.5rem;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border: 2px solid var(--charcoal);
        border-radius: 6px;
        color: var(--charcoal);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        min-width: 40px;
    }

    .pagination-wrapper a:hover {
        border-color: var(--safety);
        color: var(--safety);
        transform: translateY(-2px);
    }

    .pagination-wrapper .active span {
        background: var(--safety);
        border-color: var(--safety);
        color: #fff;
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

    /* ========================================== */
    /* ===== RESPONSIVE ===== */
    /* ========================================== */

    @media (max-width: 1024px) {
        .banner-content h1 {
            font-size: 2.8rem;
        }

        .products-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .toolbar-right {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box input {
            width: 100%;
        }

        .sort-box select {
            width: 100%;
        }

        .cta-card {
            flex-direction: column;
            text-align: center;
        }

        .cta-buttons {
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

        .banner-content h1 {
            font-size: 2.2rem;
        }

        .banner-content p {
            font-size: 1rem;
        }

        .banner-stats {
            gap: 2rem;
            flex-wrap: wrap;
        }

        .banner-stats .number {
            font-size: 1.8rem;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }

        .featured-grid {
            grid-template-columns: 1fr 1fr;
        }

        .filter-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .category-filter {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }

        .filter-btn {
            font-size: 0.7rem;
            padding: 0.3rem 0.8rem;
            white-space: nowrap;
        }
    }

    @media (max-width: 480px) {
        .banner-content h1 {
            font-size: 1.8rem;
        }

        .banner-content p {
            font-size: 0.9rem;
        }

        .banner-stats {
            gap: 1.5rem;
        }

        .banner-stats .number {
            font-size: 1.5rem;
        }

        .banner-stats .label {
            font-size: 0.65rem;
        }

        .products-grid {
            grid-template-columns: 1fr;
        }

        .featured-grid {
            grid-template-columns: 1fr;
        }

        .container {
            padding: 0 1rem;
        }

        .product-image {
            height: 180px;
        }

        .cta-text h3 {
            font-size: 1.3rem;
        }

        .cta-buttons {
            flex-direction: column;
        }

        .cta-buttons a {
            width: 100%;
            justify-content: center;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            padding: 0.3rem 0.6rem;
            font-size: 0.7rem;
            min-width: 30px;
        }
    }
</style>

{{-- ========================================== --}}
{{-- AOS SCRIPT --}}
{{-- ========================================== --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// AOS Init
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 800,
        once: false,
        offset: 100,
        easing: 'ease-in-out',
        mirror: true
    });
});

// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('.banner-stats .number[data-count]');
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-count'));
        const duration = 1500;
        const increment = target / (duration / 20);
        let current = 0;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            stat.textContent = target;
                            clearInterval(timer);
                        } else {
                            stat.textContent = Math.floor(current);
                        }
                    }, 20);
                    observer.unobserve(entry.target);
                }
            });
        });

        observer.observe(stat);
    });
});

// Wishlist functionality
function addToWishlist(productId) {
    const btn = event.currentTarget;
    const icon = btn.querySelector('i');
    
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        btn.style.background = '#FF5A1F';
        btn.style.borderColor = '#FF5A1F';
        btn.style.color = 'white';
        alert('Produk ditambahkan ke wishlist! ❤️');
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        btn.style.background = '#FFFDF9';
        btn.style.borderColor = '#201E1B';
        btn.style.color = '#201E1B';
        alert('Produk dihapus dari wishlist');
    }
}

// Quick View functionality
function quickView(productId) {
    alert('Quick View untuk produk ID: ' + productId + '\nFitur ini akan segera hadir! 🚀');
}
</script>

@endsection