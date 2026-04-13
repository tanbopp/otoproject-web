{{-- Footer - Ultra-Minimalist --}}
<footer class="bg-white py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col items-center justify-center gap-6">
            {{-- Navigation Links --}}
            <div class="flex flex-wrap justify-center gap-x-8 gap-y-4">
                <a href="{{ route('home') }}" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">Otoproject &copy; {{ date('Y') }}</a>
                <a href="{{ route('products.detail', 'kenyamanan') }}" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">Privacy & Legal</a>
                <a href="{{ route('contact') }}" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">Contact</a>
                <a href="https://shopee.co.id/otoproject" target="_blank" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">Shop</a>
                <a href="https://tiktok.com/@otoproject" target="_blank" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">TikTok</a>
                <a href="https://instagram.com/otoproject" target="_blank" class="text-[12px] font-semibold text-oto-gray-text hover:text-oto-black transition-colors uppercase tracking-widest">Instagram</a>
            </div>
            
            <p class="text-[10px] text-oto-gray-text/60 uppercase tracking-[0.3em] mt-2">Precision. Performance. Perfection.</p>
        </div>
    </div>
</footer>
