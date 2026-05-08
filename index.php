<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Brevan Softwares — Your Idea Matters | AI & Mobile-First Solutions</title>
    <meta name="description" content="Brevan Softwares is an upcoming software company based in Narok & Bomet, Rift Valley, East Africa. We build AI-powered POS, School ERP, mobile apps, and responsive websites.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-1.min.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <!-- ========================= Custom CSS for Brevan Softwares ========================= -->
    <style>
        :root {
            --bs-primary: #1a56db;
            --bs-primary-dark: #1347b8;
            --bs-accent: #f59e0b;
            --bs-dark-bg: #0f172a;
            --bs-dark-card: #1e293b;
            --bs-dark-text: #e2e8f0;
            --bs-light-bg: #f8fafc;
            --bs-light-card: #ffffff;
            --bs-text: #334155;
            --bs-heading: #0f172a;
            --bs-border: #e2e8f0;
            --bs-gradient-1: linear-gradient(135deg, #1a56db 0%, #7c3aed 100%);
            --bs-gradient-2: linear-gradient(135deg, #059669 0%, #10b981 100%);
            --bs-gradient-3: linear-gradient(135deg, #dc2626 0%, #f97316 100%);
            --bs-gradient-4: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            --bs-gradient-accent: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            --bs-shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
            --bs-shadow-md: 0 4px 16px rgba(0, 0, 0, 0.10);
            --bs-shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --bs-radius: 12px;
            --bs-transition: 0.3s ease;
        }

        body.dark-mode {
            --bs-light-bg: #0f172a;
            --bs-light-card: #1e293b;
            --bs-text: #cbd5e1;
            --bs-heading: #f1f5f9;
            --bs-border: #334155;
            background-color: #0f172a;
            color: #cbd5e1;
        }
        body.dark-mode .navbar-area,
        body.dark-mode .gray-bg,
        body.dark-mode .footer {
            background-color: #0f172a !important;
        }
        body.dark-mode .single-service,
        body.dark-mode .pricing-card,
        body.dark-mode .portfolio-card,
        body.dark-mode .testimonial-card,
        body.dark-mode .faq-item,
        body.dark-mode .blog-card,
        body.dark-mode .team-card {
            background: #1e293b;
            border-color: #334155;
        }
        body.dark-mode .section-title span,
        body.dark-mode .section-title h2,
        body.dark-mode .section-title p,
        body.dark-mode h3,
        body.dark-mode h4,
        body.dark-mode h5,
        body.dark-mode h6 {
            color: #f1f5f9;
        }
        body.dark-mode p,
        body.dark-mode li,
        body.dark-mode .faq-body p {
            color: #cbd5e1;
        }
        body.dark-mode .navbar .nav-item .page-scroll {
            color: #cbd5e1;
        }
        body.dark-mode .navbar .nav-item .page-scroll.active {
            color: #60a5fa;
        }
        body.dark-mode .footer-menu a {
            color: #cbd5e1;
        }
        body.dark-mode input,
        body.dark-mode textarea,
        body.dark-mode select {
            background: #1e293b;
            border-color: #475569;
            color: #e2e8f0;
        }
        body.dark-mode .theme-btn {
            box-shadow: 0 4px 14px rgba(96, 165, 250, 0.3);
        }

        /* Dark mode toggle */
        .dark-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bs-light-card);
            border: 1px solid var(--bs-border);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: var(--bs-shadow-md);
            transition: var(--bs-transition);
        }
        .dark-toggle:hover {
            transform: scale(1.08);
        }
        body.dark-mode .dark-toggle {
            background: #1e293b;
            border-color: #475569;
            color: #fbbf24;
        }

        /* WhatsApp floating button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9998;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #25D366;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.45);
            transition: var(--bs-transition);
            animation: pulse-wa 2s infinite;
            text-decoration: none;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: #fff;
            text-decoration: none;
            box-shadow: 0 6px 28px rgba(37, 211, 102, 0.55);
        }
        @keyframes pulse-wa {
            0%,
            100% {
                box-shadow: 0 4px 20px rgba(37, 211, 102, 0.45);
            }
            50% {
                box-shadow: 0 4px 35px rgba(37, 211, 102, 0.7);
            }
        }
        .whatsapp-tooltip {
            position: fixed;
            bottom: 100px;
            right: 30px;
            z-index: 9997;
            background: #1e293b;
            color: #fff;
            padding: 10px 16px;
            border-radius: 20px;
            font-size: 14px;
            box-shadow: var(--bs-shadow-md);
            animation: fadeInUp 0.5s ease;
            white-space: nowrap;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Section titles */
        .section-title span {
            display: inline-block;
            background: var(--bs-gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .section-title h2 {
            font-weight: 700;
            font-size: 2.2rem;
            color: var(--bs-heading);
            margin-bottom: 12px;
        }
        .section-title p {
            color: var(--bs-text);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.05rem;
            line-height: 1.7;
        }

        /* Service cards */
        .single-service {
            background: #fff;
            border-radius: var(--bs-radius);
            padding: 30px 22px;
            box-shadow: var(--bs-shadow-sm);
            transition: var(--bs-transition);
            border: 1px solid transparent;
            height: 100%;
        }
        .single-service:hover {
            transform: translateY(-6px);
            box-shadow: var(--bs-shadow-lg);
            border-color: #1a56db20;
        }
        .service-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #fff;
            margin: 0 auto 20px;
        }
        .icon-gradient.gradient-1 {
            background: var(--bs-gradient-1);
        }
        .icon-gradient.gradient-2 {
            background: var(--bs-gradient-2);
        }
        .icon-gradient.gradient-3 {
            background: var(--bs-gradient-3);
        }
        .icon-gradient.gradient-4 {
            background: var(--bs-gradient-4);
        }

        /* Pricing cards */
        .pricing-card {
            background: #fff;
            border-radius: var(--bs-radius);
            padding: 35px 25px;
            box-shadow: var(--bs-shadow-sm);
            border: 1px solid var(--bs-border);
            transition: var(--bs-transition);
            height: 100%;
            text-align: center;
            position: relative;
        }
        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--bs-shadow-lg);
        }
        .pricing-card.featured {
            border: 2px solid #1a56db;
            box-shadow: var(--bs-shadow-md);
        }
        .pricing-card.featured::before {
            content: 'POPULAR';
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--bs-gradient-1);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 18px;
            border-radius: 20px;
            letter-spacing: 1px;
        }
        .pricing-card h3 {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--bs-heading);
        }
        .pricing-card .price {
            font-size: 2.8rem;
            font-weight: 800;
            color: #1a56db;
            margin: 12px 0;
        }
        .pricing-card .price small {
            font-size: 0.9rem;
            font-weight: 400;
            color: #64748b;
        }
        .pricing-card ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: left;
        }
        .pricing-card ul li {
            padding: 6px 0;
            color: var(--bs-text);
            font-size: 0.95rem;
        }
        .pricing-card ul li::before {
            content: '✓ ';
            color: #10b981;
            font-weight: 700;
            margin-right: 6px;
        }

        /* Portfolio cards */
        .portfolio-card {
            background: #fff;
            border-radius: var(--bs-radius);
            overflow: hidden;
            box-shadow: var(--bs-shadow-sm);
            transition: var(--bs-transition);
            border: 1px solid var(--bs-border);
            height: 100%;
        }
        .portfolio-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--bs-shadow-lg);
        }
        .portfolio-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .portfolio-card .portfolio-body {
            padding: 20px;
        }
        .portfolio-card .portfolio-body h4 {
            font-weight: 600;
            color: var(--bs-heading);
            font-size: 1.1rem;
        }
        .portfolio-card .portfolio-body p {
            color: var(--bs-text);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        .portfolio-card .badge {
            background: #e0e7ff;
            color: #1a56db;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 12px;
            margin-right: 4px;
        }

        /* Team card */
        .team-card {
            background: #fff;
            border-radius: var(--bs-radius);
            padding: 35px 25px;
            text-align: center;
            box-shadow: var(--bs-shadow-sm);
            border: 1px solid var(--bs-border);
            transition: var(--bs-transition);
        }
        .team-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--bs-shadow-lg);
        }
        .team-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1a56db20;
            margin-bottom: 16px;
        }
        .team-card h4 {
            font-weight: 700;
            color: var(--bs-heading);
        }
        .team-card .role {
            color: #1a56db;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .team-card .social-links a {
            display: inline-block;
            margin: 0 6px;
            color: #64748b;
            font-size: 18px;
            transition: var(--bs-transition);
        }
        .team-card .social-links a:hover {
            color: #1a56db;
        }

        /* Testimonial cards */
        .testimonial-card {
            background: #fff;
            border-radius: var(--bs-radius);
            padding: 30px;
            box-shadow: var(--bs-shadow-sm);
            border: 1px solid var(--bs-border);
            text-align: center;
            transition: var(--bs-transition);
        }
        .testimonial-card:hover {
            box-shadow: var(--bs-shadow-md);
        }
        .testimonial-card .quote-icon {
            font-size: 40px;
            color: #1a56db30;
            margin-bottom: 10px;
        }
        .testimonial-card p {
            font-style: italic;
            color: var(--bs-text);
            line-height: 1.7;
        }
        .testimonial-card .author {
            font-weight: 700;
            color: var(--bs-heading);
            margin-top: 12px;
        }
        .testimonial-card .author-role {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Blog cards */
        .blog-card {
            background: #fff;
            border-radius: var(--bs-radius);
            overflow: hidden;
            box-shadow: var(--bs-shadow-sm);
            border: 1px solid var(--bs-border);
            transition: var(--bs-transition);
            height: 100%;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--bs-shadow-lg);
        }
        .blog-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .blog-card .blog-body {
            padding: 20px;
        }
        .blog-card .blog-body h4 {
            font-weight: 600;
            color: var(--bs-heading);
            font-size: 1.05rem;
        }
        .blog-card .blog-body p {
            color: var(--bs-text);
            font-size: 0.9rem;
        }
        .blog-card .blog-body .read-more {
            color: #1a56db;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .blog-card .blog-body .read-more:hover {
            text-decoration: underline;
        }

        /* Contact form */
        .contact-form-wrap {
            background: #fff;
            border-radius: var(--bs-radius);
            padding: 40px;
            box-shadow: var(--bs-shadow-md);
            border: 1px solid var(--bs-border);
        }
        body.dark-mode .contact-form-wrap {
            background: #1e293b;
        }
        .contact-form-wrap input,
        .contact-form-wrap textarea,
        .contact-form-wrap select {
            border-radius: 8px;
            border: 1px solid var(--bs-border);
            padding: 12px 16px;
            width: 100%;
            font-size: 0.95rem;
            transition: var(--bs-transition);
            margin-bottom: 16px;
        }
        .contact-form-wrap input:focus,
        .contact-form-wrap textarea:focus,
        .contact-form-wrap select:focus {
            outline: none;
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
        }

        /* Theme button override */
        .theme-btn {
            background: var(--bs-gradient-1);
            color: #fff;
            padding: 13px 28px;
            border-radius: 30px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--bs-transition);
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(26, 86, 219, 0.35);
        }
        .theme-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 22px rgba(26, 86, 219, 0.5);
            color: #fff;
            text-decoration: none;
        }
        .theme-btn-outline {
            background: transparent;
            color: #1a56db;
            border: 2px solid #1a56db;
            padding: 13px 28px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--bs-transition);
            text-decoration: none;
            display: inline-block;
        }
        .theme-btn-outline:hover {
            background: #1a56db;
            color: #fff;
            text-decoration: none;
        }

        /* Map container */
        .map-container {
            border-radius: var(--bs-radius);
            overflow: hidden;
            box-shadow: var(--bs-shadow-md);
            border: 1px solid var(--bs-border);
        }
        .map-container iframe {
            width: 100%;
            height: 300px;
            border: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-title h2 {
                font-size: 1.6rem;
            }
            .pricing-card .price {
                font-size: 2rem;
            }
            .hero-content-wrapper h1 {
                font-size: 1.8rem;
            }
            .whatsapp-float {
                width: 48px;
                height: 48px;
                font-size: 24px;
                bottom: 20px;
                right: 16px;
            }
            .dark-toggle {
                top: 10px;
                right: 10px;
                width: 36px;
                height: 36px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->

    <!-- ========================= preloader start ========================= -->
    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left"><div class="ytp-spinner-circle"></div></div>
                        <div class="ytp-spinner-right"><div class="ytp-spinner-circle"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- preloader end -->

    <!-- Dark Mode Toggle -->
    <button class="dark-toggle" id="darkModeToggle" title="Toggle Dark/Light Mode" aria-label="Toggle dark mode">🌓</button>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/254700000000?text=Hello%20Brevan%20Softwares!%20I'm%20interested%20in%20your%20services." class="whatsapp-float" target="_blank" rel="noopener noreferrer" title="Chat on WhatsApp" aria-label="WhatsApp Chat">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
    </a>
    <span class="whatsapp-tooltip" id="whatsappTooltip">Chat with us on WhatsApp! 👋</span>

    <!-- ========================= header start ========================= -->
    <header class="header">
        <div class="navbar-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="index.php">
                                <strong style="font-size:1.5rem;color:#1a56db;">Brevan<span style="color:#f59e0b;">Softwares</span></strong>
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item"><a class="page-scroll active" href="#home">Home</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#services">Services</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#process">Process</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#portfolio">Portfolio</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#pricing">Pricing</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#team">Team</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#blog">Blog</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#contact">Contact</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ========================= header end ========================= -->

    <!-- ========================= hero-section start ========================= -->
    <section id="home" class="hero-section img-bg" style="background-image: url(assets/images/hero/hero-bg.svg); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-6">
                    <div class="hero-content-wrapper">
                        <span class="wow fadeInDown" data-wow-delay=".2s" style="background:var(--bs-gradient-1);color:#fff;padding:6px 16px;border-radius:20px;font-size:0.85rem;display:inline-block;margin-bottom:12px;">🚀 Upcoming Software Company — Narok & Bomet, Rift Valley</span>
                        <h1 class="wow fadeInDown" data-wow-delay=".4s" data-wow-duration="1.3s" style="font-weight:800;font-size:2.8rem;line-height:1.2;">Brevan Softwares — <br><span style="color:#1a56db;">Your Idea Matters</span></h1>
                        <p class="wow fadeInLeft" data-wow-delay=".6s" data-wow-duration="1.3s" style="font-size:1.15rem;color:#475569;max-width:500px;">We build AI-powered POS systems, School ERP platforms, mobile apps, and responsive websites. Based in Narok & Bomet, serving Rift Valley and East Africa.</p>
                        <div class="wow fadeInUp" data-wow-delay=".8s" data-wow-duration="1.3s">
                            <a href="#contact" class="theme-btn" style="margin-right:12px;">Request a Quote</a>
                            <a href="https://calendly.com/brevansoftwares" target="_blank" rel="noopener" class="theme-btn-outline">Book Free Consultation</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="hero-img wow fadeInRight" data-wow-delay=".4s" data-wow-duration="1.3s">
                        <img src="assets/images/hero/hero-img.png" alt="Brevan Softwares — AI & Mobile Solutions" style="max-width:100%;">
                        <img src="assets/images/hero/hero-shape.svg" alt="" class="shape">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= hero-section end ========================= -->

    <!--========================= services-section start ========================= -->
    <section id="services" class="service-section gray-bg pt-150 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">What We Offer</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Our Core Services</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">From AI-driven POS to School ERP systems, we deliver mobile-first, scalable solutions designed for East African businesses.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="single-service text-center mb-30 wow fadeInUp" data-wow-delay=".2s" data-wow-duration="1.3s">
                        <div class="service-icon icon-gradient gradient-1 mb-30"><i class="lni lni-smartphone"></i></div>
                        <h4 class="mb-15">Mobile Apps</h4>
                        <p>Native & cross-platform mobile applications built with Flutter — fast, beautiful, and scalable.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="single-service text-center mb-30 wow fadeInUp" data-wow-delay=".4s" data-wow-duration="1.3s">
                        <div class="service-icon icon-gradient gradient-2 mb-30"><i class="lni lni-layout"></i></div>
                        <h4 class="mb-15">Responsive Websites</h4>
                        <p>Modern, Google Design-compliant websites that look perfect on every device and drive conversions.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="single-service text-center mb-30 wow fadeInUp" data-wow-delay=".6s" data-wow-duration="1.3s">
                        <div class="service-icon icon-gradient gradient-3 mb-30"><i class="lni lni-school-bench"></i></div>
                        <h4 class="mb-15">School ERP Systems</h4>
                        <p>Complete school management: admissions, fees, exams, timetables, and parent portals — all in one place.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="single-service text-center mb-30 wow fadeInUp" data-wow-delay=".8s" data-wow-duration="1.3s">
                        <div class="service-icon icon-gradient gradient-4 mb-30"><i class="lni lni-cart"></i></div>
                        <h4 class="mb-15">AI-Powered POS</h4>
                        <p>Smart inventory management with AI forecasting, barcode scanning, and real-time sales analytics.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--========================= services-section end ========================= -->

    <!-- ========================= process-section start ========================= -->
    <section id="process" class="pt-150 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">How We Work</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Our 6-Step Development Process</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">A proven methodology that has delivered 50+ successful projects across Kenya.</p>
                    </div>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".2s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-1);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">1</div>
                    <h5 style="font-weight:600;">Discovery</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">Understanding your idea & goals</p>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".3s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-2);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">2</div>
                    <h5 style="font-weight:600;">Planning</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">Wireframes & architecture</p>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-3);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">3</div>
                    <h5 style="font-weight:600;">Design</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">Google Design principles</p>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".5s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-4);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">4</div>
                    <h5 style="font-weight:600;">Development</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">Agile, mobile-first coding</p>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">5</div>
                    <h5 style="font-weight:600;">Testing</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">QA & accessibility checks</p>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-30 wow fadeInUp" data-wow-delay=".7s">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--bs-gradient-1);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 12px;">6</div>
                    <h5 style="font-weight:600;">Launch & Support</h5>
                    <p style="font-size:0.85rem;color:var(--bs-text);">Deployment + maintenance</p>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= process-section end ========================= -->

    <!-- ========================= counterup-section start ========================= -->
    <section class="counterup-section pt-50 pb-50">
        <div class="container">
            <img src="assets/images/shape/repeat-shape.svg" alt="" class="shape counter-shape-1">
            <img src="assets/images/shape/repeat-shape.svg" alt="" class="shape counter-shape-2">
            <div class="counter-wrapper gradient-1 pt-50" style="border-radius:var(--bs-radius);">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="single-counter text-center mb-50">
                            <i class="lni lni-checkmark-circle icon-gradient gradient-2 mb-30" style="font-size:2.5rem;color:#fff;"></i>
                            <h3 class="text-white"><span id="secondo1" class="countup" cup-end="50">50</span>+</h3>
                            <p class="mb-0" style="color:rgba(255,255,255,0.9);">Projects Delivered</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="single-counter text-center mb-50">
                            <i class="lni lni-school-bench icon-gradient gradient-3 mb-30" style="font-size:2.5rem;color:#fff;"></i>
                            <h3 class="text-white"><span id="secondo2" class="countup" cup-end="10">10</span>+</h3>
                            <p class="mb-0" style="color:rgba(255,255,255,0.9);">Schools Served</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="single-counter text-center mb-50">
                            <i class="lni lni-heart icon-gradient gradient-4 mb-30" style="font-size:2.5rem;color:#fff;"></i>
                            <h3 class="text-white"><span id="secondo3" class="countup" cup-end="98">98</span>%</h3>
                            <p class="mb-0" style="color:rgba(255,255,255,0.9);">Client Retention</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6">
                        <div class="single-counter text-center mb-50">
                            <i class="lni lni-map-marker icon-gradient gradient-2 mb-30" style="font-size:2.5rem;color:#fff;"></i>
                            <h3 class="text-white">2</h3>
                            <p class="mb-0" style="color:rgba(255,255,255,0.9);">Offices — Narok & Bomet</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= counterup-section end ========================= -->

    <!-- ========================= portfolio-section start ========================= -->
    <section id="portfolio" class="pt-150 pb-70 gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Our Work</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Recent Projects</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">A selection of solutions we've built for clients across Rift Valley and beyond.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".2s">
                    <div class="portfolio-card">
                        <img src="assets/images/portfolio/portfolio-1.jpg" alt="School ERP Dashboard" onerror="this.style.background='linear-gradient(135deg,#1a56db,#7c3aed)';this.style.height='200px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='700';this.style.fontSize='1.2rem';this.outerHTML='<div style=\'height:200px;background:var(--bs-gradient-1);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.2rem;border-radius:12px 12px 0 0;\'>School ERP — Narok High</div>'">
                        <div class="portfolio-body">
                            <span class="badge">School ERP</span><span class="badge">Web App</span>
                            <h4 class="mt-2">Narok High School ERP</h4>
                            <p>Full student management system — reduced admin workload by 60%.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div class="portfolio-card">
                        <img src="assets/images/portfolio/portfolio-2.jpg" alt="AI POS System" onerror="this.style.background='linear-gradient(135deg,#059669,#10b981)';this.style.height='200px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='700';this.style.fontSize='1.2rem';this.outerHTML='<div style=\'height:200px;background:var(--bs-gradient-2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.2rem;border-radius:12px 12px 0 0;\'>AI POS — Bomet Retail</div>'">
                        <div class="portfolio-body">
                            <span class="badge">AI POS</span><span class="badge">Mobile</span>
                            <h4 class="mt-2">Smart POS for Bomet Retailers</h4>
                            <p>AI inventory forecasting — stock errors reduced by 40%.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
                    <div class="portfolio-card">
                        <img src="assets/images/portfolio/portfolio-3.jpg" alt="Business Website" onerror="this.style.background='linear-gradient(135deg,#7c3aed,#a855f7)';this.style.height='200px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='700';this.style.fontSize='1.2rem';this.outerHTML='<div style=\'height:200px;background:var(--bs-gradient-4);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.2rem;border-radius:12px 12px 0 0;\'>Business Website — Rift Valley</div>'">
                        <div class="portfolio-body">
                            <span class="badge">Website</span><span class="badge">SEO</span>
                            <h4 class="mt-2">Rift Valley Safari Tours</h4>
                            <p>Responsive booking website — 3x increase in online inquiries.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= portfolio-section end ========================= -->

    <!-- ========================= pricing-section start ========================= -->
    <section id="pricing" class="pt-150 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Pricing</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Transparent Packages</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Starting prices for our most popular services. Contact us for custom enterprise solutions.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".2s">
                    <div class="pricing-card">
                        <h3>Basic Website</h3>
                        <div class="price">KES 25K<small> starting</small></div>
                        <ul>
                            <li>5-Page Responsive Site</li>
                            <li>Google Design Compliant</li>
                            <li>Basic SEO Setup</li>
                            <li>1 Month Free Support</li>
                            <li>Contact Form</li>
                        </ul>
                        <a href="#contact" class="theme-btn">Get Started</a>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div class="pricing-card featured">
                        <h3>Business Website</h3>
                        <div class="price">KES 60K<small> starting</small></div>
                        <ul>
                            <li>Up to 15 Pages</li>
                            <li>Advanced SEO & Analytics</li>
                            <li>CMS Integration</li>
                            <li>3 Months Support</li>
                            <li>Blog + Newsletter</li>
                        </ul>
                        <a href="#contact" class="theme-btn">Get Started</a>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
                    <div class="pricing-card">
                        <h3>School ERP</h3>
                        <div class="price">KES 120K<small> starting</small></div>
                        <ul>
                            <li>Student & Staff Management</li>
                            <li>Fee & Exam Modules</li>
                            <li>Parent Portal</li>
                            <li>Training Included</li>
                            <li>6 Months Support</li>
                        </ul>
                        <a href="#contact" class="theme-btn">Get Started</a>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".8s">
                    <div class="pricing-card">
                        <h3>AI-Powered POS</h3>
                        <div class="price">KES 80K<small> starting</small></div>
                        <ul>
                            <li>Smart Inventory AI</li>
                            <li>Barcode Scanning</li>
                            <li>Real-Time Analytics</li>
                            <li>Mobile & Desktop</li>
                            <li>3 Months Support</li>
                        </ul>
                        <a href="#contact" class="theme-btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= pricing-section end ========================= -->

    <!-- ========================= team-section start ========================= -->
    <section id="team" class="team-section pt-150 pb-120 gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Leadership</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Meet Our Founder</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Combining local Kenyan market understanding with global technology standards.</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-6 col-md-8 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div class="team-card">
                        <img src="assets/images/team/team-1.jpg" alt="Emmanuel Kiplamgat — Founder" onerror="this.style.background='var(--bs-gradient-1)';this.style.width='120px';this.style.height='120px';this.style.borderRadius='50%';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='700';this.style.fontSize='1.5rem';this.style.margin='0 auto 16px';this.outerHTML='<div style=\'width:120px;height:120px;border-radius:50%;background:var(--bs-gradient-1);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.5rem;margin:0 auto 16px;border:4px solid rgba(26,86,219,0.2);\'>EK</div>'">
                        <h4>Emmanuel Kiplamgat</h4>
                        <p class="role">Founder & Lead Developer</p>
                        <p style="color:var(--bs-text);font-style:italic;max-width:400px;margin:12px auto;">"We solve real-world problems with technology that matters. Our mission is to empower businesses across Rift Valley and East Africa with world-class software."</p>
                        <div class="social-links">
                            <a href="https://linkedin.com/" target="_blank" rel="noopener" title="LinkedIn"><i class="lni lni-linkedin-original"></i></a>
                            <a href="https://github.com/" target="_blank" rel="noopener" title="GitHub"><i class="lni lni-github-original"></i></a>
                            <a href="https://twitter.com/" target="_blank" rel="noopener" title="Twitter"><i class="lni lni-twitter-filled"></i></a>
                        </div>
                        <div style="margin-top:10px;">
                            <span style="background:#e0e7ff;color:#1a56db;padding:2px 10px;border-radius:10px;font-size:0.75rem;margin:2px;">Flutter</span>
                            <span style="background:#e0e7ff;color:#1a56db;padding:2px 10px;border-radius:10px;font-size:0.75rem;margin:2px;">Laravel</span>
                            <span style="background:#e0e7ff;color:#1a56db;padding:2px 10px;border-radius:10px;font-size:0.75rem;margin:2px;">AI/ML</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= team-section end ========================= -->

    <!-- ========================= testimonial-section start ========================= -->
    <section class="testimonial-section pt-100 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Testimonials</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">What Our Clients Say</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Trusted by businesses and schools across Narok, Bomet, and the Rift Valley region.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".2s">
                    <div class="testimonial-card">
                        <div class="quote-icon">❝</div>
                        <p>"Brevan Softwares built our school ERP and it has transformed how we manage student records. Highly recommended for any school in Kenya!"</p>
                        <div class="author">Jane Chebet</div>
                        <div class="author-role">Principal, Narok Girls Secondary</div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div class="testimonial-card">
                        <div class="quote-icon">❝</div>
                        <p>"The AI POS system reduced our stock losses dramatically. We can now track inventory in real-time across our three branches in Bomet."</p>
                        <div class="author">Peter Kiprono</div>
                        <div class="author-role">Owner, Kiprono Retail Stores</div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
                    <div class="testimonial-card">
                        <div class="quote-icon">❝</div>
                        <p>"Professional team, great communication, and a stunning website that truly represents our safari business. Online bookings have tripled!"</p>
                        <div class="author">Mary Wanjiku</div>
                        <div class="author-role">Director, Rift Valley Safari Tours</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= testimonial-section end ========================= -->

    <!-- ========================= faq-section start ========================= -->
    <section class="faq-section pt-150 gray-bg">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-6">
                    <div class="faq-img wow fadeInLeft" data-wow-delay=".5s">
                        <img src="assets/images/faq/faq-img.svg" alt="FAQ — Brevan Softwares">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="section-title mb-30">
                        <span class="wow fadeInDown" data-wow-delay=".2s">FAQ</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Frequently Asked Questions</h2>
                        <p class="mb-50 wow fadeInUp" data-wow-delay=".6s">Everything you need to know about working with Brevan Softwares.</p>
                    </div>
                    <div class="process-faq">
                        <div class="accordion" id="accordionExample3">
                            <div class="faq-item mb-15 wow fadeInUp" data-wow-delay=".2s">
                                <div class="faq-header" id="faq-heading-7">
                                    <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#faq-7" aria-expanded="true" aria-controls="faq-7">
                                        <span class="pt-0">Where are you located?</span>
                                    </button>
                                </div>
                                <div id="faq-7" class="collapse show" aria-labelledby="faq-heading-7" data-parent="#accordionExample3">
                                    <div class="faq-body"><p>We have offices in Narok Town and Bomet Town, Rift Valley, Kenya. We serve clients across East Africa both remotely and on-site.</p></div>
                                </div>
                            </div>
                            <div class="faq-item mb-15 wow fadeInUp" data-wow-delay=".4s">
                                <div class="faq-header" id="faq-heading-8">
                                    <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#faq-8" aria-expanded="true" aria-controls="faq-8">
                                        <span class="pt-0">How long does a typical project take?</span>
                                    </button>
                                </div>
                                <div id="faq-8" class="collapse" aria-labelledby="faq-heading-8" data-parent="#accordionExample3">
                                    <div class="faq-body"><p>A basic website takes 1–2 weeks, while complex systems like School ERP or AI POS may take 4–8 weeks depending on requirements.</p></div>
                                </div>
                            </div>
                            <div class="faq-item mb-15 wow fadeInUp" data-wow-delay=".6s">
                                <div class="faq-header" id="faq-heading-9">
                                    <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#faq-9" aria-expanded="true" aria-controls="faq-9">
                                        <span class="pt-0">Do you offer support after launch?</span>
                                    </button>
                                </div>
                                <div id="faq-9" class="collapse" aria-labelledby="faq-heading-9" data-parent="#accordionExample3">
                                    <div class="faq-body"><p>Yes! Every project includes a support period, and we offer monthly maintenance plans for security updates, backups, and 24-hour response time.</p></div>
                                </div>
                            </div>
                            <div class="faq-item wow fadeInUp" data-wow-delay=".8s">
                                <div class="faq-header" id="faq-heading-10">
                                    <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#faq-10" aria-expanded="true" aria-controls="faq-10">
                                        <span class="pt-0">What technologies do you use?</span>
                                    </button>
                                </div>
                                <div id="faq-10" class="collapse" aria-labelledby="faq-heading-10" data-parent="#accordionExample3">
                                    <div class="faq-body"><p>We specialize in Flutter for mobile apps, Laravel for back-end systems, and modern JavaScript frameworks. Our AI solutions leverage TensorFlow and Python.</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= faq-section end ========================= -->

    <!-- ========================= blog-section start ========================= -->
    <section id="blog" class="blog-section pt-150 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Insights</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Latest From Our Blog</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Tips, trends, and insights on software, AI, and digital transformation in East Africa.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".2s">
                    <div class="blog-card">
                        <img src="assets/images/blog/blog-1.jpg" alt="Why Schools Need ERP" onerror="this.style.background='var(--bs-gradient-1)';this.style.height='180px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='600';this.outerHTML='<div style=\'height:180px;background:var(--bs-gradient-1);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:1rem;\'>Why Schools in Narok Need ERP</div>'">
                        <div class="blog-body">
                            <h4>Why Schools in Narok Need ERP Systems</h4>
                            <p>Discover how digital management systems can transform education in rural Kenya.</p>
                            <a href="#" class="read-more">Read More →</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                    <div class="blog-card">
                        <img src="assets/images/blog/blog-2.jpg" alt="AI POS Reduces Theft" onerror="this.style.background='var(--bs-gradient-2)';this.style.height='180px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='600';this.outerHTML='<div style=\'height:180px;background:var(--bs-gradient-2);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:1rem;\'>How AI POS Reduces Stock Theft</div>'">
                        <div class="blog-body">
                            <h4>How AI POS Reduces Stock Theft by 40%</h4>
                            <p>Smart inventory tracking is changing the game for retailers in Bomet and beyond.</p>
                            <a href="#" class="read-more">Read More →</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
                    <div class="blog-card">
                        <img src="assets/images/blog/blog-3.jpg" alt="Mobile-First Design" onerror="this.style.background='var(--bs-gradient-4)';this.style.height='180px';this.style.display='flex';this.style.alignItems='center';this.style.justifyContent='center';this.style.color='#fff';this.style.fontWeight='600';this.outerHTML='<div style=\'height:180px;background:var(--bs-gradient-4);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:1rem;\'>Mobile-First Design in 2025</div>'">
                        <div class="blog-body">
                            <h4>Mobile-First Design: Why It Matters in 2025</h4>
                            <p>Over 70% of East African users access the web via mobile. Are you ready?</p>
                            <a href="#" class="read-more">Read More →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= blog-section end ========================= -->

    <!-- ========================= contact-section start ========================= -->
    <section id="contact" class="pt-150 pb-70 gray-bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="section-title text-center mb-55">
                        <span class="wow fadeInDown" data-wow-delay=".2s">Get In Touch</span>
                        <h2 class="mb-15 wow fadeInUp" data-wow-delay=".4s">Let's Build Something Great</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Fill in the form below or WhatsApp us. We'll get back within 24 hours.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-8 col-lg-10 mx-auto">
                    <div class="contact-form-wrap wow fadeInUp" data-wow-delay=".4s">
                        <form action="process-contact.php" method="POST" id="contactForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" placeholder="Full Name *" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" placeholder="Email Address *" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" name="phone" placeholder="Phone Number (e.g., +254 7XX XXX XXX)">
                                </div>
                                <div class="col-md-6">
                                    <select name="service" required>
                                        <option value="">Select Service *</option>
                                        <option value="basic-website">Basic Website</option>
                                        <option value="business-website">Business Website</option>
                                        <option value="school-erp">School ERP</option>
                                        <option value="ai-pos">AI-Powered POS</option>
                                        <option value="mobile-app">Mobile App</option>
                                        <option value="other">Other / Custom</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" rows="5" placeholder="Tell us about your project... *" required></textarea>
                                </div>
                                <div class="col-12">
                                    <label style="font-size:0.85rem;color:var(--bs-text);">
                                        <input type="checkbox" name="consent" required> I consent to being contacted via WhatsApp/email regarding my inquiry. *
                                    </label>
                                </div>
                                <div class="col-12 text-center mt-3">
                                    <button type="submit" class="theme-btn">Send Your Inquiry</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Google Maps Embed -->
            <div class="row mt-5">
                <div class="col-md-6 mb-4 wow fadeInUp" data-wow-delay=".2s">
                    <h5 style="font-weight:600;color:var(--bs-heading);margin-bottom:8px;">📍 Narok Office</h5>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31907.465562237!2d35.8600!3d-1.0833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182c16f7c6a6c6c3%3A0x7e6c8f0c8b7a6e8f!2sNarok%2C%20Kenya!5e0!3m2!1sen!2ske!4v1700000000000" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Brevan Softwares — Narok Office"></iframe>
                    </div>
                </div>
                <div class="col-md-6 mb-4 wow fadeInUp" data-wow-delay=".4s">
                    <h5 style="font-weight:600;color:var(--bs-heading);margin-bottom:8px;">📍 Bomet Office</h5>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31916.465562237!2d35.3400!3d-0.7833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182c16f7c6a6c6c3%3A0x7e6c8f0c8b7a6e8f!2sBomet%2C%20Kenya!5e0!3m2!1sen!2ske!4v1700000000000" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Brevan Softwares — Bomet Office"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= contact-section end ========================= -->

    <!-- ========================= subscribe-section start ========================= -->
    <section id="subscribe" class="subscribe-section gray-bg pt-100">
        <div class="container">
            <div class="subscribe-wrapper pt-70 pb-70" style="background:var(--bs-gradient-1);border-radius:var(--bs-radius);">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="row">
                    <div class="col-xl-6 col-lg-8 col-md-10 mx-auto">
                        <div class="section-title text-center mb-30">
                            <span class="text-white wow fadeInDown" data-wow-delay=".2s">Newsletter</span>
                            <h2 class="text-white mb-15 wow fadeInLeft" data-wow-delay=".4s">Subscribe to Our Newsletter</h2>
                            <p class="text-white wow fadeInLeUp" data-wow-delay=".6s">Get tech tips, special offers, and updates on new services. No spam — we promise!</p>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-10 mx-auto">
                        <form action="process-subscribe.php" method="POST" class="subscribe-form wow fadeInUp" id="subscribeForm" data-wow-delay=".8s" style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
                            <input type="email" name="subs-input" id="subs-input" placeholder="Enter your email" required style="border-radius:30px;padding:13px 20px;border:none;flex:1;min-width:250px;font-size:1rem;">
                            <button type="submit" class="theme-btn" style="background:#f59e0b;color:#0f172a;font-weight:700;">SUBSCRIBE</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= subscribe-section end ========================= -->

    <!-- ========================= brochure-download start ========================= -->
    <section class="pt-50 pb-50 text-center">
        <div class="container">
            <p style="font-size:1.1rem;color:var(--bs-text);">📄 Want more details?</p>
            <a href="assets/pdf/brevan-softwares-company-profile.pdf" class="theme-btn-outline" download style="margin-top:8px;">
                <i class="lni lni-download"></i> Download Company Profile (PDF)
            </a>
        </div>
    </section>
    <!-- ========================= brochure-download end ========================= -->

    <!-- ========================= footer start ========================= -->
    <footer class="footer pt-150 gray-bg">
        <img src="assets/images/shape/footer-bg.svg" alt="" class="footer-bg">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="footer-links text-center">
                        <a href="index.php" class="logo">
                            <strong style="font-size:1.8rem;color:#1a56db;">Brevan<span style="color:#f59e0b;">Softwares</span></strong>
                        </a>
                        <p style="color:var(--bs-text);max-width:500px;margin:10px auto 20px;">Your Idea Matters — Upcoming software company based in Narok & Bomet, Rift Valley, East Africa. Building AI-powered, mobile-first solutions.</p>
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-twitter-filled"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-linkedin-original"></i></a></li>
                                <li><a href="javascript:void(0)"><i class="lni lni-instagram-original"></i></a></li>
                            </ul>
                        </div>
                        <nav class="footer-menu">
                            <ul>
                                <li><a href="#home">Home</a></li>
                                <li><a href="#services">Services</a></li>
                                <li><a href="#process">Process</a></li>
                                <li><a href="#portfolio">Portfolio</a></li>
                                <li><a href="#pricing">Pricing</a></li>
                                <li><a href="#team">Team</a></li>
                                <li><a href="#blog">Blog</a></li>
                                <li><a href="#contact">Contact</a></li>
                            </ul>
                        </nav>
                        <div style="margin-top:20px;color:var(--bs-text);font-size:0.9rem;">
                            <p>📧 <strong>Email:</strong> info@brevansoftwares.co.ke &nbsp;|&nbsp; 📞 <strong>Phone:</strong> +254 7XX XXX XXX</p>
                            <p>📍 <strong>Offices:</strong> Narok Town & Bomet Town, Rift Valley, Kenya</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright-area text-center">
                <p class="mb-0">© 2025 <strong>Brevan Softwares</strong>. All rights reserved. | Your Idea Matters.</p>
            </div>
        </div>
    </footer>
    <!-- ========================= footer end ========================= -->

    <!-- ========================= scroll-top ========================= -->
    <a href="#" class="scroll-top"><i class="lni lni-chevron-up"></i></a>

    <!-- ========================= JS here ========================= -->
    <script src="assets/js/bootstrap.bundle-5.0.0.alpha-1-min.js"></script>
    <script src="assets/js/count-up.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Dark Mode Toggle
        const darkToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        // Check saved preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            darkToggle.textContent = '☀️';
        }
        darkToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
                darkToggle.textContent = '☀️';
            } else {
                localStorage.setItem('darkMode', 'disabled');
                darkToggle.textContent = '🌓';
            }
        });

        // Hide WhatsApp tooltip after 8 seconds
        setTimeout(() => {
            const tooltip = document.getElementById('whatsappTooltip');
            if (tooltip) tooltip.style.display = 'none';
        }, 8000);

        // Contact form submission handler
        document.getElementById('contactForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            fetch('process-contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('✅ ' + data.message);
                    this.reset();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ There was an error sending your message. Please try again.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            });
        });

        // Subscribe form submission handler
        document.getElementById('subscribeForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.textContent = '...';

            fetch('process-subscribe.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('✅ ' + data.message);
                    this.reset();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ There was an error subscribing. Please try again.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            });
        });

        // Initialize WOW.js
        if (typeof WOW !== 'undefined') {
            new WOW().init();
        }
    </script>
</body>
</html>
