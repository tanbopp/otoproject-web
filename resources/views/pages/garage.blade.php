@extends('layouts.app')

@section('title', 'Garage & Studio — Otoproject')

@section('content')

{{-- Hero Carousel - Full Screen, Tesla-inspired --}}
<section id="heroCarousel" class="relative h-screen overflow-hidden" aria-label="Hero Carousel">
    {{-- Video — FSD / Brand --}}
    <div id="carouselTrack" class="relative w-full h-full">
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100" data-index="0">
            <video class="w-full h-full object-cover object-center"
                   autoplay muted loop playsinline preload="auto">
                <source src="https://digitalassets.tesla.com/tesla-contents/video/upload/f_auto,q_auto:best/Charging-Hero-Desktop.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-black/70"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-start pt-28 px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-semibold text-white tracking-tight leading-none mb-3">Otoproject Garage</h2>
                <p class="text-base tracking-tight font-medium text-white mb-3">Official Retail Store and Car Accessory Installation center</p>
            </div>
        </div>
    </div>
</section>

{{-- Location List --}}
<section class="py-10 lg:pt-28 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="mb-16 text-center flex flex-col items-center max-w-3xl mx-auto">
            <h2 class="text-2xl md:text-4xl font-semibold tracking-tight text-neutral-800 mb-6">
                Jelajahi Garage Terdekat
            </h2>
            <p class="text-lg text-neutral-600 font-normal leading-relaxed">
                Jaringan toko retail resmi dan pusat pemasangan aksesoris mobil premium yang menawarkan konsep belanja one-stop shopping untuk berbagai kebutuhan modifikasi kendaraan.
            </p>
        </div>

        {{-- Location Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach ($locations as $loc)
            <a href="https://maps.google.com/?q={{ $loc['lat'] }},{{ $loc['lng'] }}" 
               target="_blank" 
               rel="noopener"
               class="bg-white group overflow-hidden" 
               style="transition-delay: {{ ($loop->index * 0.05) }}s">
                
                <img src="{{ $loc['image'] }}" alt="{{ $loc['name'] }}" class="rounded-lg w-full aspect-[16/8] object-cover">
                
                <div class="py-6">
                    <h3 class="text-lg font-semibold text-neutral-800 mb-1 leading-snug group-hover:underline tracking-tight">{{ $loc['name'] }}</h3>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</section>

{{-- Services Section - Tesla Style --}}
<section class="py-10 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        {{-- Header --}}
        <div class="mb-14">
            <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-neutral-800 mb-4">
                Penyediaan dan Pemasangan Aksesoris Kendaraan
            </h2>
            <p class="text-lg text-neutral-600 max-w-2xl font-normal leading-snug">
                Solusi lengkap untuk meningkatkan kenyamanan, keamanan, dan estetika kendaraan Anda dengan standar pemasangan profesional.
            </p>
        </div>

        {{-- Main Feature Image Container (Crossfade Tech) --}}
        <div class="relative w-full aspect-[21/9] bg-neutral-100 rounded-lg overflow-hidden mb-16 shadow-sm">
            {{-- Base Image --}}
            <img id="serviceImageCurrent" 
                 src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Charging-Start-Your-Day-Fully-Charged-Desktop-Global.jpg" 
                 alt="Pemasangan Aksesoris" 
                 class="absolute inset-0 w-full h-full object-cover">
            {{-- Transition Overlay Image --}}
            <img id="serviceImageNext" 
                 src="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Charging-Start-Your-Day-Fully-Charged-Desktop-Global.jpg" 
                 alt="Pemasangan Aksesoris" 
                 class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300">
        </div>

        {{-- Feature Grid (Interactive Selectors) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-12 gap-y-12">
            
            {{-- Service 1 (Active by default) --}}
            <div class="service-selector cursor-pointer group is-active" 
                 data-image="https://digitalassets.tesla.com/tesla-contents/image/upload/f_auto,q_auto/Charging-Start-Your-Day-Fully-Charged-Desktop-Global.jpg">
                <div class="h-[2px] w-full bg-neutral-800 mb-6 bar-indicator transition-colors"></div>
                <h3 class="text-base font-semibold text-neutral-800 mb-3 tracking-tight">Otorack</h3>
                <p class="text-sm text-neutral-800 leading-relaxed font-medium transition-colors">
                    Solusi manajemen bagasi luar seperti roof box, roof rack, dan cross bar.
                </p>
            </div>

            {{-- Service 2 --}}
            <div class="service-selector cursor-pointer group" 
                 data-image="https://imgx.gridoto.com/crop/0x0:0x0/750x500/photo/2024/03/08/02af0c2d-5b54-44e9-828b-d80a592d-20240308022719.jpeg">
                <div class="h-[2px] w-full bg-neutral-200 mb-6 bar-indicator transition-colors"></div>
                <h3 class="text-base font-semibold text-neutral-800 mb-3 tracking-tight">Maxmat</h3>
                <p class="text-sm text-neutral-500 leading-relaxed font-medium transition-colors group-hover:text-neutral-800">
                    Karpet mobil premium dengan material berkualitas tinggi yang disesuaikan dengan lekuk lantai kendaraan.
                </p>
            </div>

            {{-- Service 3 --}}
            <div class="service-selector cursor-pointer group" 
                 data-image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxRV5tCpaSv-uDAlriELEhDar2SG-MF3_V3g&s">
                <div class="h-[2px] w-full bg-neutral-200 mb-6 bar-indicator transition-colors"></div>
                <h3 class="text-base font-semibold text-neutral-800 mb-3 tracking-tight">Plug n Play</h3>
                <p class="text-sm text-neutral-500 leading-relaxed font-medium transition-colors group-hover:text-neutral-800">
                    Produk elektrikal seperti power tailgate, folding mirror, dan door handle elektrik yang instalasinya tidak merusak kabel orisinal mobil.
                </p>
            </div>

            {{-- Service 4 --}}
            <div class="service-selector cursor-pointer group" 
                 data-image="https://cdn.antaranews.com/cache/1200x800/2023/03/15/IMG_9327_copy_1300x866-01.jpeg">
                <div class="h-[2px] w-full bg-neutral-200 mb-6 bar-indicator transition-colors"></div>
                <h3 class="text-base font-semibold text-neutral-800 mb-3 tracking-tight">Layanan Eksterior & Interior</h3>
                <p class="text-sm text-neutral-500 leading-relaxed font-medium transition-colors group-hover:text-neutral-800">
                    Pemasangan body kit, grille, panel interior, hingga lampu LED.
                </p>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectors = document.querySelectorAll('.service-selector');
        const imgCurrent = document.getElementById('serviceImageCurrent');
        const imgNext = document.getElementById('serviceImageNext');
        let isTransitioning = false;

        selectors.forEach(selector => {
            selector.addEventListener('click', async function() {
                if (isTransitioning || this.classList.contains('is-active')) return;

                const newSrc = this.getAttribute('data-image');
                isTransitioning = true;

                imgNext.src = newSrc;
                
                try {
                    await imgNext.decode();
                } catch (e) {
                    console.error("Image decode failed, falling back to instant transition");
                }

                imgNext.classList.remove('opacity-0');

                selectors.forEach(s => {
                    s.classList.remove('is-active');
                    const bar = s.querySelector('.bar-indicator');
                    const text = s.querySelector('p');
                    bar.style.backgroundColor = '#e5e5e5'; // neutral-200
                    text.style.color = '#737373'; // neutral-500
                });

                this.classList.add('is-active');
                this.querySelector('.bar-indicator').style.backgroundColor = '#262626'; // neutral-800
                this.querySelector('p').style.color = '#262626'; // neutral-800

                setTimeout(() => {
                    imgCurrent.src = newSrc;
                    imgNext.classList.add('opacity-0');
                    isTransitioning = false;
                }, 350); 
            });
        });
    });
</script>
@endpush

{{-- Home Service Section --}}
<section class="py-20 bg-white border-t border-neutral-100">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">

        {{-- Main Feature Image --}}
        <div class="relative w-full aspect-[16/9] bg-neutral-100 rounded-lg overflow-hidden shadow-sm">
            <img src="{{ asset('images/home-service.png') }}" 
                 alt="Otoproject Home Service" 
                 class="w-full h-full object-cover">
        </div>

        {{-- Header --}}
        <div class="mt-10 flex flex-col lg:flex-row lg:justify-between">
            <div>
                <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-neutral-800 mb-6">
                    Home Service
                </h2>
                <a href="{{ route('home_service') }}" class="inline-flex items-center justify-center py-2.5 text-sm font-semibold rounded transition-all duration-300 border-2 border-gray-700 text-black px-10 py-3 hover:border-oto-red hover:text-oto-red">
                    Pelajari Selengkapnya
                </a>
            </div>
            <p class="text-base text-neutral-800 max-w-2xl font-normal leading-snug mb-8">
                Bagi konsumen yang memiliki keterbatasan waktu, Otoproject menyediakan tim teknisi profesional untuk melakukan pemasangan aksesoris langsung di lokasi konsumen (rumah atau kantor).
            </p>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-24 lg:py-32 bg-neutral-900">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-5xl font-bold text-white tracking-tight mb-8">
            Kunjungi Kami Hari Ini
        </h2>
        <p class="text-lg text-neutral-400 max-w-xl mx-auto mb-12">
            Konsultasi gratis, test fitting langsung, dan dapatkan rekomendasi aksesoris terbaik untuk kendaraan Anda.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-10">
                Buat Janji Temu
            </a>
        </div>
    </div>
</section>

@endsection
