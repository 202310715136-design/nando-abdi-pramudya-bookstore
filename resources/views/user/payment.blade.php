@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow-md border border-gray-100 p-8 text-center mt-10">
    <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
        💳
    </div>
    
    <h2 class="text-2xl font-extrabold text-gray-900 mb-2">Satu Langkah Lagi!</h2>
    <p class="text-sm text-gray-500 mb-6">Silakan selesaikan pembayaran online kamu agar pesanan buku bisa langsung diproses admin.</p>
    
    <div class="bg-gray-50 rounded-xl p-4 mb-6 text-left space-y-2.5 text-sm border border-gray-100">
        <div class="flex justify-between">
            <span class="text-gray-500">Nomor Invoice:</span>
            <span class="font-mono font-bold text-gray-800">{{ $order->order_code }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Metode:</span>
            <span class="font-medium text-gray-800">Midtrans Online Payment</span>
        </div>
        <div class="border-t border-gray-200 my-2 pt-2 flex justify-between items-center">
            <span class="text-gray-700 font-semibold">Total Tagihan:</span>
            <span class="text-xl font-black text-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <button id="pay-button" class="w-full bg-green-500 text-white py-3.5 rounded-xl font-bold text-base shadow-sm hover:bg-green-600 transition flex items-center justify-center gap-2">
        <i class="fa-solid fa-shield-halved"></i> Bayar Sekarang via Midtrans
    </button>
    
    <a href="/" class="block text-xs text-gray-400 mt-4 hover:text-indigo-600 transition">Kembali ke Beranda</a>
</div>
@endsection

@section('scripts')
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    
    payButton.addEventListener('click', function (e) {
        e.preventDefault();
        
        // Membuka Pop-Up Midtrans Snap Token yang dikirim dari controller
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                alert("Luar biasa! Pembayaran Anda sukses diterima.");
                window.location.href = "/";
            },
            onPending: function(result){
                alert("Kami menunggu pembayaran Anda ditransfer.");
            },
            onError: function(result){
                alert("Ups, Pembayaran gagal dilakukan. Silakan coba kembali.");
            }
        });
    });
</script>
@endsection