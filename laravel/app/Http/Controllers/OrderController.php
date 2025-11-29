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
use Illuminate\Support\Collection;

class OrderController extends Controller
{
    // Fungsi baru untuk mengembalikan data order history ke AuthController
    public function getOrderHistoryData()
    {
        if (!Auth::check()) {
            return ['orders' => collect([])];
        }
        $userID = Auth::id();

        // 1. Ambil data pesanan utama
        $orders = DB::table('order')
                    ->where('userID', $userID)
                    ->orderBy('order_date', 'DESC')
                    ->get();

        $orderIDs = $orders->pluck('orderID')->toArray();
        
        // 2. Ambil semua item pesanan dan detail produk (join order_item dan product)
        $orderItems = DB::table('order_items')
                        ->join('product', 'order_items.productID', '=', 'product.productID')
                        ->select('order_items.*', 'product.product_name', 'product.image_url')
                        ->whereIn('order_items.orderID', $orderIDs)
                        ->get()
                        ->groupBy('orderID'); 

        // 3. Gabungkan item ke dalam objek order
        foreach ($orders as $order) {
            $order->items = $orderItems[$order->orderID] ?? collect([]);
        }

        return ['orders' => $orders];
    }
    
    // Fungsi untuk memperbarui status pesanan (Sudah dibayar/Sudah diterima)
    public function updateOrderStatus($orderID, Request $request)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Anda harus login.');
        }
        $userID = Auth::id();
        $newStatus = $request->input('new_status');

        $order = DB::table('order')
                    ->where('orderID', $orderID)
                    ->where('userID', $userID)
                    ->first();

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $validUpdate = false;
        $successMessage = 'Status pesanan berhasil diperbarui.';
        
        if ($newStatus == 'Sudah dibayar' && $order->status == 'Pending') {
            $validUpdate = true;
            $successMessage = 'Pesanan #'.$orderID.' dikonfirmasi. Status: Sudah Dibayar.';
        } elseif ($newStatus == 'Sudah diterima' && $order->status == 'Sudah dibayar') {
            $validUpdate = true;
            $successMessage = 'Pesanan #'.$orderID.' telah selesai (Sudah Diterima).';
        }

        if ($validUpdate) {
            DB::table('order')
              ->where('orderID', $orderID)
              ->update(['status' => $newStatus]);
                              
            return back()->with('success', $successMessage);
        }

        return back()->with('error', 'Aksi tidak valid atau status pesanan belum siap diperbarui.');
    }

    // 1. Tampilkan Halaman Checkout
    public function checkout()
    {
        $user = Auth::user();
        
        $cartItems = Cart::where('userID', $user->userID)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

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
        
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:Transfer,COD,E-Wallet',
            'courier' => 'required|string'
        ]);

        DB::beginTransaction();

        try {
            $cartItems = Cart::where('userID', $user->userID)->get();
            
            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang kosong.');
            }

            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);
                $totalAmount += $product->price * $item->quantity;
            }

            $order = Order::create([
                'userID' => $user->userID,
                'order_date' => now(),
                'status' => 'Pending', 
                'total_amount' => $totalAmount,
                'shipping_address' => $request->shipping_address
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);
                
                OrderItem::create([
                    'orderID' => $order->orderID,
                    'productID' => $item->productID,
                    'quantity' => $item->quantity,
                    'price' => $product->price 
                ]);
            }

            Payment::create([
                'orderID' => $order->orderID,
                'amount' => $totalAmount,
                'pay_date' => now(),
                'pay_method' => $request->payment_method,
                'status' => 'Pending' 
            ]);

            Shipping::create([
                'orderID' => $order->orderID,
                'tracking_number' => 'TRK-' . strtoupper(uniqid()), 
                'carrier' => $request->courier,
                'status' => 'Processing',
                'estimated_delivery' => now()->addDays(3) 
            ]);

            Cart::where('userID', $user->userID)->delete();

            DB::commit();

            return redirect()->route('profile', ['section' => 'order'])->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}