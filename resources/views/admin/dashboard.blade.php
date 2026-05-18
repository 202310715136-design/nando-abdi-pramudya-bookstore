@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-medium">Total Buku</p>
            <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $books->count() }}</h3>
        </div>
        <span class="text-3xl p-3 bg-indigo-50 text-indigo-600 rounded-lg">📚</span>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-medium">Kategori</p>
            <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $categories->count() }}</h3>
        </div>
        <span class="text-3xl p-3 bg-purple-50 text-purple-600 rounded-lg">🏷️</span>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-medium">Total User</p>
            <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $users->count() }}</h3>
        </div>
        <span class="text-3xl p-3 bg-green-50 text-green-600 rounded-lg">👥</span>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-medium">Pesanan Masuk</p>
            <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $orders->count() }}</h3>
        </div>
        <span class="text-3xl p-3 bg-amber-50 text-amber-600 rounded-lg">📦</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="space-y-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">＋ Tambah Kategori Buku</h3>
            <form action="/admin/category" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-indigo-700 transition">Simpan Kategori</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">＋ Tambah Data Buku</h3>
            <form action="/admin/book" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Buku</label>
                    <input type="text" name="title" required class="w-full border border-gray-300 p-2 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis</label>
                        <input type="text" name="author" required class="w-full border border-gray-300 p-2 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Stok Buku</label>
                        <input type="number" name="stock" required class="w-full border border-gray-300 p-2 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" required class="w-full border border-gray-300 p-2 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" required rows="3" class="w-full border border-gray-300 p-2 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cover Gambar</label>
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-gray-800 transition">Simpan Buku</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">🏷️ Kelola & Edit Kategori Buku</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                            <th class="p-3">Nama Kategori (Ubah langsung di kolom)</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @forelse($categories as $cat)
                        <tr>
                            <td class="p-3">
                                <form action="/admin/category/{{ $cat->id }}" method="POST" class="flex gap-2 items-center">
                                    @csrf 
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" required class="border border-gray-300 px-2 py-1 rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none w-full max-w-xs">
                                    <button type="submit" class="text-xs bg-emerald-500 text-white px-2.5 py-1.5 rounded-md hover:bg-emerald-600 transition font-bold">Simpan</button>
                                </form>
                            </td>
                            <td class="p-3 text-right">
                                <form action="/admin/category/{{ $cat->id }}" method="POST" onsubmit="return confirm('PENTING: Menghapus kategori ini juga akan menghapus seluruh data buku di dalamnya. Anda yakin?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-4 text-center text-gray-400 italic">Belum ada kategori data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📖 Katalog List & Kelola Data Buku</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                            <th class="p-3">Info Judul & Deskripsi</th>
                            <th class="p-3">Harga & Stok</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @forelse($books as $b)
                        <tr>
                            <td class="p-3">
                                <p class="font-bold text-gray-800 text-base">{{ $b->title }}</p>
                                <p class="text-xs text-gray-400">Penulis: <span class="text-gray-600 font-medium">{{ $b->author }}</span></p>
                                <p class="text-xs text-gray-400 italic line-clamp-1 mt-1 max-w-xs" title="{{ $b->description }}">{{ $b->description }}</p>
                            </td>
                            <td class="p-3">
                                <p class="text-indigo-600 font-black">Rp {{ number_format($b->price, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">Sisa Stok: <span class="font-bold text-gray-700">{{ $b->stock }}</span></p>
                            </td>
                            <td class="p-3 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" 
                                        onclick="openEditBookModal('{{ $b->id }}', '{{ addslashes($b->title) }}', '{{ addslashes($b->author) }}', '{{ $b->price }}', '{{ $b->stock }}', '{{ addslashes($b->description) }}', '{{ $b->category_id }}')"
                                        class="text-indigo-600 hover:text-indigo-900 font-bold text-sm">
                                        ✏️ Edit
                                    </button>

                                    <form action="/admin/book/{{ $b->id }}" method="POST" onsubmit="return confirm('Hapus buku ini dari katalog display user?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-gray-400 italic">Belum ada data buku di dalam database.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <h3 class="text-lg font-bold text-gray-900 mb-4">📋 Daftar Pesanan Masuk (Midtrans Status)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                            <th class="p-3">Invoice</th>
                            <th class="p-3">Nama Pembeli</th>
                            <th class="p-3">Total Tagihan</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @forelse($orders as $order)
                        <tr>
                            <td class="p-3 font-mono font-bold text-gray-700">{{ $order->order_code }}</td>
                            <td class="p-3 text-gray-800">{{ $order->user->name ?? 'User Terhapus' }}</td>
                            <td class="p-3 font-semibold text-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="p-3">
                                @if($order->status === 'success')
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full font-medium text-xs">Lunas (Siap Kirim)</span>
                                @elseif($order->status === 'pending')
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full font-medium text-xs">Menunggu Transfer</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full font-medium text-xs">Gagal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-400 italic">Belum ada transaksi pembelian masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">👥 Pelanggan Terdaftar</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                            <th class="p-3">Nama</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Bergabung Pada</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr>
                            <td class="p-3 text-gray-900 font-medium">{{ $user->name }}</td>
                            <td class="p-3 text-gray-600">{{ $user->email }}</td>
                            <td class="p-3 text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div id="editBookModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-4 pb-2 border-b">
            <h3 class="text-lg font-bold text-gray-900">✏️ Edit Data Buku</h3>
            <button type="button" onclick="closeEditBookModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        
        <form id="editBookForm" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Kategori</label>
                <select name="category_id" id="edit_category_id" required class="w-full border border-gray-300 p-2 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Judul Buku</label>
                <input type="text" name="title" id="edit_title" required class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Penulis</label>
                    <input type="text" name="author" id="edit_author" required class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Stok Buku</label>
                    <input type="number" name="stock" id="edit_stock" required class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Harga (Rp)</label>
                <input type="number" name="price" id="edit_price" required class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Deskripsi</label>
                <textarea name="description" id="edit_description" required rows="3" class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Ganti Gambar Cover <span class="text-gray-400 font-normal">(Opsional)</span></label>
                <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeEditBookModal()" class="w-1/3 bg-gray-100 text-gray-600 py-2 rounded-lg text-sm font-bold hover:bg-gray-200 transition">Batal</button>
                <button type="submit" class="w-2/3 bg-indigo-600 text-white py-2 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditBookModal(id, title, author, price, stock, description, categoryId) {
        // Mengubah endpoint form tujuan update secara dinamis berdasarkan ID Buku
        document.getElementById('editBookForm').action = '/admin/book/' + id;
        
        // Memasukkan data buku terpilih ke dalam kolom input modal
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_author').value = author;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_stock').value = stock;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_category_id').value = categoryId;
        
        // Membuka modal pop up ke layar
        document.getElementById('editBookModal').classList.remove('hidden');
    }

    function closeEditBookModal() {
        // Menyembunyikan kembali modal pop up
        document.getElementById('editBookModal').classList.add('hidden');
    }
</script>
@endsection