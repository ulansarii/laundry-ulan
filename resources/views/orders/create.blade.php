@extends('layouts.app')

@section('title', 'Tambah Order')
@section('page-title', 'Tambah Order Manual')
@section('page-subtitle', 'Input order baru beserta status awal dan nominal pembayaran.')

@section('page-actions')
    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
@endsection

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="panel">
        <div class="panel-header border-b border-slate-100 pb-4">
            <h3>Form Tambah Order</h3>
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}" class="space-y-5">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="customer_name">Nama Pelanggan</label>
                    <input id="customer_name" type="text" name="customer_name" class="form-control"
                           placeholder="Contoh: Dina"
                           value="{{ old('customer_name') }}" required>
                </div>

                <div class="form-group">
                    <label for="customer_phone">No. HP / WhatsApp</label>
                    <input id="customer_phone" type="text" name="customer_phone" class="form-control"
                           placeholder="081234567890"
                           value="{{ old('customer_phone') }}" required>
                </div>

                <div class="form-group">
                    <label for="service_name">Layanan</label>
                    <select id="service_name" name="service_name" class="form-control" required>
                        @foreach($services as $service)
                            <option value="{{ $service }}" @selected(old('service_name') === $service)>
                                {{ $service }} (Rp {{ number_format($servicePrices[$service] ?? 0, 0, ',', '.') }}/kg)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="package_type">Paket</label>
                    <select id="package_type" name="package_type" class="form-control" required>
                        @foreach($packages as $package)
                            @php $extra = $packageExtras[$package] ?? 0; @endphp
                            <option value="{{ $package }}" @selected(old('package_type') === $package)>
                                {{ $package }}@if($extra > 0) (+Rp {{ number_format($extra, 0, ',', '.') }}/kg)@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Berat (Kg)</label>
                    <input id="quantity" type="number" name="quantity" step="0.1" min="0.1" class="form-control tabular-nums"
                           value="{{ old('quantity', 3) }}" required>
                </div>

                <div class="form-group">
                    <label for="total_amount">Total (Rp)</label>
                    <input id="total_amount" type="number" name="total_amount" min="0" class="form-control tabular-nums font-semibold"
                           value="{{ old('total_amount', 21000) }}" required>
                </div>

                <div class="form-group">
                    <label for="payment_status">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status" class="form-control" required>
                        <option value="Belum Lunas" @selected(old('payment_status') === 'Belum Lunas')>Belum Lunas</option>
                        <option value="Lunas" @selected(old('payment_status') === 'Lunas')>Lunas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Cucian</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Menunggu') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Order</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const servicePrices = @json($servicePrices);
    const packageExtras = @json($packageExtras);
    const serviceEl = document.getElementById('service_name');
    const packageEl = document.getElementById('package_type');
    const quantityEl = document.getElementById('quantity');
    const totalEl = document.getElementById('total_amount');
    let isManualTotal = @json(old('total_amount') !== null);

    function updateEstimatedTotal() {
        if (isManualTotal) {
            return;
        }
        const service = servicePrices[serviceEl.value] || 0;
        const extra = packageExtras[packageEl.value] || 0;
        const weight = parseFloat(quantityEl.value) || 0;
        totalEl.value = Math.round((service + extra) * weight);
    }

    totalEl.addEventListener('input', () => {
        isManualTotal = true;
    });
    serviceEl.addEventListener('change', updateEstimatedTotal);
    packageEl.addEventListener('change', updateEstimatedTotal);
    quantityEl.addEventListener('input', updateEstimatedTotal);

    updateEstimatedTotal();
})();
</script>

@endsection
