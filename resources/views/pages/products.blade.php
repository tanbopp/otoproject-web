@extends('layouts.app')

@section('title', 'Products — Otoproject')

@section('content')

{{-- Hero --}}
<section class="relative h-[60vh] min-h-[400px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1920&q=80"
             alt="Products"
             class="w-full h-full object-cover"
             loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/70"></div>
    </div>
    <div class="relative z-10 text-center px-6">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-white/60 mb-4 animate-fade-in">Collection</p>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white tracking-tight animate-fade-up">
            Our Products
        </h1>
    </div>
</section>

{{-- Product Categories --}}
@foreach($categories as $index => $category)
    <section class="relative h-[80vh] flex flex-col items-center justify-center text-center overflow-hidden border-b border-oto-gray">
        <div class="absolute inset-0 -z-10">
            <img src="{{ $category['image'] }}" 
                 alt="{{ $category['title'] }}" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/20"></div>
        </div>
        
        <div class="reveal px-6">
            <p class="text-[10px] font-bold tracking-widest uppercase text-white/80 mb-2">{{ $category['subtitle'] }}</p>
            <h2 class="text-5xl md:text-7xl font-bold text-white tracking-tighter mb-6">{{ $category['title'] }}</h2>
            <p class="text-lg text-white/90 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                {{ $category['description'] }}
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('products.detail', $category['slug']) }}" class="btn btn-white btn-md">Explore Collection</a>
                <a href="https://shopee.co.id/otoproject" target="_blank" class="btn btn-blur btn-md">Shop on Shopee</a>
            </div>
        </div>

        {{-- Features --}}
        <div class="absolute bottom-12 left-0 right-0 reveal">
            <div class="flex flex-wrap items-center justify-center gap-8 md:gap-16">
                @foreach($category['features'] as $feature)
                    <div class="text-center">
                        <p class="text-[10px] font-semibold text-white/60 uppercase tracking-widest mb-1">Feature</p>
                        <p class="text-sm font-bold text-white tracking-wide">{{ $feature }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endforeach

{{-- CTA --}}
<section class="py-20 bg-oto-gray">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <h2 class="text-2xl md:text-3xl font-bold tracking-tight text-oto-black mb-4">
            Tidak menemukan yang Anda cari?
        </h2>
        <p class="text-base text-oto-gray-text mb-8">
            Hubungi kami untuk custom order atau konsultasi produk.
        </p>
        <a href="{{ route('contact') }}"
           class="btn btn-primary btn-lg">
            Contact Us
        </a>
    </div>
</section>

@endsection
