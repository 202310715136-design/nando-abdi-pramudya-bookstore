<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Cart, Order};
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('book')->get();
        $totalPrice = $cartItems->sum(fn($item) => $item->book->price * $item->quantity);

        $order = Order::create([
            'order_code' => 'INV-' . time(),
            'user_id' => auth()->id(),
            'total_price' => $totalPrice,
            'status' => 'pending' // 'pending' awal mula sebelum dibayar
        ]);

        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        $order->update(['snap_token' => $snapToken]);

        // Hapus Keranjang setelah Checkout
        Cart::where('user_id', auth()->id())->delete();

        return view('user.payment', compact('order', 'snapToken'));
    }

    /**
     * === FUNGSI NOTIFIKASI MIDTRANS (MODE SIMULASI PAKSA LUNAS) ===
     */
    public function callback(Request $request)
    {
        $payload = $request->all();
        
        // Tetap catat log kiriman untuk memastikan data masuk
        Log::info('Midtrans Notification Received (Test Mode): ', $payload);

        $orderId = $payload['order_id']; 

        // Mencari data order berdasarkan order_code di database
        $order = Order::where('order_code', $orderId)->first();

        // Jika data order tidak ditemukan
        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order Code tidak ditemukan di database.'
            ], 404);
        }

        // =====================================================================
        // JALUR POTONG KOMPAS: Apapun statusnya dari Midtrans, PAKSA langsung Lunas!
        // =====================================================================
        $order->update([
            'status' => 'Lunas' 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status berhasil dipaksa Lunas untuk kebutuhan testing di localhost.'
        ], 200);
    }
}