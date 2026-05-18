@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-6">
    <div class="text-center mb-12">
        <span class="text-indigo-600 font-bold uppercase tracking-wider text-sm bg-indigo-50 px-3 py-1.5 rounded-full">Tentang Kami</span>
        <h1 class="text-4xl font-black text-gray-900 mt-3">Mengenal Lebih Dekat BookStores</h1>
        <p class="text-lg text-gray-500 mt-2 max-w-2xl mx-auto">Kami berkomitmen untuk menyediakan akses literasi terbaik, termudah, dan terpercaya bagi seluruh masyarakat Indonesia.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-12">
        <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi & Misi Kami</h3>
            <p class="text-gray-600 leading-relaxed mb-4">
                Di era digital yang serba cepat ini, **BookStores** hadir sebagai jembatan ilmu yang menghubungkan para pembaca dengan karya-karya terbaik dari penulis lokal maupun internasional.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Kami percaya bahwa setiap buku memiliki pembacanya sendiri, dan setiap lembaran yang dibaca adalah langkah kecil menuju peradaban yang lebih cerdas. Oleh karena itu, kami menyediakan sistem belanja online yang praktis dan aman, terintegrasi langsung dengan payment gateway **Midtrans**.
            </p>
        </div>
        <div class="bg-indigo-50 rounded-2xl p-8 flex flex-col justify-center border border-indigo-100/50">
            <h4 class="text-indigo-900 font-extrabold text-xl mb-3">✨ Keunggulan Belanja di Sini:</h4>
            <ul class="space-y-3 text-indigo-950 font-medium text-sm">
                <li class="flex items-center gap-2"><span class="text-base">🛡️</span> Pembayaran Aman & Instan via Midtrans</li>
                <li class="flex items-center gap-2"><span class="text-base">📦</span> Pengiriman Cepat (Payment at Delivery)</li>
                <li class="flex items-center gap-2"><span class="text-base">📚</span> Koleksi Buku Terkurasi & 100% Original</li>
                <li class="flex items-center gap-2"><span class="text-base">💬</span> Layanan Hubungi Admin yang Responsif</li>
            </ul>
        </div>
    </div>

    <div class="bg-gray-900 text-white p-8 rounded-2xl text-center shadow-lg">
        <h3 class="text-xl font-bold mb-2">Butuh Bantuan Lebih Lanjut?</h3>
        <p class="text-gray-400 text-sm max-w-xl mx-auto mb-6">Jika Anda memiliki kendala teknis dalam proses checkout atau pertanyaan seputar ketersediaan stok buku, jangan ragu untuk mengirimkan pesan via formulir kontak di halaman utama.</p>
        <a href="/" class="inline-block bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-indigo-700 transition">Kembali Belanja</a>
    </div>
</div>
@endsection