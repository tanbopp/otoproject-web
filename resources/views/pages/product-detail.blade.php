@extends('layouts.app')

@section('title', $product['title'] . ' — Otoproject')

@section('content')

{{-- Hero --}}
<section class="relative h-[60vh] min-h-[400px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ $product['hero_image'] }}"
             alt="{{ $product['title'] }}"
             class="w-full h-full object-cover"
             loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/70"></div>
    </div>
    <div class="relative z-10 text-center px-6">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-4 animate-fade-in">
            {{ $product['subtitle'] }}
        </p>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white tracking-tight animate-fade-up">
            {{ $product['title'] }}
        </h1>
    </div>
</section>

{{-- Description --}}
<section class="py-24 lg:py-32 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <h2 class="text-3xl md:text-5xl font-bold tracking-tight text-oto-black mb-8">Precision-Crafted</h2>
        <p class="text-lg md:text-xl text-oto-gray-text leading-relaxed font-light">
            {{ $product['description'] }}
        </p>
    </div>
</section>

{{-- Product Lineup --}}
<section class="pb-32 lg:pb-48 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20">
            @foreach($product['items'] as $index => $item)
                <div class="reveal group h-full flex flex-col" style="transition-delay: {{ ($index + 1) * 0.1 }}s">
                    {{-- Image --}}
                    <div class="bg-oto-gray aspect-[16/10] mb-8 overflow-hidden relative">
                        <img src="{{ $item['image'] }}"
                             alt="{{ $item['name'] }}"
                             class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
                             loading="lazy">
                        {{-- Badge --}}
                        @if(!empty($item['badge']))
                            <div class="absolute top-6 left-6">
                                <span class="bg-oto-red text-white text-[9px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                    {{ $item['badge'] }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 flex flex-col items-center text-center">
                        <h3 class="text-xl md:text-2xl font-bold text-oto-black mb-2 tracking-tight">
                            {{ $item['name'] }}
                        </h3>
                        <p class="text-sm font-medium text-oto-gray-text uppercase tracking-widest mb-6 mt-1">{{ $item['price'] }}</p>
                        
                        <div class="mt-auto flex gap-3">
                            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($item['name']) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-primary btn-sm">
                                Reserve Now
                            </a>
                            <a href="https://shopee.co.id/otoproject" target="_blank" class="btn btn-blur-light btn-sm text-black">
                                Buy on Shopee
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Back to Products --}}
<section class="py-16 bg-oto-gray">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-xl font-bold tracking-tight text-oto-black mb-1">Explore More Categories</h3>
            <p class="text-sm text-oto-gray-text">Temukan aksesoris lain yang sesuai kebutuhan Anda.</p>
        </div>
        <a href="{{ route('products') }}"
           class="btn btn-dark btn-sm py-3">
            All Products
        </a>
    </div>
</section>

@endsection
