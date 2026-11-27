<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query();

        if ($request->filled('search')) {
            $search = (string) $request->input('search');

            $query->where(function ($q) use ($search): void {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('invoice_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = (string) $request->input('status');

            if ($status === 'Menunggu') {
                $query->whereIn('status', ['Menunggu', 'queued']);
            } else {
                $query->where('status', $status);
            }
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', [
            ...Order::dashboardStats(),
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('orders.create', [
            'services' => array_keys(Order::SERVICE_PRICES),
            'packages' => array_keys(Order::PACKAGE_EXTRAS),
            'servicePrices' => Order::SERVICE_PRICES,
            'packageExtras' => Order::PACKAGE_EXTRAS,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        $package = $validated['package_type'] ?? 'Reguler';

        Order::create([
            'invoice_code' => Order::generateInvoiceCode(),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'service_name' => $validated['service_name'],
            'package_type' => $package,
            'quantity' => $validated['quantity'],
            'total_amount' => $validated['total_amount'],
            'is_paid' => $validated['payment_status'] === 'Lunas',
            'status' => $validated['status'] ?? 'Menunggu',
            'due_at' => Order::calculateDueAt($package),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil ditambahkan!');
    }

    public function show(Order $order): View
    {
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        return view('orders.edit', [
            'order' => $order,
            'services' => array_keys(Order::SERVICE_PRICES),
            'packages' => array_keys(Order::PACKAGE_EXTRAS),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrder($request, requireStatus: true);

        $order->update([
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'service_name' => $validated['service_name'],
            'package_type' => $validated['package_type'] ?? $order->package_type,
            'quantity' => $validated['quantity'],
            'total_amount' => $validated['total_amount'],
            'is_paid' => $validated['payment_status'] === 'Lunas',
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil diperbarui!');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dihapus!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request, bool $requireStatus = false): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'service_name' => ['required', 'string', 'max:100'],
            'package_type' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'numeric', 'min:0.1'],
            'total_amount' => ['required', 'integer', 'min:0'],
            'payment_status' => ['required', Rule::in(['Lunas', 'Belum Lunas'])],
            'status' => [$requireStatus ? 'required' : 'nullable', Rule::in(Order::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
