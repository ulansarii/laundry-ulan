@extends('layouts.app')

@section('title', 'Daftar Order')
@section('page-title', 'Daftar Order')
@section('page-subtitle', 'Kelola seluruh transaksi cucian pelanggan Laundry Ulan.')

@section('page-actions')
    <a href="{{ route('orders.create') }}" class="btn btn-secondary">
        + Order Manual
    </a>
    <a href="{{ route('kasir') }}" class="btn btn-primary">
        + Tambah via Kasir
    </a>
@endsection

@section('content')

@if(session('success'))
    <div class="alert-success">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Compact Stats Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Order</p>
        <h2 class="mt-1 text-xl font-bold text-slate-900 tabular-nums">{{ $totalOrders }}</h2>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses</p>
        <h2 class="mt-1 text-xl font-bold text-sky-700 tabular-nums">{{ $processingOrders }}</h2>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Siap Diambil</p>
        <h2 class="mt-1 text-xl font-bold text-emerald-700 tabular-nums">{{ $readyOrders }}</h2>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Omzet Lunas</p>
        <h2 class="mt-1 text-xl font-bold text-pink-700 tabular-nums">Rp {{ number_format($revenue, 0, ',', '.') }}</h2>
    </div>
</div>

<!-- Main Table Panel -->
<div class="panel p-0 overflow-hidden">
    <div class="p-5 border-b border-slate-200/80">
        <form method="GET" action="{{ route('orders.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="text"
                       name="search"
                       class="form-control pl-10"
                       placeholder="Cari nama pelanggan atau no nota..."
                       value="{{ request('search') }}">
            </div>

            <select name="status" class="form-control sm:w-52">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3.5 text-left">No</th>
                    <th class="px-5 py-3.5 text-left">No Nota</th>
                    <th class="px-5 py-3.5 text-left">Pelanggan</th>
                    <th class="px-5 py-3.5 text-left">Layanan</th>
                    <th class="px-5 py-3.5 text-left">Berat</th>
                    <th class="px-5 py-3.5 text-left">Total</th>
                    <th class="px-5 py-3.5 text-left">Pembayaran</th>
                    <th class="px-5 py-3.5 text-left">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($orders as $index => $order)
                    @php $status = $order->displayStatus(); @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap text-slate-500 tabular-nums">
                            {{ $orders->firstItem() + $index }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 font-mono text-xs font-medium text-slate-700">
                                {{ $order->invoice_code }}
                            </span>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-semibold text-slate-900">{{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->customer_phone }}</div>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-medium text-slate-800">{{ $order->service_name }}</div>
                            <div class="text-xs text-slate-500">Paket {{ $order->displayPackage() }}</div>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-slate-700 tabular-nums">
                            {{ $order->quantity }} Kg
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap font-semibold text-slate-900 tabular-nums">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="{{ $order->is_paid ? 'badge-paid' : 'badge-unpaid' }}">
                                {{ $order->is_paid ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="badge-status
                                @if($status === 'Menunggu') status-menunggu
                                @elseif($status === 'Diproses') status-proses
                                @elseif($status === 'Siap Diambil') status-siap
                                @else status-selesai
                                @endif">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $status }}
                            </span>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary btn-sm">Edit</a>

                                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                      onsubmit="return confirm('Hapus order ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center">
                            <p class="text-slate-500 font-medium">Tidak ada data order yang ditemukan.</p>
                            <a href="{{ route('kasir') }}" class="btn btn-primary btn-sm mt-3">
                                + Buat Order Baru
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-slate-200/80 bg-slate-50/40">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
