@extends('admin.layout')
@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="max-w-lg">
    <form method="POST"
          action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kategori *</label>
                <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Kategori</label>
                @if(isset($category) && $category->image)
                    <div class="w-32 h-32 rounded-lg overflow-hidden bg-gray-100 mb-3">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-oto-red/10 file:text-oto-red hover:file:bg-oto-red/20 file:cursor-pointer">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-oto-red hover:bg-oto-red-dark text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                {{ isset($category) ? 'Simpan' : 'Tambah Kategori' }}
            </button>
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Batal</a>
        </div>
    </form>
</div>
@endsection
