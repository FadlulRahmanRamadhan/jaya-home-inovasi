{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Jaya Home Inovasi - Solusi inovatif untuk kebutuhan rumah, interior, furniture, dan project Anda">
    <title>Jaya Home Inovasi - Toko Bangunan Terpercaya</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        /* ===== RESET & BASE ===== */
        /* ========================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--charcoal);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* ========================================== */
        /* ===== NAVBAR INDUSTRIAL ===== */
        /* ========================================== */
        header {
            background: var(--charcoal);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid var(--safety);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        nav {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
        }

        /* LOGO */
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--paper);
            text-decoration: none;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
        }

        .logo i {
            font-size: 2rem;
            color: var(--safety);
        }

        .logo span {
            color: var(--safety);
            font-weight: 300;
        }

        .logo .sub {
            font-size: 0.6rem;
            color: var(--rebar-line);
            font-family: 'IBM Plex Mono', monospace;
            letter-spacing: 2px;
            display: block;
            font-weight: 400;
            margin-top: -4px;
        }

        /* MENU */
        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        nav ul li a {
            color: var(--concrete);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: var(--transition);
            padding: 0.5rem 0;
            border-bottom: 2px solid transparent;
            position: relative;
            font-family: 'IBM Plex Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ANIMASI GARIS */
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--safety);
            transition: width 0.3s ease;
        }

        /* HOVER */
        nav ul li a:hover {
            color: var(--safety);
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* ACTIVE MENU */
        nav ul li a.active {
            color: var(--safety);
        }

        nav ul li a.active::after {
            width: 100%;
        }

        /* TOMBOL HUBUNGI */
        .nav-cta {
            background: var(--safety) !important;
            color: #fff !important;
            padding: 0.5rem 1.5rem !important;
            border-radius: 6px;
            font-weight: 700 !important;
            border-bottom: none !important;
            transition: var(--transition);
            border: 2px solid var(--safety) !important;
        }

        .nav-cta:hover {
            background: transparent !important;
            color: var(--safety) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 90, 31, 0.3);
        }

        .nav-cta::after {
            display: none !important;
        }

        /* ========================================== */
        /* ===== MAIN ===== */
        /* ========================================== */
        main {
            min-height: 70vh;
        }

        /* ========================================== */
        /* ===== FOOTER INDUSTRIAL ===== */
        /* ========================================== */
        footer {
            background: var(--charcoal);
            color: var(--concrete);
            padding: 3rem 2rem 1.5rem;
            margin-top: 3rem;
            border-top: 3px solid var(--safety);
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .footer-brand h3 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--paper);
            margin-bottom: 0.5rem;
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
        }

        .footer-brand h3 i {
            color: var(--safety);
            margin-right: 0.5rem;
        }

        .footer-brand h3 span {
            color: var(--safety);
        }

        .footer-brand p {
            color: var(--rebar-line);
            max-width: 350px;
            line-height: 1.8;
            font-size: 0.9rem;
        }

        .footer-links h4 {
            color: var(--paper);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1rem;
            font-family: 'IBM Plex Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links ul li {
            margin-bottom: 0.5rem;
        }

        .footer-links ul li a {
            color: var(--rebar-line);
            text-decoration: none;
            transition: var(--transition);
            font-size: 0.85rem;
        }

        .footer-links ul li a:hover {
            color: var(--safety);
            padding-left: 4px;
        }

        .footer-links ul li i {
            color: var(--safety);
            width: 20px;
            margin-right: 0.5rem;
            font-size: 0.85rem;
        }

        .footer-links ul li a[href^="tel"],
        .footer-links ul li a[href^="mailto"] {
            color: var(--rebar-line);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links ul li a[href^="tel"]:hover,
        .footer-links ul li a[href^="mailto"]:hover {
            color: var(--safety);
        }

        /* SOCIAL MEDIA */
        .footer-social {
            display: flex;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.06);
            color: var(--rebar-line);
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .footer-social a:hover {
            background: var(--safety);
            color: #fff;
            transform: translateY(-3px);
            border-color: var(--safety);
            box-shadow: 0 10px 20px rgba(255, 90, 31, 0.3);
        }

        /* FOOTER BOTTOM */
        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            padding-top: 1.5rem;
            text-align: center;
            color: var(--rebar-line);
            font-size: 0.8rem;
            font-family: 'IBM Plex Mono', monospace;
        }

        .footer-bottom span {
            color: var(--safety);
        }

        .footer-bottom i {
            color: var(--safety);
        }

        /* ========================================== */
        /* ===== WHATSAPP FLOATING BUTTON ===== */
        /* ========================================== */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            font-size: 2rem;
            text-decoration: none;
            box-shadow: 0 5px 25px rgba(37, 211, 102, 0.4);
            transition: var(--transition);
            animation: pulse-wa 2s infinite;
            border: 3px solid #fff;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 35px rgba(37, 211, 102, 0.6);
            color: #fff;
        }

        @keyframes pulse-wa {
            0%,
            100% {
                box-shadow: 0 5px 25px rgba(37, 211, 102, 0.4);
            }
            50% {
                box-shadow: 0 5px 35px rgba(37, 211, 102, 0.7);
            }
        }

        .whatsapp-float .tooltip {
            position: absolute;
            right: 75px;
            background: var(--charcoal);
            color: var(--paper);
            padding: 6px 16px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            transition: var(--transition);
            font-family: 'IBM Plex Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid var(--safety);
        }

        .whatsapp-float .tooltip::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            border-left: 8px solid var(--charcoal);
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
        }

        .whatsapp-float:hover .tooltip {
            opacity: 1;
            right: 80px;
        }

        /* ========================================== */
        /* ===== RESPONSIVE ===== */
        /* ========================================== */
        @media (max-width: 1024px) {
            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 0 1rem;
            }

            nav {
                flex-direction: column;
                padding: 0.8rem 0;
                gap: 0.5rem;
            }

            .logo {
                font-size: 1.2rem;
                margin-bottom: 0.25rem;
            }

            .logo .sub {
                font-size: 0.5rem;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.8rem;
            }

            nav ul li a {
                font-size: 0.75rem;
            }

            .nav-cta {
                padding: 0.3rem 1rem !important;
                font-size: 0.75rem !important;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                text-align: center;
            }

            .footer-brand p {
                margin: 0 auto;
            }

            .footer-social {
                justify-content: center;
            }

            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
                bottom: 20px;
                right: 20px;
            }

            .whatsapp-float .tooltip {
                display: none;
            }
        }

        @media (max-width: 480px) {
            nav ul {
                gap: 0.4rem;
            }

            nav ul li a {
                font-size: 0.65rem;
            }

            .logo {
                font-size: 1rem;
            }

            .logo i {
                font-size: 1.5rem;
            }

            .whatsapp-float {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
                bottom: 15px;
                right: 15px;
            }

            .footer-content {
                gap: 1rem;
            }

            .footer-brand h3 {
                font-size: 1.3rem;
            }
        }

        /* ========================================== */
        /* ===== GOOGLE FONTS ===== */
        /* ========================================== */
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Barlow:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap');

        /* Fallback jika @import tidak jalan */
        .archivo {
            font-family: 'Archivo Black', sans-serif;
        }
        .mono {
            font-family: 'IBM Plex Mono', monospace;
        }
        .barlow {
            font-family: 'Barlow', sans-serif;
        }
    </style>

</head>

<body>

    <!-- =========================
         NAVBAR
    ========================= -->
    <header>
        <nav>
            <!-- LOGO -->
            <a href="{{ route('home') }}" class="logo">
                <i class="fas fa-hard-hat"></i>
                <div>
                    JAYA <span>HOME</span> INOVASI
                    <span class="sub">— BUILDING MATERIAL SUPPLIER</span>
                </div>
            </a>

            <!-- MENU -->
            <ul>
                <!-- HOME -->
                <li>
                    <a href="{{ route('home') }}"
                        class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                </li>

                <!-- ABOUT -->
                <li>
                    <a href="{{ route('about') }}"
                        class="{{ request()->routeIs('about') ? 'active' : '' }}">
                        <i class="fas fa-info-circle"></i>
                        About
                    </a>
                </li>

                <!-- PRODUK -->
                <li>
                    <a href="{{ route('products.index') }}"
                        class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        Produk
                    </a>
                </li>

                <!-- PROJECT -->
                <li>
                    <a href="#">
                        <i class="fas fa-project-diagram"></i>
                        Project
                    </a>
                </li>

                <!-- GALLERY -->
                <li>
                    <a href="#">
                        <i class="fas fa-images"></i>
                        Gallery
                    </a>
                </li>

                <!-- KARIR -->
                <li>
                    <a href="#">
                        <i class="fas fa-briefcase"></i>
                        Karir
                    </a>
                </li>

                <!-- HUBUNGI -->
                <li>
                    <a href="https://wa.me/6285274364777?text=Halo%20Jaya%20Home%20Inovasi%2C%20saya%20ingin%20konsultasi%20tentang%20produk%20bangunan"
                        target="_blank"
                        class="nav-cta">
                        <i class="fas fa-phone"></i>
                        Hubungi
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- =========================
         ISI HALAMAN
    ========================= -->
    <main>
        @yield('content')
    </main>

    <!-- =========================
         FOOTER
    ========================= -->
    <footer>
        <div class="footer-content">

            <!-- BRAND -->
            <div class="footer-brand">
                <h3>
                    <i class="fas fa-hard-hat"></i>
                    JAYA <span>HOME</span> INOVASI
                </h3>

                <p>
                    Solusi inovatif untuk kebutuhan rumah,
                    interior, furniture, dan project konstruksi Anda.
                    Kami hadir dengan produk berkualitas dan
                    pelayanan terbaik.
                </p>

                <div class="footer-social">
                    <a href="#" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="https://wa.me/6285274364777" target="_blank" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- PERUSAHAAN -->
            <div class="footer-links">
                <h4>Perusahaan</h4>
                <ul>
                    <li>
                        <a href="{{ route('about') }}">
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Karir
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Blog
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Kebijakan Privasi
                        </a>
                    </li>
                </ul>
            </div>

            <!-- LAYANAN -->
            <div class="footer-links">
                <h4>Layanan</h4>
                <ul>
                    <li>
                        <a href="{{ route('products.index') }}">
                            Produk Bangunan
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Interior Design
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Konsultasi
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Project Management
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KONTAK -->
            <div class="footer-links">
                <h4>Kontak</h4>
                <ul>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        Jln Purus 2 No 10A - Kota Padang
                    </li>

                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:+6285274364777">
                            +62 852-7436-4777
                        </a>
                    </li>

                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:info@jayainovasi.com">
                            info@jayainovasi.com
                        </a>
                    </li>

                    <li>
                        <i class="fas fa-clock"></i>
                        Senin - Sabtu, 08:00 - 17:00
                    </li>
                </ul>
            </div>

        </div>

        <!-- FOOTER BOTTOM -->
        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }}
                <span>Jaya Home Inovasi</span>.
                All Rights Reserved.
                Dibangun dengan
                <i class="fas fa-heart"></i>
                untuk Indonesia.
            </p>
        </div>
    </footer>

    <!-- =========================
         WHATSAPP FLOATING BUTTON
    ========================= -->
    <a href="https://wa.me/6285274364777?text=Halo%20Jaya%20Home%20Inovasi%2C%20saya%20ingin%20konsultasi%20tentang%20produk%20bangunan"
        target="_blank"
        class="whatsapp-float"
        aria-label="Chat via WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="tooltip">Chat via WhatsApp</span>
    </a>

</body>

</html>