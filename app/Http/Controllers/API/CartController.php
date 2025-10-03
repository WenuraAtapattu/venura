<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->cartItems()->with('product')->get();
        return CartResource::collection($cartItems);
    }

    public function store(Product $product, Request $request)
    {
        $request->validate([
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $quantity = $request->quantity ?? 1;

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id
            ],
            [
                'quantity' => \DB::raw("quantity + {$quantity}")
            ]
        );

        return new CartResource($cartItem->load('product'));
    }

    public function update(Cart $cartItem, Request $request)
    {
        $this->authorize('update', $cartItem);
        
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return new CartResource($cartItem->load('product'));
    }

    public function destroy(Cart $cartItem)
    {
        $this->authorize('delete', $cartItem);
        $cartItem->delete();

        return response()->noContent();
    }

    public function clear()
    {
        Auth::user()->cartItems()->delete();
        return response()->noContent();
    }

    public function count()
    {
        return response()->json([
            'count' => Auth::user()->cartItems()->count()
        ]);
    }
}