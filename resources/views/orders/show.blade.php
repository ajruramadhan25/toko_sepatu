@extends('layouts.app')

@section('title', 'Detail Pesanan - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Pesanan #{{ $order->id }}</p>
            <h1 class="text-3xl font-semibold text-slate-900">Detail Pesanan</h1>
            <p class="text-sm text-slate-500">Ringkasan lengkap pesanan dan status pengiriman.</p>
        </div>
        <div class="flex gap-3">
            @if(strtolower($order->status) === 'completed')
                <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="rounded-full bg-emerald-100 px-5 py-3 text-sm font-semibold text-emerald-700 border border-emerald-200 transition hover:bg-emerald-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-2 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Struk
                </a>
            @endif
            <a href="{{ route('orders.index') }}" class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Kembali ke Pesanan</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <section class="space-y-6 rounded-3xl bg-white p-6 shadow-xl">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Informasi Pesanan</h2>
                    <p class="mt-3 text-xl font-semibold text-slate-900">#{{ $order->id }}</p>
                    <p class="text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="space-y-2">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Status</p>
                    <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">{{ ucfirst($order->status) }}</span>
                    @if(strtolower($order->status) === 'completed')
                        <div class="mt-4">
                            <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-5 py-3 text-sm font-semibold text-emerald-700 border border-emerald-200 shadow-sm transition hover:bg-emerald-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak Struk
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Alamat Pengiriman</p>
                    <p class="mt-3 text-sm text-slate-700">{{ $order->shipping_address }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Kontak</p>
                    <p class="mt-3 text-sm text-slate-700">{{ $order->customer_phone }}</p>
                    <p class="mt-3 text-sm text-slate-700"><strong>Metode Pembayaran:</strong> {{ $order->payment_method_label }}</p>
                    @if(in_array($order->payment_method, ['bca', 'mandiri', 'bni', 'bri']))
                        <div class="mt-4 rounded-3xl border border-slate-200 bg-white p-4">
                            <p class="mb-2 text-sm font-medium text-slate-700">Silakan transfer ke nomor virtual account berikut:</p>
                            @if($order->payment_method === 'bca')
                                <p class="text-lg font-bold text-slate-900">3901 0822 1766 2664</p>
                            @elseif($order->payment_method === 'mandiri')
                                <p class="text-lg font-bold text-slate-900">8900 1234 5678 9</p>
                            @elseif($order->payment_method === 'bni')
                                <p class="text-lg font-bold text-slate-900">1234 5678 90</p>
                            @elseif($order->payment_method === 'bri')
                                <p class="text-lg font-bold text-slate-900">5678 9012 3456 7</p>
                            @endif
                            <p class="mt-2 text-xs text-slate-500">Total yang harus dibayarkan: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                            <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-800">⚠️ Setelah melakukan transfer, silahkan kirim bukti pembayaran ke WhatsApp: <strong>0822-1772-664</strong></p>
                            </div>
                        </div>
                    @endif
                    @if($order->payment_method === 'qris')
                        <div class="mt-4 rounded-3xl border border-slate-200 bg-white p-4 text-center">
                            <p class="mb-4 text-sm font-medium text-slate-700">Scan QRIS di bawah ini untuk menyelesaikan pembayaran:</p>
                            <img src="{{ asset('qris.png') }}" alt="QRIS Pembayaran" class="mx-auto max-w-full rounded-3xl border border-slate-200" />
                            <p class="mt-2 text-xs text-slate-500">Total yang harus dibayarkan: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                            <div class="mt-4 rounded-3xl border border-amber-200 bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-800">⚠️ Setelah melakukan transfer, silahkan kirim bukti pembayaran ke WhatsApp: <strong>0822-1772-664</strong></p>
                            </div>
                        </div>
                    @endif
                    @if($order->notes)
                        <p class="mt-3 text-sm text-slate-700"><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Item Pesanan</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <img src="{{ $item->shoe->image }}" alt="{{ $item->shoe->name }}" class="h-20 w-20 rounded-3xl object-cover" />
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">{{ $item->shoe->name }}</h3>
                                    <p class="text-sm text-slate-600">{{ $item->shoe->brand }} • {{ $item->shoe->type }}</p>
                                    @if($item->variant_name)
                                        <p class="text-sm text-slate-600">Varian: {{ $item->variant_name }}</p>
                                    @endif
                                    @if($item->variant_size)
                                        <p class="text-sm text-slate-600">Ukuran: {{ $item->variant_size }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600">
                                <span>Jumlah: {{ $item->quantity }}</span>
                                <span>Harga satuan: Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="font-semibold text-slate-900">Subtotal: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="space-y-6 rounded-3xl bg-white p-6 shadow-xl">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Ringkasan Biaya</p>
                <div class="mt-6 space-y-3 text-sm text-slate-700">
                    <div class="flex items-center justify-between">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Biaya pengiriman</span>
                        <span>Gratis</span>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-4 text-base font-semibold text-slate-900">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
            @if(auth()->user()->role !== 'customer')
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-sm text-slate-600">
                    <p><strong>Pembeli:</strong> {{ $order->user->name }}</p>
                    <p class="mt-2"><strong>Email:</strong> {{ $order->user->email }}</p>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
