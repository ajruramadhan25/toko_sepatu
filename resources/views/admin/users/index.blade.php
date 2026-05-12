@extends('layouts.app')

@section('title', 'Kelola Akun - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Kelola Akun</h1>
            <p class="text-sm text-slate-500">Kelola akun pengguna (nonaktifkan atau hapus)</p>
        </div>
        <a href="{{ route('users.create') }}" class="rounded-full bg-amber-500 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-amber-600 transition">+ Tambah Akun</a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    @if($users->isEmpty())
        <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-600 shadow-sm">
            Tidak ada akun pengguna.
        </div>
    @else
        <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-medium">Akun</th>
                        <th class="px-6 py-4 font-medium">Role</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($user->photo)
                                        <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="h-8 w-8 min-w-[32px] max-w-[32px] rounded-full object-cover border border-slate-200" />
                                    @else
                                        <div class="flex h-8 w-8 min-w-[32px] items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600 border border-slate-200">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="overflow-hidden">
                                        <p class="truncate font-medium text-slate-900">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-medium
                                    @if($user->role === 'admin') bg-amber-100 text-amber-700
                                    @elseif($user->role === 'karyawan') bg-blue-100 text-blue-700
                                    @else bg-slate-100 text-slate-700
                                    @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->is_active)
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 min-h-[32px]">
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.toggle', $user) }}" style="display:inline">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="rounded-lg px-3 py-1 text-xs font-bold transition whitespace-nowrap
                                                @if($user->is_active)
                                                    bg-rose-600 text-white hover:bg-rose-700 border border-rose-700
                                                @else
                                                    bg-emerald-600 text-white hover:bg-emerald-700 border border-emerald-700
                                                @endif">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1 text-xs font-bold text-white transition hover:bg-amber-600 border border-amber-700 whitespace-nowrap">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 block min-h-[32px] flex items-center">Akun sendiri</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection