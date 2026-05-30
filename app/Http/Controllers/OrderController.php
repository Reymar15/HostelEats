<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    private const DELIVERY_FEE = 15;

    public function index(Request $request)
    {
        $orders = collect($request->session()->get('orders', []))
            ->filter(fn ($order) => data_get($order, 'status') !== 'completed')
            ->sortByDesc('created_at')
            ->values();

        return view('orders.index', compact('orders'));
    }

    public function history(Request $request)
    {
        $orders = collect($request->session()->get('orders', []))
            ->filter(fn ($order) => data_get($order, 'status') === 'completed')
            ->sortByDesc('created_at')
            ->values();

        return view('orders.history', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $cartItems = collect($request->session()->get('cart', []))->values();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->totals($cartItems);

        return view('orders.checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $totals['subtotal'],
            'deliveryFee' => $totals['delivery_fee'],
            'grandTotal' => $totals['grand_total'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'hostel_block' => ['required', 'string', 'max:80'],
            'room_number' => ['required', 'string', 'max:40'],
            'contact_number' => ['required', 'string', 'max:40'],
            'payment_method' => ['required', 'in:cash_on_delivery'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $cartItems = collect($request->session()->get('cart', []))->values();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->totals($cartItems);
        $orders = $request->session()->get('orders', []);
        $id = 'HE-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

        $orders[$id] = [
            'id' => $id,
            'order_number' => $id,
            'customer' => [
                'full_name' => $validated['full_name'],
                'hostel_block' => $validated['hostel_block'],
                'room_number' => $validated['room_number'],
                'contact_number' => $validated['contact_number'],
            ],
            'items' => $cartItems->toArray(),
            'subtotal' => $totals['subtotal'],
            'delivery_fee' => $totals['delivery_fee'],
            'total' => $totals['grand_total'],
            'status' => 'pending',
            'delivery_status' => 'Preparing',
            'payment_method' => 'Cash on Delivery',
            'notes' => $validated['notes'] ?? null,
            'created_at' => now()->toDateTimeString(),
        ];

        $request->session()->put('orders', $orders);
        $request->session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    public function show(Request $request, string $order)
    {
        $found = data_get($request->session()->get('orders', []), $order);
        abort_unless($found, 404);

        return view('orders.show', ['order' => $found]);
    }

    private function totals($cartItems): array
    {
        $items = collect($cartItems);
        $subtotal = $items->sum(fn ($item) => (float) data_get($item, 'price', 0) * (int) data_get($item, 'quantity', 0));
        $deliveryFee = $items->isEmpty() ? 0 : self::DELIVERY_FEE;

        return [
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $subtotal + $deliveryFee,
        ];
    }
}
