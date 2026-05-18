<?php

namespace App\Http\Controllers;

use App\Models\{Book, Category, Cart, Message};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request) {
        $query = Book::query();
        
        // 1. Fitur Pencarian Berdasarkan Judul Buku (Bawaan)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Fitur Tambahan: Filter Berdasarkan Kategori yang Dipilih User
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Mengambil buku dengan urutan terbaru, lalu dikirim ke view user.index
        $books = $query->latest()->get();
        $categories = Category::all();

        return view('user.index', compact('books', 'categories'));
    }

    public function addToCart(Request $request, $id) {
        Cart::create([
            'user_id' => auth()->id(),
            'book_id' => $id,
            'quantity' => 1
        ]);
        return back()->with('success', 'Buku dimasukkan ke keranjang!');
    }

    public function cart() {
        $cartItems = Cart::where('user_id', auth()->id())->with('book')->get();
        return view('user.cart', compact('cartItems'));
    }

    public function contact(Request $request) {
        Message::create($request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]));
        return back()->with('success', 'Pesan terkirim ke admin!');
    }

    // === MANAJEMEN KATEGORI ===
    public function updateCategory(Request $request, $id) {
        $category = Category::findOrFail($id);
        $category->update($request->validate(['name' => 'required']));
        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function deleteCategory($id) {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    // === MANAJEMEN BUKU ===
    public function updateBook(Request $request, $id) {
        $book = Book::findOrFail($id);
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
            // Hapus gambar lama jika ada
            if($book->image) { Storage::disk('public')->delete($book->image); }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);
        return back()->with('success', 'Data buku berhasil diperbarui!');
    }

    public function deleteBook($id) {
        $book = Book::findOrFail($id);
        if($book->image) { Storage::disk('public')->delete($book->image); }
        $book->delete();
        return back()->with('success', 'Buku berhasil dihapus!');
    }

    public function updateCart(Request $request, $id) {
        $cartItem = Cart::where('user_id', auth()->id())->findOrFail($id);
        
        $request->validate(['quantity' => 'required|numeric|min:1']);
        
        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Jumlah pesanan berhasil diubah!');
    }

    public function deleteCart($id) {
        $cartItem = Cart::where('user_id', auth()->id())->findOrFail($id);
        $cartItem->delete();
        
        return back()->with('success', 'Buku dihapus dari keranjang.');
    }
}