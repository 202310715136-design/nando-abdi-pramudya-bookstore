@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 md:p-12 text-white mb-10 shadow-xl">
    <div class="max-w-2xl">
        <h1 class="text-4xl md:text-5xl font-black mb-4">Temukan Jendela Duniamu di Sini</h1>
        <p class="text-indigo-100 text-lg mb-6">Ribuan buku berkualitas dari berbagai kategori siap menemani perjalanan belajarmu.</p>
        
        <form action="/" method="GET" class="flex gap-2 bg-white p-2 rounded-xl shadow-md text-gray-800">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku atau nama penulis..." class="w-full px-3 py-2 focus:outline-none rounded-lg text-base">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>
        </form>
    </div>
</div>

<div class="mb-8">
    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">📁 Pilih Kategori Favoritmu:</h3>
    <div class="flex flex-wrap gap-2">
        <a href="{{ request()->url() }}" 
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('category') ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-650 hover:bg-gray-200' }}">
            📚 Semua Buku
        </a>

        @foreach($categories as $cat)
            <a href="{{ request()->fullUrlWithQuery(['category' => $cat->id]) }}" 
               class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('category') == $cat->id ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-650 hover:bg-gray-200' }}">
                🏷️ {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    @forelse($books as $book)
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div>
                <span class="inline-block bg-indigo-50 text-indigo-600 text-[10px] font-extrabold px-2.5 py-1 rounded-md mb-3 uppercase">
                    {{ $book->category->name ?? 'Umum' }}
                </span>
                
                <img src="{{ $book->image ? asset('storage/'.$book->image) : 'https://placehold.co/400x600?text=No+Cover' }}" 
                     class="w-full aspect-[3/4] object-cover rounded-lg mb-3 shadow-sm" alt="{{ $book->title }}">
                
                <h4 class="font-bold text-gray-900 text-sm line-clamp-2" title="{{ $book->title }}">{{ $book->title }}</h4>
                <p class="text-xs text-gray-400 mt-0.5">Oleh: {{ $book->author }}</p>
            </div>
            
            <div class="mt-4">
                <p class="text-indigo-600 font-black text-base">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
            <p class="text-gray-400 italic text-sm">Yah, belum ada koleksi buku untuk kategori ini. Pilih kategori lain yuk!</p>
            <a href="{{ request()->url() }}" class="text-xs text-indigo-600 font-bold underline mt-2 inline-block">Kembali ke Semua Buku</a>
        </div>
    @endforelse
</div>

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-extrabold text-gray-800">Koleksi Buku Terbaru</h2>
    @if(request('search'))
        <a href="/" class="text-sm text-indigo-600 hover:underline">Reset Pencarian</a>
    @endif
</div>

@if($books->isEmpty())
    <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-gray-100">
        <span class="text-4xl">📭</span>
        <p class="text-gray-500 mt-2">Buku yang kamu cari tidak ditemukan.</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($books as $book)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300 flex flex-col justify-between">
            <div>
                <div class="bg-gray-100 h-64 flex items-center justify-center overflow-hidden">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-6xl text-gray-300">📖</span>
                    @endif
                </div>
                
                <div class="p-5">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">{{ $book->category->name ?? 'Umum' }}</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1 line-clamp-1" title="{{ $book->title }}">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Penulis: <span class="font-medium text-gray-700">{{ $book->author }}</span></p>
                    <p class="text-xs text-gray-400 mt-2 line-clamp-2">{{ $book->description }}</p>
                </div>
            </div>

            <div class="p-5 pt-0">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xl font-black text-indigo-600">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Stok: {{ $book->stock }}</span>
                </div>
                
                <form action="/cart/add/{{ $book->id }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white py-2.5 rounded-xl font-bold text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i> Masuk Keranjang
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif

<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 max-w-md mx-auto">
    <h3 class="text-lg font-bold text-gray-950 mb-1">💬 Ada Pertanyaan? Hubungi Admin</h3>
    <p class="text-xs text-gray-500 mb-4">Kirimkan kritik, saran, atau pertanyaanmu langsung kepada tim kami melalui WhatsApp.</p>
    
    <div class="space-y-4">
        <div>
            <label class="block text-xs font-bold text-gray-750 mb-1 uppercase tracking-wide">Nama Anda</label>
            <input type="text" id="wa_name" placeholder="Masukkan nama lengkap" required 
                class="w-full border border-gray-300 p-2.5 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-750 mb-1 uppercase tracking-wide">Isi Pesan / Pertanyaan</label>
            <textarea id="wa_message" rows="4" placeholder="Tulis kritik, saran, atau pertanyaanmu di sini..." required 
                class="w-full border border-gray-300 p-2.5 rounded-lg text-sm outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <button type="button" onclick="sendToWhatsApp()" 
            class="w-full bg-emerald-600 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-emerald-700 transition shadow-sm flex items-center justify-center gap-2">
            🟢 Kirim via WhatsApp
        </button>
    </div>
</div>

<script>
    function sendToWhatsApp() {
        // 1. PENTING: Ganti nomor di bawah ini dengan nomor WhatsApp Admin kamu.
        // Wajib menggunakan kode negara (62 untuk Indonesia) dan TANPA spasi, TANPA tanda plus (+).
        // Contoh: jika nomornya 0812-3456-7890, maka tulis: 6281234567890
        const adminPhoneNumber = "6281398400432"; 

        // 2. Ambil data inputan dari user
        const userName = document.getElementById('wa_name').value.trim();
        const userMessage = document.getElementById('wa_message').value.trim();

        // 3. Validasi sederhana agar user tidak mengirimkan pesan kosong
        if (userName === "" || userMessage === "") {
            alert("Harap isi Nama dan Pesan Anda terlebih dahulu sebelum mengirim!");
            return;
        }

        // 4. Susun template pesan teks agar terlihat rapi saat masuk ke chat WA Admin
        const textTemplate = `Halo Admin Toko Buku,\n\n` +
                             `*Nama:* ${userName}\n` +
                             `*Pesan:* ${userMessage}\n\n` +
                             `Mohon dibantu informasinya ya min, terima kasih.`;

        // 5. Encode teks ke dalam format URL agar karakter spasi/enter terbaca sistem web
        const encodedText = encodeURIComponent(textTemplate);

        // 6. Buat link WhatsApp API lengkap
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${adminPhoneNumber}&text=${encodedText}`;

        // 7. Buka link tersebut di tab baru browser pelanggan
        window.open(whatsappUrl, '_blank');
    }
</script>
@endsection