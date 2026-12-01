<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        // Mengambil semua pesan beserta data user pengirimnya, diurutkan dari yang terbaru
        $messages = Message::with('user')->latest()->get();
        
        return view('admin.messages.index', compact('messages'));
    }
}