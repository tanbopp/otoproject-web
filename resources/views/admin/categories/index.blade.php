@extends('admin.layout')
@section('title', 'Kategori Produk')
@section('page-title', 'Kategori Produk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">{{ $categories->count() }} kategori</p>
    <a href="{{ route('admin.categories.create') }}" class="bg-oto-red hover:bg-oto-red-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        + Tambah Kategori
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($categories as $category)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden group">
            <div class="aspect-video bg-gray-100 overflow-hidden">
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>
            <div class="p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $category->products_count }} produk</p>
                    </div>
                    @if($category->is_protected)
                        <span class="text-xs px-2 py-1 rounded-full bg-amber-50 text-amber-700">Utama</span>
                    @endif
                </div>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs text-blue-600 hover:underline">Edit</a>
                    @unless($category->is_protected)
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    @endunless
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-8 text-gray-400 text-sm">Belum ada kategori.</div>
    @endforelse
</div>
@endsection
