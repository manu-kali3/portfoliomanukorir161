<?php
/**
 * Emmanuel Kiplangat - Computer Science & AI Solutions Architect
 * Main Index Page
 */

// Base URL configuration
$baseUrl = './';

// Page metadata
$pageTitle = 'Emmanuel Kiplangat | Computer Science & AI Solutions Architect';
$pageDescription = 'Empowering Communities Through Technology & Artificial Intelligence. Computer Scientist, AI & ML Enthusiast, Network Engineer, Web & Software Developer, Youth Tech Advocate based in Bomet, Kenya.';

// Include header
include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="hero" class="hero">
    <div class="hero-bg">
        <img src="<?php echo $baseUrl; ?>assets/images/hero-banner.jpg" alt="Technology Background">
    </div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
        <span class="hero-script fade-up">Emmanuel Kiplangat</span>
        <div class="hero-divider"></div>
        <h1 class="hero-title fade-up">Empowering Communities
Through Artificial Intelligence</h1>
        <p class="hero-subtitle fade-up">Computer Scientist | AI & ML Enthusiast | Network Engineer | Web & Software Developer | Youth Tech Advocate</p>
        <div class="hero-cta fade-up">
            <a href="#projects" class="btn-primary">
                View My Projects
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
            <a href="#contact" class="btn-dark">
                Contact Me
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>

    <!-- Hero Stats -->
    <div class="hero-stats">
        <div class="container-custom">
            <div class="stats-grid">
                <div class="stat-card fade-up">
                    <div class="stat-value" data-count="20">0</div>
                    <div class="stat-label">Projects Built</div>
                </div>
                <div class="stat-card fade-up">
                    <div class="stat-value" data-count="10">0</div>
                    <div class="stat-label">Schools Connected</div>
                </div>
                <div class="stat-card fade-up">
                    <div class="stat-value" data-count="100">0</div>
                    <div class="stat-label">Youth Trained</div>
                </div>
                <div class="stat-card fade-up">
                    <div class="stat-value" data-count="5">0</div>
                    <div class="stat-label">AI Systems Developed</div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-bottom-fade"></div>
</section>

<!-- Services Section -->
<section id="services" class="services-section section-padding">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="section-header fade-up">
            <span class="section-script">What I Offer</span>
            <span class="section-subtitle">PROFESSIONAL SERVICES</span>
            <h2 class="section-title">Technology Solutions for Your Business</h2>
        </div>

        <!-- Service Tabs -->
        <div class="service-tabs fade-up">
            <button class="service-tab active" data-service="0">Website Development</button>
            <button class="service-tab" data-service="1">Network & WiFi</button>
            <button class="service-tab" data-service="2">AI & Automation</button>
            <button class="service-tab" data-service="3">Data Science</button>
        </div>

        <!-- Service Content -->
        <div class="service-content">
            <!-- Left: Service Info -->
            <div class="service-info">
                <!-- Service 1: Web Development -->
                <div class="service-content-item" data-service="0">
                    <div class="service-year">2024</div>
                    <h3 class="service-name">Website Development</h3>
                    <p class="service-subtitle">Custom Web Solutions</p>
                    <div class="service-divider"></div>
                    <p class="service-description">From school management systems to e-commerce platforms with payment integration, I build modern, responsive websites that drive results.</p>
                    <p class="service-tech">Technologies: HTML, CSS, JavaScript, React, PHP, Python</p>
                    <div class="service-stats">
                        <div class="service-stat">
                            <div class="service-stat-value">100%</div>
                            <div class="service-stat-label">Quality</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Modern</div>
                            <div class="service-stat-label">Stack</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Latest</div>
                            <div class="service-stat-label">Tech</div>
                        </div>
                    </div>
                    <a href="#contact" class="btn-primary">
                        Get This Service
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>

                <!-- Service 2: Network -->
                <div class="service-content-item" data-service="1" style="display: none;">
                    <div class="service-year">2024</div>
                    <h3 class="service-name">Network & WiFi</h3>
                    <p class="service-subtitle">Infrastructure Solutions</p>
                    <div class="service-divider"></div>
                    <p class="service-description">Affordable WiFi installation, Cisco networking configuration, and complete infrastructure setup for schools and businesses.</p>
                    <p class="service-tech">Technologies: Cisco, LAN/WAN, Router Management</p>
                    <div class="service-stats">
                        <div class="service-stat">
                            <div class="service-stat-value">99.9%</div>
                            <div class="service-stat-label">Uptime</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Secure</div>
                            <div class="service-stat-label">Network</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Enterprise</div>
                            <div class="service-stat-label">Grade</div>
                        </div>
                    </div>
                    <a href="#contact" class="btn-primary">
                        Get This Service
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>

                <!-- Service 3: AI -->
                <div class="service-content-item" data-service="2" style="display: none;">
                    <div class="service-year">2024</div>
                    <h3 class="service-name">AI & Automation</h3>
                    <p class="service-subtitle">Intelligent Systems</p>
                    <div class="service-divider"></div>
                    <p class="service-description">AI chatbots, automated school portals, business automation systems, and machine learning models for predictive analytics.</p>
                    <p class="service-tech">Technologies: Python, TensorFlow, OpenAI, ML Models</p>
                    <div class="service-stats">
                        <div class="service-stat">
                            <div class="service-stat-value">AI</div>
                            <div class="service-stat-label">Powered</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Intelligent</div>
                            <div class="service-stat-label">Systems</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Cutting</div>
                            <div class="service-stat-label">Edge</div>
                        </div>
                    </div>
                    <a href="#contact" class="btn-primary">
                        Get This Service
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>

                <!-- Service 4: Data Science -->
                <div class="service-content-item" data-service="3" style="display: none;">
                    <div class="service-year">2024</div>
                    <h3 class="service-name">Data Science</h3>
                    <p class="service-subtitle">Analytics & Insights</p>
                    <div class="service-divider"></div>
                    <p class="service-description">Data cleaning, business intelligence dashboards, Excel & Python analytics, data visualization, and AI forecasting models.</p>
                    <p class="service-tech">Technologies: Pandas, NumPy, Power BI, Python</p>
                    <div class="service-stats">
                        <div class="service-stat">
                            <div class="service-stat-value">Data</div>
                            <div class="service-stat-label">Driven</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Analytical</div>
                            <div class="service-stat-label">Approach</div>
                        </div>
                        <div class="service-stat-divider"></div>
                        <div class="service-stat">
                            <div class="service-stat-value">Insightful</div>
                            <div class="service-stat-label">Results</div>
                        </div>
                    </div>
                    <a href="#contact" class="btn-primary">
                        Get This Service
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>

            <!-- Center: Service Image -->
            <div class="service-image-wrapper">
                <div class="service-image-container">
                    <div class="service-image-glow"></div>
                    <img src="<?php echo $baseUrl; ?>assets/images/service-web-dev.jpg" alt="Website Development" class="service-image active" data-service="0">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-network.jpg" alt="Network & WiFi" class="service-image" data-service="1">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-ai.jpg" alt="AI & Automation" class="service-image" data-service="2">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-data.jpg" alt="Data Science" class="service-image" data-service="3">
                    <div class="service-image-border"></div>
                </div>
                <div class="service-nav">
                    <button class="service-nav-btn prev" aria-label="Previous service">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <span class="service-counter">1 / 4</span>
                    <button class="service-nav-btn next" aria-label="Next service">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>

            <!-- Right: Features -->
            <div class="service-features">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    </div>
                    <div>
                        <h4 class="service-feature-title">Modern Technologies</h4>
                        <p class="service-feature-desc">Using the latest frameworks and tools for optimal performance</p>
                    </div>
                </div>
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div>
                        <h4 class="service-feature-title">Timely Delivery</h4>
                        <p class="service-feature-desc">Projects completed on schedule with regular updates</p>
                    </div>
                </div>
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                    </div>
                    <div>
                        <h4 class="service-feature-title">Ongoing Support</h4>
                        <p class="service-feature-desc">Continuous maintenance and technical assistance</p>
                    </div>
                </div>

                <!-- Quote -->
                <div class="quote-block">
                    <p class="quote-prefix">My Philosophy</p>
                    <p class="quote-text">"Technology is best when it brings people together and empowers communities to grow."</p>
                    <p class="quote-author">— Emmanuel Kiplangat</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="projects-section section-padding">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="section-header fade-up">
            <span class="section-script">My Work</span>
            <span class="section-subtitle">FEATURED PROJECTS</span>
            <h2 class="section-title">Building Solutions That Matter</h2>
        </div>

        <!-- Carousel -->
        <div class="carousel-container slide-in-left">
            <!-- Image Side -->
            <div class="carousel-image-wrapper">
                <div class="carousel-slide active">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-school.jpg" alt="School Management System">
                    <div class="carousel-slide-overlay"></div>
                </div>
                <div class="carousel-slide">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-ecommerce.jpg" alt="E-Commerce Platform">
                    <div class="carousel-slide-overlay"></div>
                </div>
                <div class="carousel-slide">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-chatbot.jpg" alt="AI Chatbot Assistant">
                    <div class="carousel-slide-overlay"></div>
                </div>
                <div class="carousel-slide">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-wifi.jpg" alt="WiFi Infrastructure">
                    <div class="carousel-slide-overlay"></div>
                </div>
                <div class="carousel-slide">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-analytics.jpg" alt="Data Analytics Dashboard">
                    <div class="carousel-slide-overlay"></div>
                </div>
                <div class="carousel-slide">
                    <img src="<?php echo $baseUrl; ?>assets/images/project-portfolio.jpg" alt="Portfolio Websites">
                    <div class="carousel-slide-overlay"></div>
                </div>

                <!-- Navigation -->
                <div class="carousel-nav">
                    <button class="carousel-nav-btn prev" aria-label="Previous slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="carousel-nav-btn next" aria-label="Next slide">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>

                <!-- Indicators -->
                <div class="carousel-indicators">
                    <button class="carousel-indicator active" style="width: 2rem;" aria-label="Go to slide 1"></button>
                    <button class="carousel-indicator" style="width: 1rem;" aria-label="Go to slide 2"></button>
                    <button class="carousel-indicator" style="width: 1rem;" aria-label="Go to slide 3"></button>
                    <button class="carousel-indicator" style="width: 1rem;" aria-label="Go to slide 4"></button>
                    <button class="carousel-indicator" style="width: 1rem;" aria-label="Go to slide 5"></button>
                    <button class="carousel-indicator" style="width: 1rem;" aria-label="Go to slide 6"></button>
                </div>
            </div>

            <!-- Content Side -->
            <div class="carousel-content">
                <!-- Project 1 -->
                <div class="carousel-content-item">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">School Management System</h3>
                    <p class="carousel-subtitle">Educational Technology</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">10+</span>
                        <span class="carousel-stat-label">Schools</span>
                    </div>
                    <p class="carousel-description">A comprehensive platform for managing student records, attendance, grades, and communication between teachers, students, and parents.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>

                <!-- Project 2 -->
                <div class="carousel-content-item" style="display: none;">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">E-Commerce Platform</h3>
                    <p class="carousel-subtitle">Online Retail Solution</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">M-Pesa</span>
                        <span class="carousel-stat-label">Integrated</span>
                    </div>
                    <p class="carousel-description">Full-featured online store with M-Pesa and card payment integration, inventory management, and customer analytics dashboard.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>

                <!-- Project 3 -->
                <div class="carousel-content-item" style="display: none;">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">AI Chatbot Assistant</h3>
                    <p class="carousel-subtitle">Customer Support AI</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">24/7</span>
                        <span class="carousel-stat-label">Support</span>
                    </div>
                    <p class="carousel-description">Intelligent chatbot powered by OpenAI API that handles customer inquiries, provides service information, and assists with bookings.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>

                <!-- Project 4 -->
                <div class="carousel-content-item" style="display: none;">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">WiFi Infrastructure</h3>
                    <p class="carousel-subtitle">Network Installation</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">1000+</span>
                        <span class="carousel-stat-label">Users</span>
                    </div>
                    <p class="carousel-description">Complete WiFi network setup for schools and businesses including Cisco configuration, coverage optimization, and security implementation.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>

                <!-- Project 5 -->
                <div class="carousel-content-item" style="display: none;">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">Data Analytics Dashboard</h3>
                    <p class="carousel-subtitle">Business Intelligence</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">Real-Time</span>
                        <span class="carousel-stat-label">Insights</span>
                    </div>
                    <p class="carousel-description">Custom business intelligence dashboard with data visualization, predictive analytics, and automated reporting capabilities.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>

                <!-- Project 6 -->
                <div class="carousel-content-item" style="display: none;">
                    <div class="carousel-location">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Bomet, Kenya - Serving East Africa</span>
                    </div>
                    <h3 class="carousel-title">Portfolio Websites</h3>
                    <p class="carousel-subtitle">Personal Branding</p>
                    <div class="carousel-stats">
                        <span class="carousel-stat-value">20+</span>
                        <span class="carousel-stat-label">Clients</span>
                    </div>
                    <p class="carousel-description">Professional portfolio websites for individuals and businesses showcasing their work, services, and achievements with modern design.</p>
                    <a href="#contact" class="btn-dark">Hire Me</a>
                </div>
            </div>
        </div>

        <!-- Slide Counter -->
        <div class="carousel-counter fade-up">
            <span class="carousel-counter-current">01</span>
            <div class="carousel-counter-divider"></div>
            <span class="carousel-counter-total">06</span>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section section-padding">
    <div class="container-custom">
        <div class="about-grid">
            <!-- Left Content -->
            <div>
                <!-- Section Header -->
                <div class="slide-in-left mb-10">
                    <span class="section-script">Who I Am</span>
                    <span class="section-subtitle">ABOUT ME</span>
                    <h2 class="section-title has-bar">Passionate About Technology & Community</h2>
                </div>

                <!-- Introduction -->
                <p class="about-intro fade-up">
                    My name is Emmanuel Kiplangat, born in Bomet County, Njerian Village, Kenya. I'm a Computer Science graduate dedicated to empowering communities through technology and artificial intelligence.
                </p>

                <!-- Tabs -->
                <div class="about-tabs fade-up">
                    <button class="about-tab active">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        My Journey
                    </button>
                    <button class="about-tab">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        Career Focus
                    </button>
                    <button class="about-tab">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                        Community Impact
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="about-tab-content fade-up">
                    <h3 class="about-tab-title">From Rural Kenya to Tech Innovation</h3>
                    <p class="about-tab-desc">Growing up in Bomet County, I witnessed firsthand how technology can transform lives. This inspired me to pursue Computer Science and dedicate my career to bringing affordable tech solutions to underserved communities.</p>
                    <div class="about-tab-highlight">Level 6 Computer Science Graduate</div>
                </div>

                <!-- Timeline -->
                <div class="about-timeline fade-up">
                    <div class="timeline-line"></div>
                    <div class="timeline-items">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <span class="timeline-year">2016</span>
                            <span class="timeline-event">Completed Standard 8</span>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <span class="timeline-year">2020</span>
                            <span class="timeline-event">Joined Koiwa Boys High</span>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <span class="timeline-year">2022</span>
                            <span class="timeline-event">Maasai Mara College</span>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <span class="timeline-year">2024</span>
                            <span class="timeline-event">Level 6 CS Graduate</span>
                        </div>
                    </div>
                </div>

                <!-- Quote -->
                <div class="about-quote fade-up">
                    <div class="about-quote-image">
                        <img src="<?php echo $baseUrl; ?>assets/images/about-portrait.jpg" alt="Emmanuel Kiplangat">
                    </div>
                    <div>
                        <p class="about-quote-prefix">Mission</p>
                        <p class="about-quote-text">"To promote Artificial Intelligence learning across communities and empower youth through affordable internet access, coding education, and innovative technology solutions."</p>
                        <p class="about-quote-author">— Emmanuel Kiplangat</p>
                    </div>
                </div>
            </div>

            <!-- Right Image -->
            <div class="about-image-wrapper slide-in-right">
                <div class="about-image">
                    <img src="<?php echo $baseUrl; ?>assets/images/about-teaching.jpg" alt="My Journey" class="about-image-tab active">
                    <img src="<?php echo $baseUrl; ?>assets/images/hero-portrait.jpg" alt="Career Focus" class="about-image-tab">
                    <img src="<?php echo $baseUrl; ?>assets/images/location-kenya.jpg" alt="Community Impact" class="about-image-tab">
                    <div class="about-image-overlay"></div>

                    <!-- Badge -->
                    <div class="about-badge">
                        <div class="about-badge-content">
                            <div class="about-badge-value">2024</div>
                            <div class="about-badge-label">Graduated</div>
                        </div>
                    </div>

                    <!-- Bottom Info -->
                    <div class="about-image-info">
                        <div class="about-image-info-content">
                            <div>
                                <p class="about-image-info-label">Working Hours</p>
                                <p class="about-image-info-value">Mon - Sat: 8AM - 6PM</p>
                            </div>
                            <a href="#contact" class="btn-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Download CV</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section id="blog" class="blog-section section-padding">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="section-header-row fade-up">
            <div>
                <span class="section-script">Latest Insights</span>
                <span class="section-subtitle">TECH BLOG</span>
                <h2 class="section-title has-bar">Thoughts on AI & Community Tech</h2>
            </div>
            <a href="#" class="btn-dark">
                View All Articles
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>

        <!-- Articles Grid -->
        <div class="articles-grid">
            <!-- Article 1 -->
            <article class="article-card fade-up">
                <div class="article-image">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-ai.jpg" alt="AI in Rural Education">
                    <div class="article-image-overlay"></div>
                    <span class="article-category">AI & Education</span>
                    <div class="article-hover-icon">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </div>
                </div>
                <div class="article-meta">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>February 15, 2024</span>
                </div>
                <h3 class="article-title">AI in Rural Education: Bridging the Digital Divide</h3>
                <p class="article-excerpt">How artificial intelligence can transform learning outcomes in underserved communities across Kenya.</p>
                <span class="article-link">
                    Read More
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
            </article>

            <!-- Article 2 -->
            <article class="article-card fade-up">
                <div class="article-image">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-network.jpg" alt="Affordable WiFi Solutions">
                    <div class="article-image-overlay"></div>
                    <span class="article-category">Networking</span>
                    <div class="article-hover-icon">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </div>
                </div>
                <div class="article-meta">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>January 28, 2024</span>
                </div>
                <h3 class="article-title">Affordable WiFi Solutions for Schools</h3>
                <p class="article-excerpt">A comprehensive guide to setting up reliable internet infrastructure on a limited budget.</p>
                <span class="article-link">
                    Read More
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
            </article>

            <!-- Article 3 -->
            <article class="article-card fade-up">
                <div class="article-image">
                    <img src="<?php echo $baseUrl; ?>assets/images/service-web-dev.jpg" alt="School Management Systems">
                    <div class="article-image-overlay"></div>
                    <span class="article-category">Web Development</span>
                    <div class="article-hover-icon">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </div>
                </div>
                <div class="article-meta">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>January 10, 2024</span>
                </div>
                <h3 class="article-title">Building School Management Systems with Modern Tech</h3>
                <p class="article-excerpt">Best practices for developing educational software that teachers and students actually want to use.</p>
                <span class="article-link">
                    Read More
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
            </article>
        </div>

        <!-- Testimonials -->
        <div class="testimonials-section">
            <div class="section-header fade-up">
                <span class="section-script">Client Feedback</span>
                <span class="section-subtitle">TESTIMONIALS</span>
                <h2 class="section-title">What People Say</h2>
            </div>

            <div class="testimonials-grid">
                <!-- Testimonial 1 -->
                <div class="testimonial-card scale-in">
                    <svg class="quote-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path></svg>
                    <div class="testimonial-stars">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                    <p class="testimonial-text">"Emmanuel transformed our school's digital infrastructure. The WiFi installation was professional, and the school management system has streamlined our operations tremendously."</p>
                    <div>
                        <p class="testimonial-name">Principal John Kipchirchir</p>
                        <p class="testimonial-role">Koiwa Boys High School</p>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card scale-in">
                    <svg class="quote-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path></svg>
                    <div class="testimonial-stars">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                    <p class="testimonial-text">"The e-commerce platform Emmanuel built for my business has increased my sales by 150%. The M-Pesa integration works flawlessly, and customers love the experience."</p>
                    <div>
                        <p class="testimonial-name">Sarah Chebet</p>
                        <p class="testimonial-role">Business Owner, Bomet</p>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card scale-in">
                    <svg class="quote-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path></svg>
                    <div class="testimonial-stars">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                    <p class="testimonial-text">"Emmanuel's coding classes changed my life. I went from knowing nothing about computers to building my own websites. His teaching style is patient and practical."</p>
                    <div>
                        <p class="testimonial-name">David Langat</p>
                        <p class="testimonial-role">Tech Training Graduate</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Story Section -->
        <div class="story-section">
            <div class="story-grid">
                <div class="story-content slide-in-left">
                    <span class="section-script">My Story</span>
                    <span class="section-subtitle">THE JOURNEY</span>
                    <h2 class="section-title">From Village to Visionary</h2>
                    <p>Born and raised in Njerian Village, Bomet County, I grew up with limited access to technology. The first computer I ever used was at my local library, and that experience sparked a passion that would define my life's work.</p>
                    <p>After completing my studies at Maasai Mara Technical and Vocational College, I realized that technology could be a powerful tool for community transformation. I founded ComputerScienceManu with a simple mission: to make technology accessible and affordable for everyone.</p>
                    <p>Today, I work with schools, businesses, and individuals across Kenya, providing everything from WiFi installation to AI-powered solutions. But my greatest joy comes from training youth - seeing their eyes light up when they write their first line of code or configure their first network.</p>

                    <div class="story-timeline">
                        <div class="story-timeline-item">
                            <div class="story-timeline-value">20+</div>
                            <div class="story-timeline-label">Projects</div>
                        </div>
                        <div class="story-timeline-item">
                            <div class="story-timeline-value">10+</div>
                            <div class="story-timeline-label">Schools</div>
                        </div>
                        <div class="story-timeline-item">
                            <div class="story-timeline-value">100+</div>
                            <div class="story-timeline-label">Youth Trained</div>
                        </div>
                        <div class="story-timeline-item">
                            <div class="story-timeline-value">5+</div>
                            <div class="story-timeline-label">Counties</div>
                        </div>
                    </div>
                </div>

                <div class="story-image-wrapper slide-in-right">
                    <div class="story-image">
                        <img src="<?php echo $baseUrl; ?>assets/images/location-kenya.jpg" alt="Bomet County, Kenya">
                    </div>
                    <div class="story-quote-overlay">
                        <p class="story-quote-prefix">Vision</p>
                        <p class="story-quote-text">"Every child in rural Kenya deserves access to quality technology education. This is the future I'm building."</p>
                        <p class="story-quote-author">— Emmanuel Kiplangat</p>
                    </div>
                    <div class="story-frame"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section section-padding">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="section-header fade-up">
            <span class="section-script">Get In Touch</span>
            <span class="section-subtitle">CONTACT ME</span>
            <h2 class="section-title">Let's Build Something Amazing</h2>
            <p style="color: rgba(255, 255, 255, 0.7); max-width: 600px; margin: 1rem auto 0;">Have a project in mind? Need WiFi installation? Want to learn more about my services? I'd love to hear from you. Reach out and let's discuss how I can help.</p>
        </div>

        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="slide-in-left">
                <h3 class="contact-info-title">Contact Information</h3>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </div>
                        <div>
                            <p class="contact-info-label">Location</p>
                            <p class="contact-info-value">Bomet Town, Kenya</p>
                            <p class="contact-info-subtext">Also serving: Silibwet, Kericho, Narok, Nakuru</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <div>
                            <p class="contact-info-label">Phone</p>
                            <p class="contact-info-value">0117004147</p>
                            <p class="contact-info-subtext">Available Mon-Sat, 8AM-6PM</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <div>
                            <p class="contact-info-label">Email</p>
                            <p class="contact-info-value">manukorir161@gmail.com</p>
                            <p class="contact-info-subtext">I reply within 24 hours</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        <div>
                            <p class="contact-info-label">Working Hours</p>
                            <p class="contact-info-value">Mon - Sat: 8AM - 6PM</p>
                            <p class="contact-info-subtext">Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="slide-in-right">
                <div class="contact-form-wrapper">
                    <form class="contact-form" action="contact.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Your Name <span class="required">*</span></label>
                                <input type="text" name="name" class="form-input" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number <span class="required">*</span></label>
                                <input type="tel" name="phone" class="form-input" placeholder="+254 700 000 000" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Email Address <span class="required">*</span></label>
                                <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Service Needed <span class="required">*</span></label>
                                <select name="service" class="form-select" required>
                                    <option value="Website Development">Website Development</option>
                                    <option value="WiFi Installation">WiFi Installation</option>
                                    <option value="AI Solutions">AI Solutions</option>
                                    <option value="Data Science">Data Science</option>
                                    <option value="Training/Consultation">Training/Consultation</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Your Message</label>
                            <textarea name="message" class="form-textarea" rows="4" placeholder="Tell me about your project or inquiry..."></textarea>
                        </div>
                        <button type="submit" class="btn-primary form-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                            Send Message
                        </button>
                        <p class="form-privacy">Your information is secure and will never be shared with third parties.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';
?>
