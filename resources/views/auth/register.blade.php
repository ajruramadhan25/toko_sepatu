@extends('layouts.app')

@section('title', 'Daftar - A2N SHOES')

@section('content')
<div class="mx-auto max-w-lg rounded-3xl border border-slate-200 bg-white p-10 shadow-xl">
    <div class="flex justify-center mb-6">
        <img src="{{ asset('assets/a2n-logo.png') }}" alt="A2N Shoes Logo" class="h-16 w-16 object-contain" />
    </div>
    <h1 class="mb-6 text-3xl font-semibold text-slate-900">Buat akun baru</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            @error('name')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            @error('email')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            @error('password')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi password</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
        </div>
        <button type="submit" class="w-full rounded-2xl bg-slate-900 px-5 py-3 text-white transition hover:bg-slate-700">Daftar</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-slate-900">Masuk</a></p>
</div>
@endsection
