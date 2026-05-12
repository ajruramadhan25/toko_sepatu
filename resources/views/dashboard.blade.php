@extends('layouts.app')

@section('title', 'Dashboard - Toko Sepatu')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1.2fr_0.85fr]">
    <section class="space-y-6 rounded-3xl bg-white p-8 shadow-xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-slate-400">Halo, {{ auth()->user()->name }}</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Dashboard</h1>
            </div>
            <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Role: {{ auth()->user()->role }}</span>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Sepatu</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $stats['shoes'] }}</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Brand</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $stats['brands'] }}</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Tipe</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $stats['types'] }}</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Pelanggan</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $stats['customers'] }}</p>
            </article>
        </div>
    </section>

    <aside class="rounded-3xl bg-white p-8 shadow-xl">
        <h2 class="mb-4 text-xl font-semibold text-slate-900">Saran cepat</h2>
        <div class="space-y-4 text-sm leading-7 text-slate-600">
            <p>Gunakan menu Kelola Sepatu untuk menambah atau memperbarui daftar sepatu yang dijual.</p>
            <p>Periksa halaman Pesanan untuk melihat status dan update pengiriman.</p>
            <p>Bagi customer, halaman keranjang dapat langsung digunakan untuk checkout.</p>
        </div>
    </aside>
</div>
@endsection
