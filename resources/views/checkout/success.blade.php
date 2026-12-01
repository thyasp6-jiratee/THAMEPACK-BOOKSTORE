<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 flex items-center justify-center min-h-screen">
    <div class="max-w-2xl w-full bg-white p-8 rounded-lg shadow-lg text-center">
        
        <!-- Ikon Centang -->
        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Pesanan Berhasil!</h1>
        <p class="text-gray-500 mb-8">Terima kasih telah berbelanja di Thamepack.</p>
        
        <!-- Detail Pesanan -->
        <div class="bg-gray-50 p-6 rounded-lg text-left mb-8 border border-gray-200">
            <p class="mb-2"><strong>ID Pesanan:</strong> #{{ $order->id }}</p>
            <p class="mb-2"><strong>Metode Pembayaran:</strong> <span class="text-blue-600 font-bold">Payment at Delivery (COD)</span></p>
            <p class="mb-4"><strong>Total Tagihan:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            
            <hr class="border-gray-300 mb-4">
            
            <h3 class="font-bold mb-2">Detail Buku:</h3>
            <ul class="list-disc list-inside text-gray-700">
                @foreach($order->items as $item)
                    <li>{{ $item->book->title }} ({{ $item->quantity }}x) - Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            
            <p class="text-sm text-orange-600 bg-orange-50 p-3 rounded mt-4 border border-orange-200">
                <strong>Instruksi:</strong> Silakan siapkan uang tunai sebesar total tagihan. Kurir kami akan menghubungi Anda untuk proses pengiriman.
            </p>
        </div>
        
        <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition">
            Kembali ke Toko
        </a>
    </div>
</body>
</html>