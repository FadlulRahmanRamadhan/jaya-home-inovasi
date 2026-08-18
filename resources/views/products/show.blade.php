{{-- resources/views/products/show.blade.php --}}

@extends('layouts.app')

@section('content')

{{-- ========================================== --}}
{{-- TOP INFO STRIP --}}
{{-- ========================================== --}}
<div class="top-strip">
    <div class="container top-strip-inner">
        <span>
            <i class="fas fa-box"></i> Detail Produk — {{ $product->name }}
        </span>
        <span class="accent">
            <i class="fas fa-check-circle"></i> Ready Stock — Kirim Hari Ini
        </span>
    </div>
</div>

{{-- ========================================== --}}
{{-- PRODUCT DETAIL --}}
{{-- ========================================== --}}
<section class="product-detail">
    <div class="container">

        {{-- Breadcrumb --}}
        <nav class="breadcrumb">
            <a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}">Produk</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">
                    {{ $product->category->name }}
                </a>
                <span>/</span>
            @endif
            <span>{{ $product->name }}</span>
        </nav>

        {{-- Product Detail Grid --}}
        <div class="detail-grid">

            {{-- Left: Images --}}
            <div class="detail-images">
                {{-- Main Image --}}
                <div class="main-image">
                    @if($product->image)
                        @if(filter_var($product->image, FILTER_VALIDATE_URL))
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" id="mainImage">
                        @else
                            @php $imageName = basename($product->image); @endphp
                            <img src="{{ asset('images/products/' . $imageName) }}" alt="{{ $product->name }}" id="mainImage">
                        @endif
                    @else
                        <img src="https://via.placeholder.com/600x400/1a472a/ffffff?text={{ urlencode($product->name) }}" alt="{{ $product->name }}">
                    @endif

                    @if($product->is_featured)
                        <span class="featured-badge">
                            <i class="fas fa-star"></i> Unggulan
                        </span>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @php
                    $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
                @endphp
                @if($images && count($images) > 0)
                    <div class="thumbnails">
                        @foreach($images as $image)
                            @if(filter_var($image, FILTER_VALIDATE_URL))
                                <img src="{{ $image }}" alt="{{ $product->name }}" onclick="changeImage(this.src)" class="{{ $loop->first ? 'active' : '' }}">
                            @else
                                <img src="{{ asset('images/products/' . basename($image)) }}" alt="{{ $product->name }}" onclick="changeImage(this.src)" class="{{ $loop->first ? 'active' : '' }}">
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right: Product Info --}}
            <div class="detail-info">
                @if($product->category)
                    <div class="product-meta">
                        <span class="category-badge">
                            @if($product->category->icon) <i class="{{ $product->category->icon }}"></i> @endif
                            {{ $product->category->name }}
                        </span>
                        <span class="product-code">SKU: #{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                @endif

                <h1>{{ $product->name }}</h1>

                <div class="price-stock">
                   {{-- <span class="price">{{ $product->formatted_price }}</span> --}}
                    <span class="stock-status {{ $product->stock == 'Tersedia' ? 'available' : 'unavailable' }}">
                        <i class="fas fa-circle"></i> {{ $product->stock ?? 'Tersedia' }}
                    </span>
                </div>

                <div class="description">
                    <h3>Deskripsi Produk</h3>
                    <p>{{ $product->description }}</p>
                </div>

                @if($product->specification)
                    <div class="specifications">
                        <h3>Spesifikasi</h3>
                        <div class="spec-grid">
                            @php $specs = is_array($product->specification) ? $product->specification : json_decode($product->specification, true); @endphp
                            @foreach($specs ?? [] as $key => $value)
                                <div class="spec-item">
                                    <span class="spec-key">{{ $key }}</span>
                                    <span class="spec-value">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="action-buttons">
                    <a href="#" class="btn-primary">
                        <i class="fas fa-shopping-cart"></i> Beli Sekarang
                    </a>
                    <a href="https://wa.me/6285274364777?text=Halo%20Jaya%20Home%20Inovasi%2C%20saya%20ingin%20tanya%20tentang%20produk%20{{ urlencode($product->name) }}" target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> Tanya via WA
                    </a>
                </div>

                <div class="product-share">
                    <span>Bagikan:</span>
                    <a href="#" onclick="shareProduct('facebook')" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" onclick="shareProduct('twitter')" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" onclick="shareProduct('whatsapp')" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" onclick="shareProduct('email')" title="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- TYPE PRODUK ALDERON --}}
        {{-- ========================================== --}}
        @if($product->slug == 'alderon')
        <section class="product-types">
            <div class="types-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-layer-group"></i> TYPE PRODUK</span>
                <h2>Pilihan <span class="highlight">Alderon</span></h2>
                <p>Pilih type yang sesuai dengan kebutuhan bangunan Anda</p>
            </div>

            {{-- Tabs Navigation --}}
            <div class="types-tabs" data-aos="fade-up">
                <button class="tab-btn active" data-tab="double-layer">
                    <i class="fas fa-layer-group"></i> Double Layer <span class="tab-count">4</span>
                </button>
                <button class="tab-btn" data-tab="single-layer">
                    <i class="fas fa-border-all"></i> Single Layer <span class="tab-count">3</span>
                </button>
                <button class="tab-btn" data-tab="aksesoris">
                    <i class="fas fa-tools"></i> Aksesoris <span class="tab-count">3</span>
                </button>
            </div>

            {{-- TAB 1: DOUBLE LAYER --}}
            <div class="tab-content active" id="double-layer">
                <div class="type-grid">
                    @php
                        $doubleLayer = [
                            ['name' => 'Putih Dof', 'color' => 'f5f5f0', 'text' => '333333'],
                            ['name' => 'Abu-abu', 'color' => '9ca3af', 'text' => 'ffffff'],
                            ['name' => 'Biru', 'color' => '3b82f6', 'text' => 'ffffff'],
                            ['name' => 'Translucent', 'color' => 'cbd5e1', 'text' => '333333', 'extra' => '⭐ Tembus Cahaya 30%'],
                        ];
                    @endphp
                    @foreach($doubleLayer as $index => $item)
                    <div class="type-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="type-image">
                            <img src="https://via.placeholder.com/400x300/{{ $item['color'] }}/{{ $item['text'] }}?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="type-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="type-specs">
                                <div class="spec-item-mini">
                                    <span class="spec-label">Ketebalan</span>
                                    <span class="spec-value">10 mm</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Lebar Efektif</span>
                                    <span class="spec-value">86 cm</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Panjang</span>
                                    <span class="spec-value">4, 5, 6 m</span>
                                </div>
                                @if(isset($item['extra']))
                                <div class="spec-item-mini highlight-spec">
                                    <span class="spec-label">{{ $item['extra'] }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 2: SINGLE LAYER --}}
            <div class="tab-content" id="single-layer">
                <div class="type-grid">
                    @php
                        $singleLayer = [
                            ['name' => 'Greca', 'tebal' => '1.2 mm', 'lebar' => '76 cm'],
                            ['name' => 'Roma', 'tebal' => '1.2 mm', 'lebar' => '76.4 cm'],
                            ['name' => 'Trimdeck', 'tebal' => '-', 'lebar' => '76.5 cm'],
                        ];
                    @endphp
                    @foreach($singleLayer as $index => $item)
                    <div class="type-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="type-image">
                            <img src="https://via.placeholder.com/400x300/1a472a/ffffff?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="type-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="type-specs">
                                <div class="spec-item-mini">
                                    <span class="spec-label">Ketebalan</span>
                                    <span class="spec-value">{{ $item['tebal'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Lebar Efektif</span>
                                    <span class="spec-value">{{ $item['lebar'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Panjang</span>
                                    <span class="spec-value">6 m</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 3: AKSESORIS --}}
            <div class="tab-content" id="aksesoris">
                <div class="type-grid">
                    @php
                        $aksesoris = [
                            ['name' => 'Nok / Perabung', 'desc' => '3 Type | Penutup sambungan atap'],
                            ['name' => 'Baut Single Layer', 'desc' => 'Untuk pemasangan single layer'],
                            ['name' => 'Baut Double Layer', 'desc' => 'Untuk pemasangan double layer'],
                        ];
                    @endphp
                    @foreach($aksesoris as $index => $item)
                    <div class="type-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="type-image">
                            <img src="https://via.placeholder.com/400x300/1a472a/ffffff?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="type-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="type-specs">
                                <div class="spec-item-mini">
                                    <span class="spec-label">Fungsi</span>
                                    <span class="spec-value">{{ $item['desc'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ========================================== --}}
        {{-- TYPE PRODUK RUCIKA --}}
        {{-- ========================================== --}}
      @if($product->slug == 'rucika')
        <section class="product-types">
            <div class="types-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-pipe"></i> TYPE PRODUK</span>
                <h2>Pilihan <span class="highlight">Rucika</span></h2>
                <p>Pilih type yang sesuai dengan kebutuhan instalasi Anda</p>
            </div>

            {{-- Tabs Navigation --}}
            <div class="types-tabs" data-aos="fade-up">
                <button class="tab-btn active" data-tab="rucika-pipe">
                    <i class="fas fa-pipe"></i> Rucika Pipe <span class="tab-count">3</span>
                </button>
                <button class="tab-btn" data-tab="rucika-fitting">
                    <i class="fas fa-plug"></i> Rucika Fitting <span class="tab-count">2</span>
                </button>
            </div>

            {{-- TAB 1: RUCIKA PIPE (3 TYPE) --}}
            <div class="tab-content active" id="rucika-pipe">
                <div class="type-grid">
                    @php
                        $rucikaPipe = [
                            [
                                'name' => 'Rucika JIS',
                                'standar' => 'Standar JIS (Japanese Industrial Standard)',
                                'ukuran' => '1/2" - 6"',
                                'warna' => 'Putih / Abu-abu',
                                'kegunaan' => 'Instalasi air bersih & drainase'
                            ],
                            [
                                'name' => 'Rucika Kelen Green',
                                'standar' => 'Standar SNI 06-0084-2002',
                                'ukuran' => '1/2" - 4"',
                                'warna' => 'Hijau',
                                'kegunaan' => 'Instalasi air bersih, ramah lingkungan'
                            ],
                            [
                                'name' => 'Rucika Standart',
                                'standar' => 'Standar Nasional Indonesia (SNI)',
                                'ukuran' => '1/2" - 8"',
                                'warna' => 'Putih / Abu-abu',
                                'kegunaan' => 'Instalasi air bersih & drainase umum'
                            ],
                        ];
                    @endphp
                    @foreach($rucikaPipe as $index => $item)
                    <div class="type-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="type-image">
                            <img src="https://via.placeholder.com/400x300/1a472a/ffffff?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="type-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="type-specs">
                                <div class="spec-item-mini">
                                    <span class="spec-label">Standar</span>
                                    <span class="spec-value">{{ $item['standar'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Ukuran</span>
                                    <span class="spec-value">{{ $item['ukuran'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Warna</span>
                                    <span class="spec-value">{{ $item['warna'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Kegunaan</span>
                                    <span class="spec-value">{{ $item['kegunaan'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 2: RUCIKA FITTING (2 TYPE) --}}
            <div class="tab-content" id="rucika-fitting">
                <div class="type-grid">
                    @php
                        $rucikaFitting = [
                            [
                                'name' => 'RUCIKA Fitting UPVC',
                                'bahan' => 'UPVC (Unplasticized Polyvinyl Chloride)',
                                'ukuran' => '1/2" - 4"',
                                'jenis' => 'Sambungan, Elbow, Tee, Reducer, Cap',
                                'kegunaan' => 'Instalasi air bersih & drainase'
                            ],
                            [
                                'name' => 'RUCIKA KELEN GREEN',
                                'bahan' => 'PVC Green (Ramah Lingkungan)',
                                'ukuran' => '1/2" - 4"',
                                'jenis' => 'Sambungan, Elbow, Tee, Reducer, Cap',
                                'kegunaan' => 'Instalasi air bersih, ramah lingkungan'
                            ],
                        ];
                    @endphp
                    @foreach($rucikaFitting as $index => $item)
                    <div class="type-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="type-image">
                            <img src="https://via.placeholder.com/400x300/2563eb/ffffff?text={{ urlencode($item['name']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="type-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="type-specs">
                                <div class="spec-item-mini">
                                    <span class="spec-label">Bahan</span>
                                    <span class="spec-value">{{ $item['bahan'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Ukuran</span>
                                    <span class="spec-value">{{ $item['ukuran'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Jenis</span>
                                    <span class="spec-value">{{ $item['jenis'] }}</span>
                                </div>
                                <div class="spec-item-mini">
                                    <span class="spec-label">Kegunaan</span>
                                    <span class="spec-value">{{ $item['kegunaan'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- ========================================== --}}
        {{-- ARTIKEL PRODUK --}}
        {{-- ========================================== --}}
        <section class="product-article">
            <div class="article-header">
                <span class="section-label"><i class="fas fa-info-circle"></i> INFORMASI LENGKAP</span>
                <h2>Tentang <span class="highlight">{{ $product->name }}</span></h2>
                <p class="article-subtitle">Semua yang perlu Anda ketahui tentang produk ini</p>
            </div>

            <div class="article-content">

                {{-- Keunggulan Produk --}}
                <div class="article-section">
                    <h3><i class="fas fa-star"></i> Keunggulan Produk</h3>
                    <ul class="article-list">
                        <li><i class="fas fa-check-circle"></i> <span>Material berkualitas tinggi dengan standar industri</span></li>
                        <li><i class="fas fa-check-circle"></i> <span>Tahan lama dan cocok untuk berbagai kebutuhan bangunan</span></li>
                        <li><i class="fas fa-check-circle"></i> <span>Garansi produk hingga 20 tahun</span></li>
                        <li><i class="fas fa-check-circle"></i> <span>Harga kompetitif dengan kualitas terbaik</span></li>
                    </ul>
                </div>

                {{-- Cara Penggunaan --}}
                <div class="article-section">
                    <h3><i class="fas fa-tools"></i> Cara Penggunaan</h3>
                    <ul class="article-list">
                        <li><i class="fas fa-circle"></i> <span>Pastikan area pemasangan sudah bersih dan kering</span></li>
                        <li><i class="fas fa-circle"></i> <span>Ikuti petunjuk pemasangan yang tertera pada kemasan</span></li>
                        <li><i class="fas fa-circle"></i> <span>Gunakan alat pelindung diri saat pemasangan</span></li>
                        <li><i class="fas fa-circle"></i> <span>Konsultasikan dengan tim ahli kami jika diperlukan</span></li>
                    </ul>
                </div>

                {{-- Tips Perawatan --}}
                <div class="article-section">
                    <h3><i class="fas fa-shield-alt"></i> Tips Perawatan</h3>
                    <ul class="article-list">
                        <li><i class="fas fa-circle"></i> <span>Bersihkan secara rutin dengan kain lembut dan air</span></li>
                        <li><i class="fas fa-circle"></i> <span>Hindari penggunaan bahan kimia keras</span></li>
                        <li><i class="fas fa-circle"></i> <span>Periksa secara berkala untuk memastikan kondisi tetap baik</span></li>
                        <li><i class="fas fa-circle"></i> <span>Jika ditemukan kerusakan, segera hubungi layanan kami</span></li>
                    </ul>
                </div>

                {{-- Spesifikasi Lengkap --}}
                @if($product->specification)
                <div class="article-section">
                    <h3><i class="fas fa-table"></i> Spesifikasi Lengkap</h3>
                    <div class="spec-table">
                        @php $specs = is_array($product->specification) ? $product->specification : json_decode($product->specification, true); @endphp
                        @foreach($specs ?? [] as $key => $value)
                        <div class="spec-row">
                            <span class="spec-label">{{ $key }}</span>
                            <span class="spec-detail">{{ $value }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </section>

        {{-- ========================================== --}}
        {{-- ARTIKEL TAMBAHAN --}}
        {{-- ========================================== --}}
        <section class="product-article-extra">
            <div class="article-header">
                <span class="section-label"><i class="fas fa-file-alt"></i> TENTANG PRODUK</span>
                <h2>Kenapa Memilih <span class="highlight">{{ $product->name }}</span>?</h2>
            </div>
            <div class="article-body">
                <p>
                    <strong>{{ $product->name }}</strong> adalah solusi terbaik untuk kebutuhan bangunan Anda. 
                    Dengan kualitas terbaik dan inovasi terkini, produk ini dirancang untuk memberikan 
                    kenyamanan dan keamanan maksimal.
                </p>
                <p>
                    {{ $product->name }} telah teruji dan terbukti memberikan hasil yang memuaskan 
                    bagi ribuan pelanggan di seluruh Indonesia. Kami selalu mengutamakan kualitas 
                    dan kepuasan pelanggan dalam setiap produk yang kami tawarkan.
                </p>
                <p>
                    Dapatkan <strong>{{ $product->name }}</strong> sekarang juga dan rasakan 
                    perbedaannya! Untuk informasi lebih lanjut, silakan hubungi tim kami.
                </p>
            </div>
        </section>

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

/* ========================================== */
/* ===== BASE ===== */
/* ========================================== */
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
/* ===== PRODUCT DETAIL ===== */
/* ========================================== */
.product-detail {
    padding: 3rem 2rem;
    background: var(--paper);
}

/* Breadcrumb */
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b6459;
    font-size: 0.8rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.breadcrumb a {
    color: var(--safety);
    text-decoration: none;
    transition: var(--transition);
}

.breadcrumb a:hover {
    color: var(--safety-dark);
    text-decoration: underline;
}

/* Detail Grid */
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background: var(--paper);
    border-radius: var(--radius);
    padding: 2.5rem;
    border: 2px solid var(--charcoal);
    box-shadow: var(--shadow);
}

/* Images */
.detail-images {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.main-image {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--concrete);
    aspect-ratio: 4/3;
    border: 2px solid var(--charcoal);
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.main-image:hover img {
    transform: scale(1.02);
}

.featured-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: var(--safety);
    color: #fff;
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

.thumbnails {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.thumbnails img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: var(--transition);
}

.thumbnails img:hover {
    border-color: var(--safety);
    transform: scale(1.05);
}

.thumbnails img.active {
    border-color: var(--safety);
}

/* Product Info */
.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.category-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    background: rgba(255, 90, 31, 0.1);
    color: var(--safety);
    padding: 0.3rem 1rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid rgba(255, 90, 31, 0.2);
}

.product-code {
    color: #6b6459;
    font-size: 0.75rem;
    font-family: 'IBM Plex Mono', monospace;
}

.detail-info h1 {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--charcoal);
    margin-bottom: 1rem;
}

.price-stock {
    display: flex;
    align-items: center;
    gap: 2rem;
    padding: 1rem 0;
    border-top: 2px solid var(--rebar-line);
    border-bottom: 2px solid var(--rebar-line);
    margin-bottom: 1.5rem;
}

.price {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--safety);
    font-family: 'Archivo Black', sans-serif;
}

.stock-status {
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stock-status i {
    font-size: 0.5rem;
}

.stock-status.available {
    color: #22c55e;
}

.stock-status.unavailable {
    color: #ef4444;
}

.description h3 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 0.5rem;
    font-family: 'Archivo Black', sans-serif;
    text-transform: uppercase;
}

.description p {
    color: #4a4640;
    line-height: 1.8;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

/* Specifications */
.specifications h3 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 1rem;
    font-family: 'Archivo Black', sans-serif;
    text-transform: uppercase;
}

.spec-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
    background: var(--concrete);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    border: 1px solid var(--rebar-line);
}

.spec-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0.8rem;
    background: var(--paper);
    border-radius: 4px;
    border: 1px solid var(--rebar-line);
}

.spec-item:last-child,
.spec-item:nth-last-child(2) {
    border-bottom: 1px solid var(--rebar-line);
}

.spec-key {
    color: #6b6459;
    font-weight: 500;
    font-size: 0.8rem;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.spec-value {
    color: var(--charcoal);
    font-weight: 600;
    font-size: 0.85rem;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    flex-wrap: wrap;
}

.action-buttons .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--safety);
    color: #fff;
    padding: 0.8rem 2rem;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 700;
    border: 2px solid var(--safety);
    transition: var(--transition);
    flex: 1;
    justify-content: center;
    min-width: 200px;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.8rem;
}

.action-buttons .btn-primary:hover {
    background: transparent;
    color: var(--safety);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
}

.action-buttons .btn-whatsapp {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #25D366;
    color: #fff;
    padding: 0.8rem 2rem;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 700;
    border: 2px solid #25D366;
    transition: var(--transition);
    flex: 1;
    justify-content: center;
    min-width: 200px;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.8rem;
}

.action-buttons .btn-whatsapp:hover {
    background: transparent;
    color: #25D366;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3);
}

/* Share */
.product-share {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 2px solid var(--rebar-line);
}

.product-share span {
    color: #6b6459;
    font-size: 0.8rem;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.product-share a {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--concrete);
    color: var(--charcoal);
    text-decoration: none;
    transition: var(--transition);
    border: 1px solid var(--rebar-line);
}

.product-share a:hover {
    background: var(--safety);
    color: #fff;
    transform: scale(1.1);
    border-color: var(--safety);
}

/* ========================================== */
/* ===== PRODUCT TYPES ===== */
/* ========================================== */
.product-types {
    margin-top: 3rem;
    background: var(--paper);
    padding: 2.5rem;
    border-radius: var(--radius);
    border: 2px solid var(--charcoal);
    box-shadow: var(--shadow);
}

.types-header {
    text-align: center;
    margin-bottom: 2rem;
}

.types-header h2 {
    font-size: 2rem;
    font-weight: 800;
    color: var(--charcoal);
}

.types-header p {
    color: #6b6459;
    font-size: 1rem;
    font-family: 'Barlow', sans-serif;
}

.types-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid var(--rebar-line);
    padding-bottom: 0.5rem;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 0.6rem 1.5rem;
    border: 2px solid transparent;
    border-radius: 6px;
    background: transparent;
    color: var(--charcoal);
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tab-btn:hover {
    border-color: var(--rebar-line);
    color: var(--safety);
}

.tab-btn.active {
    background: var(--safety);
    color: #fff;
    border-color: var(--safety);
}

.tab-btn i {
    font-size: 1rem;
}

.tab-count {
    background: rgba(255,255,255,0.2);
    padding: 0.1rem 0.5rem;
    border-radius: 50px;
    font-size: 0.6rem;
    font-weight: 700;
}

.tab-btn.active .tab-count {
    background: rgba(255,255,255,0.3);
}

.tab-content {
    display: none;
    animation: fadeIn 0.5s ease;
}

.tab-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.type-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.type-card {
    background: var(--concrete);
    border-radius: var(--radius);
    overflow: hidden;
    border: 2px solid var(--charcoal);
    transition: var(--transition);
}

.type-card:hover {
    transform: translateY(-5px);
    border-color: var(--safety);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
}

.type-image {
    height: 200px;
    overflow: hidden;
    background: var(--charcoal);
}

.type-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.type-card:hover .type-image img {
    transform: scale(1.05);
}

.type-info {
    padding: 1.5rem;
}

.type-info h3 {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 0.8rem;
    font-family: 'Archivo Black', sans-serif;
    text-transform: uppercase;
}

.type-specs {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
    margin-bottom: 1rem;
}

.spec-item-mini {
    display: flex;
    justify-content: space-between;
    padding: 0.3rem 0;
    border-bottom: 1px solid var(--rebar-line);
    font-size: 0.85rem;
}

.spec-item-mini:last-child {
    border-bottom: none;
}

.spec-item-mini .spec-label {
    color: #6b6459;
    font-weight: 500;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.spec-item-mini .spec-value {
    color: var(--charcoal);
    font-weight: 600;
    font-family: 'Barlow', sans-serif;
}

.highlight-spec .spec-value {
    color: var(--safety);
    font-weight: 700;
}

/* ========================================== */
/* ===== ARTIKEL PRODUK ===== */
/* ========================================== */
.product-article {
    margin-top: 3rem;
    background: var(--paper);
    padding: 2.5rem;
    border-radius: var(--radius);
    border: 2px solid var(--charcoal);
    box-shadow: var(--shadow);
}

.article-header {
    text-align: center;
    margin-bottom: 2rem;
}

.article-header h2 {
    font-size: 2rem;
    font-weight: 800;
    color: var(--charcoal);
}

.article-subtitle {
    color: #6b6459;
    font-size: 1rem;
    margin-top: 0.3rem;
    font-family: 'Barlow', sans-serif;
}

.article-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.article-section {
    background: var(--concrete);
    padding: 1.5rem;
    border-radius: var(--radius);
    border: 1px solid var(--rebar-line);
    transition: var(--transition);
}

.article-section:hover {
    border-color: var(--safety);
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.article-section h3 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: 'Archivo Black', sans-serif;
    text-transform: uppercase;
}

.article-section h3 i {
    color: var(--safety);
}

.article-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.article-list li {
    display: flex;
    align-items: flex-start;
    gap: 0.8rem;
    padding: 0.6rem 0;
    border-bottom: 1px solid var(--rebar-line);
    color: #4a4640;
    font-size: 0.9rem;
    line-height: 1.6;
    font-family: 'Barlow', sans-serif;
}

.article-list li:last-child {
    border-bottom: none;
}

.article-list li i {
    color: var(--safety);
    font-size: 1rem;
    margin-top: 0.2rem;
    flex-shrink: 0;
}

.article-list li i.fa-circle {
    font-size: 0.5rem;
    color: var(--safety);
    margin-top: 0.6rem;
}

.spec-table {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.spec-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0.8rem;
    background: var(--paper);
    border-radius: 4px;
    border: 1px solid var(--rebar-line);
}

.spec-label {
    color: #6b6459;
    font-weight: 500;
    font-size: 0.8rem;
    font-family: 'IBM Plex Mono', monospace;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.spec-detail {
    color: var(--charcoal);
    font-weight: 600;
    font-size: 0.85rem;
}

/* ========================================== */
/* ===== ARTIKEL TAMBAHAN ===== */
/* ========================================== */
.product-article-extra {
    margin-top: 2rem;
    background: var(--paper);
    padding: 2.5rem;
    border-radius: var(--radius);
    border: 2px solid var(--charcoal);
    box-shadow: var(--shadow);
}

.article-body p {
    color: #4a4640;
    line-height: 1.8;
    margin-bottom: 1rem;
    font-size: 1rem;
    font-family: 'Barlow', sans-serif;
}

.article-body p strong {
    color: var(--charcoal);
    font-weight: 700;
}

/* ========================================== */
/* ===== AOS ===== */
/* ========================================== */
[data-aos] {
    pointer-events: none;
}
[data-aos].aos-animate {
    pointer-events: auto;
}

/* ========================================== */
/* ===== RESPONSIVE ===== */
/* ========================================== */
@media (max-width: 1024px) {
    .detail-grid {
        grid-template-columns: 1fr;
        padding: 1.5rem;
    }
    .detail-info h1 { font-size: 2rem; }
    .spec-grid { grid-template-columns: 1fr; }
    .spec-item { border-bottom: 1px solid var(--rebar-line); }
    .spec-item:last-child { border-bottom: none; }
    .article-content { grid-template-columns: 1fr; }
    .type-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 768px) {
    .top-strip-inner {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 4px;
    }
    .product-detail { padding: 1rem; }
    .detail-grid { padding: 1rem; }
    .price-stock {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    .price { font-size: 1.8rem; }
    .action-buttons { flex-direction: column; }
    .action-buttons .btn-primary,
    .action-buttons .btn-whatsapp { min-width: unset; }
    .product-article { padding: 1.5rem; }
    .article-header h2 { font-size: 1.5rem; }
    .product-article-extra { padding: 1.5rem; }
    .spec-row { flex-direction: column; gap: 0.2rem; }
    .product-types { padding: 1.5rem; }
    .types-header h2 { font-size: 1.5rem; }
    .type-grid { grid-template-columns: 1fr; }
    .types-tabs { flex-direction: column; }
    .tab-btn { width: 100%; justify-content: center; }
}

@media (max-width: 480px) {
    .detail-info h1 { font-size: 1.5rem; }
    .product-meta { flex-direction: column; align-items: flex-start; }
    .thumbnails img { width: 60px; height: 60px; }
    .container { padding: 0 1rem; }
    .article-section { padding: 1rem; }
    .breadcrumb { font-size: 0.65rem; }
    .type-image { height: 150px; }
    .type-info h3 { font-size: 1rem; }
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

// Tab Navigation
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            tabContents.forEach(content => content.classList.remove('active'));
            const target = document.getElementById(this.dataset.tab);
            if (target) target.classList.add('active');
        });
    });
});

// Change main image on thumbnail click
function changeImage(src) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumbnails img').forEach(img => {
        img.classList.remove('active');
        if (img.src === src) img.classList.add('active');
    });
}

// Share functionality
function shareProduct(platform) {
    const url = window.location.href;
    const title = document.querySelector('h1').textContent;
    let shareUrl = '';

    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
            break;
        case 'whatsapp':
            shareUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(title + ' - ' + url)}`;
            break;
        case 'email':
            shareUrl = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent('Lihat produk ini: ' + url)}`;
            break;
        default: return;
    }

    if (shareUrl) window.open(shareUrl, '_blank', 'width=600,height=400');
}
</script>

@endsection