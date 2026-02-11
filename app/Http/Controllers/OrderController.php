<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['id']);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', 'Sebagian item stok habis atau tidak mencukupi');
            }
        }

        // Tambahkan field subtotal ke setiap item
        $cartWithSubtotal = [];
        $total = 0;
        foreach ($cart as $item) {
            $item['subtotal'] = $item['price'] * $item['quantity'];
            $cartWithSubtotal[] = $item;
            $total += $item['subtotal'];
        }

        return view('order.checkout', compact('cartWithSubtotal', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'notes' => 'nullable|string',
            'payment_method' => 'required|in:cod,transfer',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        DB::beginTransaction();

        try {
            foreach ($cart as $item) {
                $product = \App\Models\Product::lockForUpdate()->find($item['id']);
                if (!$product || $product->stock < $item['quantity']) {
                    DB::rollback();
                    return redirect()->route('cart.index')->with('error', 'Sebagian item stok habis atau tidak mencukupi');
                }
            }

            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $order = Order::create([
                'order_number' => 'ORD-'.time().'-'.rand(100, 999),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'notes' => $request->notes,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'notes' => $item['notes'] ?? '',
                ]);
                $product = \App\Models\Product::find($item['id']);
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('order.success', $order->order_number);

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan');
        }
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        return view('order.success', compact('order'));
    }

    public function status(Request $request)
    {
        $order = null;

        if ($request->has('order_number')) {
            $order = Order::where('order_number', $request->order_number)->first();

            if (! $order) {
                return redirect()->back()->with('error', 'Nomor pesanan tidak ditemukan');
            }
        }

        return view('order.status', compact('order'));
    }

    public function uploadPaymentProof(Request $request, $orderNumber)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_method != 'transfer') {
            return redirect()->back()->with('error', 'Pesanan ini bukan menggunakan metode transfer');
        }

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->update([
                'payment_proof' => $path,
                'payment_status' => 'paid',
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload');
    }
}
