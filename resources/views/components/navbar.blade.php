{{-- Sticky Transparent Navigation - Tesla/BYD inspired --}}
<nav id="mainNav" class="fixed top-0 left-0 right-0 z-50 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-10 lg:h-14">

            {{-- Logo --}}
            <div class="lg:min-w-56">
               <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                   <img src="{{ asset('logo/otoproject-logo.svg') }}" alt="Logo Otoproject" class="h-3.5">
               </a> 
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('products.detail', 'kenyamanan') }}"
                   class="text-sm font-semibold px-4 py-1.5 hover:bg-neutral-200/50 text-neutral-800 rounded transition {{ request()->is('products/kenyamanan') ? 'bg-neutral-200/50' : '' }}">
                    Comfort
                </a>
                <a href="{{ route('products.detail', 'keamanan') }}"
                   class="text-sm font-semibold px-4 py-1.5 hover:bg-neutral-200/50 text-neutral-800 rounded transition {{ request()->is('products/keamanan') ? 'bg-neutral-200/50' : '' }}">
                    Safety
                </a>
                <a href="{{ route('products.detail', 'estetika') }}"
                   class="text-sm font-semibold px-4 py-1.5 hover:bg-neutral-200/50 text-neutral-800 rounded transition {{ request()->is('products/estetika') ? 'bg-neutral-200/50' : '' }}">
                    Style
                </a>
                <a href="{{ route('shop.index') }}"
                   class="text-sm font-semibold px-4 py-1.5 hover:bg-neutral-200/50 text-neutral-800 rounded transition {{ request()->routeIs('shop.*') ? 'bg-neutral-200/50' : '' }}">
                    Shop
                </a>
                <a href="{{ route('about') }}"
                   class="text-sm font-semibold px-4 py-1.5 hover:bg-neutral-200/50 text-neutral-800 rounded transition {{ request()->routeIs('about') ? 'bg-neutral-200/50' : '' }}">
                    Discover
                </a>
            </div>

            {{-- CTA Button (Desktop) --}}
            <div class="hidden lg:min-w-56 lg:flex items-center justify-end">
                <a href="{{ route('contact') }}"
                   class="btn btn-primary btn-sm">
                    Get Quote
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button id="menuToggle" class="lg:hidden p-2 focus:outline-none" aria-label="Toggle Menu">
                <svg id="menuIcon" class="w-6 h-6 text-oto-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="closeIcon" class="w-6 h-6 text-oto-black hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-oto-gray">
        <div class="px-6 py-8 space-y-6">
            <a href="{{ route('home') }}" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">Home</a>
            <a href="{{ route('products.detail', 'kenyamanan') }}" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">Kenyamanan</a>
            <a href="{{ route('products.detail', 'keamanan') }}" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">Keamanan</a>
            <a href="{{ route('products.detail', 'estetika') }}" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">Estetika</a>
            <a href="https://shopee.co.id/otoproject" target="_blank" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">Shop</a>
            <a href="{{ route('about') }}" class="block text-sm font-semibold tracking-widest uppercase text-oto-black hover:text-oto-red transition-colors">About</a>
            <div class="pt-4 border-t border-oto-gray">
                <a href="{{ route('contact') }}" class="btn btn-primary btn-sm py-4 w-full">
                    Get Quote
                </a>
            </div>
        </div>
    </div>
</nav>
