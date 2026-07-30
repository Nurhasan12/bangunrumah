{{-- Initialize Lucide Icons & Animation Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // 1. LENIS SMOOTH SCROLL INITIALIZATION
        let lenis = null;
        if (typeof Lenis !== 'undefined') {
            lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                touchMultiplier: 1.5,
                infinite: false
            });
            window.lenis = lenis;

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // Smooth Scroll for standard internal anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    if (targetId && targetId !== '#') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            e.preventDefault();
                            lenis.scrollTo(targetElement, {
                                offset: -80
                            });
                        }
                    }
                });
            });
        }

        // 2. FIRST ACCESS PRELOADER / INTRO ANIMATION LOGIC
        const preloader = document.getElementById('preloader');
        const preloaderBar = document.getElementById('preloader-bar');
        const preloaderPercent = document.getElementById('preloader-percent');
        const preloaderStatus = document.getElementById('preloader-status');

        // Check if already visited in this session
        const hasVisited = sessionStorage.getItem('visited_bangunrumah');

        const initScrollObserver = () => {
            // 3. INTERSECTION OBSERVER FOR SCROLL REVEALS
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -50px 0px',
                threshold: 0.12
            };

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-init').forEach(el => {
                revealObserver.observe(el);
            });
        };

        if (hasVisited && preloader) {
            // Fast path for repeat page visits in the same session
            preloader.style.display = 'none';
            initScrollObserver();
        } else if (preloader) {
            // First Access Intro animation sequence
            sessionStorage.setItem('visited_bangunrumah', 'true');
            let progress = 0;
            const statusTexts = [
                'Menyiapkan Pondasi...',
                'Memuat RAB Transparan...',
                'Menghubungkan Portal Pantau...',
                'Selamat Datang!'
            ];

            const interval = setInterval(() => {
                progress += Math.floor(Math.random() * 12) + 6;
                if (progress > 100) progress = 100;

                if (preloaderBar) preloaderBar.style.width = progress + '%';
                if (preloaderPercent) preloaderPercent.textContent = progress + '%';

                if (progress < 30 && preloaderStatus) preloaderStatus.textContent = statusTexts[0];
                else if (progress < 60 && preloaderStatus) preloaderStatus.textContent = statusTexts[1];
                else if (progress < 90 && preloaderStatus) preloaderStatus.textContent = statusTexts[2];
                else if (preloaderStatus) preloaderStatus.textContent = statusTexts[3];

                if (progress >= 100) {
                    clearInterval(interval);
                    setTimeout(() => {
                        preloader.classList.add('preloader-hidden');
                        setTimeout(() => {
                            preloader.style.display = 'none';
                            initScrollObserver();
                        }, 800);
                    }, 300);
                }
            }, 70);
        } else {
            initScrollObserver();
        }

        // 4. SCROLL-TO-TOP BUTTON VISIBILITY CONTROL
        const scrollToTopBtn = document.getElementById('scrollToTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 350) {
                if (scrollToTopBtn) {
                    scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
                    scrollToTopBtn.classList.add('opacity-100', 'pointer-events-auto');
                }
            } else {
                if (scrollToTopBtn) {
                    scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
                    scrollToTopBtn.classList.remove('opacity-100', 'pointer-events-auto');
                }
            }
        });
    });
</script>
