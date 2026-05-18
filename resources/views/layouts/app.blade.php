<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStores - Toko Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen font-sans">

    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-extrabold text-indigo-600 flex items-center gap-2">
                <span>📚</span> BookStores
            </a>
            
            <div class="flex items-center space-x-6 font-medium text-gray-600">
                <a href="/" class="hover:text-indigo-600 transition">Home</a>
                <a href="/about" class="hover:text-indigo-600 transition">About Us</a>
                
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="/admin/dashboard" class="bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-md hover:bg-indigo-200 transition">
                            <i class="fa-solid px-1 fa-gauge"></i> Admin Panel
                        </a>
                    @else
                        <a href="/cart" class="hover:text-indigo-600 transition flex items-center gap-1 relative">
                            <i class="fa-solid fa-cart-shopping"></i> Keranjang
                        </a>
                    @endif
                    
                    <span class="text-gray-300">|</span>
                    <span class="text-gray-800 font-semibold">👋 {{ auth()->user()->name }}</span>
                    
                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 transition">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-gray-600 hover:text-indigo-600 transition">Login</a>
                    <a href="/register" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 shadow-sm transition">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-sm">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <main class="container mx-auto px-6 py-8 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 mt-12">
        <div class="container mx-auto px-6 text-center text-gray-500 text-sm">
            &copy; 2026 BookStores App. projek Nando Abdi Pramudya Dibuat dengan Laravel 12 & Tailwind CSS.
        </div>
    </footer>

    @yield('scripts')
</body>
</html>