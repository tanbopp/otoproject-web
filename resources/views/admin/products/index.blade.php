@extends('admin.layout')
@section('title', 'Produk')
@section('page-title', 'Produk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-neutral-400">{{ $products->total() }} produk</p>
    @push('action')
    <a href="{{ route('admin.products.create') }}" class="bg-oto-red hover:bg-oto-red-dark text-white text-sm font-medium px-4 py-2 rounded min-w-36 text-center flex items-center justify-center transition">
        + Upload
    </a>
    @endpush
</div>

<div class="bg-neutral-900 border border-neutral-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-neutral-700/60 border-b border-neutral-700">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-neutral-400">Produk</th>
                    <th class="text-left px-5 py-3 font-medium text-neutral-400">Kategori</th>
                    <th class="text-left px-5 py-3 font-medium text-neutral-400">Mobil</th>
                    <th class="text-left px-5 py-3 font-medium text-neutral-400">Harga</th>
                    <th class="text-left px-5 py-3 font-medium text-neutral-400">Status</th>
                    <th class="text-right px-5 py-3 font-medium text-neutral-400">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($products as $product)
                    <tr class="hover:bg-neutral-800/50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-neutral-100 overflow-hidden flex-shrink-0">
                                    @if($product->galleryImages->first())
                                        <img src="{{ asset('storage/' . $product->galleryImages->first()->image) }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <span class="font-medium text-neutral-100 truncate max-w-[200px]">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-neutral-100">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-neutral-100">{{ $product->carCategory->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-neutral-100 font-medium">{{ $product->formatted_price }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center">
                                <div class="w-2.5 h-2.5 rounded-full mr-2.5 {{ $product->is_active ? 'bg-green-600' : 'bg-neutral-500' }}"></div>
                                <span class="text-neutral-100">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-neutral-400 hover:text-blue-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-neutral-400 hover:text-red-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-neutral-400">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="px-5 py-4 border-t border-neutral-200">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
