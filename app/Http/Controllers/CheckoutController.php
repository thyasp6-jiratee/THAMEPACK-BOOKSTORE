<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function process() 
    {
        $cart = session()->get('cart', []);
        
        // Cek jika keranjang kosong
        if(empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        // Hitung total harga
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 1. Simpan ke tabel orders
        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'total' => $total,
            'payment_method' => 'cod', // Payment at Delivery
        ]);

        // 2. Simpan ke tabel order_items
        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        // 3. Kosongkan keranjang belanja
        session()->forget('cart');

        // 4. Arahkan ke halaman sukses
        return redirect()->route('checkout.success', $order->id);
    }

    public function success($orderId) 
    {
        // Ambil data order beserta item dan bukunya
        $order = Order::with('items.book')->findOrFail($orderId);
        
        return view('checkout.success', compact('order'));
    }
}