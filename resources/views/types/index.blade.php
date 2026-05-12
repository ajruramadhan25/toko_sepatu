@extends('layouts.app')

@section('title', 'Kelola Tipe Sepatu - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Kelola Tipe Sepatu</h1>
            <p class="text-sm text-slate-500">Tambahkan tipe baru atau hapus tipe yang tidak diperlukan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('types.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-4 md:grid-cols-[1fr_auto]">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Tipe</label>
                <input type="text" name="name" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
                @error('name')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Tambah Tipe</button>
        </div>
    </form>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-xl font-semibold text-slate-900">Daftar Tipe Sepatu</h2>
        <div class="space-y-3">
            @foreach($types as $type)
                <div class="flex items-center justify-between rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <span class="text-slate-700">{{ $type->name }}</span>
                    <form method="POST" action="{{ route('types.destroy', $type) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-500">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
