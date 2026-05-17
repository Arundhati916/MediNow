<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.medicine')
            ->firstOrCreate([
                'user_id' => Auth::id()
            ]);

        $cartItems = $cart->items;

        $total = $cartItems->sum(function ($item) {
            return $item->medicine->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request, $medicineId)
    {
        $medicine = Medicine::findOrFail($medicineId);

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('medicine_id', $medicine->id)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'medicine_id' => $medicine->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Medicine added to cart successfully.');
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::findOrFail($itemId);

        $item->update([
            'quantity' => $request->quantity
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    public function remove($itemId)
    {
        $item = CartItem::findOrFail($itemId);

        $item->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }

    public function checkout()
    {
        $cart = Cart::with('items.medicine')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->medicine->price * $item->quantity;
        });

        $order = MedicineOrder::create([
            'user_id' => Auth::id(),
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        foreach ($cart->items as $item) {
            $order->items()->create([
                'medicine_id' => $item->medicine_id,
                'quantity' => $item->quantity,
                'price' => $item->medicine->price,
            ]);
        }

        $cart->items()->delete();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Order placed successfully.');
    }
}