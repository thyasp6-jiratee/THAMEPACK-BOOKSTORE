<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Message;

class OrderController extends Controller
{
    // INI DIA TEMPAT KODE YANG KAMU TANYAKAN
    public function index()
    {
        $orders = Order::with('user', 'items.book')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Ini untuk melihat pesan dari user
    public function messages()
    {
        $messages = Message::with('user')->latest()->get();
        return view('admin.messages.index', compact('messages'));
    }
}