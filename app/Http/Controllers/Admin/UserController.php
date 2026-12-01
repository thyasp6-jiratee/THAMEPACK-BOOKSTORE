<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // <--- INI YANG TADI LUPA DITAMBAHKAN

class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua user yang role-nya 'user', diurutkan dari yang terbaru
        $users = User::where('role', 'user')->latest()->get();
        
        return view('admin.users.index', compact('users'));
    }
}