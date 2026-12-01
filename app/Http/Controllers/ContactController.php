<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message; // Memanggil model Message
use Illuminate\Support\Facades\Auth; // Memanggil fitur Auth untuk mendapatkan ID user

class ContactController extends Controller
{
    /**
     * Menampilkan halaman form kontak
     */
    public function create()
    {
        return view('contact');
    }

    /**
     * Menyimpan pesan dari user ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // 2. Simpan data ke tabel messages
        Message::create([
            'user_id' => Auth::id(), // Mengambil ID user yang sedang login otomatis
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        // 3. Kembalikan user ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Pesan berhasil dikirim ke Admin!');
    }
}