<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderHistoryController extends Controller
{
    public function index()
    {
        // Mengambil data pesanan milik user yang sedang login beserta detail bukunya
        $orders = Order::with('items.book')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();
                    
        return view('history.index', compact('orders'));
    }
}