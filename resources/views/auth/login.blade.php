@extends('layouts.app')

@section('title', 'Masuk - A2N SHOES')

@section('content')
<div class="mx-auto max-w-lg rounded-3xl border border-slate-200 bg-white p-10 shadow-xl">
    <div class="flex justify-center mb-6">
        <img src="{{ asset('assets/a2n-logo.png') }}" alt="A2N Shoes Logo" class="h-16 w-16 object-contain" />
    </div>
    <h1 class="mb-6 text-3xl font-semibold text-slate-900">Masuk ke akun</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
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
        <div class="flex items-center justify-between text-sm text-slate-600">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900" />
                Ingat saya
            </label>
        </div>
        <button type="submit" class="w-full rounded-2xl bg-slate-900 px-5 py-3 text-white transition hover:bg-slate-700">Masuk</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-slate-900">Daftar sekarang</a></p>
</div>
@endsection
