@extends('layouts.app')

@section('title', 'Keranjang - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Keranjang Belanja</h1>
            <p class="text-sm text-slate-500">Periksa item yang ingin Anda beli sebelum checkout.</p>
        </div>
    </div>

    @if(count($items) === 0)
        <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
            Keranjang Anda masih kosong. Kembali ke <a href="{{ route('home') }}" class="font-semibold text-slate-900">beranda</a> untuk memilih sepatu.
        </div>
    @else
        <div class="space-y-6">
            @foreach($items as $item)
                <div class="grid gap-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:grid-cols-[1fr_240px] lg:grid-cols-[1.5fr_240px]">
                    <div class="flex gap-4">
                        <img src="{{ $item['shoe']->image }}" alt="{{ $item['shoe']->name }}" class="h-32 w-32 rounded-3xl object-cover" />
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">{{ $item['shoe']->name }}</h2>
                            <p class="mt-2 text-sm text-slate-600">{{ $item['shoe']->brand }} · {{ $item['shoe']->type }}</p>
                            @if($item['variant'])
                                <p class="mt-2 text-sm text-slate-600">Varian: {{ $item['variant']->name }}</p>
                            @endif
                            @if($item['size'])
                                <p class="mt-2 text-sm text-slate-600">Ukuran: {{ $item['size'] }}</p>
                            @endif
                            <p class="mt-3 text-sm text-slate-700">Rp {{ number_format($item['subtotal'] / $item['quantity'], 0, ',', '.') }} x {{ $item['quantity'] }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @php
                            $availableStock = $item['variant'] ? $item['variant']->stock : $item['shoe']->stock;
                            $itemName = $item['variant'] ? $item['variant']->name . ' (' . $item['shoe']->name . ')' : $item['shoe']->name;
                        @endphp
                        <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="key" value="{{ $item['shoe']->id }}|{{ $item['variant']?->id ?? 'default' }}|{{ $item['size'] ?? '' }}" />
                            <input type="number" name="quantity" min="1" max="{{ $availableStock }}" value="{{ $item['quantity'] }}" class="w-20 rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-slate-900 outline-none" />
                            <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Perbarui</button>
                        </form>
                        <div class="text-xs text-slate-500">
                            Stok tersedia: {{ $availableStock }}
                        </div>
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                        <form method="POST" action="{{ route('cart.remove') }}">
                            @csrf
                            <input type="hidden" name="key" value="{{ $item['shoe']->id }}|{{ $item['variant']?->id ?? 'default' }}|{{ $item['size'] ?? '' }}" />
                            <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-500">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.28em] text-slate-500">Total Pesanan</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</p>
                    </div>
                    <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 md:grid-cols-2">
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="Nomor telepon" required class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Pilih alamat tersimpan</label>
                                <select name="address_id" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">
                                    <option value="">Pilih alamat atau ketik sendiri</option>
                                    @foreach(auth()->user()->addresses as $address)
                                        <option value="{{ $address->id }}" {{ old('address_id') == $address->id ? 'selected' : '' }}>
                                            {{ $address->label ?: 'Alamat tersimpan ' . $loop->iteration }} {{ $address->is_default ? '(Utama)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-sm text-slate-500">Pilih alamat yang sudah tersimpan atau isi alamat baru di bawah.</p>
                            </div>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Alamat pengiriman</label>
                            <textarea name="shipping_address" rows="3" placeholder="Alamat pengiriman" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Metode Pembayaran</label>
                            <select name="payment_method" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" onchange="toggleBankDetails(this.value)">
                                <option value="">Pilih metode pembayaran</option>
                                <option value="bca">Bank BCA - Virtual Account 3901082217662664</option>
                                <option value="mandiri">Bank Mandiri - Virtual Account 8900123456789</option>
                                <option value="bni">Bank BNI - Virtual Account 1234567890</option>
                                <option value="bri">Bank BRI - Virtual Account 5678901234567</option>
                                <option value="qris">QRIS</option>
                            </select>
                            <p class="mt-2 text-sm text-slate-500">Pilih bank untuk transfer virtual account atau QRIS.</p>
                        </div>
                        <textarea name="notes" rows="3" placeholder="Catatan tambahan (opsional)" class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700"></textarea>
                        <button type="submit" class="w-full rounded-full bg-amber-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-400">Checkout Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
