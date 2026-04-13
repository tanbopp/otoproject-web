@extends('layouts.app')

@section('title', 'Universal Products — Otoproject')

@section('content')

{{-- Hero --}}
<section class="relative h-[60vh] min-h-[420px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1920&q=80"
             alt="Universal Products"
             class="w-full h-full object-cover"
             loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/75"></div>
    </div>
    <div class="relative z-10 text-center px-6">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-4 animate-fade-in">Fits Any Vehicle</p>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white tracking-tighter animate-fade-up mb-4">
            Universal
        </h1>
        <p class="text-base md:text-lg text-white/60 max-w-xl mx-auto font-light leading-relaxed">
            Produk berkualitas tinggi yang kompatibel dengan semua jenis kendaraan.
        </p>
    </div>
</section>

{{-- Intro --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-bold tracking-ultra uppercase text-oto-red mb-6">Why Universal</p>
        <h2 class="text-3xl md:text-5xl font-bold tracking-tight text-oto-black mb-6 leading-tight">
            Satu Produk.<br>
            <span class="text-oto-gray-text">Semua Kendaraan.</span>
        </h2>
        <p class="text-lg text-oto-gray-text leading-relaxed font-light max-w-2xl mx-auto">
            Koleksi Universal Otoproject dirancang dengan dimensi adaptif dan material premium yang cocok dipasang pada semua platform kendaraan — tanpa perlu modifikasi atau penyesuaian khusus.
        </p>
    </div>
</section>

{{-- Product Grid --}}
<section class="pb-32 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-14">
            @foreach($items as $index => $item)
                <div class="reveal group flex flex-col" style="transition-delay: {{ ($index % 3 + 1) * 0.1 }}s">
                    {{-- Image --}}
                    <div class="bg-oto-gray aspect-[4/3] mb-6 overflow-hidden relative">
                        <img src="{{ $item['image'] }}"
                             alt="{{ $item['name'] }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy">
                        @if(!empty($item['badge']))
                            <div class="absolute top-5 left-5">
                                <span class="bg-oto-red text-white text-[9px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                    {{ $item['badge'] }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 flex flex-col">
                        <h3 class="text-lg md:text-xl font-bold text-oto-black mb-1 tracking-tight">{{ $item['name'] }}</h3>
                        <p class="text-sm text-oto-gray-text mb-2 leading-relaxed font-light">{{ $item['desc'] }}</p>
                        <p class="text-sm font-semibold text-oto-gray-text uppercase tracking-widest mb-6">{{ $item['price'] }}</p>

                        <div class="mt-auto flex flex-wrap gap-3">
                            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($item['name']) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-primary btn-sm">
                                Reserve Now
                            </a>
                            <a href="https://shopee.co.id/otoproject" target="_blank" rel="noopener" class="btn btn-blur-light btn-sm text-black">
                                Buy on Shopee
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- CTA Banner --}}
<section class="relative py-24 lg:py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1920&q=80"
             alt="CTA"
             class="w-full h-full object-cover"
             loading="lazy">
        <div class="absolute inset-0 bg-black/65"></div>
    </div>
    <div class="relative z-10 max-w-3xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-6">Custom Fit Available</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-6 leading-tight">
            Ingin yang lebih presisi?<br>
            <span class="text-white/60">Coba koleksi Custom Fit kami.</span>
        </h2>
        <a href="{{ route('products.custom-fit') }}" class="btn btn-white btn-lg">
            Explore Custom Fit
        </a>
    </div>
</section>

@endsection
