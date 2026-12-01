<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thamepack - Toko Buku</title>
    <!-- Kita pakai Tailwind CDN agar langsung jalan tanpa perlu npm run dev terus-terusan -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Import font mirip desain kanan */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FCF8F2] text-gray-800 flex h-screen overflow-hidden">

    <!-- SIDEBAR (KIRI) -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between h-full shadow-sm z-10">
        <div>
            <!-- Logo -->
            <div class="h-20 flex items-center px-8 border-b border-gray-100">
                <span class="text-2xl font-bold text-orange-500">Thamepack.</span>
            </div>
            
            <!-- Menu Navigasi -->
            <nav class="mt-6 px-4 space-y-2">
                <a href="/dashboard" class="flex items-center space-x-3 bg-orange-50 text-orange-600 px-4 py-3 rounded-lg font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Home</span>
                </a>
                <a href="{{ route('books.index') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span>Katalog Buku</span>
                </a>
                <a href="{{ route('cart.index') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Keranjang</span>
                </a>
                <a href="{{ route('contact.create') }}" class="flex items-center space-x-3 text-gray-600 hover:bg-gray-50 px-4 py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Hubungi Admin</span>
                </a>
            </nav>
        </div>

        <!-- Tombol Logout (Bawah) -->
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

    <!-- MAIN CONTENT (KANAN) -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- HEADER (Search & Profile) -->
        <header class="bg-white h-20 px-8 flex items-center justify-between border-b border-gray-200">
            <!-- Search Bar -->
            <div class="relative w-96">
                <form action="{{ route('books.index') }}" method="GET">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" class="bg-yellow-300 text-gray-900 text-sm rounded-lg block w-full pl-12 p-3 outline-none focus:ring-2 focus:ring-yellow-400 placeholder-gray-600 font-medium" placeholder="Cari judul buku, penulis, atau kategori...">
                </form>
            </div>

            <!-- Profile -->
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">Pembeli Setia</p>
                </div>
                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- AREA KATALOG BUKU -->
        <div class="flex-1 overflow-y-auto p-8">
            
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Katalog Populer</h1>
                    <p class="text-gray-500 text-sm">Temukan buku favoritmu di sini.</p>
                </div>
                <a href="{{ route('books.index') }}" class="text-orange-500 text-sm font-semibold hover:underline">Lihat Semua</a>
            </div>

            <!-- Grid Buku -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                <div class="bg-white rounded-2xl p-4 shadow-sm hover:shadow-md transition duration-300 border border-gray-100 flex flex-col h-full">
                    
                    <!-- Gambar Buku -->
                    <div class="relative w-full h-56 mb-4 rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ $book->image ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        <div class="absolute top-2 right-2 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-gray-800">
                            {{ $book->stock }} Stok
                        </div>
                    </div>

                    <!-- Info Buku -->
                    <div class="flex-1 flex flex-col">
                        <p class="text-xs text-orange-500 font-semibold mb-1">{{ $book->author }}</p>
                        <h3 class="text-md font-bold text-gray-900 leading-tight mb-2 line-clamp-2" title="{{ $book->title }}">{{ $book->title }}</h3>
                        
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-lg font-bold text-gray-800">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                            
                            <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-8 h-8 bg-gray-900 hover:bg-orange-500 text-white rounded-full flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <!-- Tampilan jika buku belum ada -->
                <div class="col-span-full text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada buku</h3>
                    <p class="text-gray-500 mb-4">Admin belum menambahkan buku ke toko.</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>

</body>
</html>