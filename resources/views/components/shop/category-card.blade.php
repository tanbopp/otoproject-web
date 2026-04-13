{{--
    Shop Category Card (Car Category)
    ───────────────────────────────────
    Props:
      $car   — CarCategory model (requires: image, name, slug, products_count)
--}}
@props(['car'])

<a href="{{ route('shop.index', ['car' => $car->slug]) }}" class="group text-center">

    {{-- Image --}}
    <div class="aspect-square bg-white rounded-2xl overflow-hidden border border-gray-200 mb-2.5 group-hover:border-oto-red group-hover:shadow-md transition duration-300">
        @if($car->image)
            <img src="{{ asset('storage/' . $car->image) }}"
                 alt="{{ $car->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M13 6H5a2 2 0 00-2 2v6h14V8a2 2 0 00-2-2zM1 14h22"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Info --}}
    <p class="text-sm font-semibold text-gray-900 group-hover:text-oto-red transition truncate">
        {{ $car->name }}
    </p>
    <p class="text-xs text-gray-400 mt-0.5">
        {{ $car->products_count }} produk
    </p>

</a>
