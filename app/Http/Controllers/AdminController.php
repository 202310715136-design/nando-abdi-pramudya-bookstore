<?php

namespace App\Http\Controllers;
use App\Models\{Category, Book, User, Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard() {
        return view('admin.dashboard', [
            'books' => Book::all(),
            'categories' => Category::all(),
            'users' => User::where('role', 'user')->get(),
            'orders' => Order::with('user')->get()
        ]);
    }
    // Logika CRUD Kategori & Buku dapat ditambahkan di bawah ini (Store, Update, Delete)
    public function storeCategory(Request $request) {
        Category::create($request->validate(['name' => 'required']));
        return back()->with('success', 'Kategori berhasil ditambahkan');
    }
    public function storeBook(Request $request) {
        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image'
        ]);
        if($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }
        Book::create($data);
        return back()->with('success', 'Buku berhasil ditambahkan');
    }

// ... kode fungsi lainnya ...

public function updateBook(Request $request, $id)
{
    // 1. Validasi data yang masuk dari form modal edit
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title'       => 'required|string|max:255',
        'author'      => 'required|string|max:255',
        'stock'       => 'required|integer|min:0',
        'price'       => 'required|numeric|min:0',
        'description' => 'required|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    // 2. Cari data buku yang mau di-edit
    $book = Book::findOrFail($id);

    // 3. Siapkan data baru untuk di-update
    $data = [
        'category_id' => $request->category_id,
        'title'       => $request->title,
        'author'      => $request->author,
        'stock'       => $request->stock,
        'price'       => $request->price,
        'description' => $request->description,
    ];

    // 4. Jika ada upload gambar baru, hapus gambar lama dan simpan yang baru
    if ($request->hasFile('image')) {
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }
        $data['image'] = $request->file('image')->store('books', 'public');
    }

    // 5. Eksekusi update data ke database
    $book->update($data);

    // 6. Kembalikan ke halaman dashboard dengan pesan sukses
    return redirect()->back()->with('success', 'Data buku berhasil diperbarui!');
}

public function deleteCategory($id)
{
    // 1. Cari data kategori yang ingin dihapus berdasarkan ID
    $category = Category::findOrFail($id);

    // 2. Cari semua buku yang berada di dalam kategori ini
    // Hubungan relasi biasanya bernama 'books' di dalam Model Category
    foreach ($category->books as $book) {
        // Jika buku memiliki gambar cover, hapus file gambarnya dari storage agar tidak memenuhi server
        if ($book->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($book->image);
        }
    }

    // 3. Hapus kategori dari database 
    // (Jika kamu menggunakan Cascade Delete di migration, buku-buku di dalamnya akan otomatis ikut terhapus)
    $category->delete();

    // 4. Redirect kembali ke halaman dashboard dengan notifikasi sukses
    return redirect()->back()->with('success', 'Kategori beserta seluruh buku di dalamnya berhasil dihapus!');
}

public function deleteBook($id)
{
    // 1. Cari data buku berdasarkan ID, jika tidak ada langsung munculkan error 404
    $book = Book::findOrFail($id);

    // 2. Cek apakah buku memiliki gambar cover, jika ada hapus dari file storage agar hemat ruang disk
    if ($book->image) {
        Storage::disk('public')->delete($book->image);
    }

    // 3. Hapus data buku dari database
    $book->delete();

    // 4. Kembalikan ke halaman dashboard dengan pesan sukses
    return redirect()->back()->with('success', 'Buku berhasil dihapus dari katalog!');
}

public function updateCategory(Request $request, $id)
{
    // 1. Validasi nama kategori yang diinput
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    // 2. Cari data kategori berdasarkan ID, jika tidak ketemu akan memunculkan error 404
    $category = Category::findOrFail($id);

    // 3. Update nama kategori di database
    $category->update([
        'name' => $request->name
    ]);

    // 4. Kembali ke halaman dashboard dengan flash message sukses
    return redirect()->back()->with('success', 'Nama kategori berhasil diubah!');
}

}
