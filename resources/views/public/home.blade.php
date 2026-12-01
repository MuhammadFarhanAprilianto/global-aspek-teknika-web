<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Global Aspect Technology</title>
    @include('components.seo-meta', [
        'seoTitle' => 'PT Global Aspect Technology — Industrial Automation, PLC, HMI & Vision Systems',
        'seoDescription' => 'Indonesian industrial automation system integrator specializing in PLC programming, HMI/SCADA panels, machine vision inspection, TIJ/laser coding, and turnkey factory automation.',
    ])

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('storage/Logo_Perusahaan(1).png') }}" type="image/png" sizes="64x64">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Poppins:wght@100;200;300;600;700;800;900&family=Syne:wght@400..800&family=Viga&display=swap"
        rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/agrandir" rel="stylesheet">

    <!-- Lenis Smooth Scroll -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

    <style>
        /* Lenis Smooth Scroll System */
        html.lenis,
        html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }

        .lenis.lenis-stopped {
            overflow: hidden;
        }

        .lenis.lenis-scrolling iframe {
            pointer-events: none;
        }

        /* LabsStdio Agency Scroll Reveal Animation with Motion Blur */
        .reveal-on-scroll {
            opacity: 0;
            filter: blur(10px);
            transform: translateY(28px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                filter 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform, filter;
        }

        .reveal-on-scroll.is-revealed {
            opacity: 1 !important;
            filter: blur(0px) !important;
            transform: translateY(0) !important;
        }

        .reveal-stagger-1 {
            transition-delay: 0.08s;
        }

        .reveal-stagger-2 {
            transition-delay: 0.16s;
        }

        .reveal-stagger-3 {
            transition-delay: 0.24s;
        }

        .reveal-stagger-4 {
            transition-delay: 0.32s;
        }

        /* Core Solution Bento Cards (Zero Outline/Border, Pure Colored Surfaces) */
        #automation-portfolio .gat-bento-card,
        #automation-portfolio .gat-bento-card:hover,
        #automation-portfolio .gat-bento-card:focus {
            border: 0 !important;
            outline: none !important;
            text-decoration: none !important;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        background-color 0.25s ease,
                        filter 0.25s ease,
                        box-shadow 0.28s ease;
        }

        #automation-portfolio .gat-bento-card--blue:hover {
            transform: translateY(-4px);
            filter: brightness(1.06);
            box-shadow: 0 22px 46px rgba(13, 37, 84, 0.28);
        }

        #automation-portfolio .gat-bento-card--dark:hover {
            transform: translateY(-4px);
            filter: brightness(1.12);
            box-shadow: 0 22px 46px rgba(11, 15, 23, 0.26);
        }

        #automation-portfolio .gat-bento-card--tint {
            background-color: #EFF4FA !important;
        }

        #automation-portfolio .gat-bento-card--tint:hover {
            transform: translateY(-4px);
            background-color: #E3ECF7 !important;
            box-shadow: 0 16px 34px rgba(51, 103, 165, 0.12);
        }
    </style>
</head>

<body class="overflow-x-clip w-full max-w-full">

    <!-- Navbar -->
    @include('components.navbar.header')


    <!-- Section 1: Hero (2-Column Balanced Layout: Left Headline/CTA, Right Transparent Sensor Blueprint) -->
    <section
        class="relative w-full pt-28 sm:pt-32 lg:pt-36 pb-20 sm:pb-24 lg:pb-28 flex items-center bg-white overflow-hidden">

        <div class="container mx-auto px-6 sm:px-10 lg:px-16 relative z-20">
            <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-10">

                <!-- Left Column: Main Headline, Concise Value Prop & CTA -->
                <div class="w-full lg:w-5/12 text-left reveal-on-scroll reveal-stagger-1">
                    <h1
                        class="text-4xl sm:text-5xl lg:text-[46px] xl:text-[54px] font-black text-gray-950 font-['Agrandir',sans-serif] tracking-tight leading-[1.08] text-left">
                        <span class="block text-gray-950" data-lang-en="Machine Vision &amp;" data-lang-id="Machine Vision &amp;">Machine Vision &amp;</span>
                        <span class="block text-[#3367A5] mt-1" data-lang-en="Integrated Systems." data-lang-id="Sistem Terintegrasi.">Integrated Systems.</span>
                    </h1>

                    <p data-lang-en="Sub-micron optical defect detection, high-speed barcode verification, and automated sorting engineered for 24/7 production lines."
                       data-lang-id="Deteksi cacat optik sub-mikron, verifikasi barcode kecepatan tinggi, dan penyortiran otomatis untuk lini produksi 24/7."
                        class="text-sm sm:text-base text-gray-600 font-['Questrial',sans-serif] leading-relaxed mt-4 max-w-md">
                        Sub-micron optical defect detection, high-speed barcode verification, and automated sorting engineered for 24/7 production lines.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('inspection') }}"
                            class="group relative inline-flex items-center justify-center overflow-hidden px-6 py-3 rounded-full bg-gray-950 text-white text-xs sm:text-sm font-semibold font-['Questrial',sans-serif] shadow-[0_6px_18px_rgba(0,0,0,0.14)] hover:shadow-[0_8px_22px_rgba(51,103,165,0.35)] active:scale-95 whitespace-nowrap"
                            style="transition: all 600ms cubic-bezier(0.25, 1, 0.5, 1);">
                            <span
                                class="absolute inset-0 bg-[#3367A5] rounded-full -translate-x-full group-hover:translate-x-0"
                                style="transition: transform 600ms cubic-bezier(0.25, 1, 0.5, 1);"></span>
                            <span class="relative z-10 inline-flex items-center gap-2">
                                <span data-lang-en="Explore Vision Systems" data-lang-id="Jelajahi Sistem Vision">Explore Vision Systems</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </span>
                        </a>

                        <a href="{{ route('product') }}"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-full border border-gray-300 hover:border-gray-950 text-gray-800 hover:text-gray-950 text-xs sm:text-sm font-semibold font-['Questrial',sans-serif] transition-colors duration-200">
                            <span data-lang-en="Browse Products" data-lang-id="Lihat Produk">Browse Products</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Transparent Hardware Sensor Unit -->
                <div class="w-full lg:w-7/12 flex items-center justify-center lg:justify-end select-none reveal-on-scroll reveal-stagger-2">
                    <picture class="relative z-10 w-full flex justify-center lg:justify-end">
                        <source srcset="{{ asset('images/HeroSection01_transparent.webp') }}" type="image/webp">
                        <img src="{{ asset('images/HeroSection01_transparent.png') }}"
                            alt="PT Global Aspect Technology - Smart Optical Vision & Inspection System"
                            class="w-full max-h-[320px] sm:max-h-[400px] lg:max-h-[460px] object-contain block pointer-events-none drop-shadow-[0_20px_45px_rgba(0,0,0,0.06)]">
                    </picture>
                </div>

            </div>
        </div>

        <!-- Seamless Smoky Gradient Transition into Dark Overview (Consistent 48/64/80px Height) -->
        <div
            class="absolute bottom-0 left-0 right-0 h-12 sm:h-16 lg:h-20 bg-gradient-to-b from-transparent via-black/40 to-black pointer-events-none z-10">
        </div>
    </section>

    <!-- Section 2: Company Overview + Moving Simulation Video (Unified Dark Section) -->
    <section class="relative bg-black text-white py-14 sm:py-16 lg:py-20 overflow-hidden">
        <div class="absolute top-1/4 -left-48 w-96 h-96 bg-[#3367A5]/15 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-8 right-0 w-[420px] h-[420px] bg-[#3367A5]/10 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="container mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-14">

                <!-- Left Column: Concise Industry 4.0 Headline, Summary, Stats & Story CTA -->
                <div class="w-full lg:w-1/2 text-left flex flex-col justify-center reveal-on-scroll reveal-stagger-1">
                    <h2
                        class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white font-['Agrandir',sans-serif] leading-[1.16] tracking-tight mb-4 text-left">
                        <span class="block" data-lang-en="Welcome to the" data-lang-id="Selamat Datang di">Welcome to the</span>
                        <span class="block mt-1" data-lang-en="Industry 4.0 Revolution" data-lang-id="Revolusi Industri 4.0">Industry 4.0 Revolution</span>
                    </h2>

                    <p data-lang-en="Founded in 2017, &lt;strong class=&quot;text-white font-semibold&quot;&gt;PT. Global Aspect Technology&lt;/strong&gt; delivers tailored machine vision inspection, PLC/SCADA control, automated packaging, and real-time IoT telemetry for modern manufacturing."
                       data-lang-id="Didirikan pada tahun 2017, &lt;strong class=&quot;text-white font-semibold&quot;&gt;PT. Global Aspect Technology&lt;/strong&gt; menghadirkan inspeksi machine vision, kontrol PLC/SCADA, pengemasan otomatis, dan telemetri IoT real-time untuk manufaktur modern."
                        class="text-sm sm:text-base text-gray-300 font-['Questrial',sans-serif] leading-[1.65] mb-0">
                        Founded in 2017, <strong class="text-white font-semibold">PT. Global Aspect Technology</strong> delivers tailored machine vision inspection, PLC/SCADA control, automated packaging, and real-time IoT telemetry for modern manufacturing.
                    </p>

                    <!-- Compact Stats + CTA Row -->
                    <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-5 mt-7 pt-6 border-t border-white/10">
                        <div class="flex items-center gap-5 sm:gap-6">
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight font-['Agrandir',sans-serif]">2017</div>
                                <div data-lang-en="Established" data-lang-id="Tahun Berdiri" class="text-xs text-gray-400 font-['Questrial',sans-serif] mt-0.5">Established</div>
                            </div>
                            <div class="h-7 w-px bg-white/20"></div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight font-['Agrandir',sans-serif]">200+</div>
                                <div data-lang-en="Projects" data-lang-id="Proyek" class="text-xs text-gray-400 font-['Questrial',sans-serif] mt-0.5">Projects</div>
                            </div>
                            <div class="h-7 w-px bg-white/20"></div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-[#7FB0EA] tracking-tight font-['Agrandir',sans-serif]">200+</div>
                                <div data-lang-en="Partners" data-lang-id="Mitra" class="text-xs text-gray-400 font-['Questrial',sans-serif] mt-0.5">Partners</div>
                            </div>
                        </div>

                        <a href="{{ route('about') }}"
                            class="group relative inline-flex items-center justify-center overflow-hidden py-3 px-5 sm:px-6 bg-white text-black hover:text-white text-xs sm:text-sm font-semibold font-['Questrial',sans-serif] tracking-wide rounded-full shadow-[0_4px_16px_rgba(0,0,0,0.2)] hover:shadow-[0_6px_22px_rgba(51,103,165,0.4)] active:scale-95 whitespace-nowrap"
                            style="transition: all 600ms cubic-bezier(0.25, 1, 0.5, 1);">
                            <span
                                class="absolute inset-0 bg-[#3367A5] rounded-full -translate-x-full group-hover:translate-x-0"
                                style="transition: transform 600ms cubic-bezier(0.25, 1, 0.5, 1);"></span>
                            <span class="relative z-10 flex items-center gap-2">
                                <span data-lang-en="Explore Story" data-lang-id="Kisah Kami">Explore Story</span>
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Real Moving Machine Simulation Video -->
                <div class="w-full lg:w-1/2 flex justify-center lg:justify-end reveal-on-scroll reveal-stagger-2">
                    <div class="relative w-full max-w-xl bg-white rounded-3xl p-2.5 sm:p-3.5 shadow-[0_25px_70px_rgba(0,0,0,0.5)]">
                        <div class="w-full bg-[#F5F5F7] rounded-2xl overflow-hidden">
                            <video autoplay loop muted playsinline preload="auto"
                                class="w-full h-auto aspect-video object-cover rounded-2xl block">
                                <source src="{{ asset('storage/VideoSection02.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 3: Core Solutions — Engineered Automation Systems (Uniform 3x2 White Grid) -->
    <section id="automation-portfolio" class="relative w-full bg-white text-black pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-14 overflow-hidden">
        <!-- Seamless Smoky Dark Gradient Transition from Section 2 (Black) into Section 3 (White) -->
        <div
            class="absolute top-0 left-0 right-0 h-12 sm:h-16 lg:h-20 bg-gradient-to-b from-black via-black/40 to-transparent pointer-events-none z-10">
        </div>

        <div class="container mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
            <!-- Section Header -->
            <div class="pb-8 reveal-on-scroll">
                <h2 data-lang-en="Engineered Automation Systems" data-lang-id="Sistem Otomasi Rekayasa"
                    class="text-3xl sm:text-4xl lg:text-[40px] font-extrabold text-gray-950 font-['Agrandir',sans-serif] tracking-tight leading-[1.15]">
                    Engineered Automation Systems
                </h2>
            </div>

            <!-- 2-Row Bento Grid: Row 1 (2 Flagship Colored Cards) + Row 2 (4 Soft-Tint Colored Cards), Zero Outline -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5">

                <!-- 01: PLC & Control Automation (Flagship Corporate Royal Blue) -->
                <a href="{{ route('plc-progamming') }}"
                    class="gat-bento-card gat-bento-card--blue group lg:col-span-6 rounded-3xl p-6 sm:p-7 flex flex-col justify-between gap-5 shadow-[0_14px_34px_rgba(13,37,84,0.2)] reveal-on-scroll reveal-stagger-1"
                    style="background: linear-gradient(135deg, #0D2554 0%, #244E81 55%, #3367A5 100%);">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                                </svg>
                            </div>
                            <span class="text-xs font-bold tracking-widest text-white/45 font-['Poppins']">01</span>
                        </div>
                        <h3 data-lang-en="PLC &amp; Control Automation" data-lang-id="Otomasi PLC &amp; Kontrol"
                            class="text-xl sm:text-2xl font-bold font-['Agrandir',sans-serif] text-white">
                            PLC &amp; Control Automation
                        </h3>
                        <p data-lang-en="Multi-brand PLC programming (Siemens, Mitsubishi, Omron), custom electrical control panels, and synchronized HMI motion systems."
                           data-lang-id="Pemrograman PLC multi-merek (Siemens, Mitsubishi, Omron), panel listrik kustom, dan kontrol gerak HMI tersinkronisasi."
                            class="text-xs sm:text-sm text-slate-100/90 font-['Questrial',sans-serif] leading-relaxed mt-2">
                            Multi-brand PLC programming (Siemens, Mitsubishi, Omron), custom electrical control panels, and synchronized HMI motion systems.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-white font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore Automation" data-lang-id="Lihat Otomasi">Explore Automation</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- 02: Vision & Auto-Inspection (Flagship Deep Obsidian) -->
                <a href="{{ route('inspection') }}"
                    class="gat-bento-card gat-bento-card--dark group lg:col-span-6 rounded-3xl p-6 sm:p-7 flex flex-col justify-between gap-5 shadow-[0_14px_34px_rgba(11,15,23,0.2)] reveal-on-scroll reveal-stagger-2"
                    style="background: linear-gradient(135deg, #0B0F17 0%, #172030 100%);">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl bg-[#3367A5]/25 text-[#7FB0EA] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </div>
                            <span class="text-xs font-bold tracking-widest text-white/40 font-['Poppins']">02</span>
                        </div>
                        <h3 data-lang-en="Vision &amp; Auto-Inspection" data-lang-id="Sistem Visi &amp; Auto-Inspeksi"
                            class="text-xl sm:text-2xl font-bold font-['Agrandir',sans-serif] text-white">
                            Vision &amp; Auto-Inspection
                        </h3>
                        <p data-lang-en="Sub-micron dimensional measurement (&plusmn;0.001 mm accuracy) and high-speed 1D/2D optical barcode verification for inline QC."
                           data-lang-id="Pengukuran dimensi sub-mikron (akurasi &plusmn;0,001 mm) dan verifikasi barcode optik 1D/2D berkecepatan tinggi."
                            class="text-xs sm:text-sm text-slate-300 font-['Questrial',sans-serif] leading-relaxed mt-2">
                            Sub-micron dimensional measurement (&plusmn;0.001 mm accuracy) and high-speed 1D/2D optical barcode verification for inline QC.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#7FB0EA] group-hover:text-white transition-colors font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore Vision" data-lang-id="Lihat Vision">Explore Vision</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- 03: Strapping & Packaging (Soft Slate Colored Card) -->
                <a href="{{ route('strapping') }}"
                    class="gat-bento-card gat-bento-card--tint group lg:col-span-3 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4 reveal-on-scroll reveal-stagger-1">
                    <div>
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white text-[#3367A5] flex items-center justify-center shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                            </div>
                            <span class="text-[11px] font-bold tracking-widest text-[#3367A5]/60 font-['Poppins']">03</span>
                        </div>
                        <h3 data-lang-en="Strapping &amp; Packaging" data-lang-id="Strapping &amp; Pengemasan"
                            class="text-base sm:text-lg font-bold font-['Agrandir',sans-serif] text-gray-950 group-hover:text-[#3367A5] transition-colors">
                            Strapping &amp; Packaging
                        </h3>
                        <p data-lang-en="Heavy-duty battery welders (3200N), pneumatic sealers, and steel strap systems."
                           data-lang-id="Alat strapping baterai (3200N), sealer pneumatik, dan tali baja industri."
                            class="text-xs text-slate-600 font-['Questrial',sans-serif] leading-relaxed mt-1.5">
                            Heavy-duty battery welders (3200N), pneumatic sealers, and steel strap systems.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3367A5] font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore" data-lang-id="Lihat Detail">Explore</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- 04: Coding & Marking (Soft Slate Colored Card) -->
                <a href="{{ route('laser-marking') }}"
                    class="gat-bento-card gat-bento-card--tint group lg:col-span-3 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4 reveal-on-scroll reveal-stagger-2">
                    <div>
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white text-[#3367A5] flex items-center justify-center shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                </svg>
                            </div>
                            <span class="text-[11px] font-bold tracking-widest text-[#3367A5]/60 font-['Poppins']">04</span>
                        </div>
                        <h3 data-lang-en="Coding &amp; Marking" data-lang-id="Koding &amp; Penandaan"
                            class="text-base sm:text-lg font-bold font-['Agrandir',sans-serif] text-gray-950 group-hover:text-[#3367A5] transition-colors">
                            Coding &amp; Marking
                        </h3>
                        <p data-lang-en="600 DPI Thermal Inkjet and fiber laser marking for lot codes &amp; serialization."
                           data-lang-id="Printer TIJ 600 DPI dan laser marking untuk kode lot serta serialisasi."
                            class="text-xs text-slate-600 font-['Questrial',sans-serif] leading-relaxed mt-1.5">
                            600 DPI Thermal Inkjet and fiber laser marking for lot codes &amp; serialization.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3367A5] font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore" data-lang-id="Lihat Detail">Explore</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- 05: Industrial Software (Soft Slate Colored Card) -->
                <a href="{{ route('software') }}"
                    class="gat-bento-card gat-bento-card--tint group lg:col-span-3 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4 reveal-on-scroll reveal-stagger-3">
                    <div>
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white text-[#3367A5] flex items-center justify-center shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                            </div>
                            <span class="text-[11px] font-bold tracking-widest text-[#3367A5]/60 font-['Poppins']">05</span>
                        </div>
                        <h3 data-lang-en="Industrial Software" data-lang-id="Software Industri"
                            class="text-base sm:text-lg font-bold font-['Agrandir',sans-serif] text-gray-950 group-hover:text-[#3367A5] transition-colors">
                            Industrial Software
                        </h3>
                        <p data-lang-en="Real-time IoT telemetry dashboards, OEE analytics, trace &amp; track, and edge Vision AI."
                           data-lang-id="Dashboard telemetri IoT real-time, analitik OEE, trace &amp; track, dan Vision AI."
                            class="text-xs text-slate-600 font-['Questrial',sans-serif] leading-relaxed mt-1.5">
                            Real-time IoT telemetry dashboards, OEE analytics, trace &amp; track, and edge Vision AI.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3367A5] font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore" data-lang-id="Lihat Detail">Explore</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- 06: Conveyor Integration (Soft Slate Colored Card) -->
                <a href="{{ route('intergrator') }}"
                    class="gat-bento-card gat-bento-card--tint group lg:col-span-3 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4 reveal-on-scroll reveal-stagger-4">
                    <div>
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white text-[#3367A5] flex items-center justify-center shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                            </div>
                            <span class="text-[11px] font-bold tracking-widest text-[#3367A5]/60 font-['Poppins']">06</span>
                        </div>
                        <h3 data-lang-en="Conveyor Integration" data-lang-id="Integrasi Konveyor"
                            class="text-base sm:text-lg font-bold font-['Agrandir',sans-serif] text-gray-950 group-hover:text-[#3367A5] transition-colors">
                            Conveyor Integration
                        </h3>
                        <p data-lang-en="Anti-slip precision rollers, modular conveyors, and turnkey end-of-line handling."
                           data-lang-id="Roller anti-selip presisi, konveyor modular, dan sistem handling siap pakai."
                            class="text-xs text-slate-600 font-['Questrial',sans-serif] leading-relaxed mt-1.5">
                            Anti-slip precision rollers, modular conveyors, and turnkey end-of-line handling.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3367A5] font-['Questrial',sans-serif]">
                        <span data-lang-en="Explore" data-lang-id="Lihat Detail">Explore</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

            </div>
        </div>
    </section>

    <!-- Section 4: Technical Showcase — Amplifying Industrial Potential -->
    <section class="w-full bg-white text-black pt-10 sm:pt-12 pb-16 lg:pb-20">
        <div class="container mx-auto px-6 sm:px-10 lg:px-16">
            <div class="mb-8 sm:mb-10 reveal-on-scroll">
                <h2 data-lang-en="Amplifying Industrial Potential" data-lang-id="Mengoptimalkan Potensi Industri"
                    class="text-2xl sm:text-3xl lg:text-[38px] font-extrabold font-['Agrandir',sans-serif] text-gray-950 leading-tight tracking-tight">
                    Amplifying Industrial Potential
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Column: Video Simulation (VideoSection03.mp4) -->
                <div class="lg:col-span-6 reveal-on-scroll reveal-stagger-1">
                    <div
                        class="w-full bg-white rounded-3xl shadow-[0_18px_50px_rgba(0,0,0,0.08)] border border-gray-100 overflow-hidden">
                        <video autoplay loop muted playsinline preload="auto"
                            class="w-full h-auto aspect-video object-cover rounded-3xl block">
                            <source src="{{ asset('storage/VideoSection03.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                </div>

                <!-- Right Column: Compact 4-Point Characteristics & Architecture Specifications -->
                <div class="lg:col-span-6 reveal-on-scroll reveal-stagger-2 flex flex-col justify-start">
                    <!-- Segmented Tab Switcher -->
                    <div class="w-full mb-4">
                        <div class="grid grid-cols-2 p-1 bg-neutral-100 rounded-xl border border-neutral-200/80 font-['Agrandir',sans-serif]">
                            <button type="button" id="tab-btn-characteristics" onclick="switchSpecTab('characteristics')"
                                data-lang-en="Characteristics" data-lang-id="Karakteristik"
                                class="py-2 sm:py-2.5 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-all duration-300 text-center bg-neutral-900 text-white shadow-sm">
                                Characteristics
                            </button>
                            <button type="button" id="tab-btn-architecture" onclick="switchSpecTab('architecture')"
                                data-lang-en="Architecture" data-lang-id="Arsitektur"
                                class="py-2 sm:py-2.5 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-all duration-300 text-center text-neutral-600 hover:text-black">
                                Architecture
                            </button>
                        </div>
                    </div>

                    <!-- Tab 1: Characteristics (4 Scannable Points) -->
                    <div id="tab-content-characteristics" class="w-full divide-y divide-gray-100 transition-opacity duration-300">
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Throughput &amp; Speed" data-lang-id="Kecepatan Siklus"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Throughput &amp; Speed
                            </span>
                            <span data-lang-en="800–1,200 pcs/min vision inspection &amp; 60+ straps/min packaging"
                                data-lang-id="Inspeksi vision 800–1.200 pcs/menit &amp; strapping 60+ tali/menit"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                800–1,200 pcs/min vision inspection &amp; 60+ straps/min packaging
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Optical Precision" data-lang-id="Presisi Optik"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Optical Precision
                            </span>
                            <span data-lang-en="Sub-micron tolerance up to &plusmn;0.001 mm with telecentric CMOS optics"
                                data-lang-id="Toleransi sub-mikron hingga &plusmn;0,001 mm dengan optik CMOS telesentris"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                Sub-micron tolerance up to &plusmn;0.001 mm with telecentric CMOS optics
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Strapping &amp; Coding" data-lang-id="Strapping &amp; Koding"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Strapping &amp; Coding
                            </span>
                            <span data-lang-en="3,500N–8,500N heavy strapping &amp; 600 DPI TIJ / fiber laser marking"
                                data-lang-id="Strapping beban berat 3.500N–8.500N &amp; cetak TIJ 600 DPI / laser serat"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                3,500N–8,500N heavy strapping &amp; 600 DPI TIJ / fiber laser marking
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Operational Uptime" data-lang-id="Keandalan Operasi"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Operational Uptime
                            </span>
                            <span data-lang-en="24/7 continuous production with deterministic PLC logic &amp; Cat.3 safety"
                                data-lang-id="Produksi kontinu 24/7 dengan logika PLC deterministik &amp; keamanan Cat.3"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                24/7 continuous production with deterministic PLC logic &amp; Cat.3 safety
                            </span>
                        </div>
                    </div>

                    <!-- Tab 2: Architecture (4 Scannable Points) -->
                    <div id="tab-content-architecture" class="w-full divide-y divide-gray-100 hidden transition-opacity duration-300">
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="PLC Platforms" data-lang-id="Platform PLC"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                PLC Platforms
                            </span>
                            <span data-lang-en="Mitsubishi, Omron, Siemens (S7-1200/1500), and Keyence controllers"
                                data-lang-id="Pengendali multi-merek Mitsubishi, Omron, Siemens, dan Keyence"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                Mitsubishi, Omron, Siemens (S7-1200/1500), and Keyence controllers
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Fieldbus &amp; Protocols" data-lang-id="Protokol &amp; I/O"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Fieldbus &amp; Protocols
                            </span>
                            <span data-lang-en="Profinet, EtherNet/IP, Modbus TCP/RTU, OPC UA &amp; 24V high-speed I/O"
                                data-lang-id="Profinet, EtherNet/IP, Modbus TCP/RTU, OPC UA &amp; I/O kecepatan tinggi"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                Profinet, EtherNet/IP, Modbus TCP/RTU, OPC UA &amp; 24V high-speed I/O
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Automated Rejection" data-lang-id="Pemisahan Reject"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Automated Rejection
                            </span>
                            <span data-lang-en="High-speed air-jet ejectors, pneumatic pushers &amp; servo flapper gates"
                                data-lang-id="Ejektor angin kecepatan tinggi, silinder pendorong &amp; gerbang pemilah servo"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                High-speed air-jet ejectors, pneumatic pushers &amp; servo flapper gates
                            </span>
                        </div>
                        <div class="py-3 flex items-start gap-4">
                            <span data-lang-en="Telemetry &amp; Safety" data-lang-id="Telemetri &amp; Keamanan"
                                class="w-[38%] text-xs sm:text-[13px] font-bold text-neutral-900 font-['Agrandir',sans-serif] shrink-0">
                                Telemetry &amp; Safety
                            </span>
                            <span data-lang-en="Sub-100ms OEE telemetry, central HMI, and PLe safety light curtains"
                                data-lang-id="Telemetri OEE &lt;100ms, panel HMI terpusat, dan tirai pengaman PLe"
                                class="w-[62%] text-xs sm:text-[13px] text-neutral-600 font-['Questrial',sans-serif] leading-relaxed">
                                Sub-100ms OEE telemetry, central HMI, and PLe safety light curtains
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- Floating Button 1 -->
    @include('components.button.button')

    <!-- JavaScript for Menu Toggle (Safe Guard) -->
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const menuClose = document.getElementById('menu-close');
        const mobileMenu = document.getElementById('mobile-menu');

        if (menuToggle && mobileMenu) {
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
            });
        }
        if (menuClose && mobileMenu) {
            menuClose.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        }
    </script>

    <!-- Lenis Smooth Scroll & Scroll Reveal Animation -->
    <script>
        // 1. Initialize Lenis Smooth Scroll
        if (typeof Lenis !== 'undefined') {
            window.lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                orientation: 'vertical',
                gestureOrientation: 'vertical',
                smoothWheel: true,
                wheelMultiplier: 1.0,
                touchMultiplier: 1.8,
                infinite: false,
            });

            function raf(time) {
                window.lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // Smooth anchor scrolling via Lenis (syncs with sitewide smooth scroll)
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const id = this.getAttribute('href');
                    if (id && id.length > 1) {
                        const target = document.querySelector(id);
                        if (target) {
                            e.preventDefault();
                            window.lenis.scrollTo(target, { offset: -80 });
                        }
                    }
                });
            });
        }

        // 2. Scroll Reveal Intersection Observer with Fail-safe
        function initScrollReveal() {
            const elements = document.querySelectorAll('.reveal-on-scroll');
            if (!elements.length) return;

            const observerOptions = {
                threshold: 0.01,
                rootMargin: '100px 0px 50px 0px'
            };

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting || entry.intersectionRatio > 0) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight + 100 && rect.bottom > -100) {
                    el.classList.add('is-revealed');
                } else {
                    revealObserver.observe(el);
                }
            });

            setTimeout(() => {
                elements.forEach(el => el.classList.add('is-revealed'));
            }, 2000);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initScrollReveal);
        } else {
            initScrollReveal();
        }
        window.addEventListener('load', initScrollReveal);

        // SmartICS Specifications Tab Switcher
        function switchSpecTab(tab) {
            const btnChar = document.getElementById('tab-btn-characteristics');
            const btnArch = document.getElementById('tab-btn-architecture');
            const contentChar = document.getElementById('tab-content-characteristics');
            const contentArch = document.getElementById('tab-content-architecture');

            if (!btnChar || !btnArch || !contentChar || !contentArch) return;

            const activeBtnClasses = 'py-2 sm:py-2.5 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-all duration-300 text-center bg-neutral-900 text-white shadow-sm';
            const inactiveBtnClasses = 'py-2 sm:py-2.5 px-4 text-xs sm:text-sm font-semibold rounded-lg transition-all duration-300 text-center text-neutral-600 hover:text-black';

            if (tab === 'characteristics') {
                btnChar.className = activeBtnClasses;
                btnArch.className = inactiveBtnClasses;
                contentChar.classList.remove('hidden');
                contentArch.classList.add('hidden');
            } else {
                btnArch.className = activeBtnClasses;
                btnChar.className = inactiveBtnClasses;
                contentArch.classList.remove('hidden');
                contentChar.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
