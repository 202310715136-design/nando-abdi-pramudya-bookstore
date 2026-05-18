@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-6">
    <h1 class="text-3xl font-black text-gray-900 mb-6">🛒 Keranjang Belanja Anda</h1>

    @if($cartItems->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
            <span class="text-5xl">🛍️</span>
            <h3 class="text-xl font-bold text-gray-800 mt-4">Keranjangmu masih kosong</h3>
            <p class="text-gray-500 text-sm mt-1 mb-6">Yuk, cari dan temukan buku favoritmu terlebih dahulu.</p>
            <a href="/" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-indigo-700 transition">
                Mulai Jelajahi Buku
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-24 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-200">
                                @if($item->book->image)
                                    <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl">📖</span>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-base line-clamp-1">{{ $item->book->title }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Penulis: {{ $item->book->author }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">Harga Satuan: Rp {{ number_format($item->book->price, 0, ',', '.') }}</p>
                                
                                <form action="/cart/update/{{ $item->id }}" method="POST" class="flex items-center gap-2 mt-2">
                                    @csrf 
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->book->stock }}" class="w-14 border border-gray-300 p-1 text-center rounded text-xs outline-none focus:ring-2 focus:ring-indigo-500">
                                    <button type="submit" class="text-xs bg-indigo-50 text-indigo-600 border border-indigo-200 px-2 py-1 rounded hover:bg-indigo-100 transition font-bold">Update</button>
                                </form>
                            </div>
                        </div>

                        <div class="w-full sm:w-auto text-right flex sm:flex-col justify-between sm:items-end items-center gap-2 border-t sm:border-0 pt-2 sm:pt-0">
                            <form action="/cart/delete/{{ $item->id }}" method="POST" onsubmit="return confirm('Keluarkan buku ini dari daftar belanja?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold flex items-center gap-1">
                                    🗑️ Hapus Item
                                </button>
                            </form>
                            <span class="text-base font-black text-gray-800">
                                Rp {{ number_format($item->book->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>
                
                <div class="space-y-3 text-sm pb-4 border-b border-gray-100">
                    <div class="flex justify-between text-gray-500">
                        <span>Total Item</span>
                        <span class="font-semibold text-gray-800">{{ $cartItems->sum('quantity') }} Buku</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Metode Pembayaran</span>
                        <span class="font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded text-xs border border-indigo-100">Midtrans Online</span>
                    </div>
                </div>

                <div class="flex justify-between items-center my-4">
                    <span class="text-gray-800 font-bold">Total Harga:</span>
                    <span class="text-xl font-black text-indigo-600">
                        Rp {{ number_format($cartItems->sum(function($item) { return $item->book->price * $item->quantity; }), 0, ',', '.') }}
                    </span>
                </div>

                <form action="/checkout" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-sm flex items-center justify-center gap-2">
                        Lanjut ke Pembayaran ➔
                    </button>
                </form>

                <p class="text-center text-xs text-gray-400 mt-4 leading-relaxed">
                    *Pesanan akan diproses kirim oleh admin setelah status pembayaran dikonfirmasi lunas oleh sistem Midtrans.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection