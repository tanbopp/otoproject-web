@extends('admin.layout')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-3xl">

    {{-- Validation errors summary --}}
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
            <p class="text-sm font-semibold text-red-700 mb-2">Ada kesalahan, mohon periksa kembali:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.products.update', $product) }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Informasi Produk --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="font-semibold text-gray-900">Informasi Produk</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Produk *</label>
                <input type="text" name="name"
                       value="{{ old('name', $product->name) }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none @error('name') border-red-400 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none resize-none">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga (Rp) *</label>
                <input type="number" name="price"
                       value="{{ old('price', $product->price) }}"
                       required min="0" step="1000"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none @error('price') border-red-400 @enderror">
                @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori *</label>
                    <select name="category_id" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none @error('category_id') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori Mobil</label>
                    <select name="car_category_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-oto-red/20 focus:border-oto-red outline-none">
                        <option value="">-- Semua Mobil --</option>
                        @foreach($carCategories as $car)
                            <option value="{{ $car->id }}"
                                {{ old('car_category_id', $product->car_category_id) == $car->id ? 'selected' : '' }}>
                                {{ $car->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-oto-red focus:ring-oto-red">
                <span class="text-sm text-gray-700">Aktif (tampil di Shop)</span>
            </label>
        </div>

        {{-- Foto Galeri --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            <div>
                <h2 class="font-semibold text-gray-900">Foto Produk (Galeri)</h2>
                <p class="text-sm text-gray-400 mt-0.5">Foto yang tampil di carousel produk. Maks. 25 foto. Hover gambar untuk menghapus.</p>
            </div>

            @if($product->galleryImages->count())
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                    @foreach($product->galleryImages as $img)
                        <div class="relative group aspect-square rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="" class="w-full h-full object-cover">
                            <form action="{{ route('admin.products.delete-image', $img) }}" method="POST"
                                  class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                                  onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus"
                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400">{{ $product->galleryImages->count() }}/25 foto tersimpan.</p>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tambah Foto Baru (Opsional)</label>
                <input type="file" name="images[]" id="galleryInput"
                       multiple accept="image/jpeg,image/png,image/webp"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-oto-red/10 file:text-oto-red hover:file:bg-oto-red/20 file:cursor-pointer">
                @error('images') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <div id="galleryPreview" class="grid grid-cols-4 sm:grid-cols-6 gap-3 mt-3"></div>
            </div>
        </div>

        {{-- Banner Panjang --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            <div>
                <h2 class="font-semibold text-gray-900">Banner Panjang Produk</h2>
                <p class="text-sm text-gray-400 mt-0.5">Tersusun vertikal di halaman detail produk. Maks. 25 gambar. Hover untuk menghapus.</p>
            </div>

            @if($product->bannerImages->count())
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                    @foreach($product->bannerImages as $img)
                        <div class="relative group aspect-square rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="" class="w-full h-full object-cover">
                            <form action="{{ route('admin.products.delete-image', $img) }}" method="POST"
                                  class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                                  onsubmit="return confirm('Hapus gambar banner ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus"
                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400">{{ $product->bannerImages->count() }}/25 gambar tersimpan.</p>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tambah Gambar Banner Baru (Opsional)</label>
                <input type="file" name="banner_images[]" id="bannerInput"
                       multiple accept="image/jpeg,image/png,image/webp"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 file:cursor-pointer">
                @error('banner_images') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('banner_images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <div id="bannerPreview" class="grid grid-cols-4 sm:grid-cols-6 gap-3 mt-3"></div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex items-center gap-3 pb-8">
            <button type="submit"
                    class="bg-oto-red hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-lg text-sm transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}"
               class="text-sm text-gray-500 hover:text-gray-700 px-4 py-3">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function filePreview(inputId, previewId) {
        document.getElementById(inputId)?.addEventListener('change', function () {
            const container = document.getElementById(previewId);
            container.innerHTML = '';
            [...this.files].slice(0, 25).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'aspect-square rounded-lg overflow-hidden bg-gray-100 ring-2 ring-offset-1 ring-blue-300';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="">`;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    }
    filePreview('galleryInput', 'galleryPreview');
    filePreview('bannerInput', 'bannerPreview');
</script>
@endpush
@endsection
