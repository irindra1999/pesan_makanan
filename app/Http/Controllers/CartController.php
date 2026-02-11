<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $enrichedCart = [];

        // Get product details for cart items
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $enrichedCart[$productId] = [
                    'id' => $productId,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? '',
                    'stock' => $product->stock,
                    'category' => $product->category->name,
                    'subtotal' => $product->price * $item['quantity'],
                ];
                $total += $enrichedCart[$productId]['subtotal'];
            }
        }

        return view('cart.index', compact('enrichedCart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi',
            ], 400);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQuantity = $cart[$product->id]['quantity'] + $request->quantity;
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi untuk jumlah yang diminta',
                ], 400);
            }
            $cart[$product->id]['quantity'] = $newQuantity;
            if ($request->notes) {
                $cart[$product->id]['notes'] = $request->notes;
            }
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $request->quantity,
                'notes' => $request->notes ?? '',
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => count($cart),
        ]);
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'sometimes|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $product = Product::find($productId);
            if ($product && $request->has('quantity') && $product->stock < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi',
                ], 400);
            }
            if ($request->has('quantity')) {
                $cart[$productId]['quantity'] = $request->quantity;
            }
            if ($request->has('notes')) {
                $cart[$productId]['notes'] = $request->notes;
            }
            session()->put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function remove(Request $request, $productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function count()
    {
        $cart = session()->get('cart', []);

        return response()->json(['count' => count($cart)]);
    }

    public function clear()
    {
        session()->forget('cart');

        return response()->json(['success' => true]);
    }

    public function updateOrderNotes(Request $request)
    {
        $request->validate([
            'order_notes' => 'nullable|string|max:500',
        ]);

        session()->put('order_notes', $request->order_notes);

        return response()->json(['success' => true]);
    }
}
