<!DOCTYPE html>
<html>
<head>
    <title>Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 h-screen bg-gray-900 text-white p-5 fixed">

        <h1 class="text-xl font-bold mb-6">📦 Inventaris</h1>

        <nav class="space-y-2">

            <a href="/dashboard"
               class="block px-3 py-2 rounded hover:bg-gray-700">
               🏠 Dashboard
            </a>

            <a href="/barang"
               class="block px-3 py-2 rounded hover:bg-gray-700">
               📦 Barang
            </a>

            <a href="/kategori"
               class="block px-3 py-2 rounded hover:bg-gray-700">
               🗂️ Kategori
            </a>

        </nav>

        <div class="absolute bottom-5 left-5 right-5">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full bg-red-500 py-2 rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="ml-64 w-full p-6">

        @yield('content')

    </div>

</div>

</body>
</html>