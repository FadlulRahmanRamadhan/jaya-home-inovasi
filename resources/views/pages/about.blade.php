{{-- resources/views/about.blade.php --}}

@extends('layouts.app')

@section('content')

{{-- ========================================== --}}
{{-- TOP INFO STRIP --}}
{{-- ========================================== --}}
<div class="top-strip" data-aos="fade-down" data-aos-delay="0">
    <div class="container top-strip-inner">
        <span>
            <i class="fas fa-building"></i> Sejak 2015 — Melayani Kebutuhan Konstruksi
        </span>
        <span class="accent">
            <i class="fas fa-check-circle"></i> Terpercaya &amp; Profesional
        </span>
    </div>
</div>

{{-- ========================================== --}}
{{-- HERO ABOUT - FOKUS SEJARAH --}}
{{-- ========================================== --}}
<section class="about-hero blueprint">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="about-hero-content" data-aos="fade-up" data-aos-delay="0">
            <div class="hero-badge">
                <i class="fas fa-building"></i> 
                <span>Sejak 2015</span>
            </div>
            <h1>
                Kisah <span class="highlight">Jaya Home Inovasi</span>
            </h1>
            <p>
                Berawal dari mimpi untuk menghadirkan hunian berkualitas, 
                kami tumbuh menjadi mitra terpercaya bagi ribuan pelanggan 
                di seluruh Indonesia.
            </p>
            <div class="hero-timeline" data-aos="fade-up" data-aos-delay="200">
                <div class="timeline-item">
                    <span class="year">2015</span>
                    <span class="event">Berdiri</span>
                </div>
                <div class="timeline-line"></div>
                <div class="timeline-item">
                    <span class="year">2018</span>
                    <span class="event">Ekspansi</span>
                </div>
                <div class="timeline-line"></div>
                <div class="timeline-item">
                    <span class="year">2021</span>
                    <span class="event">Digitalisasi</span>
                </div>
                <div class="timeline-line"></div>
                <div class="timeline-item">
                    <span class="year">2024</span>
                    <span class="event">Inovasi</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- SEJARAH PERUSAHAAN --}}
{{-- ========================================== --}}
<section class="company-story">
    <div class="container">
        <div class="story-grid">
            <div class="story-image" data-aos="fade-right" data-aos-delay="0">
                <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600" 
                     alt="Perjalanan Jaya Home Inovasi">
                <div class="experience-badge">
                    <span class="number">10+</span>
                    <span class="label">Tahun Pengalaman</span>
                </div>
                <div class="play-btn-story">
                    <i class="fas fa-play"></i>
                </div>
            </div>
            <div class="story-text" data-aos="fade-left" data-aos-delay="100">
                <span class="section-label"><i class="fas fa-road"></i> PERJALANAN KAMI</span>
                <h2>
                    Dari Mimpi Menjadi <br>
                    <span class="highlight">Kenyataan</span>
                </h2>
                <p>
                    Jaya Home Inovasi didirikan pada tahun 2015 dengan semangat 
                    untuk menghadirkan solusi hunian yang berkualitas. Berawal 
                    dari tim kecil yang berdedikasi, kami terus berkembang 
                    menjadi perusahaan yang dipercaya oleh ribuan pelanggan.
                </p>
                <p>
                    Perjalanan kami tidak selalu mulus, namun setiap tantangan 
                    kami hadapi dengan inovasi dan komitmen untuk memberikan 
                    yang terbaik. Kini, kami hadir dengan portofolio yang luas 
                    dan tim profesional yang siap membantu mewujudkan impian Anda.
                </p>
                <div class="story-stats">
                    <div class="stat-box" data-aos="fade-up" data-aos-delay="0">
                        <span class="number">500+</span>
                        <span class="label">Project</span>
                    </div>
                    <div class="stat-box" data-aos="fade-up" data-aos-delay="100">
                        <span class="number">1000+</span>
                        <span class="label">Pelanggan</span>
                    </div>
                    <div class="stat-box" data-aos="fade-up" data-aos-delay="200">
                        <span class="number">50+</span>
                        <span class="label">Tenaga Ahli</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- VISI MISI --}}
{{-- ========================================== --}}
<section class="vision-mission blueprint-light">
    <div class="container">
        <div class="vm-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-compass"></i> ARAH KAMI</span>
            <h2>Visi & Misi <span class="highlight">Perusahaan</span></h2>
            <p>Landasan kami dalam memberikan pelayanan terbaik</p>
        </div>

        <div class="vm-grid">
            <div class="vision-card" data-aos="fade-right" data-aos-delay="0">
                <div class="card-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <span class="card-label">VISI</span>
                <h3>
                    Menjadi perusahaan penyedia solusi bahan bangunan inovatif dan terpercaya yang menjadi pilihan utama dalam
                    mewujudkan hunian modern yang fungsional, efisien, dan berkelanjutan di Indonesia.
                </h3>
                <div class="card-footer">
                    <i class="fas fa-arrow-right"></i>
                    <span>Menuju 2030</span>
                </div>
            </div>

            <div class="mission-card" data-aos="fade-left" data-aos-delay="100">
                <div class="card-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <span class="card-label">MISI</span>
                <h3 class="mission-title">Misi Kami</h3>
                <ul class="mission-items">
                    <li data-aos="fade-up" data-aos-delay="0">
                        <div class="mission-icon-wrapper">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="mission-content">
                            <strong>Solusi Praktis Sehari-hari</strong>
                            <p>
                                Menyediakan produk material bangunan dengan desain cerdas (smart design) yang 
                                memberikan solusi instan dan mudah terhadap berbagai permasalahan pemeliharaan 
                                maupun renovasi rumah.
                            </p>
                        </div>
                    </li>
                    <li data-aos="fade-up" data-aos-delay="100">
                        <div class="mission-icon-wrapper">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div class="mission-content">
                            <strong>Standar Kualitas Tertinggi</strong>
                            <p>
                                Memilih dan menghadirkan produk-produk berkualitas unggul yang telah melalui kurasi 
                                ketat demi menjamin daya tahan, keamanan, dan kenyamanan jangka panjang.
                            </p>
                        </div>
                    </li>
                    <li data-aos="fade-up" data-aos-delay="200">
                        <div class="mission-icon-wrapper">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="mission-content">
                            <strong>Pelayanan Profesional</strong>
                            <p>
                                Membangun hubungan jangka panjang dengan mitra dan pelanggan melalui pelayanan 
                                yang transparan, komunikatif, dan berorientasi pada kepuasan pelanggan.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- NILAI PERUSAHAAN --}}
{{-- ========================================== --}}
<section class="company-values">
    <div class="container">
        <div class="values-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-heart"></i> NILAI KAMI</span>
            <h2>
                <span class="highlight">4 Nilai</span> yang Kami Pegang
            </h2>
            <p>Landasan moral dalam setiap langkah kami</p>
        </div>

        <div class="values-grid">
            <div class="value-card" data-aos="zoom-in" data-aos-delay="0">
                <div class="value-number">01</div>
                <div class="value-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Integritas</h3>
                <p>
                    Kami menjunjung tinggi kejujuran dan transparansi 
                    dalam setiap interaksi dengan pelanggan.
                </p>
                <div class="value-tag">#Trust</div>
            </div>

            <div class="value-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="value-number">02</div>
                <div class="value-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>Inovasi</h3>
                <p>
                    Terus berinovasi dan menghadirkan solusi kreatif 
                    untuk kebutuhan yang terus berkembang.
                </p>
                <div class="value-tag">#Creative</div>
            </div>

            <div class="value-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="value-number">03</div>
                <div class="value-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>Kualitas</h3>
                <p>
                    Tidak pernah kompromi dengan kualitas, selalu 
                    memberikan yang terbaik untuk pelanggan.
                </p>
                <div class="value-tag">#Quality</div>
            </div>

            <div class="value-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="value-number">04</div>
                <div class="value-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Kolaborasi</h3>
                <p>
                    Bekerja sama dengan semua pihak untuk mencapai 
                    hasil yang optimal dan memuaskan.
                </p>
                <div class="value-tag">#Teamwork</div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- TIM KAMI --}}
{{-- ========================================== --}}
<section class="team-section">
    <div class="container">
        <div class="team-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-users"></i> TIM KAMI</span>
            <h2>
                Dibalik <span class="highlight">Kesuksesan</span> Kami
            </h2>
            <p>Mereka adalah pahlawan tanpa tanda jasa</p>
        </div>

        <div class="team-grid">
            <div class="team-card" data-aos="flip-up" data-aos-delay="0">
                <div class="team-image">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400" 
                         alt="CEO">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Budi Santoso</h4>
                    <span class="position">CEO & Founder</span>
                    <p>"Membangun hunian impian adalah passion saya"</p>
                </div>
            </div>

            <div class="team-card" data-aos="flip-up" data-aos-delay="100">
                <div class="team-image">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400" 
                         alt="Arsitek">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Dewi Lestari</h4>
                    <span class="position">Arsitek Senior</span>
                    <p>"Desain adalah tentang menciptakan pengalaman"</p>
                </div>
            </div>

            <div class="team-card" data-aos="flip-up" data-aos-delay="200">
                <div class="team-image">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400" 
                         alt="Project Manager">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Andi Wijaya</h4>
                    <span class="position">Project Manager</span>
                    <p>"Tepat waktu dan tepat mutu adalah motto saya"</p>
                </div>
            </div>

            <div class="team-card" data-aos="flip-up" data-aos-delay="300">
                <div class="team-image">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400" 
                         alt="Desainer Interior">
                    <div class="team-overlay">
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Siti Rahma</h4>
                    <span class="position">Desainer Interior</span>
                    <p>"Ruang yang indah dimulai dari ide kreatif"</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- TESTIMONI --}}
{{-- ========================================== --}}
<section class="testimoni-section">
    <div class="container">
        <div class="testimoni-header" data-aos="fade-up">
            <span class="section-label"><i class="fas fa-quote-left"></i> TESTIMONI</span>
            <h2>
                Apa Kata <span class="highlight">Pelanggan</span> Kami
            </h2>
        </div>

        <div class="testimoni-grid">
            <div class="testimoni-card" data-aos="fade-up" data-aos-delay="0">
                <div class="testimoni-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>
                    "Menyediakan berbagai perlengkapan dan interior untuk keindahan 
                    dan kenyamanan ruang dan sudut rumah anda... Jaya Home Inovasi 
                    semoga sukses selalu ya (Cece Vio)"
                </p>
                <div class="testimoni-author">
                    <div class="author-avatar">
                        <img src="https://ui-avatars.com/api/?name=Yuliwati+Zulkifli&background=FF5A1F&color=fff&size=50" alt="Yuliwati Zulkifli">
                    </div>
                    <div>
                        <strong>Yuliwati Zulkifli</strong>
                        <span>⭐⭐⭐⭐⭐ · 5 bulan lalu</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card" data-aos="fade-up" data-aos-delay="100">
                <div class="testimoni-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>
                    "Semua barang interior rumah lengkap, sangat puas berbelanja ditoko Jaya Home Inovasi, semoga Jaya Home Inovasi kedepannya Sukses Teruss."
                </p>
                <div class="testimoni-author">
                    <div class="author-avatar">
                        <img src="https://ui-avatars.com/api/?name=Yosep+Putra&background=22c55e&color=fff&size=50" alt="Yosep Putra">
                    </div>
                    <div>
                        <strong>Yosep Putra</strong>
                        <span>⭐⭐⭐⭐⭐ · 10 bulan lalu</span>
                    </div>
                </div>
            </div>

            <div class="testimoni-card" data-aos="fade-up" data-aos-delay="200">
                <div class="testimoni-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>
                    "Barang desain interior terlengkap, tempat nyaman dan bersih, marketing ramah, sukses terus buat Jaya Home Inovasi!!"
                </p>
                <div class="testimoni-author">
                    <div class="author-avatar">
                        <img src="https://ui-avatars.com/api/?name=Eko+Mirsal&background=4285F4&color=fff&size=50" alt="Eko Mirsal">
                    </div>
                    <div>
                        <strong>Eko Mirsal</strong>
                        <span>⭐⭐⭐⭐⭐ · 11 bulan lalu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================== --}}
{{-- CTA SECTION --}}
{{-- ========================================== --}}
<section class="cta-about">
    <div class="container">
        <div class="cta-card-about" data-aos="zoom-in" data-aos-delay="0">
            <div class="cta-text-about">
                <span class="cta-badge-about"><i class="fas fa-handshake"></i> KAMI SIAP MEMBANTU</span>
                <h2>Mari Wujudkan <span class="highlight">Proyek</span> Anda Bersama Kami</h2>
                <p>Konsultasikan kebutuhan material bangunan Anda dengan tim ahli kami.</p>
            </div>
            <div class="cta-actions-about">
                <a href="https://wa.me/6285274364777" target="_blank" class="btn-dark-about" data-aos="fade-up" data-aos-delay="100">
                    <i class="fab fa-whatsapp"></i> Hubungi Kami
                </a>
                <a href="{{ route('products.index') }}" class="btn-outline-about" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-arrow-right"></i> Lihat Produk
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
    /* ===== BLUEPRINT BACKDROP ===== */
    /* ========================================== */
    .blueprint {
        background-image:
            linear-gradient(rgba(61,82,102,0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(61,82,102,0.08) 1px, transparent 1px);
        background-size: 28px 28px;
    }

    .blueprint-light {
        background-image:
            linear-gradient(rgba(61,82,102,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(61,82,102,0.04) 1px, transparent 1px);
        background-size: 28px 28px;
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
    /* ===== ABOUT HERO ===== */
    /* ========================================== */
    .about-hero {
        position: relative;
        padding: 4rem 2rem;
        background: var(--concrete);
        overflow: hidden;
    }

    .about-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 50%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 90, 31, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(255, 90, 31, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(255, 90, 31, 0.02) 0%, transparent 50%);
        pointer-events: none;
    }

    .about-hero-content {
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .hero-badge {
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

    .hero-badge:hover {
        background: var(--safety);
        transform: translateY(-2px);
    }

    .about-hero-content h1 {
        font-size: 3.8rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 1rem 0;
    }

    .about-hero-content h1 .highlight {
        color: var(--safety);
    }

    .about-hero-content p {
        font-size: 1.15rem;
        color: #4a4640;
        max-width: 700px;
        margin: 0 auto 2rem;
        line-height: 1.8;
    }

    .hero-timeline {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        padding: 1rem 1.5rem;
        background: var(--paper);
        border-radius: 12px;
        border: 2px solid var(--charcoal);
    }

    .timeline-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 0.5rem 1rem;
    }

    .timeline-item .year {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--safety);
        font-family: 'Archivo Black', sans-serif;
    }

    .timeline-item .event {
        font-size: 0.7rem;
        color: #6b6459;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .timeline-line {
        width: 30px;
        height: 2px;
        background: var(--charcoal);
        opacity: 0.3;
    }

    /* ========================================== */
    /* ===== COMPANY STORY ===== */
    /* ========================================== */
    .company-story {
        padding: 5rem 2rem;
        background: var(--paper);
        border-top: 1px solid var(--rebar-line);
        border-bottom: 1px solid var(--rebar-line);
    }

    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .story-image {
        position: relative;
        border-radius: var(--radius);
        overflow: hidden;
        border: 3px solid var(--charcoal);
        transition: var(--transition);
    }

    .story-image:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .story-image img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        transition: var(--transition);
    }

    .story-image:hover img {
        transform: scale(1.03);
    }

    .experience-badge {
        position: absolute;
        bottom: 30px;
        right: -15px;
        background: var(--safety);
        padding: 1.5rem;
        border-radius: 14px;
        text-align: center;
        box-shadow: 5px 5px 0 var(--charcoal);
        animation: pulse 2s infinite;
    }

    .experience-badge .number {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff;
        font-family: 'Archivo Black', sans-serif;
    }

    .experience-badge .label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #fff;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
    }

    .play-btn-story {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(255, 90, 31, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.4);
        border: 2px solid #fff;
    }

    .play-btn-story:hover {
        transform: translate(-50%, -50%) scale(1.1);
        background: var(--safety);
    }

    .story-text h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--charcoal);
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .story-text h2 .highlight {
        color: var(--safety);
    }

    .story-text p {
        color: #4a4640;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        font-size: 1.05rem;
    }

    .story-stats {
        display: flex;
        gap: 2.5rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid var(--rebar-line);
    }

    .stat-box {
        text-align: center;
    }

    .stat-box .number {
        display: block;
        font-size: 2rem;
        font-weight: 800;
        color: var(--safety);
        font-family: 'Archivo Black', sans-serif;
    }

    .stat-box .label {
        font-size: 0.8rem;
        color: #6b6459;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ========================================== */
    /* ===== VISI MISI ===== */
    /* ========================================== */
    .vision-mission {
        padding: 5rem 2rem;
        background: var(--concrete);
    }

    .vm-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .vm-header h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 0.5rem 0;
    }

    .vm-header h2 .highlight {
        color: var(--safety);
    }

    .vm-header p {
        color: #6b6459;
        font-size: 1.05rem;
    }

    .vm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .vision-card,
    .mission-card {
        background: var(--paper);
        padding: 2.5rem;
        border-radius: var(--radius);
        border: 2px solid var(--charcoal);
        transition: var(--transition);
    }

    .vision-card:hover,
    .mission-card:hover {
        transform: translateY(-5px);
        border-color: var(--safety);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 90, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: var(--safety);
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .vision-card:hover .card-icon,
    .mission-card:hover .card-icon {
        background: var(--safety);
        color: #fff;
    }

    .card-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--safety);
        text-transform: uppercase;
        letter-spacing: 2px;
        font-family: 'IBM Plex Mono', monospace;
        margin-bottom: 0.5rem;
    }

    .vision-card h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--charcoal);
        line-height: 1.6;
    }

    .card-footer {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1.5rem;
        color: var(--safety);
        font-weight: 600;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
    }

    .mission-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--charcoal);
        margin-bottom: 1.5rem;
    }

    .mission-items {
        list-style: none;
        padding: 0;
    }

    .mission-items li {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--rebar-line);
        align-items: flex-start;
    }

    .mission-items li:last-child {
        border-bottom: none;
    }

    .mission-icon-wrapper {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        background: rgba(255, 90, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--safety);
        font-size: 1.2rem;
        margin-top: 0.2rem;
        transition: var(--transition);
    }

    .mission-items li:hover .mission-icon-wrapper {
        background: var(--safety);
        color: #fff;
    }

    .mission-content strong {
        display: block;
        font-size: 1rem;
        color: var(--charcoal);
        margin-bottom: 0.3rem;
        font-weight: 700;
    }

    .mission-content p {
        color: #4a4640;
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0;
    }

    /* ========================================== */
    /* ===== VALUES ===== */
    /* ========================================== */
    .company-values {
        padding: 5rem 2rem;
        background: var(--paper);
        border-bottom: 1px solid var(--rebar-line);
    }

    .values-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .values-header h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 0.5rem 0;
    }

    .values-header h2 .highlight {
        color: var(--safety);
    }

    .values-header p {
        color: #6b6459;
        font-size: 1.05rem;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .value-card {
        background: var(--concrete);
        padding: 2rem;
        border-radius: var(--radius);
        text-align: center;
        transition: var(--transition);
        border: 2px solid transparent;
        position: relative;
    }

    .value-card:hover {
        transform: translateY(-8px);
        border-color: var(--safety);
        background: var(--paper);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .value-number {
        position: absolute;
        top: 0.5rem;
        right: 1rem;
        font-size: 3rem;
        font-weight: 900;
        color: rgba(255, 90, 31, 0.05);
        font-family: 'Archivo Black', sans-serif;
    }

    .value-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 90, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        color: var(--safety);
        transition: var(--transition);
    }

    .value-card:hover .value-icon {
        background: var(--safety);
        color: #fff;
        transform: scale(1.1);
    }

    .value-card h3 {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--charcoal);
        margin-bottom: 0.5rem;
    }

    .value-card p {
        color: #4a4640;
        line-height: 1.7;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .value-tag {
        display: inline-block;
        background: rgba(255, 90, 31, 0.1);
        color: var(--safety);
        padding: 0.2rem 0.8rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        font-family: 'IBM Plex Mono', monospace;
    }

    /* ========================================== */
    /* ===== TEAM ===== */
    /* ========================================== */
    .team-section {
        padding: 5rem 2rem;
        background: var(--concrete);
    }

    .team-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .team-header h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 0.5rem 0;
    }

    .team-header h2 .highlight {
        color: var(--safety);
    }

    .team-header p {
        color: #6b6459;
        font-size: 1.05rem;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .team-card {
        background: var(--paper);
        border-radius: var(--radius);
        overflow: hidden;
        transition: var(--transition);
        border: 2px solid var(--charcoal);
    }

    .team-card:hover {
        transform: translateY(-8px);
        border-color: var(--safety);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .team-image {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: var(--charcoal);
    }

    .team-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .team-card:hover .team-image img {
        transform: scale(1.05);
    }

    .team-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.5rem;
        background: linear-gradient(transparent, rgba(32,30,27,0.9));
        opacity: 0;
        transition: var(--transition);
    }

    .team-card:hover .team-overlay {
        opacity: 1;
    }

    .team-social {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .team-social a {
        width: 35px;
        height: 35px;
        background: var(--paper);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--charcoal);
        text-decoration: none;
        transition: var(--transition);
    }

    .team-social a:hover {
        background: var(--safety);
        color: #fff;
        transform: scale(1.1);
    }

    .team-info {
        padding: 1.5rem;
        text-align: center;
    }

    .team-info h4 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--charcoal);
    }

    .team-info .position {
        display: block;
        color: var(--safety);
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
        font-family: 'IBM Plex Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .team-info p {
        color: #4a4640;
        font-size: 0.9rem;
        font-style: italic;
    }

    /* ========================================== */
    /* ===== TESTIMONI ===== */
    /* ========================================== */
    .testimoni-section {
        padding: 5rem 2rem;
        background: var(--paper);
    }

    .testimoni-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .testimoni-header h2 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--charcoal);
        margin: 0.5rem 0;
    }

    .testimoni-header h2 .highlight {
        color: var(--safety);
    }

    .testimoni-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .testimoni-card {
        background: var(--concrete);
        padding: 2rem;
        border-radius: var(--radius);
        border: 2px solid var(--charcoal);
        transition: var(--transition);
    }

    .testimoni-card:hover {
        transform: translateY(-5px);
        border-color: var(--safety);
        box-shadow: 0 15px 30px rgba(0,0,0,0.06);
    }

    .testimoni-rating {
        color: var(--safety);
        margin-bottom: 1rem;
    }

    .testimoni-rating i {
        margin-right: 0.2rem;
    }

    .testimoni-card p {
        color: #4a4640;
        line-height: 1.8;
        font-style: italic;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .testimoni-author {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .author-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid var(--charcoal);
    }

    .author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .testimoni-author strong {
        display: block;
        color: var(--charcoal);
        font-weight: 700;
    }

    .testimoni-author span {
        font-size: 0.8rem;
        color: #6b6459;
        font-family: 'IBM Plex Mono', monospace;
    }

    /* ========================================== */
    /* ===== CTA ABOUT ===== */
    /* ========================================== */
    .cta-about {
        padding: 4rem 2rem;
        background: var(--concrete);
        border-top: 1px solid var(--rebar-line);
    }

    .cta-card-about {
        background: var(--charcoal);
        padding: 3.5rem 3rem;
        border-radius: var(--radius);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #fff;
        gap: 2rem;
        position: relative;
        overflow: hidden;
    }

    .cta-card-about::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 120px;
        background: repeating-linear-gradient(-45deg, var(--safety) 0 14px, var(--charcoal) 14px 28px);
        opacity: 0.6;
    }

    .cta-badge-about {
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
        position: relative;
        z-index: 1;
    }

    .cta-text-about h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
        color: #fff;
    }

    .cta-text-about h2 .highlight {
        color: var(--safety);
    }

    .cta-text-about p {
        color: #94a3b8;
        font-size: 1.05rem;
        position: relative;
        z-index: 1;
    }

    .cta-actions-about {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .btn-dark-about {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: var(--safety);
        color: #fff;
        padding: 0.9rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition);
        border: 2px solid var(--safety);
    }

    .btn-dark-about:hover {
        background: transparent;
        color: var(--safety);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
    }

    .btn-outline-about {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: transparent;
        color: #fff;
        padding: 0.9rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: var(--transition);
        border: 2px solid rgba(255,255,255,0.2);
    }

    .btn-outline-about:hover {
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
        .about-hero-content h1 {
            font-size: 3rem;
        }

        .story-grid {
            gap: 2rem;
        }

        .story-text h2 {
            font-size: 2.2rem;
        }

        .vm-grid {
            grid-template-columns: 1fr;
        }

        .cta-card-about {
            flex-direction: column;
            text-align: center;
            padding: 2.5rem 2rem;
        }

        .cta-card-about::before {
            display: none;
        }

        .cta-actions-about {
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

        .about-hero-content h1 {
            font-size: 2.5rem;
        }

        .about-hero-content p {
            font-size: 1rem;
        }

        .hero-timeline {
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 1rem;
        }

        .timeline-line {
            display: none;
        }

        .story-grid {
            grid-template-columns: 1fr;
        }

        .story-image img {
            height: 300px;
        }

        .experience-badge {
            bottom: -10px;
            right: -10px;
            padding: 1rem;
        }

        .experience-badge .number {
            font-size: 1.8rem;
        }

        .story-text h2 {
            font-size: 2rem;
        }

        .story-stats {
            flex-wrap: wrap;
            justify-content: center;
        }

        .vm-header h2,
        .values-header h2,
        .team-header h2,
        .testimoni-header h2 {
            font-size: 2rem;
        }

        .values-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }

        .team-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }

        .testimoni-grid {
            grid-template-columns: 1fr;
        }

        .mission-items li {
            flex-direction: column;
            gap: 0.5rem;
        }

        .mission-icon-wrapper {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }

        .cta-text-about h2 {
            font-size: 1.6rem;
        }

        .cta-actions-about {
            flex-direction: column;
            width: 100%;
        }

        .cta-actions-about a {
            width: 100%;
            justify-content: center;
        }

        .play-btn-story {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }
    }

    @media (max-width: 480px) {
        .about-hero-content h1 {
            font-size: 2rem;
        }

        .about-hero-content p {
            font-size: 0.9rem;
        }

        .timeline-item .year {
            font-size: 1.2rem;
        }

        .timeline-item .event {
            font-size: 0.6rem;
        }

        .container {
            padding: 0 1rem;
        }

        .vision-card h3 {
            font-size: 1.1rem;
        }

        .mission-content p {
            font-size: 0.9rem;
        }

        .cta-card-about {
            padding: 1.5rem;
        }

        .cta-text-about h2 {
            font-size: 1.3rem;
        }

        .cta-text-about p {
            font-size: 0.9rem;
        }

        .experience-badge {
            padding: 0.8rem;
        }

        .experience-badge .number {
            font-size: 1.5rem;
        }

        .experience-badge .label {
            font-size: 0.65rem;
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