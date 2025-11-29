<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\Product;

class OrderController extends Controller
{
    // 1. Tampilkan Halaman Checkout
    public function checkout()
    {
        $user = Auth::user();
        
        // Ambil item dari keranjang
        $cartItems = Cart::where('userID', $user->userID)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total dan ambil detail produk
        $totalAmount = 0;
        $itemsDetails = [];

        foreach ($cartItems as $item) {
            $product = Product::find($item->productID);
            if ($product) {
                $subtotal = $product->price * $item->quantity;
                $totalAmount += $subtotal;
                
                $itemsDetails[] = [
                    'product' => $product,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('checkout', compact('user', 'itemsDetails', 'totalAmount'));
    }

    // 2. Proses Checkout (Simpan ke Database)
    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        
        // Validasi input
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:Transfer,COD,E-Wallet',
            'courier' => 'required|string'
        ]);

        // Gunakan Database Transaction agar data aman
        // (Jika satu gagal, semua batal disimpan)
        DB::beginTransaction();

        try {
            $cartItems = Cart::where('userID', $user->userID)->get();
            
            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang kosong.');
            }

            // A. Hitung Total Lagi (untuk keamanan, jangan ambil dari request)
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);
                $totalAmount += $product->price * $item->quantity;
            }

            // B. Buat Record ORDER
            $order = Order::create([
                'userID' => $user->userID,
                'order_date' => now(),
                'status' => 'Pending', // Status awal
                'total_amount' => $totalAmount,
                'shipping_address' => $request->shipping_address
            ]);

            // C. Pindahkan item dari Cart ke ORDER_ITEMS
            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);
                
                OrderItem::create([
                    'orderID' => $order->orderID,
                    'productID' => $item->productID,
                    'quantity' => $item->quantity,
                    'price' => $product->price // Simpan harga saat beli
                ]);

                // Opsional: Kurangi stok produk di sini
                // $product->decrement('stock_quantity', $item->quantity);
            }

            // D. Buat Record PAYMENT
            Payment::create([
                'orderID' => $order->orderID,
                'amount' => $totalAmount,
                'pay_date' => now(),
                'pay_method' => $request->payment_method,
                'status' => 'Pending' // Bayar nanti/COD
            ]);

            // E. Buat Record SHIPPING
            Shipping::create([
                'orderID' => $order->orderID,
                'tracking_number' => 'TRK-' . strtoupper(uniqid()), // Simulasi resi
                'carrier' => $request->courier,
                'status' => 'Processing',
                'estimated_delivery' => now()->addDays(3) // Estimasi 3 hari
            ]);

            // F. KOSONGKAN KERANJANG
            Cart::where('userID', $user->userID)->delete();

            // Commit Transaksi (Simpan permanen)
            DB::commit();

            return redirect()->route('profile', ['section' => 'order'])->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            // Jika ada error, batalkan semua perubahan database
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
