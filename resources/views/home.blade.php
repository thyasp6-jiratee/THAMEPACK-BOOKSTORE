<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thamepack - Toko Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FCF8F2; }
    </style>
</head>
<body class="text-gray-800">

    <!-- NAVBAR (Menu Atas) -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-3xl font-bold text-orange-500">Thamepack.</a>
                </div>
                
                <!-- Menu Kanan (Cek Login) -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <!-- Kalau sudah login, arahkan ke Dashboard -->
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 font-semibold hover:text-orange-500 transition">Dashboard</a>
                        @else
                            <!-- Kalau belum login, tampilkan Login & Register -->
                            <a href="{{ route('login') }}" class="text-gray-700 font-semibold hover:text-orange-500 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-gray-900 text-white px-6 py-2 rounded-lg font-semibold hover:bg-orange-500 transition">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION (Banner Selamat Datang) -->
    <div class="bg-orange-500 text-white">
        <div class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Temukan Buku Favoritmu di Sini</h1>
            <p class="text-lg md:text-xl mb-8 text-orange-100">Baca buku berkualitas, kapan saja dan di mana saja.</p>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-orange-600 px-8 py-3 rounded-full font-bold text-lg hover:bg-gray-100 transition shadow-lg">Daftar Sekarang</a>
            @endguest
        </div>
    </div>

    <!-- KATALOG BUKU -->
    <div class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Buku Terbaru</h2>
                <p class="text-gray-500">Pilihan buku terbaik yang baru saja masuk ke toko kami.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
            @forelse($books as $book)
            <div class="bg-white rounded-2xl p-4 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full">
                
                <!-- Gambar Buku -->
                <div class="relative w-full h-64 mb-4 rounded-xl overflow-hidden bg-gray-100">
                    <img src="{{ $book->image ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                </div>

                <!-- Info Buku -->
                <div class="flex-1 flex flex-col">
                    <p class="text-xs text-orange-500 font-semibold mb-1">{{ $book->author }}</p>
                    <h3 class="text-lg font-bold text-gray-900 leading-tight mb-2 line-clamp-2" title="{{ $book->title }}">{{ $book->title }}</h3>
                    
                    <div class="mt-auto pt-4 border-t border-gray-100">
                        <span class="text-xl font-bold text-gray-800 block mb-4">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                        
                        <!-- LOGIKA TOMBEL BELI -->
                        @auth
                            <!-- Jika sudah login, tampilkan tombol Add to Cart -->
                            <form action="{{ route('cart.add', $book->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-gray-900 hover:bg-orange-500 text-white font-bold py-2 px-4 rounded-lg transition">
                                    + Keranjang
                                </button>
                            </form>
                        @else
                            <!-- Jika belum login, arahkan ke halaman login -->
                            <a href="{{ route('login') }}" class="block text-center w-full bg-orange-100 hover:bg-orange-200 text-orange-600 font-bold py-2 px-4 rounded-lg transition border border-orange-300">
                                Login untuk Beli
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <!-- Tampilan jika admin belum menambahkan buku -->
            <div class="col-span-full text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada buku di toko</h3>
                <p class="text-gray-500">Silakan login sebagai Admin untuk menambahkan buku.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8 mt-10">
        <div class="text-center text-gray-500">
            &copy; 2024 Thamepack. Dibuat untuk Tugas Kuliah.
        </div>
    </footer>

</body>
</html>