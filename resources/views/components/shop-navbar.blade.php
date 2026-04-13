{{-- Shop Navbar — Otoproject Garage Shop --}}
<header id="shopNav" class="fixed top-0 left-0 right-0 z-50 bg-red-950">

    {{-- Main nav row --}}
    <div>
        <div class="max-w-[1440px] mx-auto px-4 lg:px-8">
            <div class="flex items-center gap-3 lg:gap-5 h-14">

                {{-- Logo --}}
                <a href="{{ route('shop.index') }}" class="flex-shrink-0 flex items-center gap-2.5">
                    <img src="{{ asset('logo/otoproject-logo-white.svg') }}" alt="Otoproject" class="h-3.5">
                </a>

                {{-- Search bar --}}
                <form action="{{ route('shop.index') }}" method="GET" class="flex-1">
                    {{-- Preserve active filters --}}
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('car'))
                        <input type="hidden" name="car" value="{{ request('car') }}">
                    @endif
                    <div class="relative w-full max-w-xl mx-auto">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk aksesoris mobil..."
                            autocomplete="off"
                            class="w-full pl-9 pr-9 py-2 text-sm w-full bg-white rounded border border-transparent focus:border-oto-red outline-none transition placeholder-gray-400">
                        <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        @if(request('search'))
                            <a href="{{ route('shop.index', array_filter(['category' => request('category'), 'car' => request('car')])) }}"
                               class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition" title="Hapus pencarian">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Right icons --}}
                <div class="flex items-center gap-0.5 flex-shrink-0">

                    {{-- Cart — static --}}
                    <button type="button"
                            class="relative p-2 rounded-full hover:bg-gray-100 transition text-white cursor-not-allowed"
                            title="Keranjang (segera hadir)">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-3.5 h-3.5 bg-oto-red text-white text-[9px] font-bold rounded-full flex items-center justify-center leading-none select-none">0</span>
                    </button>

                    {{-- Account — static --}}
                    <button type="button"
                            class="p-2 rounded-full hover:bg-gray-100 transition text-white cursor-not-allowed"
                            title="Akun (segera hadir)">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </button>

                </div>
            </div>
        </div>
    </div>

    {{-- Sub-navbar: dynamic categories --}}
    <div class="bg-red-900 text-white">
        <div class="max-w-[1440px] mx-auto px-4 lg:px-8">
            <div class="flex items-center gap-3 overflow-x-auto no-scrollbar">

                {{-- Semua --}}
                <a href="{{ route('shop.index') }}"
                   class="flex-shrink-0 px-1.5 py-2 text-sm font-normal whitespace-nowrap hover:bg-red-700/50 tracking-tight">
                    Semua
                </a>

                @if($categories->count() > 0)
                    @foreach($categories as $cat)
                        <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
                           class="flex-shrink-0 px-1.5 py-2 text-sm font-normal whitespace-nowrap hover:bg-red-700/50 tracking-tight">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                @endif

                @if($carCategories->count() > 0)
                    <span class="flex-shrink-0 w-px h-3.5 bg-gray-200 mx-1"></span>

                    @foreach($carCategories as $car)
                        <a href="{{ route('shop.index', ['car' => $car->slug]) }}"
                           class="flex-shrink-0 px-1.5 py-2 text-sm font-normal whitespace-nowrap hover:bg-red-700/50 tracking-tight">
                            {{ $car->name }}
                        </a>
                    @endforeach
                @endif

            </div>
        </div>
    </div>

</header>
