@extends('layouts.app')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order')
@section('page-subtitle', 'Perbarui detail transaksi dan status progres cucian.')

@section('page-actions')
    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Lihat Detail</a>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="panel-header border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <h3>Edit Order</h3>
                <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 font-mono text-xs font-medium text-slate-700">
                    {{ $order->invoice_code }}
                </span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('orders.update', $order) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="customer_name">Nama Pelanggan</label>
                    <input id="customer_name" type="text" name="customer_name" class="form-control"
                           value="{{ old('customer_name', $order->customer_name) }}" required>
                </div>

                <div class="form-group">
                    <label for="customer_phone">No. HP / WhatsApp</label>
                    <input id="customer_phone" type="text" name="customer_phone" class="form-control"
                           value="{{ old('customer_phone', $order->customer_phone) }}" required>
                </div>

                <div class="form-group">
                    <label for="service_name">Layanan</label>
                    <select id="service_name" name="service_name" class="form-control" required>
                        @foreach($services as $service)
                            <option value="{{ $service }}" @selected(old('service_name', $order->service_name) === $service)>
                                {{ $service }}
                            </option>
                        @endforeach
                        @if(! in_array($order->service_name, $services, true))
                            <option value="{{ $order->service_name }}" selected>{{ $order->service_name }}</option>
                        @endif
                    </select>
                </div>

                <div class="form-group">
                    <label for="package_type">Paket</label>
                    @php $selectedPackage = old('package_type', $order->displayPackage()); @endphp
                    <select id="package_type" name="package_type" class="form-control">
                        @foreach($packages as $package)
                            <option value="{{ $package }}" @selected($selectedPackage === $package)>
                                {{ $package }}
                            </option>
                        @endforeach
                        @if($selectedPackage && ! in_array($selectedPackage, $packages, true))
                            <option value="{{ $selectedPackage }}" selected>{{ $selectedPackage }}</option>
                        @endif
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Berat (Kg)</label>
                    <input id="quantity" type="number" name="quantity" step="0.1" min="0.1" class="form-control tabular-nums"
                           value="{{ old('quantity', $order->quantity) }}" required>
                </div>

                <div class="form-group">
                    <label for="total_amount">Total (Rp)</label>
                    <input id="total_amount" type="number" name="total_amount" min="0" class="form-control tabular-nums font-semibold"
                           value="{{ old('total_amount', $order->total_amount) }}" required>
                </div>

                <div class="form-group">
                    <label for="payment_status">Status Pembayaran</label>
                    @php $currentPayment = $order->is_paid ? 'Lunas' : 'Belum Lunas'; @endphp
                    <select id="payment_status" name="payment_status" class="form-control" required>
                        <option value="Belum Lunas" @selected(old('payment_status', $currentPayment) === 'Belum Lunas')>Belum Lunas</option>
                        <option value="Lunas" @selected(old('payment_status', $currentPayment) === 'Lunas')>Lunas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Cucian</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $order->displayStatus()) === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
