<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CartController extends Controller
{
    private const DELIVERY_FEE = 15;

    public function index(Request $request)
    {
        $cartItems = collect($request->session()->get('cart', []))->values();
        $totals = $this->totals($cartItems);

        if ($request->expectsJson()) {
            return response()->json($this->cartPayload($cartItems, 'Cart loaded.'));
        }

        return view('cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $totals['subtotal'],
            'deliveryFee' => $totals['delivery_fee'],
            'grandTotal' => $totals['grand_total'],
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'food_id' => ['required', 'integer', 'exists:foods,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $food = Food::query()->with('branch')->findOrFail($validated['food_id']);

        if (Schema::hasColumn($food->getTable(), 'is_available') && $food->is_available === false) {
            return $this->respond($request, 'This item is currently unavailable.', false);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $cart = $request->session()->get('cart', []);
        $key = (string) $food->id;

        $cart[$key] = [
            'id' => $key,
            'food_id' => $food->id,
            'name' => $food->name,
            'branch_id' => $food->branch_id,
            'branch_name' => $food->branch?->name ?? 'HostelEats Branch',
            'image' => $food->image ?: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80',
            'price' => (float) $food->price,
            'quantity' => min(99, (int) data_get($cart, $key . '.quantity', 0) + $quantity),
        ];

        $request->session()->put('cart', $cart);

        return $this->respond($request, 'Item added to cart.');
    }

    public function update(Request $request, string $cart): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $items = $request->session()->get('cart', []);

        if (! array_key_exists($cart, $items)) {
            return $this->respond($request, 'Cart item not found.', false);
        }

        if ((int) $validated['quantity'] === 0) {
            unset($items[$cart]);
        } else {
            $items[$cart]['quantity'] = (int) $validated['quantity'];
        }

        $request->session()->put('cart', $items);

        return $this->respond($request, 'Cart updated.');
    }

    public function destroy(Request $request, string $cart): JsonResponse|RedirectResponse
    {
        $items = $request->session()->get('cart', []);
        unset($items[$cart]);
        $request->session()->put('cart', $items);

        return $this->respond($request, 'Item removed from cart.');
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        $request->session()->forget('cart');

        return $this->respond($request, 'Cart cleared.');
    }

    private function respond(Request $request, string $message, bool $success = true): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->cartPayload(collect($request->session()->get('cart', []))->values(), $message, $success), $success ? 200 : 422);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }

    private function cartPayload($cartItems, string $message, bool $success = true): array
    {
        $items = collect($cartItems)->values();
        $totals = $this->totals($items);

        return [
            'success' => $success,
            'message' => $message,
            'items' => $items,
            'count' => $items->sum(fn ($item) => (int) data_get($item, 'quantity', 0)),
            'subtotal' => $totals['subtotal'],
            'delivery_fee' => $totals['delivery_fee'],
            'grand_total' => $totals['grand_total'],
            'formatted' => [
                'subtotal' => 'PHP ' . number_format($totals['subtotal'], 2),
                'delivery_fee' => 'PHP ' . number_format($totals['delivery_fee'], 2),
                'grand_total' => 'PHP ' . number_format($totals['grand_total'], 2),
            ],
        ];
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
