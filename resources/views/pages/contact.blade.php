@extends('layouts.app')

@section('title', 'Contact — Otoproject')

@section('content')

{{-- Hero --}}
<section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1583267746897-2cf415887172?w=1920&q=80"
             alt="Contact"
             class="w-full h-full object-cover"
             loading="eager">
        <div class="absolute inset-0 bg-black/30"></div>
    </div>
    <div class="relative z-10 text-center px-6 reveal text-white">
        <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-4 animate-fade-up">
            Contact
        </h1>
    </div>
</section>

{{-- Contact Section --}}
<section class="py-32 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
        <div class="reveal mb-24">
            <h2 class="text-3xl md:text-5xl font-bold tracking-tight text-oto-black mb-8 leading-tight">
                Customer Support
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-oto-gray-text mb-4">Chat</h3>
                    <a href="https://wa.me/6281234567890" target="_blank" class="text-lg font-medium hover:text-oto-red transition-colors underline underline-offset-8">WhatsApp Support</a>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-oto-gray-text mb-4">Email</h3>
                    <a href="mailto:hello@otoproject.co.id" class="text-lg font-medium hover:text-oto-red transition-colors underline underline-offset-8">Sales Inquiry</a>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest text-oto-gray-text mb-4">Social</h3>
                    <a href="https://instagram.com/otoproject" target="_blank" class="text-lg font-medium hover:text-oto-red transition-colors underline underline-offset-8">Instagram DM</a>
                </div>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="reveal max-w-2xl mx-auto text-left">
            <h3 class="text-2xl font-bold text-oto-black mb-12">Submit an Inquiry</h3>

            <form action="#" method="POST" class="space-y-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="name" class="block text-[11px] font-bold tracking-widest uppercase text-oto-gray-text mb-3">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full bg-oto-gray px-4 py-3 rounded text-sm focus:outline-none focus:ring-1 focus:ring-oto-red/20 transition-all">
                    </div>
                    <div>
                        <label for="phone" class="block text-[11px] font-bold tracking-widest uppercase text-oto-gray-text mb-3">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required class="w-full bg-oto-gray px-4 py-3 rounded text-sm focus:outline-none focus:ring-1 focus:ring-oto-red/20 transition-all">
                    </div>
                </div>
                <div>
                    <label for="category" class="block text-[11px] font-bold tracking-widest uppercase text-oto-gray-text mb-3">Product Category</label>
                    <select id="category" name="category" class="w-full bg-oto-gray px-4 py-3 rounded text-sm focus:outline-none">
                        <option value="kenyamanan">Kenyamanan (Comfort)</option>
                        <option value="keamanan">Keamanan (Safety)</option>
                        <option value="estetika">Estetika (Style)</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="message" class="block text-[11px] font-bold tracking-widest uppercase text-oto-gray-text mb-3">Message</label>
                    <textarea id="message" name="message" rows="5" class="w-full bg-oto-gray px-4 py-3 rounded text-sm focus:outline-none resize-none"></textarea>
                </div>
                <div class="flex flex-col items-center">
                    <button type="submit" class="btn btn-primary btn-lg w-full md:w-auto">Submit Inquiry</button>
                    <p class="text-[10px] text-oto-gray-text mt-6 uppercase tracking-widest">Typical response time: Within 24 hours</p>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
