<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Thamepack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FCF8F2; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-800">

    <!-- SIDEBAR USER -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between h-full shadow-sm z-10">
        <div>
            <div class="h-20 flex items-center px-8 border-b border-gray-100">
                <a href="/" class="text-2xl font-bold text-orange-500">Thamepack.</a>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Home</span>
                </a>
                <a href="{{ route('books.index') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span>Katalog Buku</span>
                </a>
                
                <!-- Menu Aktif: Riwayat Transaksi -->
                <a href="{{ route('history.index') }}" class="flex items-center space-x-3 bg-orange-50 text-orange-600 px-4 py-3 rounded-lg font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Riwayat Transaksi</span>
                </a>

                <a href="{{ route('contact.create') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Hubungi Admin</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-red-500 hover:bg-red-50 w-full px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- HEADER -->
        <header class="bg-white h-20 px-8 flex items-center justify-between border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Transaksi</h1>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-orange-500 transition" title="Keranjang Belanja">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </a>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Pembeli</p>
                    </div>
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- AREA RIWAYAT -->
        <div class="flex-1 overflow-y-auto p-8">
            @forelse($orders as $order)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
                
                <!-- Header Pesanan -->
                <div class="flex flex-col md:flex-row justify-between border-b border-gray-100 pb-4 mb-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">ID Pesanan</p>
                        <p class="font-bold text-lg text-gray-800">#{{ $order->id }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="md:text-right">
                        <p class="text-sm text-gray-500 mb-1">Total Belanja</p>
                        <p class="font-bold text-xl text-orange-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        <span class="inline-block bg-yellow-100 text-yellow-700 text-xs px-3 py-1 rounded-full mt-2 font-bold uppercase tracking-wide">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>

                <!-- Detail Buku -->
                <div>
                    <p class="text-sm font-semibold text-gray-800 mb-3">Buku yang dibeli:</p>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $item->book->image ?? 'https://via.placeholder.com/50' }}" class="w-10 h-14 object-cover rounded shadow-sm">
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">{{ $item->book->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-semibold text-gray-700 text-sm">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Info Pembayaran -->
                <div class="mt-4 text-xs text-green-700 bg-green-50 p-3 rounded-lg flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Metode Pembayaran: <strong>Payment at Delivery (COD)</strong>. Siapkan uang tunai saat buku tiba.</span>
                </div>
            </div>
            @empty
            <!-- Tampilan Jika Belum Ada Transaksi -->
            <div class="bg-white p-12 rounded-2xl text-center shadow-sm border border-gray-100 max-w-2xl mx-auto mt-10">
                <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Transaksi</h3>
                <p class="text-gray-500 mb-6">Kamu belum pernah melakukan pembelian buku.</p>
                <a href="{{ route('books.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg transition">
                    Mulai Belanja
                </a>
            </div>
            @endforelse
        </div>
    </main>

</body>
</html>