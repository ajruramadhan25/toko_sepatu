@extends('layouts.app')

@section('title', $shoe->name . ' - A2N SHOES')

@section('content')
<div class="grid gap-10 lg:grid-cols-[0.9fr_0.7fr]">
    <section class="rounded-3xl bg-white p-8 shadow-xl">
        <img src="{{ $shoe->image }}" alt="{{ $shoe->name }}" class="mb-8 w-full rounded-3xl object-cover" style="height: 440px;" />
        <div class="mb-6 flex flex-wrap items-center gap-4 text-slate-600">
            <a href="{{ route('categories.index', ['brand' => $shoe->brand]) }}" class="rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-xs uppercase tracking-[0.3em] hover:bg-slate-200">{{ $shoe->brand }}</a>
            <a href="{{ route('categories.index', ['type' => $shoe->type]) }}" class="rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-xs uppercase tracking-[0.3em] hover:bg-slate-200">{{ $shoe->type }}</a>
        </div>
        <h1 class="mb-4 text-4xl font-semibold text-slate-900">{{ $shoe->name }}</h1>
        <p class="mb-6 text-lg leading-8 text-slate-700">{{ $shoe->description }}</p>
        <div class="flex flex-wrap items-center gap-4">
            <span class="text-3xl font-semibold text-amber-500">Rp {{ number_format($shoe->price, 0, ',', '.') }}</span>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">Stok {{ $shoe->stock }}</span>
        </div>
    </section>

    <aside class="space-y-6 rounded-3xl bg-white p-8 shadow-xl">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Harga</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">Rp {{ number_format($shoe->price, 0, ',', '.') }}</p>
        </div>
        @auth
            <form method="POST" action="{{ route('cart.add', $shoe) }}" class="space-y-4" id="add-to-cart-form">
                @csrf
                @if($shoe->variants->isNotEmpty())
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Pilih Varian <span class="text-rose-500">*</span></label>
                        <select id="variant-select" name="variant_id" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                            <option value="">Pilih Varian</option>
                            @foreach($shoe->variants as $variant)
                                <option value="{{ $variant->id }}" data-sizes='@json($variant->sizes->pluck("size"))' {{ $variant->stock <= 0 ? 'disabled' : '' }}>
                                    {{ $variant->name }} — Rp {{ number_format($variant->price, 0, ',', '.') }} (Stok: {{ $variant->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($shoe->variants->isNotEmpty() || $shoe->sizes)
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Pilih Ukuran <span class="text-rose-500">*</span></label>
                        <select id="size-select" name="size" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                            <option value="">Pilih Ukuran</option>
                        </select>
                    </div>
                @endif

                <button id="add-to-cart-btn" type="submit" class="w-full rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 {{ $shoe->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $shoe->stock <= 0 ? 'disabled' : '' }}>Tambah ke Keranjang</button>
            </form>
            @if($shoe->variants->isNotEmpty() || $shoe->sizes)
                @php
                    $variantData = $shoe->variants->map(function ($variant) {
                        return [
                            'id' => $variant->id,
                            'sizes' => $variant->sizes->pluck('size')->toArray(),
                            'stock' => $variant->stock,
                        ];
                    })->toArray();
                    $globalSizes = $shoe->sizes ? array_values(array_filter(array_map('trim', explode(',', $shoe->sizes)))) : [];
                @endphp
                <script>
                    const variants = @json($variantData);
                    const globalSizes = @json($globalSizes);
                    const variantSelect = document.getElementById('variant-select');
                    const sizeSelect = document.getElementById('size-select');
                    const addToCartBtn = document.getElementById('add-to-cart-btn');
                    const form = document.getElementById('add-to-cart-form');

                    function buildSizes() {
                        const selectedId = variantSelect ? Number(variantSelect.value) : null;
                        const selected = variantSelect ? variants.find(v => v.id === selectedId) : null;
                        const sizes = globalSizes.length ? globalSizes : (selected ? selected.sizes : []);

                        sizeSelect.innerHTML = '<option value="">Pilih Ukuran</option>';
                        sizes.forEach(size => {
                            const option = document.createElement('option');
                            option.value = size;
                            option.textContent = size;
                            sizeSelect.appendChild(option);
                        });
                    }

                    function updateButtonState() {
                        const selectedId = variantSelect ? Number(variantSelect.value) : null;
                        let hasStock = {{ $shoe->stock }};

                        if (selectedId) {
                            const selected = variants.find(v => v.id === selectedId);
                            hasStock = selected ? selected.stock : 0;
                        }

                        if (hasStock <= 0) {
                            addToCartBtn.disabled = true;
                            addToCartBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            addToCartBtn.textContent = 'Stok Habis';
                        } else {
                            addToCartBtn.disabled = false;
                            addToCartBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            addToCartBtn.textContent = 'Tambah ke Keranjang';
                        }
                    }

                    // Form validation before submit
                    form.addEventListener('submit', function(e) {
                        const variantRequired = {{ $shoe->variants->isNotEmpty() ? 'true' : 'false' }};
                        const sizeRequired = {{ ($shoe->variants->isNotEmpty() || !empty($shoe->sizes)) ? 'true' : 'false' }};

                        if (variantRequired && !variantSelect.value) {
                            e.preventDefault();
                            alert('Silakan pilih varian terlebih dahulu!');
                            return false;
                        }

                        if (sizeRequired && !sizeSelect.value) {
                            e.preventDefault();
                            alert('Silakan pilih ukuran terlebih dahulu!');
                            return false;
                        }
                    });

                    if (variantSelect) {
                        variantSelect.addEventListener('change', function() {
                            buildSizes();
                            updateButtonState();
                        });
                    }
                    buildSizes();
                    updateButtonState();
                </script>
            @else
                <script>
                    const addToCartBtn = document.getElementById('add-to-cart-btn');
                    // Disable button if no stock
                    if ({{ $shoe->stock }} <= 0) {
                        addToCartBtn.disabled = true;
                        addToCartBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        addToCartBtn.textContent = 'Stok Habis';
                    }
                </script>
            @endif
        @else
            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-full bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-300">Login dulu untuk beli</a>
        @endauth
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-sm text-slate-600">
            <p>Detail produk khusus sepatu modern dengan bahan premium untuk kenyamanan seharian.</p>
        </div>
    </aside>
</div>
@endsection
