@extends('layouts.app')

@section('title', 'Pesanan - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Daftar Pesanan</h1>
            <p class="text-sm text-slate-500">Lihat status pesanan Anda atau kelola pesanan jika Anda admin/karyawan.</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
            Belum ada pesanan untuk ditampilkan.
        </div>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Pesanan #{{ $order->id }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $order->created_at->format('d M Y') }}</h2>
                        </div>
                        <div class="flex flex-wrap gap-3 text-sm">
                            <span class="rounded-full bg-slate-100 px-3 py-2 text-slate-700">{{ ucfirst($order->status) }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-2 text-slate-700">Total Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            @if(auth()->user()->role !== 'customer')
                                <span class="rounded-full bg-slate-100 px-3 py-2 text-slate-700">Pembeli: {{ $order->user->name }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 lg:grid-cols-[1fr_260px]">
                        <div class="space-y-3 text-sm text-slate-600">
                            <p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
                            <p><strong>Metode Pembayaran:</strong> {{ $order->payment_method_label }}</p>
                            @if($order->notes)
                                <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>
                        <div class="space-y-3">
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex w-full items-center justify-center rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Lihat detail</a>
                            @if(auth()->user()->role !== 'customer')
                                <form method="POST" action="{{ route('orders.status', $order) }}" class="space-y-3 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                                @csrf
                                <label class="block text-sm font-medium text-slate-700">Perbarui status</label>
                                <select name="status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                                    @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Simpan</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
