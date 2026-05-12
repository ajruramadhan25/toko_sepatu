@extends('layouts.app')

@section('title', isset($shoe->id) ? 'Edit Sepatu' : 'Tambah Sepatu')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-10 shadow-xl">
    <div class="mb-8">
        <h1 class="text-3xl font-semibold text-slate-900">{{ isset($shoe->id) ? 'Edit Sepatu' : 'Tambah Sepatu Baru' }}</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola detail produk untuk tampil di katalog.</p>
    </div>

    <form method="POST" action="{{ isset($shoe->id) ? route('shoes.update', $shoe) : route('shoes.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($shoe->id))
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Sepatu</label>
                <input type="text" name="name" value="{{ old('name', $shoe->name) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                @error('name')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            @php
                $selectedBrand = old('brand', $shoe->brand);
                $selectedType = old('type', $shoe->type);
                $brandIsNew = $selectedBrand && ! in_array($selectedBrand, $brands->toArray());
                $typeIsNew = $selectedType && ! in_array($selectedType, $types->toArray());
            @endphp
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Brand</label>
                <input type="hidden" name="brand" id="brand-hidden" value="{{ $selectedBrand }}" />
                <select id="brand-select" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                    <option value="">Pilih brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ ! $brandIsNew && $selectedBrand === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                    <option value="__new__" {{ $brandIsNew ? 'selected' : '' }}>Tambah brand baru</option>
                </select>
                <input type="text" id="brand-new" class="mt-3 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700 {{ $brandIsNew ? '' : 'hidden' }}" placeholder="Masukkan brand baru" value="{{ $brandIsNew ? $selectedBrand : '' }}" />
                <p class="mt-2 text-sm text-slate-500">Pilih brand dari daftar, atau pilih "Tambah brand baru" untuk menambah yang belum ada.</p>
                @error('brand')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tipe</label>
                <input type="hidden" name="type" id="type-hidden" value="{{ $selectedType }}" />
                <select id="type-select" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                    <option value="">Pilih tipe</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ ! $typeIsNew && $selectedType === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                    <option value="__new__" {{ $typeIsNew ? 'selected' : '' }}>Tambah tipe baru</option>
                </select>
                <input type="text" id="type-new" class="mt-3 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700 {{ $typeIsNew ? '' : 'hidden' }}" placeholder="Masukkan tipe baru" value="{{ $typeIsNew ? $selectedType : '' }}" />
                <p class="mt-2 text-sm text-slate-500">Pilih tipe dari daftar, atau pilih "Tambah tipe baru" untuk menambah yang belum ada.</p>
                @error('type')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Harga</label>
                <input type="number" name="price" value="{{ old('price', $shoe->price) }}" min="0" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                @error('price')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $shoe->stock) }}" min="0" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                @error('stock')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="lg:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">Unggah Gambar</label>
                <input type="file" name="image_file" accept="image/*" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                @error('image_file')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                @if($shoe->image)
                    <p class="mt-2 text-sm text-slate-500">Gambar saat ini: <span class="font-semibold">{{ $shoe->image }}</span></p>
                @endif
            </div>
            <div class="lg:col-span-2 rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <div class="grid gap-4 lg:grid-cols-[1fr_280px] lg:items-end">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Ukuran Produk</p>
                        <p class="text-sm text-slate-600">Masukkan semua ukuran yang tersedia untuk produk ini.</p>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Ukuran</label>
                        <input type="text" name="sizes" value="{{ old('sizes', $shoe->sizes) }}" placeholder="Contoh: 38, 39, 40" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                        @error('sizes')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <div class="mb-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Varian Produk</p>
                        <p class="text-sm text-slate-600">Varian bersifat opsional: cukup tambahkan jika produk punya warna atau tipe harga berbeda.</p>
                    </div>
                    <button type="button" id="toggle-variant-section" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Tambah Varian</button>
                </div>
                @php
                    $variantNames = old('variant_name', $shoe->variants->pluck('name')->toArray());
                    $variantPrices = old('variant_price', $shoe->variants->pluck('price')->toArray());
                    $variantStocks = old('variant_stock', $shoe->variants->pluck('stock')->toArray());
                    $variantImages = $shoe->variants->pluck('image')->toArray();
                    $hasVariantValues = count(array_filter($variantNames)) > 0 || $shoe->variants->isNotEmpty();
                @endphp
                <div id="variant-fields" class="space-y-4 {{ $hasVariantValues ? '' : 'hidden' }}">
                    @for($index = 0; $index < max(3, count($variantNames)); $index++)
                        <div class="grid gap-4 lg:grid-cols-4 items-end rounded-3xl border border-slate-200 bg-white p-4">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Varian</label>
                                <input type="text" name="variant_name[]" value="{{ $variantNames[$index] ?? '' }}" placeholder="Misal: Hitam, Minyak" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Harga Varian</label>
                                <input type="number" name="variant_price[]" value="{{ $variantPrices[$index] ?? '' }}" min="0" placeholder="Jika kosong pakai harga utama" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Stok Varian</label>
                                <input type="number" name="variant_stock[]" value="{{ $variantStocks[$index] ?? '' }}" min="0" placeholder="Stok" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Gambar Varian</label>
                                <input type="file" name="variant_image[]" accept="image/*" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                                @if(! empty($variantImages[$index]))
                                    <img src="{{ $variantImages[$index] }}" alt="Varian {{ $variantNames[$index] ?? 'gambar' }}" class="mt-3 h-24 w-full rounded-2xl object-cover" />
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
                <p class="mt-2 text-sm text-slate-500">Jika produk tidak punya varian, biarkan bagian ini kosong. Ukuran ditentukan di atas.</p>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const toggle = document.getElementById('toggle-variant-section');
                        const variantFields = document.getElementById('variant-fields');
                        const brandSelect = document.getElementById('brand-select');
                        const brandHidden = document.getElementById('brand-hidden');
                        const brandNew = document.getElementById('brand-new');
                        const typeSelect = document.getElementById('type-select');
                        const typeHidden = document.getElementById('type-hidden');
                        const typeNew = document.getElementById('type-new');

                        if (toggle && variantFields) {
                            toggle.addEventListener('click', function () {
                                variantFields.classList.toggle('hidden');
                                toggle.textContent = variantFields.classList.contains('hidden') ? 'Tambah Varian' : 'Sembunyikan Varian';
                            });
                        }

                        const updateBrand = function () {
                            if (!brandSelect || !brandHidden || !brandNew) {
                                return;
                            }

                            if (brandSelect.value === '__new__') {
                                brandNew.classList.remove('hidden');
                                brandHidden.value = brandNew.value.trim();
                            } else {
                                brandNew.classList.add('hidden');
                                brandHidden.value = brandSelect.value;
                            }
                        };

                        const updateType = function () {
                            if (!typeSelect || !typeHidden || !typeNew) {
                                return;
                            }

                            if (typeSelect.value === '__new__') {
                                typeNew.classList.remove('hidden');
                                typeHidden.value = typeNew.value.trim();
                            } else {
                                typeNew.classList.add('hidden');
                                typeHidden.value = typeSelect.value;
                            }
                        };

                        if (brandSelect) {
                            brandSelect.addEventListener('change', updateBrand);
                        }

                        if (brandNew) {
                            brandNew.addEventListener('input', updateBrand);
                        }

                        if (typeSelect) {
                            typeSelect.addEventListener('change', updateType);
                        }

                        if (typeNew) {
                            typeNew.addEventListener('input', updateType);
                        }

                        updateBrand();
                        updateType();
                    });
                </script>
            </div>
            <div class="lg:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea name="description" rows="5" required class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">{{ old('description', $shoe->description) }}</textarea>
                @error('description')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Simpan Sepatu</button>
    </form>
</div>
@endsection
