@extends('layouts.app')

@section('title', 'Laporan - A2N SHOES')

@section('content')
<div class="space-y-6">
    <div class="no-print">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Laporan Penjualan</h1>
                <p class="text-sm text-slate-500">Laporan data penjualan berdasarkan periode</p>
            </div>
            <button onclick="window.print()" class="rounded-full bg-amber-500 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-amber-600 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak PDF
            </button>
        </div>

        <form method="GET" class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20" />
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20" />
                </div>
                <button type="submit" class="rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                    Filter
                </button>
                <a href="{{ route('reports.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Pesanan</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['totalOrders'] }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Total Pendapatan</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Pesanan Selesai</p>
                <p class="mt-2 text-3xl font-semibold text-emerald-600">{{ $stats['completedOrders'] }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Pesanan Pending</p>
                <p class="mt-2 text-3xl font-semibold text-amber-600">{{ $stats['pendingOrders'] }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">Status Pesanan</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Pending</span>
                        <span class="font-semibold text-amber-600">{{ $stats['pendingOrders'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Processing</span>
                        <span class="font-semibold text-blue-600">{{ $stats['processingOrders'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Completed</span>
                        <span class="font-semibold text-emerald-600">{{ $stats['completedOrders'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Cancelled</span>
                        <span class="font-semibold text-rose-600">{{ $stats['cancelledOrders'] }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">Sepatu Terlaris</h3>
                @if($topShoes->isEmpty())
                    <p class="text-slate-500">Tidak ada data</p>
                @else
                    <div class="space-y-3">
                        @foreach($topShoes as $item)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $item->shoe->name ?? 'Unknown' }}</p>
                                    <p class="text-sm text-slate-500">{{ $item->total_sold }} terjual</p>
                                </div>
                                <span class="font-semibold text-emerald-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm print-container">
        <div class="print-header">
            <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px;">
                <img src="{{ asset('assets/a2n-logo.png') }}" alt="Logo" style="height: 40px;" />
                <div>
                    <h2 style="margin: 0; font-size: 20px;">Laporan Penjualan A2N SHOES</h2>
                    <p style="margin: 5px 0 0 0; font-size: 14px; color: #666;">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
        <div class="border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-slate-900">Detail Pesanan</h3>
        </div>
        @if($orders->isEmpty())
            <div class="p-10 text-center text-slate-500">
                Tidak ada pesanan dalam periode ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-6 py-4 font-medium">ID Pesanan</th>
                            <th class="px-6 py-4 font-medium">Pelanggan</th>
                            <th class="px-6 py-4 font-medium">Total</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-mono text-xs">#{{ $order->id }}</td>
                                <td class="px-6 py-4">{{ $order->user->name ?? 'Guest' }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">Pending</span>
                                            @break
                                        @case('processing')
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">Processing</span>
                                            @break
                                        @case('completed')
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700">Completed</span>
                                            @break
                                        @case('cancelled')
                                            <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-700">Cancelled</span>
                                            @break
                                        @default
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-semibold">
                        <tr>
                            <td class="px-6 py-3" colspan="2">TOTAL</td>
                            <td class="px-6 py-3">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</td>
                            <td class="px-6 py-3">
                                Pending: {{ $stats['pendingOrders'] }} | 
                                Processing: {{ $stats['processingOrders'] }} | 
                                Completed: {{ $stats['completedOrders'] }} | 
                                Cancelled: {{ $stats['cancelledOrders'] }}
                            </td>
                            <td class="px-6 py-3">Total Masuk: Rp {{ number_format($orders->where('status', 'completed')->sum('total'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>

<style>
@media print {
    @page {
        size: landscape;
        margin: 5mm;
    }
    body {
        background: white !important;
    }
    .no-print {
        display: none !important;
    }
    /* Hide navbar */
    .border-b.border-slate-200.bg-white\/90 {
        display: none !important;
    }
    .print-container {
        display: block !important;
        margin-top: 0 !important;
    }
    .print-header {
        display: block !important;
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }
    th, td {
        border: 1px solid #000;
        padding: 4px 6px;
    }
    th {
        background: #eee !important;
    }
    tfoot td {
        border-top: 2px solid #000;
        font-weight: bold;
    }
}
</style>
@endsection