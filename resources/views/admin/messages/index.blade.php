<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pesan Masuk - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Pesan Masuk dari User</h1>
            <a href="{{ url('/dashboard') }}" class="text-blue-500 hover:underline">Kembali ke Dashboard</a>
        </div>

        @if($messages->isEmpty())
            <p class="text-gray-500 text-center py-10">Belum ada pesan masuk.</p>
        @else
            <div class="space-y-4">
                @foreach($messages as $msg)
                    <div class="border border-gray-200 p-4 rounded-lg bg-gray-50">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-bold text-lg text-blue-600">{{ $msg->subject }}</h3>
                                <p class="text-sm text-gray-600">
                                    Dari: <span class="font-semibold">{{ $msg->user->name }}</span> ({{ $msg->user->email }})
                                </p>
                            </div>
                            <span class="text-xs text-gray-400">
                                {{ $msg->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>
                        <p class="text-gray-700 mt-3 bg-white p-3 rounded border border-gray-100">
                            {{ $msg->body }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>