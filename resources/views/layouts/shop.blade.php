<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Otoproject Garage Shop — Aksesoris mobil premium untuk kendaraan Anda.">
    <title>@yield('title', 'Otoproject Garage Shop')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#ED1C24">
    <meta name="msapplication-TileColor" content="#ED1C24">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'oto-red': '#ED1C24',
                        'oto-red-dark': '#B31217',
                        'oto-red-light': '#FF4D54',
                        'oto-black': '#0A0A0A',
                        'oto-dark': '#1A1A1A',
                        'oto-gray': '#F5F5F5',
                        'oto-gray-mid': '#E0E0E0',
                        'oto-gray-text': '#6B6B6B',
                    },
                    fontFamily: {
                        'display': ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                        'body': ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    letterSpacing: {
                        'elegant': '0.08em',
                        'wide-elegant': '0.15em',
                        'ultra': '0.25em',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'fade-up': 'fadeUp 0.8s ease-out forwards',
                        'slide-down': 'slideDown 0.4s ease-out forwards',
                        'scale-in': 'scaleIn 0.6s ease-out forwards',
                    },
                }
            }
        }
    </script>

    {{-- UI Component Styles (buttons, etc.) --}}
    @include('styles.ui-styles')

    {{-- Inline critical CSS --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        html { scroll-behavior: smooth; }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .img-zoom { overflow: hidden; }
        .img-zoom img { transition: transform 0.7s ease; }
        .img-zoom:hover img { transform: scale(1.05); }

        .page-loader {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease;
        }
        .page-loader.hidden {
            opacity: 0;
            pointer-events: none;
        }

        /* Shop nav: main (56px) + sub-nav (~41px) = 97px total */
        .shop-content-offset {
            padding-top: 90px;
        }

        /* Hide scrollbar for category bar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    @stack('styles')
</head>
<body class="bg-neutral-50 text-oto-black antialiased">

    {{-- Page Loader --}}
    <div class="page-loader" id="pageLoader">
        <div class="flex flex-col items-center gap-3">
            <div class="w-8 h-8 border-2 border-oto-red border-t-transparent rounded-full animate-spin"></div>
            <span class="text-xs tracking-ultra uppercase text-oto-gray-text">Loading</span>
        </div>
    </div>

    {{-- Shop Navigation --}}
    @include('components.shop-navbar')

    {{-- Main Content --}}
    <main class="shop-content-offset">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Core JavaScript --}}
    <script>
        window.addEventListener('load', () => {
            document.getElementById('pageLoader').classList.add('hidden');
        });

        // Intersection Observer for reveal animations
        const revealElements = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });
        revealElements.forEach(el => revealObserver.observe(el));
    </script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
