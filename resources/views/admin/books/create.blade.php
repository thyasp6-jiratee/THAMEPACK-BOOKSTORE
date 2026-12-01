<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col h-full shadow-xl">
        <div class="h-20 flex items-center px-8 border-b border-gray-800">
            <a href="/dashboard" class="text-2xl font-bold text-orange-500">Thamepack.</a>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="{{ route('admin.books.index') }}" class="flex items-center space-x-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-lg transition">
                <span>← Kembali ke Data Buku</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-20 px-8 flex items-center border-b border-gray-200 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Buku Baru</h1>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-3xl bg-white p-8 rounded-xl shadow-sm border border-gray-100">
                <form action="{{ route('admin.books.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <!-- Judul -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Penulis -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penulis</label>
                            <input type="text" name="author" value="{{ old('author') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                            @error('author') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok Buku</label>
                            <input type="number" name="stock" value="{{ old('stock') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500" required>
                            @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- URL Gambar -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">URL Gambar (Opsional)</label>
                            <input type="url" name="image" value="{{ old('image') }}" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ada gambar.</p>
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Singkat</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg transition">
                            Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>