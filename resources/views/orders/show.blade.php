@extends('layouts.app')

@section('title', 'Detail Order')
@section('page-title', 'Detail Order')
@section('page-subtitle', 'Informasi lengkap nota dan status cucian pelanggan.')

@section('page-actions')
    <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">
        Cetak Nota
    </button>
    <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary btn-sm">Edit Order</a>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')

@php $status = $order->displayStatus(); @endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="panel">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nota Transaksi</span>
                <h3 class="mt-1 font-mono text-xl font-bold text-slate-900">{{ $order->invoice_code }}</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Dibuat pada {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="{{ $order->is_paid ? 'badge-paid' : 'badge-unpaid' }}">
                    {{ $order->is_paid ? 'Lunas' : 'Belum Lunas' }}
                </span>

                <span class="badge-status
                    @if($status === 'Menunggu') status-menunggu
                    @elseif($status === 'Diproses') status-proses
                    @elseif($status === 'Siap Diambil') status-siap
                    @else status-selesai
                    @endif">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ $status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">Nama Pelanggan</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900">{{ $order->customer_name }}</strong>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">No. HP / WhatsApp</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900">{{ $order->customer_phone }}</strong>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">Estimasi Selesai</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900">{{ $order->due_at ? $order->due_at->format('d M Y, H:i') : '-' }}</strong>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">Layanan</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900">{{ $order->service_name }}</strong>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">Paket Waktu</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900">{{ $order->displayPackage() }}</strong>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <span class="block text-xs font-medium text-slate-500">Berat Cucian</span>
                <strong class="mt-1 block text-sm font-semibold text-slate-900 tabular-nums">{{ $order->quantity }} Kg</strong>
            </div>
        </div>

        <div class="rounded-xl border border-pink-200 bg-pink-50/80 p-4 flex flex-wrap items-center justify-between gap-4 mb-6">
            <span class="text-sm font-semibold text-pink-800">Total Biaya Cucian</span>
            <strong class="text-2xl font-bold text-pink-700 tabular-nums">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </strong>
        </div>

        @if($order->notes)
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 mb-6">
                <span class="block text-xs font-medium text-slate-500">Catatan</span>
                <p class="mt-1 text-sm text-slate-800">{{ $order->notes }}</p>
            </div>
        @endif

        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary btn-sm">
                Ubah Status / Data Order
            </a>

            <form method="POST" action="{{ route('orders.destroy', $order) }}"
                  onsubmit="return confirm('Hapus order ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus Order</button>
            </form>
        </div>
    </div>
</div>

@endsection
