@extends('layouts.app')

@section('title', 'Otoproject — Premium Car Accessories')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        .leaflet-marker-icon { transition: opacity 0.3s ease-in-out; }
        #map { background-color: #d4d4d4 !important; }
        .leaflet-tile-pane {
            filter: grayscale(100%) brightness(1.0) contrast(1.0) opacity(0.8);
        }
    </style>
    </link>
@endpush

@section('content')

{{-- Hero Carousel - Full Screen, Tesla-inspired --}}
<section id="heroCarousel" class="relative h-screen overflow-hidden" aria-label="Hero Carousel">

    {{-- Slides --}}
    <div id="carouselTrack" class="relative w-full h-full">

        {{-- Slide 1: Video — FSD / Brand --}}
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100" data-index="0">
            <video class="w-full h-full object-cover object-center"
                   autoplay muted loop playsinline preload="auto"
                   poster="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Homepage-Promo-Model-3-Desktop-US-CA-MX.jpg">
                <source src="https://digitalassets.tesla.com/tesla-contents/video/upload/f_auto,q_auto:best/Homepage-Promo-Carousel-FSD-Supervised-Tablet.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/70"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-end pb-28 px-6 text-center">
                <p class="text-xl font-medium text-white mb-3">Premium Car Accessories</p>
                <h2 class="text-4xl md:text-5xl font-semibold text-white tracking-tight mb-6 leading-none">Redefine Your Driving Experience</h2>
                <div class="grid grid-cols-2 max-md:grid-cols-1 gap-3 min-w-[465px]">
                    <a href="{{ route('products') }}"
                       class="btn btn-primary btn-md">
                        Explore Products
                    </a>
                    <a href="{{ route('about') }}"
                       class="btn btn-ghost btn-md">
                        Learn More
                    </a>
                </div>
            </div>
        </div>

        {{-- Slide 2: Karpet Mobil --}}
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0" data-index="1">
            <img src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Homepage-Promo-Model-3-Desktop-US-CA-MX.jpg"
                 alt="Karpet Mobil Premium"
                 class="w-full h-full object-cover object-center"
                 loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/65"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-end pb-28 px-6 text-center">
                <p class="text-xl font-medium text-white mb-3">Floor Protection</p>
                <h2 class="text-4xl md:text-5xl font-semibold text-white tracking-tight mb-6 leading-none">Premium Car Mat</h2>
                <div class="grid grid-cols-2 max-md:grid-cols-1 gap-3 min-w-[465px]">
                    <a href="{{ route('products.detail', 'karpet') }}"
                       class="btn btn-white btn-md">
                        Order Now
                    </a>
                    <a href="{{ route('products') }}"
                       class="btn btn-ghost btn-md">
                        Explore More
                    </a>
                </div>
            </div>
        </div>

        {{-- Slide 3: Aksesoris Eksterior & Interior --}}
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0" data-index="2">
            <img src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Homepage-Promo-Meet-Model-Y-Desktop.jpg"
                 alt="Aksesoris Eksterior & Interior"
                 class="w-full h-full object-cover object-center"
                 loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/65"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-end pb-28 px-6 text-center">
                <p class="text-xl font-medium text-white mb-3">Exterior & Interior</p>
                <h2 class="text-4xl md:text-5xl font-semibold text-white tracking-tight mb-6 leading-none">Aksesoris Eksterior & Interior</h2>
                <div class="grid grid-cols-2 max-md:grid-cols-1 gap-3 min-w-[465px]">
                    <a href="{{ route('products.detail', 'eksterior') }}"
                       class="btn btn-white btn-md">
                        Eksterior
                    </a>
                    <a href="{{ route('products.detail', 'interior') }}"
                       class="btn btn-ghost btn-md">
                        Interior
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Prev Button --}}
    <button id="carouselPrev"
            class="absolute left-5 lg:left-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 flex items-center justify-center text-white/70 hover:text-white transition-colors duration-200 group focus:outline-none"
            aria-label="Previous slide">
        <svg class="w-8 h-8 transform group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </button>

    {{-- Next Button --}}
    <button id="carouselNext"
            class="absolute right-5 lg:right-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 flex items-center justify-center text-white/70 hover:text-white transition-colors duration-200 group focus:outline-none"
            aria-label="Next slide">
        <svg class="w-8 h-8 transform group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
        </svg>
    </button>

    {{-- Dot Indicators --}}
    <div id="carouselDots" class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5">
        <button class="carousel-dot w-5 h-[3px] bg-white rounded-none transition-all duration-300" data-dot="0" aria-label="Slide 1"></button>
        <button class="carousel-dot w-2 h-[3px] bg-white/40 rounded-none transition-all duration-300" data-dot="1" aria-label="Slide 2"></button>
        <button class="carousel-dot w-2 h-[3px] bg-white/40 rounded-none transition-all duration-300" data-dot="2" aria-label="Slide 3"></button>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const track = document.querySelector('#brandsCarousel .brands-track');
    if(!track) return;

    // duplicate to enable seamless loop
    track.innerHTML = track.innerHTML + track.innerHTML;

    let speed = 0.6; // pixels per frame (adjust)
    let pos = 0;
    const halfWidth = track.scrollWidth / 2;

    function step(){
        pos -= speed;
        if(Math.abs(pos) >= halfWidth) pos = 0;
        track.style.transform = `translateX(${pos}px)`;
        requestAnimationFrame(step);
    }

    // pause on hover
    track.parentElement.addEventListener('mouseenter', () => speed = 0);
    track.parentElement.addEventListener('mouseleave', () => speed = 0.6);

    requestAnimationFrame(step);
});
</script>
@endpush

@push('scripts')
<script>
(function () {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots   = document.querySelectorAll('.carousel-dot');
    const total  = slides.length;
    let current  = 0;
    let timer    = null;

    // Helper: get <video> inside a slide (if any)
    function getVideo(slideEl) {
        return slideEl.querySelector('video') || null;
    }

    function goTo(index) {
        // Pause video leaving
        const leavingVideo = getVideo(slides[current]);
        if (leavingVideo) leavingVideo.pause();

        slides[current].classList.replace('opacity-100', 'opacity-0');
        dots[current].classList.remove('w-5', 'bg-white');
        dots[current].classList.add('w-2', 'bg-white/40');

        current = (index + total) % total;

        slides[current].classList.replace('opacity-0', 'opacity-100');
        dots[current].classList.remove('w-2', 'bg-white/40');
        dots[current].classList.add('w-5', 'bg-white');

        // Play video entering
        const enteringVideo = getVideo(slides[current]);
        if (enteringVideo) {
            enteringVideo.currentTime = 0;
            enteringVideo.play().catch(() => {});
        }
    }

    function startAutoplay() {
        timer = setInterval(() => goTo(current + 1), 7000);
    }

    function resetAutoplay() {
        clearInterval(timer);
        startAutoplay();
    }

    document.getElementById('carouselPrev').addEventListener('click', () => { goTo(current - 1); resetAutoplay(); });
    document.getElementById('carouselNext').addEventListener('click', () => { goTo(current + 1); resetAutoplay(); });

    dots.forEach(dot => {
        dot.addEventListener('click', () => { goTo(parseInt(dot.dataset.dot)); resetAutoplay(); });
    });

    // Touch / swipe support
    const section = document.getElementById('heroCarousel');
    let touchStartX = 0;
    section.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    section.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAutoplay(); }
    }, { passive: true });

    // Make sure first slide's video is playing
    const firstVideo = getVideo(slides[0]);
    if (firstVideo) firstVideo.play().catch(() => {});

    startAutoplay();
})();
</script>
@endpush

{{-- Multi-panel Product Categories Carousel --}}
<section id="categoryCarousel" class="relative py-10 bg-white overflow-hidden" aria-label="Product Categories Carousel">
    {{-- Carousel Viewport --}}
        <div class="w-full relative">
        {{-- Track menggunakan padding yang dikalkulasi agar sejajar dengan max-w-7xl --}}
        <div id="catTrack" class="flex transition-transform duration-500 ease-in-out" 
             style="will-change:transform; padding-left: max(1.5rem, calc((100vw - 80rem) / 2 + 1.5rem)); padding-right: 1.5rem;">

            {{-- Card 1 --}}
            <div class="cat-card flex-none pr-5" style="width:85vw; max-width:800px;">
                <div class="relative rounded-lg overflow-hidden group" style="aspect-ratio:16/9;">
                    <img src="https://www.cicido.com/cdn/shop/files/03_6e0c029f-68fb-493e-a15a-1c7af70bfd56.jpg?v=1724642659&width=700" alt="Kenyamanan" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <p class="text-sm font-medium text-white/70 mb-1">Uncompromising Luxury</p>
                        <h3 class="text-3xl md:text-4xl tracking-tight font-semibold text-white mb-6">Kenyamanan</h3>
                        <div class="flex gap-3">
                            <a href="#" class="px-10 py-2 bg-oto-red text-white hover:bg-oto-red-dark text-sm font-bold rounded hover:bg-neutral-200 transition">Explore</a>
                            <a href="#" class="px-10 py-2 bg-white/20 backdrop-blur text-white text-sm font-bold rounded hover:bg-white/30 transition">Shop</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="cat-card flex-none pr-5" style="width:85vw; max-width:800px;">
                <div class="relative rounded-lg overflow-hidden group" style="aspect-ratio:16/9;">
                    <img src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Homepage-FSD-Safety-Report-Split-Desktop.jpg" alt="Keamanan" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <p class="text-sm font-medium text-white/70 mb-1">Advanced Protection</p>
                        <h3 class="text-3xl md:text-4xl tracking-tight font-semibold text-white mb-6">Keamanan</h3>
                        <div class="flex gap-3">
                            <a href="#" class="px-10 py-2 bg-oto-red text-white hover:bg-oto-red-dark text-sm font-bold rounded hover:bg-neutral-200 transition">Explore</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="cat-card flex-none pr-5" style="width:85vw; max-width:800px;">
                <div class="relative rounded-lg overflow-hidden group" style="aspect-ratio:16/9;">
                    <img src="https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=1600&q=80" alt="Estetika" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <p class="text-sm font-medium text-white/70 mb-1">Refined Style</p>
                        <h3 class="text-3xl md:text-4xl tracking-tight font-semibold text-white mb-6">Estetika</h3>
                        <div class="flex gap-3">
                            <a href="#" class="px-10 py-2 bg-oto-red text-white hover:bg-oto-red-dark text-sm font-bold rounded hover:bg-neutral-200 transition">Explore</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="cat-card flex-none pr-5" style="width:85vw; max-width:800px;">
                <div class="relative rounded-lg overflow-hidden group" style="aspect-ratio:16/9;">
                    <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=1600&q=80" alt="Performa" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <p class="text-sm font-medium text-white/70 mb-1">Power & Precision</p>
                        <h3 class="text-3xl md:text-4xl tracking-tight font-semibold text-white mb-6">Performa</h3>
                        <div class="flex gap-3">
                            <a href="#" class="px-10 py-2 bg-oto-red text-white hover:bg-oto-red-dark text-sm font-bold rounded hover:bg-neutral-200 transition">Explore</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

        {{-- Overlay Controls (centered vertically, left/right corners) --}}
        <button id="catCarouselPrev"
                class="absolute left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 flex items-center justify-center text-oto-black transition-colors duration-200 bg-white/70 hover:bg-white/80 rounded shadow-md focus:outline-none backdrop-blur"
                aria-label="Previous" style="display:none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
        </button>

        <button id="catCarouselNext"
                class="absolute right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 flex items-center justify-center text-oto-black transition-colors duration-200 bg-white/70 hover:bg-white/80 rounded shadow-md focus:outline-none backdrop-blur"
                aria-label="Next" style="display:none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </button>

    {{-- Indicators --}}
    <div class="flex items-center justify-center gap-2 mt-12">
        <button class="cat-dot w-8 h-1 bg-oto-black rounded-full transition-all duration-300" data-dot="0"></button>
        <button class="cat-dot w-3 h-1 bg-neutral-300 rounded-full transition-all duration-300" data-dot="1"></button>
        <button class="cat-dot w-3 h-1 bg-neutral-300 rounded-full transition-all duration-300" data-dot="2"></button>
        <button class="cat-dot w-3 h-1 bg-neutral-300 rounded-full transition-all duration-300" data-dot="3"></button>
    </div>
</section>

@push('scripts')
<script>
(function () {
    const track = document.getElementById('catTrack');
    const dots = document.querySelectorAll('.cat-dot');
    const cards = document.querySelectorAll('.cat-card');
    const total = cards.length;
    let current = 0;
    let timer = null;
    let touchStartX = 0;

    function getPaddingValue() {
        // Mengambil padding-left yang dikalkulasi di CSS inline
        return parseFloat(window.getComputedStyle(track).paddingLeft);
    }

    function goTo(index) {
        // Prevent out of bounds
        current = Math.max(0, Math.min(index, total - 1));
        
        const cardWidth = cards[0].offsetWidth;
        const paddingLeft = getPaddingValue();
        const viewportWidth = window.innerWidth;

        let translateX = 0;

        if (current === 0) {
            // Posisi mentok kiri: Tidak ada translasi
            translateX = 0;
        } else {
            // Center active card: (Posisi Card) - (Sisa space layar / 2) + Padding Awal
            const targetPos = current * cardWidth;
            const centerOffset = (viewportWidth - cardWidth) / 2;
            translateX = targetPos - centerOffset + paddingLeft;
        }

        track.style.transform = `translateX(-${translateX}px)`;

        // Show/hide prev/next at edges
        if (prevBtn && nextBtn) {
            prevBtn.style.display = current === 0 ? 'none' : '';
            nextBtn.style.display = current === total - 1 ? 'none' : '';
        }

        // Update Dots
        dots.forEach((d, i) => {
            if (i === current) {
                d.classList.replace('w-3', 'w-8');
                d.classList.replace('bg-neutral-300', 'bg-oto-black');
            } else {
                d.classList.replace('w-8', 'w-3');
                d.classList.replace('bg-oto-black', 'bg-neutral-300');
            }
        });
    }

    // Controls
    const prevBtn = document.getElementById('catCarouselPrev');
    const nextBtn = document.getElementById('catCarouselNext');
    prevBtn.onclick = () => { current--; goTo(current); resetAutoplay(); };
    nextBtn.onclick = () => { current++; goTo(current); resetAutoplay(); };
    
    dots.forEach((dot, i) => {
        dot.onclick = () => { current = i; goTo(current); resetAutoplay(); };
    });

    // Touch Swipe
    track.ontouchstart = e => touchStartX = e.touches[0].clientX;
    track.ontouchend = e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? current++ : current--;
            goTo(current);
            resetAutoplay();
        }
    };

    function startAutoplay() { timer = setInterval(() => { current++; if(current >= total) current = 0; goTo(current); }, 5000); }
    function resetAutoplay() { clearInterval(timer); startAutoplay(); }

    window.addEventListener('resize', () => goTo(current));
    window.addEventListener('load', () => {
        goTo(0);
        // Show controls only if there are multiple cards
        if (total > 1) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = '';
        }
    });
    startAutoplay();
})();
</script>
@endpush
{{-- Universal vs Custom Fit Split Panel --}}
<section class="relative pt-6 pb-10 overflow-hidden" aria-label="Shop by Fitment">
    <div class="grid grid-cols-1 lg:grid-cols-2 max-w-7xl mx-auto px-6 lg:px-8 gap-6">

        {{-- Panel: Universal --}}
        <div class="relative flex flex-col-reverse lg:flex-row group cursor-pointer overflow-hidden w-full bg-neutral-100 rounded-lg items-center">
            <div class="w-full p-8 flex flex-col justify-center text-center lg:text-left">
                <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-neutral-900">Universal</h1>
                <p class="font-medium text-base lg:text-lg text-neutral-600 tracking-tight leading-snug mt-2">
                    One size fits most. Flexible solutions for various vehicle types.
                </p>
                <div class="mt-6">
                    <a href="{{ route('products.universal') }}" class="inline-block px-10 py-2 bg-oto-red text-white text-sm font-bold rounded hover:bg-oto-red-dark transition">Explore</a>
                </div>
            </div>
            {{-- Image container --}}
            <div class="w-full lg:w-auto shrink-0">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAQGKeA3ucaq69i-wLrSqgNGbyy3WPic9lrA&s" 
                     alt="Universal Fit" 
                     class="w-full lg:h-64 lg:w-56 object-cover aspect-video lg:aspect-square">
            </div>
        </div>

        {{-- Panel: Custom Fit --}}
        <div class="relative flex flex-col-reverse lg:flex-row group cursor-pointer overflow-hidden w-full bg-neutral-100 rounded-lg items-center">
            <div class="w-full p-8 flex flex-col justify-center text-center lg:text-left">
                <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-neutral-900">Custom Fit</h1>
                <p class="font-medium text-base lg:text-lg text-neutral-600 tracking-tight leading-snug mt-2">
                    Engineered for a perfect, seamless fit for specific car models.
                </p>
                <div class="mt-6">
                    <a href="{{ route('products.custom-fit') }}" class="inline-block px-10 py-2 bg-oto-red text-white text-sm font-bold rounded hover:bg-oto-red-dark transition">Explore</a>
                </div>
            </div>
            {{-- Image container --}}
            <div class="w-full lg:w-auto shrink-0">
                <img src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Homepage-Grid-American-Heroes-v2.jpg" 
                     alt="Custom Fit" 
                     class="w-full lg:h-64 lg:w-56 object-cover aspect-video lg:aspect-square">
            </div>
        </div>

    </div>
</section>

{{-- Full-width Feature Banner --}}
<section class="relative py-10 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="rounded-lg overflow-hidden">
            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1920&q=80"
                 alt="Feature"
                 class="w-full aspect-[16/7] object-cover"
                 loading="lazy">
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="py-20 lg:py-28">
    <div class="w-full">
        <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-oto-black mb-8 text-center">Our Brands</h2>
        <div id="brandsCarousel" class="relative overflow-hidden">
            <!-- Left/right white fade overlays -->
            <div class="absolute inset-y-0 left-0 w-28 pointer-events-none z-30" style="background:linear-gradient(to right, rgba(255,255,255,1), rgba(255,255,255,0.85) 30%, rgba(255,255,255,0));"></div>
            <div class="absolute inset-y-0 right-0 w-28 pointer-events-none z-30" style="background:linear-gradient(to left, rgba(255,255,255,1), rgba(255,255,255,0.85) 30%, rgba(255,255,255,0));"></div>
            <div class="brands-track flex items-center gap-12 will-change-transform py-6" style="transform:translateX(0);">
                <img src="https://otoproject.co.id/wp-content/uploads/2024/11/otoproject-garage-1024x113.png" alt="Otoproject Garage" class="h-9 object-contain">
                <img src="https://otoproject.co.id/wp-content/uploads/2024/11/maxmat-1024x273.png" alt="Maxmat" class="h-16 object-contain">
                <img src="https://otoproject.co.id/wp-content/uploads/2025/06/Otoproject-Premium-Otoprarts-Logo_page-0001.jpg" alt="Premium" class="max-h-14 object-contain">
                <img src="https://otoproject.co.id/wp-content/uploads/2024/11/LOGO-OTORACK-1024x186.png" alt="Otorack" class="max-h-14 object-contain">
                <img src="https://otoproject.co.id/wp-content/uploads/2024/11/plug-n-play-1024x292.png" alt="Plug n Play" class="max-h-14 object-contain">
            </div>
        </div>
    </div>
</section>

{{-- Find Your Garage Banner --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 reveal">
        <div class="w-full h-[560px] bg-[#D4D4D4] rounded-xl overflow-hidden outline-none" id="map"></div>
        <div class="flex flex-col lg:flex-row items-start justify-between gap-8 mt-12 px-6 lg:px-8">

            {{-- Left: Headline --}}
            <div class="max-w-2xl reveal">
                <h2 class="text-3xl md:text-5xl font-semibold tracking-tight text-neutral-800 mb-2">
                    Temukan Otoproject Terdekat
                </h2>
                <p class="text-lg text-oto-gray-text font-medium leading-snug">
                    Kunjungi kami untuk konsultasi, pemasangan, dan test fitting langsung.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 mt-8">
                    <a href="{{ route('garage') }}"
                       class="btn btn-primary btn-md">
                        Lihat Semua Lokasi
                    </a>
                    <a href="{{ route('contact') }}"
                       class="btn btn-outline btn-md" style="border-color: #0A0A0A; color: #0A0A0A;">
                        Hubungi Kami
                    </a>
                </div>
            </div>

            {{-- Right: Stats --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-8 lg:gap-14 reveal" style="transition-delay: 0.15s">

                {{-- Garage Count --}}
                <div class="flex flex-col items-start gap-1">
                    <div class="flex items-center">
                        <p class="text-5xl text-neutral-800 font-semibold">6</p>
                        <div class="ml-1">
                            <svg class="h-12" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36 18C36 27.9411 27.9411 36 18 36C8.05887 36 0 27.9411 0 18C0 8.05887 8.05887 0 18 0C27.9411 0 36 8.05887 36 18Z" fill="#ED1C24"/>
                            <path d="M6.6842 21.4365L9.84265 14.3624C10.317 13.3434 11.1022 12.481 12.098 11.8855C13.022 11.2255 14.1439 10.8594 15.3023 10.8398H26.9207C28.0127 10.8398 28.7678 11.1964 29.176 11.9096C29.5842 12.6228 29.6506 13.3841 29.176 14.3865L26.0227 21.4558C25.5294 22.4699 24.7489 23.3355 23.7674 23.9568C22.8338 24.5959 21.7158 24.9506 20.563 24.9736H8.97011C8.52792 25.0101 8.08338 24.9353 7.68181 24.7566C7.28024 24.578 6.93603 24.302 6.6842 23.9568C6.4742 23.5698 6.36467 23.1412 6.36467 22.7063C6.36467 22.2715 6.4742 21.8428 6.6842 21.4558M24.0327 19.1476L25.2369 16.4249C25.3081 16.2084 25.3244 15.9792 25.2845 15.7557C25.2446 15.5322 25.1497 15.3207 25.0073 15.1382C24.8084 14.9332 24.5609 14.7757 24.285 14.6785C24.0092 14.5814 23.7129 14.5473 23.4204 14.5792H15.4554C14.7229 14.5791 14.0045 14.7691 13.3787 15.1286C12.7848 15.4349 12.3028 15.9036 11.9959 16.4731L10.7662 19.1813C10.6447 19.394 10.5906 19.6354 10.6105 19.8764C10.6304 20.1174 10.7234 20.3479 10.8784 20.5402C11.0782 20.7495 11.3274 20.9113 11.6057 21.0126C11.8841 21.114 12.1839 21.1519 12.4806 21.1233H20.461C21.213 21.114 21.9482 20.9125 22.5887 20.5402C23.215 20.2297 23.718 19.736 24.0225 19.1331" fill="white"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-lg text-oto-gray-text font-medium tracking-tight mt-0.5">Otoproject Garage</p>
                    </div>
                </div>

                {{-- Studio Count --}}
                <div class="flex flex-col items-start gap-1">
                    <div class="flex items-center">
                        <p class="text-5xl text-neutral-800 font-semibold">3</p>
                        <div class="ml-1">
                            <svg class="h-12" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36 18C36 27.9411 27.9411 36 18 36C8.05887 36 0 27.9411 0 18C0 8.05887 8.05887 0 18 0C27.9411 0 36 8.05887 36 18Z" fill="#ED1C24"/>
                            <path d="M25.9894 13.5191C25.0539 13.5556 24.1185 13.5191 23.183 13.5308C22.9554 13.5308 22.8669 13.4689 22.8793 13.2331C22.8974 12.8728 22.8793 12.5113 22.8862 12.1504C22.9107 11.2913 22.7122 10.4404 22.31 9.67928C21.3477 7.86493 19.2953 6.85221 17.2055 7.17967C15.1749 7.49785 13.4949 9.17169 13.1824 11.1798C13.077 11.8576 13.1313 12.5385 13.1294 13.2176C13.1294 13.4652 13.0608 13.5352 12.8139 13.5321C11.8161 13.5197 10.8182 13.5154 9.82042 13.5321C8.99098 13.5463 8.45154 14.179 8.55506 14.9905C8.74215 16.4836 8.94109 17.976 9.13504 19.4685C9.48179 22.1365 9.82104 24.8051 10.1778 27.4718C10.3025 28.4301 10.8482 28.8807 11.8204 28.8814H18.0231C20.0911 28.8814 22.1588 28.8814 24.2264 28.8814C25.1487 28.8814 25.7032 28.4029 25.8285 27.4916C25.9426 26.6646 26.0468 25.8364 26.154 25.0088C26.5775 21.7372 26.9797 18.4626 27.4381 15.196C27.561 14.3356 27.107 13.4757 25.9894 13.5191ZM21.0658 13.5302C20.048 13.5216 19.0303 13.5265 18.01 13.5265C16.9816 13.5265 15.952 13.5203 14.9255 13.5321C14.6898 13.5321 14.6137 13.4603 14.6268 13.2319C14.6636 12.5441 14.56 11.8508 14.7322 11.1687C15.15 9.50843 16.6966 8.45734 18.4428 8.65109C20.0642 8.83123 21.3371 10.25 21.3639 11.9127C21.3708 12.3559 21.3521 12.7998 21.372 13.2424C21.3851 13.4875 21.2835 13.5321 21.0658 13.5302Z" fill="white"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-lg text-oto-gray-text font-medium tracking-tight mt-0.5">Otoproject Studio</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Testimonial / Trust Section --}}
<section class="py-24 lg:py-32 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-6">Testimonial</p>
        <blockquote class="text-2xl md:text-3xl font-light text-oto-black leading-relaxed mb-8">
            "Karpet dari Otoproject benar-benar <span class="font-semibold">game changer</span>.
            Fitnya sempurna, materialnya premium, dan desainnya sangat elegan.
            Highly recommended!"
        </blockquote>
        <div>
            <p class="text-sm font-semibold text-oto-black">Ahmad Rizky</p>
            <p class="text-[12px] text-oto-gray-text">Toyota Fortuner Owner, Jakarta</p>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-24 lg:py-32 bg-oto-black">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-6">Ready to Upgrade?</p>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tight mb-8">
            Transform Your Vehicle Today
        </h2>
        <p class="text-base text-gray-400 max-w-xl mx-auto mb-10">
            Konsultasikan kebutuhan aksesoris mobil Anda dengan tim ahli kami. Gratis konsultasi, tanpa komitmen.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('contact') }}"
               class="btn btn-primary btn-lg">
                Contact Us
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
               class="btn btn-outline btn-lg">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                WhatsApp
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script src="{{ asset('js/leaflet.js') }}"></script>
<script>
    var map = L.map('map', {
        scrollWheelZoom: false,
        dragging: !L.Browser.mobile,
        attributionControl: false
    }).setView([-6.2088, 106.8456], 6);

    // Ctrl + Scroll Zoom Handler
    const mapDiv = document.getElementById('map');
    const mapOverlay = document.createElement('div');
    mapOverlay.innerHTML = '<div class="bg-black/60 text-white px-4 py-2 rounded-lg text-sm backdrop-blur-sm shadow-xl font-medium">Gunakan Ctrl + Scroll untuk zoom</div>';
    mapOverlay.className = 'absolute inset-0 z-[1000] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300';
    mapDiv.appendChild(mapOverlay);

    mapDiv.addEventListener('wheel', function(e) {
        if (e.ctrlKey) {
            e.preventDefault();
            map.scrollWheelZoom.enable();
            mapOverlay.classList.remove('opacity-100');
        } else {
            map.scrollWheelZoom.disable();
            mapOverlay.classList.add('opacity-100');
            clearTimeout(mapDiv.zoomTimeout);
            mapDiv.zoomTimeout = setTimeout(() => {
                mapOverlay.classList.remove('opacity-100');
            }, 1500);
        }
    }, { passive: false });

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(map);

    // 1. Definisi SVG Icon (Gunakan Path/Logo Otoproject jika ada)
    // 1. Definisi SVG Icon
    var otoIcon = L.divIcon({
        html: `
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M36 18C36 27.9411 27.9411 36 18 36C8.05887 36 0 27.9411 0 18C0 8.05887 8.05887 0 18 0C27.9411 0 36 8.05887 36 18Z" fill="#ED1C24"/>
            <path d="M6.6842 21.4365L9.84265 14.3624C10.317 13.3434 11.1022 12.481 12.098 11.8855C13.022 11.2255 14.1439 10.8594 15.3023 10.8398H26.9207C28.0127 10.8398 28.7678 11.1964 29.176 11.9096C29.5842 12.6228 29.6506 13.3841 29.176 14.3865L26.0227 21.4558C25.5294 22.4699 24.7489 23.3355 23.7674 23.9568C22.8338 24.5959 21.7158 24.9506 20.563 24.9736H8.97011C8.52792 25.0101 8.08338 24.9353 7.68181 24.7566C7.28024 24.578 6.93603 24.302 6.6842 23.9568C6.4742 23.5698 6.36467 23.1412 6.36467 22.7063C6.36467 22.2715 6.4742 21.8428 6.6842 21.4558M24.0327 19.1476L25.2369 16.4249C25.3081 16.2084 25.3244 15.9792 25.2845 15.7557C25.2446 15.5322 25.1497 15.3207 25.0073 15.1382C24.8084 14.9332 24.5609 14.7757 24.285 14.6785C24.0092 14.5814 23.7129 14.5473 23.4204 14.5792H15.4554C14.7229 14.5791 14.0045 14.7691 13.3787 15.1286C12.7848 15.4349 12.3028 15.9036 11.9959 16.4731L10.7662 19.1813C10.6447 19.394 10.5906 19.6354 10.6105 19.8764C10.6304 20.1174 10.7234 20.3479 10.8784 20.5402C11.0782 20.7495 11.3274 20.9113 11.6057 21.0126C11.8841 21.114 12.1839 21.1519 12.4806 21.1233H20.461C21.213 21.114 21.9482 20.9125 22.5887 20.5402C23.215 20.2297 23.718 19.736 24.0225 19.1331" fill="white"/>
             </svg>`,
        className: "",
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -18]
    });
    
    var studioIcon = L.divIcon({
        html: `
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M36 18C36 27.9411 27.9411 36 18 36C8.05887 36 0 27.9411 0 18C0 8.05887 8.05887 0 18 0C27.9411 0 36 8.05887 36 18Z" fill="#ED1C24"/>
            <path d="M25.9894 13.5191C25.0539 13.5556 24.1185 13.5191 23.183 13.5308C22.9554 13.5308 22.8669 13.4689 22.8793 13.2331C22.8974 12.8728 22.8793 12.5113 22.8862 12.1504C22.9107 11.2913 22.7122 10.4404 22.31 9.67928C21.3477 7.86493 19.2953 6.85221 17.2055 7.17967C15.1749 7.49785 13.4949 9.17169 13.1824 11.1798C13.077 11.8576 13.1313 12.5385 13.1294 13.2176C13.1294 13.4652 13.0608 13.5352 12.8139 13.5321C11.8161 13.5197 10.8182 13.5154 9.82042 13.5321C8.99098 13.5463 8.45154 14.179 8.55506 14.9905C8.74215 16.4836 8.94109 17.976 9.13504 19.4685C9.48179 22.1365 9.82104 24.8051 10.1778 27.4718C10.3025 28.4301 10.8482 28.8807 11.8204 28.8814H18.0231C20.0911 28.8814 22.1588 28.8814 24.2264 28.8814C25.1487 28.8814 25.7032 28.4029 25.8285 27.4916C25.9426 26.6646 26.0468 25.8364 26.154 25.0088C26.5775 21.7372 26.9797 18.4626 27.4381 15.196C27.561 14.3356 27.107 13.4757 25.9894 13.5191ZM21.0658 13.5302C20.048 13.5216 19.0303 13.5265 18.01 13.5265C16.9816 13.5265 15.952 13.5203 14.9255 13.5321C14.6898 13.5321 14.6137 13.4603 14.6268 13.2319C14.6636 12.5441 14.56 11.8508 14.7322 11.1687C15.15 9.50843 16.6966 8.45734 18.4428 8.65109C20.0642 8.83123 21.3371 10.25 21.3639 11.9127C21.3708 12.3559 21.3521 12.7998 21.372 13.2424C21.3851 13.4875 21.2835 13.5321 21.0658 13.5302Z" fill="white"/>
            </svg>`,
        className: "",
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -18]
    });

    // 2. Data Lokasi
    var locations = [
        { name: "Otoproject Garage Cengkareng (Pusat)", lat: -6.125787, lng: 106.729414, addr: "Sedayu Square, Jakarta Barat", mapsUrl: "https://maps.app.goo.gl/FSbZnpSekU3d3FRR8" },
        { name: "Otoproject Garage Bintaro", lat: -6.275063, lng: 106.703483, addr: "Ruko Emerald Avenue 2, Bintaro", mapsUrl: "https://maps.app.goo.gl/oAh6STEf1uUwgGb67" },
        { name: "Otoproject Garage Cibubur", lat: -6.352302, lng: 106.963672, addr: "Kota Wisata, Cibubur", mapsUrl: "https://maps.app.goo.gl/GUkerigNLU44xGaE6" },
        { name: "Otoproject Garage Bekasi", lat: -6.246481, lng: 106.957248, addr: "Grand Kota Bintang, Bekasi", mapsUrl: "https://maps.app.goo.gl/g4opfnHJR1fhRgkWA" },
        { name: "Otoproject Studio Kota Kasablanka", lat: -6.224061, lng: 106.843327, addr: "Mall Kota Kasablanka", mapsUrl: "https://maps.app.goo.gl/SBVAeoa2z2dUCfK59" },
        { name: "Otoproject Studio Summarecon Mall Serpong", lat: -6.228487, lng: 106.652306, addr: "Summarecon Mall Serpong", mapsUrl: "https://share.google/TFTHhB8DgEJUgeRmC" },
        { name: "Otoproject Studio Summarecon Mall Bekasi 2", lat: -6.234282, lng: 106.992497, addr: "Summarecon Mall Bekasi 2", mapsUrl: "https://share.google/gEs1OeYKl3IL2NpJ9" },
        { name: "Otoproject Garage Bandung", lat: -6.949059, lng: 107.628111, addr: "Jl. Soekarno-Hatta, Bandung", mapsUrl: "https://maps.app.goo.gl/pNQsxeaj1VRYSy9t9" },
        { name: "Otoproject Garage Surabaya", lat: -7.292402, lng: 112.724311, addr: "Ruko Darmo Galeria, Surabaya", mapsUrl: "https://maps.app.goo.gl/EP6K5YBv567pJTJFA" }
    ];

    var markers = [];

    // 3. Fungsi untuk Render Ulang Marker Berdasarkan Zoom
    function renderMarkers() {
        var currentZoom = map.getZoom();
        
        // Hapus semua marker yang ada sebelumnya
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        locations.forEach(function(loc) {
            var m;
            if (currentZoom < 10) {
                // Tampilan Titik Bulat (Jika Jauh)
                m = L.circleMarker([loc.lat, loc.lng], {
                    radius: 6,
                    fillColor: "#ff0000",
                    color: "#fff",
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 1
                });
            } else {
                // Tampilan Icon SVG (Jika Dekat)
                var iconToUse = loc.name.includes("Studio") ? studioIcon : otoIcon;
                m = L.marker([loc.lat, loc.lng], { icon: iconToUse });
            }
            
            var popupContent = "<b>" + loc.name + "</b><br>" + loc.addr;
            if (loc.mapsUrl) {
                popupContent += "<br><a href='" + loc.mapsUrl + "' target='_blank' rel='noopener' style='color:#ED1C24;font-size:12px;'>Lihat di Google Maps</a>";
            }
            m.bindPopup(popupContent);
            m.addTo(map);
            markers.push(m);
        });
    }

    // Jalankan saat pertama load & setiap zoom berubah
    map.on('zoomend', renderMarkers);
    renderMarkers();

    // Fit Bounds
    var group = new L.featureGroup(locations.map(l => L.marker([l.lat, l.lng])));
    map.fitBounds(group.getBounds().pad(0.2));

</script>
@endpush

@endsection
