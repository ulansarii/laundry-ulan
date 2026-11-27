<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        return view('kasir', [
            'services' => Order::SERVICE_PRICES,
            'packages' => Order::PACKAGE_EXTRAS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'service' => ['required', 'string', Rule::in(array_keys(Order::SERVICE_PRICES))],
            'package' => ['required', 'string', Rule::in(array_keys(Order::PACKAGE_EXTRAS))],
            'weight' => ['required', 'numeric', 'min:3'],
            'payment_status' => ['required', Rule::in(['Lunas', 'Belum Lunas'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $total = Order::calculateTotal(
            $validated['service'],
            $validated['package'],
            (float) $validated['weight']
        );

        Order::create([
            'invoice_code' => Order::generateInvoiceCode(),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['phone'],
            'service_name' => $validated['service'],
            'package_type' => $validated['package'],
            'quantity' => $validated['weight'],
            'total_amount' => $total,
            'is_paid' => $validated['payment_status'] === 'Lunas',
            'status' => 'Menunggu',
            'due_at' => Order::calculateDueAt($validated['package']),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('kasir')
            ->with('success', 'Transaksi berhasil disimpan!');
    }
}
