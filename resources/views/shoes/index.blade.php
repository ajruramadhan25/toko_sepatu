@extends('layouts.app')

@section('title', 'Kelola Sepatu - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Kelola Sepatu</h1>
            <p class="text-sm text-slate-500">Tambahkan, edit, atau hapus koleksi sepatu Anda.</p>
        </div>
        <div class="flex flex-wrap gap-3 items-center">
            <a href="{{ route('shoes.create') }}" class="inline-flex items-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Tambah Sepatu Baru</a>
            <a href="{{ route('brands.index') }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Kelola Brand</a>
            <a href="{{ route('types.index') }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Kelola Tipe</a>
        </div>
    </div>

    <form method="GET" action="{{ route('shoes.admin.index') }}" class="rounded-3xl bg-white p-4 shadow-sm">
        <div class="flex gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berdasarkan nama, brand, atau tipe..." class="flex-1 rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-slate-700" />
            <button type="submit" class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Cari</button>
            @if(request('q'))
                <a href="{{ route('shoes.admin.index') }}" class="rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($shoes as $shoe)
            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <img src="{{ $shoe->image }}" alt="{{ $shoe->name }}" class="mb-4 h-48 w-full rounded-3xl object-cover" />
                <div class="mb-3">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-400">{{ $shoe->brand }} · {{ $shoe->type }}</p>
                    <h2 class="text-xl font-semibold text-slate-900">{{ $shoe->name }}</h2>
                </div>
                <div class="mb-4 flex items-center justify-between gap-3 text-sm text-slate-600">
                    <span>Stok {{ $shoe->stock }}</span>
                    <span>Rp {{ number_format($shoe->price, 0, ',', '.') }}</span>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('shoes.edit', $shoe) }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">Edit</a>
                    <form method="POST" action="{{ route('shoes.destroy', $shoe) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-500">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $shoes->links() }}
    </div>
</div>
@endsection
