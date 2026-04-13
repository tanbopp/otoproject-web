@extends('layouts.app')

@section('title', 'Custom Fit Products — Otoproject')

@section('content')

{{-- Hero --}}
<section class="relative h-[60vh] min-h-[420px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1617469767053-d3b523a0b982?w=1920&q=80"
             alt="Custom Fit Products"
             class="w-full h-full object-cover"
             loading="eager">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/75"></div>
    </div>
    <div class="relative z-10 text-center px-6">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-4 animate-fade-in">Tailored Precision</p>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white tracking-tighter animate-fade-up mb-4">
            Custom Fit
        </h1>
        <p class="text-base md:text-lg text-white/60 max-w-xl mx-auto font-light leading-relaxed">
            Dirancang khusus untuk model kendaraan Anda — presisi sempurna, tanpa kompromi.
        </p>
    </div>
</section>

{{-- Intro --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-bold tracking-ultra uppercase text-oto-red mb-6">Why Custom Fit</p>
        <h2 class="text-3xl md:text-5xl font-bold tracking-tight text-oto-black mb-6 leading-tight">
            Presisi untuk Kendaraan Anda.<br>
            <span class="text-oto-gray-text">Down to the Millimeter.</span>
        </h2>
        <p class="text-lg text-oto-gray-text leading-relaxed font-light max-w-2xl mx-auto">
            Setiap produk Custom Fit Otoproject dibuat berdasarkan template OEM kendaraan spesifik Anda — tidak ada celah, tidak ada geser, hanya kesesuaian yang sempurna.
        </p>
    </div>
</section>

{{-- Featured Products --}}
<section class="pb-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <h3 class="text-2xl md:text-3xl font-bold tracking-tight text-oto-black mb-12 text-center">Featured Custom Fit</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
            @foreach($featuredItems as $index => $item)
                <div class="reveal group flex flex-col" style="transition-delay: {{ ($index + 1) * 0.1 }}s">
                    <div class="bg-oto-gray aspect-[16/10] mb-6 overflow-hidden relative">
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
                    <div class="flex-1 flex flex-col items-center text-center">
                        <h3 class="text-xl md:text-2xl font-bold text-oto-black mb-1 tracking-tight">{{ $item['name'] }}</h3>
                        <p class="text-sm font-semibold text-oto-gray-text uppercase tracking-widest mb-6">{{ $item['price'] }}</p>
                        <div class="mt-auto flex gap-3">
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

{{-- Shop by Brand --}}
<section class="py-20 lg:py-28 bg-oto-gray">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <p class="text-[11px] font-bold tracking-ultra uppercase text-oto-red mb-4">Shop by Brand</p>
            <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-oto-black">Pilih Merek Kendaraan Anda</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($brands as $index => $brand)
                <div class="reveal group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 cursor-pointer"
                     style="transition-delay: {{ ($index % 3 + 1) * 0.08 }}s">
                    <div class="aspect-[16/9] overflow-hidden relative">
                        <img src="{{ $brand['image'] }}"
                             alt="{{ $brand['name'] }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-5">
                            <h3 class="text-2xl font-bold text-white tracking-tight">{{ $brand['name'] }}</h3>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex flex-wrap gap-2">
                            @foreach($brand['models'] as $model)
                                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20mencari%20Custom%20Fit%20untuk%20{{ urlencode($brand['name'] . ' ' . $model) }}"
                                   target="_blank" rel="noopener"
                                   class="px-3 py-1.5 text-xs font-semibold text-oto-black bg-oto-gray hover:bg-oto-red hover:text-white rounded transition-colors duration-200 tracking-wide">
                                    {{ $model }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-16 reveal">
            <p class="text-oto-gray-text mb-6 text-sm">Merek kendaraan Anda tidak ada di daftar? Hubungi kami langsung.</p>
            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20tanya%20tentang%20Custom%20Fit%20untuk%20kendaraan%20saya"
               target="_blank" rel="noopener"
               class="btn btn-primary btn-md">
                Tanya Custom Fit
            </a>
        </div>
    </div>
</section>

{{-- CTA Banner --}}
<section class="relative py-24 lg:py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=1920&q=80"
             alt="CTA"
             class="w-full h-full object-cover"
             loading="lazy">
        <div class="absolute inset-0 bg-black/65"></div>
    </div>
    <div class="relative z-10 max-w-3xl mx-auto px-6 lg:px-8 text-center reveal">
        <p class="text-[11px] font-semibold tracking-ultra uppercase text-oto-red mb-6">Universal Available</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-6 leading-tight">
            Tidak perlu model spesifik?<br>
            <span class="text-white/60">Coba koleksi Universal kami.</span>
        </h2>
        <a href="{{ route('products.universal') }}" class="btn btn-white btn-lg">
            Explore Universal
        </a>
    </div>
</section>

@endsection
