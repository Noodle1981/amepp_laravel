import './bootstrap';
// Note: AOS is loaded via CDN in layout, so we access it via window.AOS

document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialize AOS
    if (window.AOS) {
        window.AOS.init({
            duration: 800,
            once: true,
            offset: 50,
        });
    }

    // 2. Navbar Scroll Effect
    const navbar = document.getElementById('mainEdges'); // We added this ID to navbar.blade.php? Check if it exists or use class
    // Re-selecting based on class just in case, but ID is better if I add it. 
    // The previous view of navbar.blade.php showed id="mainEdges" on the nav tag.

    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
                navbar.classList.remove('bg-white/90'); // Tailwind class removal might be tricky if not precise
                navbar.classList.add('bg-white/95');
            } else {
                navbar.classList.remove('navbar-scrolled');
                navbar.classList.add('bg-white/90');
                navbar.classList.remove('bg-white/95');
            }
        });
    }

    // Mobile Menu Toggle
    const navToggle = document.getElementById('nav-toggle');
    const navContent = document.getElementById('nav-content');

    if (navToggle && navContent) {
        navToggle.addEventListener('click', function () {
            navContent.classList.toggle('hidden');
        });
    }

    // 3. Smooth Scroll for Anchor Links (with offset)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').substring(1);
            if (!targetId) return;

            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                e.preventDefault();
                const navbarHeight = navbar ? navbar.offsetHeight : 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - navbarHeight;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                if (navContent && !navContent.classList.contains('hidden')) {
                    navContent.classList.add('hidden');
                }
            }
        });
    });

    // 4. Counters
    // Since we don't have CountUp via npm (it was CDN in layout), we check window.CountUp
    // The CDN usually exposes countUp.CountUp or just CountUp depending on version. 
    // Layout has: <script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.7/dist/countUp.min.js"></script>
    // This v2 usually exposes a module or global `countUp`. Let's allow for the global usage.

    const counters = document.querySelectorAll('.counter');
    if (counters.length > 0 && typeof countUp !== 'undefined') {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            // Check if CountUp global exists (from CDN)
            const anim = new countUp.CountUp(counter, target, {
                duration: 2.5,
                separator: '.',
            });

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !counter.classList.contains('counted')) {
                        if (!anim.error) {
                            anim.start();
                            counter.classList.add('counted');
                        }
                        observer.unobserve(counter);
                    }
                });
            }, { threshold: 0.5 });

            observer.observe(counter);
        });
    }

    // 5. Back to Top
    const backToTopButton = document.getElementById("backToTop");
    if (backToTopButton) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
