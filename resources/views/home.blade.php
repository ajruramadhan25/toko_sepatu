@extends('layouts.app')

@section('title', $pageTitle ?? 'A2N SHOES - Beranda')

@section('content')
<div class="space-y-10">
    <section class="rounded-3xl bg-slate-950 py-16 px-8 text-white shadow-xl">
        <div class="max-w-2xl">
            <p class="mb-3 text-sm uppercase tracking-[0.3em] text-slate-400">A2N SHOES</p>
            <h1 class="mb-4 text-4xl font-semibold leading-tight">Belanja sepatu modern dengan pengalaman yang seru dan profesional.</h1>
            <p class="mb-8 max-w-xl text-slate-300">Temukan koleksi sepatu sneakers, lifestyle, dan olahraga yang dirancang dengan gaya kontemporer, nyaman, dan mudah diakses untuk semua kebutuhan.</p>
            <div class="flex flex-wrap gap-3">
                @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-300/30 transition hover:bg-amber-300">Masuk sekarang</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-transparent px-6 py-3 text-sm font-semibold text-white transition hover:border-white/70">Buat akun</a>
                @endguest
                @auth
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-full bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-300/30 transition hover:bg-amber-300">Jelajahi koleksi</a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-transparent px-6 py-3 text-sm font-semibold text-white transition hover:border-white/70">Dashboard</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="rounded-3xl bg-white p-8 shadow-xl">
        <form method="GET" action="{{ request()->routeIs('categories.index') ? route('categories.index') : route('home') }}" class="grid gap-4 lg:grid-cols-[1fr_auto]">
            <div>
                <label for="q" class="mb-2 block text-sm font-medium text-slate-700">Cari sepatu</label>
                <input id="q" name="q" value="{{ old('q', $query ?? '') }}" placeholder="Cari berdasarkan nama, brand, atau tipe" class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            </div>
            <button type="submit" class="h-full rounded-3xl bg-slate-900 px-6 py-4 text-sm font-semibold text-white transition hover:bg-slate-700">Cari</button>
        </form>
    </section>

    <section class="rounded-3xl bg-white p-8 shadow-xl">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold">Filter Kategori</h2>
                <p class="text-sm text-slate-600">Telusuri sepatu berdasarkan brand, tipe, atau hasil pencarian.</p>
            </div>
            @if(!empty($selectedBrand) || !empty($selectedType))
                <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-slate-900 transition hover:text-slate-600">Reset filter</a>
            @endif
        </div>

        <form method="GET" action="{{ request()->routeIs('categories.index') ? route('categories.index') : route('home') }}" class="mt-6 grid gap-4 md:grid-cols-2">
            <div>
                <label for="brand" class="mb-2 block text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Brand</label>
                <select id="brand" name="brand" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ $selectedBrand === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" class="mb-2 block text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Tipe</label>
                <select id="type" name="type" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                    <option value="">Semua Tipe</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ $selectedType === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="q" value="{{ old('q', $query ?? '') }}" />
        </form>
    </section>

    <section class="space-y-6">
        <div class="rounded-3xl bg-white p-8 shadow-xl">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="mb-2 text-xl font-semibold">Hasil Pencarian</h2>
                    <p class="text-sm text-slate-600">{{ isset($query) ? 'Menampilkan hasil untuk: '.e($query) : 'Lihat sepatu populer dan terbaru.' }}</p>
                </div>
                <span class="rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-700">{{ $shoes->count() }} produk</span>
            </div>
        </div>
        @if($shoes->isEmpty())
            <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
                Tidak ditemukan sepatu yang cocok. Coba kata kunci lain.
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach($shoes as $shoe)
                    <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <img src="{{ $shoe->image }}" alt="{{ $shoe->name }}" class="mb-4 h-52 w-full rounded-3xl object-cover" />
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">{{ $shoe->brand }}</p>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $shoe->name }}</h3>
                            </div>
                            <p class="text-lg font-semibold text-amber-500">Rp {{ number_format($shoe->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="mb-5 text-sm leading-6 text-slate-600">{{ str($shoe->description)->limit(110) }}</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('shoes.show', $shoe) }}" class="inline-flex items-center rounded-full border border-slate-300 bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Lihat detail</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
