@extends('layouts.app')

@section('title', 'Profil - A2N SHOES')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">Profil Saya</h1>
        <p class="text-sm text-slate-500">Kelola informasi akun Anda</p>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="flex flex-col items-center gap-4">
                <div class="relative">
                    @if($user->photo)
                        <img src="{{ asset($user->photo) }}" alt="Foto Profil" class="h-32 w-32 rounded-full object-cover" />
                    @else
                        <div class="flex h-32 w-32 items-center justify-center rounded-full bg-slate-200 text-4xl font-semibold text-slate-500">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <label class="cursor-pointer rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                        Ganti Foto
                        <input type="file" name="photo" class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" />
                    </label>
                    @error('photo')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500" />
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Alamat</label>
                <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap Anda" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Simpan Perubahan</button>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Batal</a>
            </div>
        </form>
    </div>

    <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Alamat Tersimpan</h2>
                <p class="text-sm text-slate-500">Kelola alamat utama dan alamat lain untuk checkout.</p>
            </div>
        </div>

        @if($user->addresses->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-4 text-slate-600">
                Belum ada alamat tersimpan. Tambahkan alamat baru di bawah.
            </div>
        @else
            <div class="space-y-4">
                @foreach($user->addresses as $address)
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-slate-900">{{ $address->label ?: 'Alamat ' . $loop->iteration }}</p>
                                    @if($address->is_default)
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">Utama</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-slate-600">{{ $address->address }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @unless($address->is_default)
                                    <form method="POST" action="{{ route('profile.address.default', $address) }}">
                                        @csrf
                                        <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-700">Jadikan Utama</button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('profile.address.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full bg-rose-100 px-4 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-200">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-slate-900">Tambah Alamat Baru</h2>
        <form method="POST" action="{{ route('profile.address.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Label alamat</label>
                <input type="text" name="label" value="{{ old('label') }}" placeholder="Contoh: Rumah, Kantor" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Alamat lengkap</label>
                <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap Anda" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700">{{ old('address') }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_default" value="1" class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900" />
                    Jadikan alamat utama
                </label>
            </div>
            <button type="submit" class="rounded-full bg-amber-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-400">Simpan Alamat</button>
        </form>
    </div>
</div>
@endsection