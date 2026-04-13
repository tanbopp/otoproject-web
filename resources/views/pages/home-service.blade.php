@extends('layouts.app')

@section('title', 'Home Service — Otoproject')

@section('content')

{{-- Hero Section --}}
<section class="relative h-[60vh] min-h-[400px] overflow-hidden bg-neutral-900">
    <div class="absolute inset-0">
        <img src="{{ asset('images/home-service.png') }}" 
             alt="Otoproject Home Service" 
             class="w-full h-full object-cover opacity-60">
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 h-full flex flex-col items-center justify-center text-center">
        <h1 class="text-4xl md:text-6xl font-bold text-white tracking-tight mb-6">Home Service</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl font-medium">
            Layanan pemasangan aksesoris profesional langsung di rumah atau kantor Anda.
        </p>
    </div>
</section>

{{-- Content --}}
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-neutral-800 mb-8">Kenyamanan Maksimal untuk Konsumen Loyal</h2>
        <p class="text-lg text-neutral-600 leading-relaxed mb-12">
            Kami memahami kesibukan Anda. Itulah sebabnya Otoproject menghadirkan layanan Home Service, di mana tim teknisi ahli kami akan mendatangi lokasi Anda untuk melakukan instalasi aksesoris dengan standar kualitas yang sama seperti di Garage kami.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div class="p-6 bg-neutral-50 rounded-xl">
                <h3 class="font-bold text-neutral-800 mb-3 text-lg">Hemat Waktu</h3>
                <p class="text-sm text-neutral-600">Tidak perlu mengantre atau menembus kemacetan. Kami yang datang ke tempat Anda.</p>
            </div>
            <div class="p-6 bg-neutral-50 rounded-xl">
                <h3 class="font-bold text-neutral-800 mb-3 text-lg">Teknisi Ahli</h3>
                <p class="text-sm text-neutral-600">Seluruh tim kami adalah profesional yang terlatih dengan standar pemasangan presisi.</p>
            </div>
            <div class="p-6 bg-neutral-50 rounded-xl">
                <h3 class="font-bold text-neutral-800 mb-3 text-lg">Bergaransi</h3>
                <p class="text-sm text-neutral-600">Layanan jasa pasang kami tetap dilengkapi dengan jaminan kualitas dan garansi resmi.</p>
            </div>
        </div>

        <div class="mt-16">
            <a href="https://wa.me/6281234567890?text=Halo, saya ingin memesan layanan Home Service" target="_blank" class="btn btn-primary btn-lg">
                Pesan Home Service Sekarang
            </a>
        </div>
    </div>
</section>

@endsection
