@extends('admin.layout')
@section('title', 'Kategori Mobil')
@section('page-title', 'Kategori Mobil')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $carCategories->count() }} kategori mobil</p>
    <a href="{{ route('admin.car-categories.create') }}" class="bg-oto-red hover:bg-oto-red-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        + Tambah Kategori Mobil
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($carCategories as $car)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden group">
            <div class="aspect-video bg-gray-100 overflow-hidden">
                @if($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                @endif
            </div>
            <div class="p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $car->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $car->products_count }} produk</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                    <a href="{{ route('admin.car-categories.edit', $car) }}" class="text-xs text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.car-categories.destroy', $car) }}" method="POST" onsubmit="return confirm('Hapus kategori mobil ini?')" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-8 text-gray-400 text-sm">Belum ada kategori mobil.</div>
    @endforelse
</div>
@endsection
