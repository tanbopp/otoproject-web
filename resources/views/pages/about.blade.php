@extends('layouts.app')

@section('title', 'About | Otoproject')

@section('content')

{{-- Hero Section --}}
<section id="heroCarousel" class="relative h-screen overflow-hidden" aria-label="Hero Carousel">
    <div id="carouselTrack" class="relative w-full h-full">
        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100" data-index="0">
            <img src="https://otoproject.co.id/wp-content/uploads/2024/11/WhatsApp-Image-2024-11-22-at-16.18.56_7ca2e5be.jpg"
                 alt="About Otoproject"
                 class="w-full h-full object-cover"
                 loading="eager">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-black/70"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-between pt-28 px-6 text-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-semibold text-white tracking-tight leading-none mb-3">About Us</h2>
                    <p class="text-base tracking-tight font-medium text-white mb-3">Official Retail Store and Car Accessory Installation center</p>
                </div>
                <div class="w-full flex justify-center items-center py-8 text-white font-semibold">
                    <div class="flex flex-col items-center w-44">
                        <span class="text-xl mb-1.5">200+</span>
                        <span>Employes</span>
                    </div>
                    <div class="flex flex-col items-center w-44">
                        <span class="text-xl mb-1.5">200+</span>
                        <span>Employes</span>
                    </div>
                    <div class="flex flex-col items-center w-44">
                        <span class="text-xl mb-1.5">200+</span>
                        <span>Employes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vision --}}
<section class="py-32 lg:py-48 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <div class="max-w-4xl mx-auto reveal mb-24">
            <h2 class="text-3xl md:text-5xl font-bold tracking-tight text-oto-black mb-8 leading-tight">
                Menghadirkan Standar Baru Aksesoris Mobil Premium
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-left">
                <p class="text-lg text-oto-gray-text leading-relaxed font-light">
                    Otoproject lahir dari visi sederhana: setiap pemilik kendaraan berhak mendapatkan aksesoris dengan kualitas terbaik. Kami tidak percaya pada kompromi — setiap produk harus presisi, tahan lama, dan estetis.
                </p>
                <p class="text-lg text-oto-gray-text leading-relaxed font-light">
                    Dari karpet mobil custom-fit hingga aksesoris eksterior dan interior, setiap detail dirancang melalui proses R&D yang ekstensif dan kontrol kualitas yang ketat.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-24 lg:py-32 bg-oto-gray">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 lg:mb-24 reveal">
            <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-4">Our Values</p>
            <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-oto-black">
                What Drives Us
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            {{-- Value 1 --}}
            <div class="text-center reveal" style="transition-delay: 0.1s">
                <div class="w-16 h-16 mx-auto mb-6 bg-white flex items-center justify-center">
                    <svg class="w-7 h-7 text-oto-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold tracking-tight text-oto-black mb-3">Quality First</h3>
                <p class="text-sm text-oto-gray-text leading-relaxed">
                    Material grade-otomotif dengan standar kualitas internasional. Setiap produk melalui uji ketahanan ekstensif.
                </p>
            </div>

            {{-- Value 2 --}}
            <div class="text-center reveal" style="transition-delay: 0.2s">
                <div class="w-16 h-16 mx-auto mb-6 bg-white flex items-center justify-center">
                    <svg class="w-7 h-7 text-oto-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold tracking-tight text-oto-black mb-3">Precision Engineering</h3>
                <p class="text-sm text-oto-gray-text leading-relaxed">
                    Teknologi laser cutting dan 3D mapping memastikan setiap produk pas sempurna untuk model kendaraan Anda.
                </p>
            </div>

            {{-- Value 3 --}}
            <div class="text-center reveal" style="transition-delay: 0.3s">
                <div class="w-16 h-16 mx-auto mb-6 bg-white flex items-center justify-center">
                    <svg class="w-7 h-7 text-oto-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold tracking-tight text-oto-black mb-3">Customer Obsessed</h3>
                <p class="text-sm text-oto-gray-text leading-relaxed">
                    Tim support 24/7 siap membantu. Garansi produk dan after-sales service yang terpercaya sejak 2015.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Timeline / Milestones --}}
<section class="py-24 lg:py-32 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-4">Journey</p>
            <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-oto-black">Our Milestones</h2>
        </div>

        <div class="space-y-12">
            <div class="flex gap-6 lg:gap-10 reveal" style="transition-delay: 0.1s">
                <div class="flex-shrink-0 w-20 text-right">
                    <span class="text-lg font-bold text-oto-red">2015</span>
                </div>
                <div class="flex-1 pb-12 border-l border-oto-gray-mid pl-6 lg:pl-10">
                    <h3 class="text-lg font-bold text-oto-black mb-2">Founded</h3>
                    <p class="text-sm text-oto-gray-text leading-relaxed">Otoproject didirikan di Jakarta dengan fokus pada karpet mobil custom-fit berkualitas premium.</p>
                </div>
            </div>
            <div class="flex gap-6 lg:gap-10 reveal" style="transition-delay: 0.2s">
                <div class="flex-shrink-0 w-20 text-right">
                    <span class="text-lg font-bold text-oto-red">2018</span>
                </div>
                <div class="flex-1 pb-12 border-l border-oto-gray-mid pl-6 lg:pl-10">
                    <h3 class="text-lg font-bold text-oto-black mb-2">Product Expansion</h3>
                    <p class="text-sm text-oto-gray-text leading-relaxed">Memperluas lini produk ke aksesoris eksterior dan interior. Melayani 200+ model kendaraan.</p>
                </div>
            </div>
            <div class="flex gap-6 lg:gap-10 reveal" style="transition-delay: 0.3s">
                <div class="flex-shrink-0 w-20 text-right">
                    <span class="text-lg font-bold text-oto-red">2022</span>
                </div>
                <div class="flex-1 pb-12 border-l border-oto-gray-mid pl-6 lg:pl-10">
                    <h3 class="text-lg font-bold text-oto-black mb-2">10,000+ Units</h3>
                    <p class="text-sm text-oto-gray-text leading-relaxed">Mencapai milestone 10.000 unit terjual dengan tingkat kepuasan pelanggan 98%.</p>
                </div>
            </div>
            <div class="flex gap-6 lg:gap-10 reveal" style="transition-delay: 0.4s">
                <div class="flex-shrink-0 w-20 text-right">
                    <span class="text-lg font-bold text-oto-red">2026</span>
                </div>
                <div class="flex-1 pl-6 lg:pl-10">
                    <h3 class="text-lg font-bold text-oto-black mb-2">Digital Transformation</h3>
                    <p class="text-sm text-oto-gray-text leading-relaxed">Meluncurkan platform digital baru dengan pengalaman belanja yang lebih premium dan seamless.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 lg:py-32 bg-oto-black">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-6">Join Us</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-8">
            Be Part of the Journey
        </h2>
        <p class="text-base text-gray-400 max-w-xl mx-auto mb-10">
            Bersama Otoproject, upgrade kendaraan Anda ke level berikutnya.
        </p>
        <a href="{{ route('contact') }}"
           class="btn btn-primary btn-lg">
            Get in Touch
        </a>
    </div>
</section>

@endsection
