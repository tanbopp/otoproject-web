@extends('layouts.shop')
@section('title', 'Shop — Otoproject Garage')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     Widget Grid — Amazon-style category showcase
     Only rendered on the homepage (no active filter/search)
     ═══════════════════════════════════════════════════════════ --}}
@if(!request('category') && !request('car') && !request('search'))
<section class="bg-neutral-50 min-h-screen">
    {{-- Banner --}}
    <div class="w-full relative">
        <img src="https://m.media-amazon.com/images/I/61Z5DaOEVeL._SX3000_.jpg" alt="" class="w-full block">
        <div class="w-full h-36 bg-gradient-to-b from-transparent to-neutral-50 bottom-0 absolute"></div>
    </div>

    {{-- Categories — overlap banner from bottom --}}
    <div class="max-w-[1440px] mx-auto px-4 lg:px-8 -mt-8 sm:-mt-48 relative z-10 pb-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 lg:gap-4">

            <div class="bg-white shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 pb-3">
                    <h3 class="font-bold text-neutral-900 text-lg sm:text-xl leading-snug">Terbaru untuk Anda</h3>
                </div>

                {{-- 2×2 image grid --}}
                <div class="grid grid-cols-1 grid-rows-1 gap-2.5 flex-1 px-5">
                    <a href="#" class="group overflow-hidden w-full fle flex-col">
                        <div class="w-full h-full overflow-hidden">
                            <img src="https://www.baseus.com/cdn/shop/files/Baseus_Security_A1_Solar_Panel_1_700x.jpg?"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                    </a>
                </div>

                <div class="px-5 py-2.5 border-t border-neutral-50">
                    <a href="#"
                       class="text-sm font-medium text-oto-red hover:underline">
                        Lihat semua
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 pb-3">
                    <h3 class="font-bold text-neutral-900 text-lg sm:text-xl leading-snug">Untuk Pengalaman Kelas Utama</h3>
                </div>

                {{-- 2×2 image grid --}}
                <div class="grid grid-cols-2 grid-rows-2 gap-2.5 flex-1 px-5">
                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.baseus.com/cdn/shop/files/Baseus_PicoGo_AG11_Universal_Travel_Adapter_2AC_2U_2C_45W2_400x.jpg?v=1763634407"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            PicoGo AG11 Universal Travel Adapter 2AC+2U+2C 45W
                        </p>
                    </a>

                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.baseus.com/cdn/shop/products/Baseus_USB-C_to_USB-C_Cable_100W_3.3ft_2_ports_400x.jpg?v=1667906429"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            USB-C to USB-C Cable 100W
                        </p>
                    </a>

                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.baseus.com/cdn/shop/files/Baseus_USB-C_Fast_Charging_Cable_240W_2_400x.jpg?v=1682679701"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            USB-C Fast Charging Cable 240W
                        </p>
                    </a>

                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.baseus.com/cdn/shop/files/Baseus_Free2Draw_Mini_Retractable_USB-C_Cable_100W_Black_2_400x.jpg?v=1762326694"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            Free2Pull Retractable USB-C Cable 100W
                        </p>
                    </a>
                </div>

                <div class="px-5 py-2.5 border-t border-neutral-50">
                    <a href="#"
                       class="text-sm font-medium text-oto-red hover:underline">
                        Lihat semua
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 pb-3">
                    <h3 class="font-bold text-neutral-900 text-lg sm:text-xl leading-snug">Sesuai incaran kamu di toko ini</h3>
                </div>

                {{-- 2×2 image grid --}}
                <div class="grid grid-cols-2 grid-rows-2 gap-2.5 flex-1 px-5">
                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.cicido.com/cdn/shop/files/2601.jpg?v=1723511544&width=600"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            Angel-wing Headrest dan Lumbar Support
                        </p>
                    </a>

                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.cicido.com/cdn/shop/files/2601.jpg?v=1723511544&width=600"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            Angel-wing Headrest dan Lumbar Support
                        </p>
                    </a>
                </div>

                <div class="px-5 py-2.5 border-t border-neutral-50">
                    <a href="#"
                       class="text-sm font-medium text-oto-red hover:underline">
                        Lihat semua
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 pb-3">
                    <h3 class="font-bold text-neutral-900 text-lg sm:text-xl leading-snug">Untuk Pengalaman Kelas Utama</h3>
                </div>

                {{-- 2×2 image grid --}}
                <div class="grid grid-cols-2 grid-rows-2 gap-2.5 flex-1 px-5">
                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.cicido.com/cdn/shop/files/2601.jpg?v=1723511544&width=600"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            Angel-wing Headrest dan Lumbar Support
                        </p>
                    </a>

                    <a href="#" class="group overflow-hidden">
                        <div class="aspect-[8/6.5] overflow-hidden">
                            <img src="https://www.cicido.com/cdn/shop/files/2601.jpg?v=1723511544&width=600"
                                 alt="d"
                                 class="w-full h-full object-cover">
                        </div>
                        <p class="text-xs text-neutral-900 py-1.5 leading-tight truncate">
                            Angel-wing Headrest dan Lumbar Support
                        </p>
                    </a>
                </div>

                <div class="px-5 py-2.5 border-t border-neutral-50">
                    <a href="#"
                       class="text-sm font-medium text-oto-red hover:underline">
                        Lihat semua
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

{{-- Featured Product Carousel --}}
@if($featuredProducts->count() > 0)
<section class="bg-neutral-50 py-10">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-neutral-900">Produk Terbaru</h2>
            <div class="flex items-center gap-2">
                <button id="featPrev" class="w-9 h-9 rounded-full bg-white border border-neutral-200 flex items-center justify-center hover:bg-neutral-50 transition">
                    <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button id="featNext" class="w-9 h-9 rounded-full bg-white border border-neutral-200 flex items-center justify-center hover:bg-neutral-50 transition">
                    <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
        <div class="overflow-hidden">
            <div id="featuredCarousel" class="flex gap-4 transition-transform duration-500 ease-out">
                @foreach($featuredProducts as $fp)
                    <x-shop.product-card :product="$fp" variant="featured" />
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- Rolling Image Banner --}}
@if(count($bannerProducts) >= 3)
<section class="overflow-hidden bg-oto-black" style="height: 460px;">
    @php
        // Split images into 5 columns (or fewer if not enough)
        $numCols = min(5, count($bannerProducts));
        $columns = array_fill(0, $numCols, []);
        foreach ($bannerProducts as $i => $img) {
            $columns[$i % $numCols][] = $img;
        }
        // Durations per column for parallax feel
        $durations = [22, 30, 18, 26, 24];
        // Alternate direction per column
        $directions = ['normal', 'reverse', 'normal', 'reverse', 'normal'];
    @endphp

    <div class="flex h-full w-full">
        @foreach($columns as $colIdx => $colImages)
            @php
                $duration = $durations[$colIdx] ?? 22;
                $direction = $directions[$colIdx] ?? 'normal';
            @endphp
            <div class="flex-1 min-w-0 relative overflow-hidden">
                {{-- Duplicate image list for seamless loop --}}
                <div class="banner-col absolute top-0 left-0 right-0"
                     style="animation: bannerScrollUp {{ $duration }}s linear infinite {{ $direction }};">
                    @foreach(array_merge($colImages, $colImages, $colImages) as $img)
                        <a href="{{ $img['url'] }}" class="block w-full aspect-square overflow-hidden" title="{{ $img['name'] }}">
                            <img src="{{ $img['src'] }}" alt="{{ $img['name'] }}"
                                 class="w-full h-full object-cover hover:scale-110 transition duration-500 brightness-90 hover:brightness-100">
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- Main Product Grid --}}
<section id="shop-products" class="py-10">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-neutral-900">Semua Produk</h2>
                <p class="text-sm text-neutral-500 mt-0.5">{{ $products->total() }} produk ditemukan</p>
            </div>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($products as $product)
                    <x-shop.product-card :product="$product" />
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-20">
                <div class="w-16 h-16 bg-neutral-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-neutral-900 mb-1">Belum ada produk</h3>
                <p class="text-sm text-neutral-500">Produk akan segera tersedia. Nantikan!</p>
            </div>
        @endif
    </div>
</section>

{{-- Car Category Section --}}
@if($carCategories->count() > 0)
<section class="bg-neutral-50 py-10">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-8">
        <h2 class="text-xl font-bold text-neutral-900 mb-6">Belanja per Mobil</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($carCategories as $car)
                <x-shop.category-card :car="$car" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA Banner --}}
<section class="bg-oto-black py-16">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-8 text-center">
        <h2 class="text-2xl lg:text-3xl font-bold text-white mb-3">Butuh Konsultasi?</h2>
        <p class="text-neutral-400 mb-6 max-w-md mx-auto">Hubungi tim kami untuk rekomendasi produk yang tepat untuk mobil Anda.</p>
        <a href="https://wa.me/6281234567890" target="_blank"
           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg text-sm transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WhatsApp Kami
        </a>
    </div>
</section>

@endsection

@section('scripts')
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    @keyframes bannerScrollUp {
        0%   { transform: translateY(0); }
        100% { transform: translateY(-33.333%); }
    }
    .banner-col {
        will-change: transform;
    }
    .banner-col:hover {
        animation-play-state: paused;
    }
</style>

<script>
    // Hero Carousel
    (function() {
        const slides = document.querySelectorAll('.shop-hero-slide');
        const dots = document.querySelectorAll('.shop-hero-dot');
        let current = 0;
        let interval;

        function showSlide(idx) {
            slides.forEach((s, i) => {
                s.style.opacity = i === idx ? '1' : '0';
                s.style.pointerEvents = i === idx ? 'auto' : 'none';
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white/80', i === idx);
                d.classList.toggle('bg-white/30', i !== idx);
            });
            current = idx;
        }

        function next() {
            showSlide((current + 1) % slides.length);
        }

        function start() {
            interval = setInterval(next, 5000);
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                clearInterval(interval);
                showSlide(parseInt(dot.dataset.index));
                start();
            });
        });

        start();
    })();

    // Featured Products Carousel
    (function() {
        const carousel = document.getElementById('featuredCarousel');
        const prevBtn = document.getElementById('featPrev');
        const nextBtn = document.getElementById('featNext');
        if (!carousel || !prevBtn) return;

        let scrollPos = 0;
        const cardWidth = carousel.children[0]?.offsetWidth + 16 || 240;
        const maxScroll = Math.max(0, carousel.scrollWidth - carousel.parentElement.offsetWidth);

        function update() {
            carousel.style.transform = `translateX(-${scrollPos}px)`;
        }

        prevBtn.addEventListener('click', () => {
            scrollPos = Math.max(0, scrollPos - cardWidth * 2);
            update();
        });
        nextBtn.addEventListener('click', () => {
            scrollPos = Math.min(maxScroll, scrollPos + cardWidth * 2);
            update();
        });

        // Touch swipe
        let startX = 0;
        carousel.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
        carousel.addEventListener('touchend', e => {
            const diff = startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) scrollPos = Math.min(maxScroll, scrollPos + cardWidth * 2);
                else scrollPos = Math.max(0, scrollPos - cardWidth * 2);
                update();
            }
        }, { passive: true });
    })();
</script>
@endsection
