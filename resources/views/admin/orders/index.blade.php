<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - Admin</title>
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
            <a href="/dashboard" class="flex items-center space-x-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-lg transition">
                <span>← Kembali ke Dashboard</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-20 px-8 flex items-center border-b border-gray-200 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-800">Pesanan Masuk (Payment at Delivery)</h1>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm border-b">
                                <th class="px-6 py-4 font-semibold">ID Pesanan</th>
                                <th class="px-6 py-4 font-semibold">Pembeli</th>
                                <th class="px-6 py-4 font-semibold">Buku yang Dibeli</th>
                                <th class="px-6 py-4 font-semibold">Total</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800">#{{ $order->id }}</span><br>
                                    <span class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800">{{ $order->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <ul class="list-disc list-inside text-sm text-gray-700">
                                        @foreach($order->items as $item)
                                            <li>{{ $item->book->title }} <span class="font-bold">({{ $item->quantity }}x)</span></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-6 py-4 font-bold text-orange-600">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                        {{ $order->status }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-2">Metode: {{ strtoupper($order->payment_method) }}</p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 text-gray-500">
                                    Belum ada pesanan masuk dari user.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>