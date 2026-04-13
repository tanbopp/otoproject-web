{{--
    Shop Product Card
    ─────────────────
    Props:
      $product  — Product model (requires: galleryImages, category, carCategory loaded)
      $variant  — 'default' (grid card with full info) | 'featured' (minimal carousel card)
--}}
@props([
    'product',
    'variant' => 'default',
])

{{-- ── Featured / Carousel card ── --}}
@if($variant === 'featured')

    {{-- ── Featured / Carousel card ── --}}
    <a href="{{ route('shop.show', $product) }}" class="flex-shrink-0 w-48 sm:w-72 group">
        <div class="aspect-square bg-white overflow-hidden mb-3">
            @if($product->galleryImages->first())
                <img src="{{ asset('storage/' . $product->galleryImages->first()->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-200">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif
        </div>
        <p class="text-lg font-medium text-gray-900 truncate whitespace-pre-wrap line-clamp-2 tracking-tight leading-tight mb-1.5">{{ $product->name }}</p>
        <p class="text-[15px] font-medium text-neutral-700">{{ $product->formatted_price }}</p>
    </a>
@else

    {{-- ── Default grid card ── --}}
    <a href="{{ route('shop.show', $product) }}" class="group">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-gray-300 transition duration-300 h-full flex flex-col">

            {{-- Image --}}
            <div class="aspect-square bg-gray-50 overflow-hidden relative flex-shrink-0">
                @if($product->galleryImages->first())
                    <img src="{{ asset('storage/' . $product->galleryImages->first()->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif

                @if($product->galleryImages->count() > 1)
                    <span class="absolute bottom-2 right-2 bg-black/50 text-white text-[10px] font-medium px-1.5 py-0.5 rounded-md leading-none">
                        {{ $product->galleryImages->count() }} foto
                    </span>
                @endif
            </div>

            {{-- Info --}}
            <div class="p-3 flex flex-col flex-1">
                <p class="text-[11px] font-medium text-gray-400 mb-1 truncate uppercase tracking-wide">
                    {{ $product->category->name ?? '&nbsp;' }}
                </p>
                <h3 class="text-sm font-medium text-gray-900 line-clamp-2 leading-snug group-hover:text-oto-red transition flex-1">
                    {{ $product->name }}
                </h3>
                <p class="text-sm font-bold text-oto-red mt-2">
                    {{ $product->formatted_price }}
                </p>
                @if(!empty($product->carCategory))
                    <p class="text-[11px] text-gray-400 mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="truncate">{{ $product->carCategory->name }}</span>
                    </p>
                @endif
            </div>

        </div>
    </a>
@endif
