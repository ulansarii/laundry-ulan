<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-bold text-xl text-slate-900 leading-tight">
                    Kasir Laundry Ulan
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Catat transaksi cucian baru dengan perhitungan tarif dan estimasi selesai otomatis.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                    ← Dashboard
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                    Daftar Order →
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="alert-success">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('kasir.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                @csrf

                <!-- Form Inputs -->
                <div class="lg:col-span-7 panel space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-semibold text-slate-900">Input Transaksi Baru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Minimal berat cucian di kasir adalah 3 Kg.</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="customer_name">Nama Pelanggan</label>
                            <input id="customer_name"
                                   type="text"
                                   name="customer_name"
                                   class="form-control"
                                   placeholder="Contoh: Rina"
                                   value="{{ old('customer_name') }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor WhatsApp / HP</label>
                            <input id="phone"
                                   type="text"
                                   name="phone"
                                   class="form-control"
                                   placeholder="081234567890"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="service">Jenis Layanan</label>
                            <select name="service" id="service" class="form-control" required>
                                @foreach($services as $serviceName => $price)
                                    <option value="{{ $serviceName }}" @selected(old('service') === $serviceName)>
                                        {{ $serviceName }} (Rp {{ number_format($price, 0, ',', '.') }}/kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="package">Paket Waktu</label>
                            <select name="package" id="package" class="form-control" required>
                                @foreach($packages as $packageName => $extra)
                                    <option value="{{ $packageName }}" @selected(old('package') === $packageName)>
                                        {{ $packageName }}@if($extra > 0) (+Rp {{ number_format($extra, 0, ',', '.') }}/kg)@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="weight">Berat Cucian (Kg)</label>
                            <input type="number"
                                   name="weight"
                                   id="weight"
                                   class="form-control tabular-nums"
                                   min="3"
                                   step="0.1"
                                   value="{{ old('weight', 3) }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="payment_status">Status Pembayaran</label>
                            <select name="payment_status" id="payment_status" class="form-control">
                                <option value="Belum Lunas" @selected(old('payment_status') === 'Belum Lunas')>Belum Lunas</option>
                                <option value="Lunas" @selected(old('payment_status') === 'Lunas')>Lunas</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan (Opsional)</label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Contoh: Pisahkan baju putih, pewangi ekstra...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Live Summary Card -->
                <div class="lg:col-span-5 panel lg:sticky lg:top-24 space-y-5">
                    <div class="border-b border-slate-100 pb-4">
                        <h3 class="text-base font-semibold text-slate-900">Ringkasan Transaksi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kalkulasi otomatis berdasarkan layanan &amp; berat.</p>
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Layanan</dt>
                            <dd id="summary-service" class="font-medium text-slate-900 text-right">-</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Tarif Layanan</dt>
                            <dd id="summary-rate" class="font-medium text-slate-700 tabular-nums">-</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Paket Waktu</dt>
                            <dd id="summary-package" class="font-medium text-slate-900 text-right">-</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Estimasi Selesai</dt>
                            <dd id="summary-eta" class="font-medium text-slate-700">-</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Berat Cucian</dt>
                            <dd id="summary-weight" class="font-medium text-slate-900 tabular-nums">3 Kg</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Pembayaran</dt>
                            <dd id="summary-payment" class="font-medium text-slate-900">Belum Lunas</dd>
                        </div>
                    </dl>

                    <div class="rounded-xl bg-pink-50 border border-pink-200/80 p-4">
                        <div class="text-xs font-semibold uppercase tracking-wider text-pink-700">
                            Estimasi Total Pembayaran
                        </div>
                        <div id="total" class="mt-1 text-3xl font-bold text-pink-700 tabular-nums">
                            Rp 21.000
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-full py-3 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Simpan Transaksi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const harga = @json($services);
            const tambahan = @json($packages);
            const etaMap = {
                Kilat: '6 jam dari sekarang',
                Express: '1 hari dari sekarang',
                Reguler: '3 hari dari sekarang',
            };

            const serviceEl = document.getElementById('service');
            const packageEl = document.getElementById('package');
            const weightEl = document.getElementById('weight');
            const paymentEl = document.getElementById('payment_status');

            function formatRp(amount) {
                return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
            }

            function hitungTotal() {
                const service = serviceEl.value;
                const paket = packageEl.value;
                const berat = parseFloat(weightEl.value) || 0;
                const rate = (harga[service] || 0) + (tambahan[paket] || 0);
                const total = rate * berat;

                document.getElementById('summary-service').innerText = service;
                document.getElementById('summary-rate').innerText = formatRp(rate) + '/kg';
                document.getElementById('summary-package').innerText = paket;
                document.getElementById('summary-eta').innerText = etaMap[paket] || '3 hari dari sekarang';
                document.getElementById('summary-weight').innerText = berat + ' Kg';
                document.getElementById('summary-payment').innerText = paymentEl.value;
                document.getElementById('total').innerText = formatRp(total);
            }

            serviceEl.addEventListener('change', hitungTotal);
            packageEl.addEventListener('change', hitungTotal);
            weightEl.addEventListener('input', hitungTotal);
            paymentEl.addEventListener('change', hitungTotal);

            hitungTotal();
        })();
    </script>
</x-app-layout>
