<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Thamepack</title>
    <!-- Menggunakan Tailwind CSS via CDN agar tampilan langsung rapi -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar Sederhana -->
    <nav class="bg-white shadow p-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-blue-600">Thamepack</a>
            <a href="/books" class="text-gray-600 hover:text-blue-600">Lihat Buku</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="max-w-5xl mx-auto my-10 bg-white rounded-lg shadow-lg overflow-hidden">
        
        <!-- Gambar dari Unsplash (Bebas Royalti) -->
        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80" 
             alt="Suasana Toko Buku" 
             class="w-full h-80 object-cover">

        <div class="p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tentang Thamepack</h1>
            
            <!-- Sejarah Toko -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-blue-600 mb-3">Sejarah Kami</h2>
                <p class="text-gray-600 leading-relaxed">
                    Thamepack didirikan pada tahun 2024 dengan semangat sederhana: membuat buku berkualitas dapat diakses oleh siapa saja, di mana saja. Berawal dari kecintaan terhadap literasi, kami kini hadir sebagai toko buku online yang menyediakan berbagai macam genre, mulai dari fiksi, non-fiksi, hingga buku pelajaran.
                </p>
            </div>

            <!-- Visi & Misi -->
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-blue-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-blue-600 mb-3">Visi</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Menjadi platform toko buku online nomor satu yang mencerdaskan bangsa dan menumbuhkan minat baca masyarakat Indonesia.
                    </p>
                </div>
                <div class="bg-green-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-green-600 mb-3">Misi</h2>
                    <ul class="list-disc list-inside text-gray-600 leading-relaxed">
                        <li>Menyediakan buku-buku original dengan harga terjangkau.</li>
                        <li>Memberikan pelayanan pengiriman yang cepat dan aman.</li>
                        <li>Mendukung penulis lokal untuk terus berkarya.</li>
                    </ul>
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div class="mt-10 text-center">
                <a href="/" class="inline-block bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-gray-500 py-6">
        &copy; 2024 Thamepack. All rights reserved.
    </footer>

</body>
</html>