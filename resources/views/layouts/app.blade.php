<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyPortofolio</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificates.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cv.css') }}">
    <link rel="stylesheet" href="{{ asset('css/experience.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

   
</head>
<body>

    <nav>
        <div class="nav-inner">
            <a href="#home" class="logo">
                <span class="em">Welcome</span> to <span class="vi">My</span>Portofolio
            </a>
            <ul class="nav-links">
                <a href="#home" class="nav-link">Home</a>
                <a href="#about"class="nav-link">About</a>
                <a href="#portfolio" class="nav-link">Projects</a>
                <a href="#experience" class="nav-link">EXPERIENCE</a>
                <a href="#certificates" class="nav-link">Certificates</a>
                <a href="#contact" class="nav-link">Contact</a>
            </ul>
        </div>
    </nav>

    <main class="pt-[68px]">
        @yield('content')
    </main>

    <footer style="border-top: 1px solid var(--border); padding: 2rem; text-align: center;">
        <p style="font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: #3a4560; letter-spacing: 0.08em;">
            &copy; 2026 <span style="color: var(--emerald);">MyPortofolio</span> — built with Laravel &amp; Tailwind
        </p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: false, mirror: true, easing: 'ease-out-cubic' });

        // Highlight active nav on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-links a');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 120) { {{-- Offset disesuaikan sedikit dengan tinggi navbar --}}
                    current = s.id;
                }
            });
            navLinks.forEach(a => {
                a.classList.remove('active');
                if (a.getAttribute('href') === '#' + current) {
                    a.classList.add('active');
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiper = new Swiper('.portfolio-swiper', {
            effect: 'coverflow', // Mengaktifkan efek 3D melengkung
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 1,
            loop: true,
            coverflowEffect: {
                rotate: 25,     // Tingkat kemiringan kartu saat digeser
                stretch: 0,
                depth: 100,     // Jarak kedalaman efek 3D
                modifier: 1.2,
                slideShadows: false, // Matikan shadow bawaan swiper agar menyatu dengan tema gelap portofolio Anda
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3, // Menampilkan 3 slide di layar desktop
                }
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });
</script>
<script src="{{ asset('js/certificates.js') }}"></script>
<script src="{{ asset('js/experience.js') }}"></script>
</body>
</html>