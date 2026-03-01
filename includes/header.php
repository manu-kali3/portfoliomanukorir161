<?php
/**
 * Header Include
 * Emmanuel Kiplangat - Computer Science & AI Solutions Architect
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Emmanuel Kiplangat | Computer Science & AI Solutions Architect'; ?></title>
    <meta name="description" content="<?php echo $pageDescription ?? 'Empowering Communities Through Technology & Artificial Intelligence. Computer Scientist, AI & ML Enthusiast, Network Engineer, Web & Software Developer based in Bomet, Kenya.'; ?>">
    <meta name="keywords" content="Emmanuel Kiplangat, Computer Science, AI, Machine Learning, Web Development, Network Engineering, WiFi Installation, Data Science, Kenya, Bomet, Software Developer">
    <meta name="author" content="Emmanuel Kiplangat">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $pageTitle ?? 'Emmanuel Kiplangat | Computer Science & AI Solutions Architect'; ?>">
    <meta property="og:description" content="<?php echo $pageDescription ?? 'Empowering Communities Through Technology & Artificial Intelligence'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://computersciencemanu.qzz.io">
    <meta property="og:image" content="<?php echo $baseUrl; ?>assets/images/hero-portrait.jpg">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle ?? 'Emmanuel Kiplangat | Computer Science & AI Solutions Architect'; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription ?? 'Empowering Communities Through Technology & Artificial Intelligence'; ?>">
    <meta name="twitter:image" content="<?php echo $baseUrl; ?>assets/images/hero-portrait.jpg">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ff9f' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='16 18 22 12 16 6'%3E%3C/polyline%3E%3Cpolyline points='8 6 2 12 8 18'%3E%3C/polyline%3E%3C/svg%3E">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/style.css">
    
    <!-- Preconnect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="preloader-brand">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="16 18 22 12 16 6"></polyline>
                <polyline points="8 6 2 12 8 18"></polyline>
            </svg>
            <div>
                <div class="preloader-brand-name">ComputerScienceManu</div>
                <div class="preloader-brand-subname">AI & Technology Solutions</div>
            </div>
        </div>
        <div class="preloader-year">Est. 2020</div>
        <div class="preloader-line"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" role="navigation" aria-label="Main navigation">
        <div class="container-custom">
            <!-- Logo -->
            <a href="#hero" class="navbar-brand">
                <svg class="logo-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="16 18 22 12 16 6"></polyline>
                    <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
                <div>
                    <span class="brand-name">ComputerScienceManu</span>
                    <span class="brand-tagline">AI & Technology Solutions</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="navbar-nav" role="menubar">
                <a href="#hero" role="menuitem">Home</a>
                <a href="#about" role="menuitem">About</a>
                <a href="#services" role="menuitem">Services</a>
                <a href="#projects" role="menuitem">Projects</a>
                <a href="#blog" role="menuitem">Blog</a>
                <a href="#contact" role="menuitem">Contact</a>
            </div>

            <!-- CTA Button -->
            <a href="#contact" class="btn-primary hidden-lg">Hire Me</a>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" aria-label="Open menu" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" role="menu" aria-hidden="true">
            <div class="container-custom">
                <a href="#hero" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Home
                </a>
                <a href="#about" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    About
                </a>
                <a href="#services" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                    Services
                </a>
                <a href="#projects" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    Projects
                </a>
                <a href="#blog" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path><path d="M18 14h-8"></path><path d="M15 18h-5"></path><path d="M10 6h8v4h-8V6Z"></path></svg>
                    Blog
                </a>
                <a href="#contact" role="menuitem">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    Contact
                </a>
                <a href="#contact" class="btn-primary" role="menuitem" style="margin-top: 1rem; justify-content: center;">Hire Me</a>
            </div>
        </div>
    </nav>
