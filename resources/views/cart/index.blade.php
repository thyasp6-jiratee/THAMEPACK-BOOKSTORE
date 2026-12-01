<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Thamepack</title>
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
                    <span>Home</span>
                </a>
                <a href="{{ route('books.index') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <span>Katalog Buku</span>
                </a>
                <a href="{{ route('history.index') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <span>Riwayat Transaksi</span>
                </a>
                <a href="{{ route('contact.create') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <span>Hubungi Admin</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-red-500 hover:bg-red-50 w-full px-4 py-3 rounded-lg transition">
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-20 px-8 flex items-center justify-between border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-800">Keranjang Belanja</h1>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative mb-6">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl mx-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm border-b">
                                <th class="px-6 py-4 font-semibold">Buku</th>
                                <th class="px-6 py-4 font-semibold">Harga</th>
                                <th class="px-6 py-4 font-semibold">Qty</th>
                                <th class="px-6 py-4 font-semibold">Subtotal</th>
                                <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-4">
                                            <img src="{{ $details['image'] ?? 'https://via.placeholder.com/50' }}" class="w-12 h-16 object-cover rounded">
                                            <p class="font-bold text-gray-800">{{ $details['title'] }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-gray-800 font-bold">{{ $details['quantity'] }}</td>
                                    <td class="px-6 py-4 text-orange-600 font-bold">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition text-sm font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Total & Checkout -->
                    <div class="p-6 bg-gray-50 border-t flex flex-col md:flex-row justify-between items-center gap-4">
                        <h2 class="text-xl font-bold text-gray-800">Total: <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span></h2>
                        
                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-xl transition shadow-md">
                                Checkout (Bayar di Tempat)
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <!-- Tampilan Jika Keranjang Kosong -->
                <div class="bg-white p-12 rounded-2xl text-center shadow-sm border border-gray-100 max-w-2xl mx-auto mt-10">
                    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Keranjang Masih Kosong</h3>
                    <p class="text-gray-500 mb-6">Kamu belum menambahkan buku apa pun.</p>
                    <a href="{{ route('books.index') }}" class="bg-gray-900 hover:bg-orange-500 text-white font-bold py-2 px-6 rounded-lg transition">
                        Mulai Belanja
                    </a>
                </div>
            @endif

        </div>
    </main>

</body>
</html>