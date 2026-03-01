/**
 * Emmanuel Kiplangat Portfolio - Main JavaScript
 * Computer Science & AI Solutions Architect
 */

document.addEventListener('DOMContentLoaded', function() {
    // Preloader
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        setTimeout(() => {
            preloader.classList.add('hidden');
        }, 2000);
    }

    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
            const isOpen = mobileMenu.classList.contains('active');
            mobileMenuBtn.innerHTML = isOpen 
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>';
        });

        // Close mobile menu when clicking a link
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                mobileMenuBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>';
            });
        });
    }

    // Scroll to top button
    const scrollToTopBtn = document.querySelector('.scroll-to-top');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -10% 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-up, .slide-in-left, .slide-in-right, .scale-in').forEach(el => {
        observer.observe(el);
    });

    // Services Tab Switching
    const serviceTabs = document.querySelectorAll('.service-tab');
    const serviceImages = document.querySelectorAll('.service-image');
    const serviceContents = document.querySelectorAll('.service-content-item');
    const serviceGlows = document.querySelectorAll('.service-image-glow');

    serviceTabs.forEach((tab, index) => {
        tab.addEventListener('click', function() {
            // Update tabs
            serviceTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Update images
            serviceImages.forEach(img => img.classList.remove('active'));
            if (serviceImages[index]) {
                serviceImages[index].classList.add('active');
            }

            // Update content
            serviceContents.forEach(content => content.style.display = 'none');
            if (serviceContents[index]) {
                serviceContents[index].style.display = 'block';
            }

            // Update glow color
            const glowColors = ['bg-emerald-500', 'bg-blue-500', 'bg-purple-500', 'bg-amber-500'];
            serviceGlows.forEach(glow => {
                glow.querySelector('::after')?.style?.setProperty('background', '');
            });
        });
    });

    // Service Navigation
    const servicePrevBtn = document.querySelector('.service-nav-btn.prev');
    const serviceNextBtn = document.querySelector('.service-nav-btn.next');
    const serviceCounter = document.querySelector('.service-counter');

    if (servicePrevBtn && serviceNextBtn) {
        let currentService = 0;
        const totalServices = serviceTabs.length;

        function updateService(index) {
            serviceTabs.forEach(t => t.classList.remove('active'));
            serviceTabs[index].classList.add('active');
            serviceTabs[index].click();
            if (serviceCounter) {
                serviceCounter.textContent = `${index + 1} / ${totalServices}`;
            }
        }

        servicePrevBtn.addEventListener('click', function() {
            currentService = (currentService - 1 + totalServices) % totalServices;
            updateService(currentService);
        });

        serviceNextBtn.addEventListener('click', function() {
            currentService = (currentService + 1) % totalServices;
            updateService(currentService);
        });
    }

    // Projects Carousel
    const carouselSlides = document.querySelectorAll('.carousel-slide');
    const carouselIndicators = document.querySelectorAll('.carousel-indicator');
    const carouselPrevBtn = document.querySelector('.carousel-nav-btn.prev');
    const carouselNextBtn = document.querySelector('.carousel-nav-btn.next');
    const carouselContents = document.querySelectorAll('.carousel-content-item');
    const carouselCounterCurrent = document.querySelector('.carousel-counter-current');

    if (carouselSlides.length > 0) {
        let currentSlide = 0;
        const totalSlides = carouselSlides.length;

        function updateCarousel(index) {
            // Update slides
            carouselSlides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });

            // Update indicators
            carouselIndicators.forEach((indicator, i) => {
                indicator.classList.toggle('active', i === index);
            });

            // Update content
            carouselContents.forEach((content, i) => {
                content.style.display = i === index ? 'block' : 'none';
            });

            // Update counter
            if (carouselCounterCurrent) {
                carouselCounterCurrent.textContent = String(index + 1).padStart(2, '0');
            }

            currentSlide = index;
        }

        if (carouselPrevBtn) {
            carouselPrevBtn.addEventListener('click', function() {
                updateCarousel((currentSlide - 1 + totalSlides) % totalSlides);
            });
        }

        if (carouselNextBtn) {
            carouselNextBtn.addEventListener('click', function() {
                updateCarousel((currentSlide + 1) % totalSlides);
            });
        }

        carouselIndicators.forEach((indicator, index) => {
            indicator.addEventListener('click', function() {
                updateCarousel(index);
            });
        });

        // Auto-advance carousel
        setInterval(() => {
            updateCarousel((currentSlide + 1) % totalSlides);
        }, 6000);
    }

    // About Tabs
    const aboutTabs = document.querySelectorAll('.about-tab');
    const aboutTabContents = document.querySelectorAll('.about-tab-content');
    const aboutImages = document.querySelectorAll('.about-image-tab');

    aboutTabs.forEach((tab, index) => {
        tab.addEventListener('click', function() {
            aboutTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            aboutTabContents.forEach(content => {
                content.style.opacity = '0';
                content.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    content.style.display = 'none';
                }, 300);
            });

            if (aboutTabContents[index]) {
                setTimeout(() => {
                    aboutTabContents[index].style.display = 'block';
                    setTimeout(() => {
                        aboutTabContents[index].style.opacity = '1';
                        aboutTabContents[index].style.transform = 'translateY(0)';
                    }, 50);
                }, 300);
            }

            aboutImages.forEach(img => img.classList.remove('active'));
            if (aboutImages[index]) {
                aboutImages[index].classList.add('active');
            }
        });
    });

    // Form validation and submission
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const submitBtn = contactForm.querySelector('.form-submit');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<div class="spinner"></div> Sending...';
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Newsletter form
    const newsletterForm = document.querySelector('.footer-newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            // Simulate newsletter submission
            const wrapper = this.parentElement;
            wrapper.innerHTML = `
                <div class="footer-newsletter-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <span>Thank you for subscribing!</span>
                </div>
            `;
        });
    }

    // Counter animation for stats
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(eased * target);
            
            element.textContent = current;
            
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                element.textContent = target;
            }
        }

        requestAnimationFrame(update);
    }

    // Observe stats for counter animation
    const statValues = document.querySelectorAll('.stat-value[data-count]');
    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.count);
                animateCounter(entry.target, target);
                statObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statValues.forEach(stat => {
        statObserver.observe(stat);
    });
});
