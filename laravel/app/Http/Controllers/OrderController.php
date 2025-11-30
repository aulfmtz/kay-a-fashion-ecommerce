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

        // Kalau belum pernah order, langsung balikin saja
        if ($orders->isEmpty()) {
            return ['orders' => $orders];
        }

        $orderIDs = $orders->pluck('orderID')->toArray();
        
        // 2. Ambil semua item pesanan dan detail produk (join order_items dan product)
        $orderItems = DB::table('order_items')
                        ->join('product', 'order_items.productID', '=', 'product.productID')
                        ->select('order_items.*', 'product.product_name', 'product.image_url')
                        ->whereIn('order_items.orderID', $orderIDs)
                        ->get()
                        ->groupBy('orderID');

        // 3. Ambil data shipping (kurir, status, dll)
        $shippings = DB::table('shipping')
            ->whereIn('orderID', $orderIDs)
            ->get()
            ->keyBy('orderID');

        foreach ($orders as $order) {
            $order->shipping = $shippings[$order->orderID] ?? null;
        }


        // 4. Gabungkan item + shipping ke dalam objek order
        foreach ($orders as $order) {
            $order->items    = $orderItems[$order->orderID] ?? collect([]);
            $order->shipping = $shippings[$order->orderID] ?? null;
            // sekarang di Blade kamu bisa akses: $order->shipping->carrier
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
    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        $user = Auth::user();
        $userId = $user->userID;

        // Ambil param "items" dari query, misal: "1,5,7"
        $itemsParam = $request->query('items');

        if ($itemsParam) {
            $productIds = collect(explode(',', $itemsParam))
                            ->map(fn($id) => (int) trim($id))
                            ->filter()
                            ->unique()
                            ->values()
                            ->all();
        } else {
            // Fallback: kalau gak ada param, pakai semua item di cart
            $productIds = Cart::where('userID', $userId)->pluck('productID')->toArray();
        }

        $cartItems = Cart::where('userID', $userId)
                        ->whereIn('productID', $productIds)
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Tidak ada produk yang dipilih untuk checkout.');
        }

        $totalAmount = 0;
        $itemsDetails = [];

        foreach ($cartItems as $item) {
            $product = Product::find($item->productID);
            if ($product) {
                $subtotal = $product->price * $item->quantity;
                $totalAmount += $subtotal;

                $itemsDetails[] = [
                    'product'  => $product,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($itemsDetails)) {
            return redirect()->route('cart')->with('error', 'Produk tidak ditemukan.');
        }

        return view('checkout', compact('user', 'itemsDetails', 'totalAmount'));
    }

    // 2. Proses Checkout (Simpan ke Database)
    public function placeOrder(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:Transfer,COD,E-Wallet',
            'courier'          => 'required|string',
        ]);

        // --- AMBIL PRODUCT YANG DI-CHECKOUT ---
        $itemsParam = $request->input('items');

        if ($itemsParam) {
            $productIds = collect(explode(',', $itemsParam))
                ->map(fn($id) => (int) trim($id))
                ->filter()
                ->unique()
                ->values()
                ->all();
        } else {
            $productIds = Cart::where('userID', $user->userID)->pluck('productID')->toArray();
        }

        if (empty($productIds)) {
            return redirect()->route('cart')->with('error', 'Tidak ada produk yang dipilih untuk checkout.');
        }

        // --- INI PENTING: AMBIL SHIPPING COST DARI FORM ---
        $shippingCost = (int) $request->input('shipping_cost', 0);

        DB::beginTransaction();

        try {
            $cartItems = Cart::where('userID', $user->userID)
                ->whereIn('productID', $productIds)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang kosong atau item tidak ditemukan.');
            }

            $totalProducts = 0;

            // HITUNG TOTAL PRODUK + CEK STOK
            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);

                if (!$product) {
                    throw new \Exception('Produk dengan ID ' . $item->productID . ' tidak ditemukan.');
                }

                if ($item->quantity > $product->stock_quantity) {
                    throw new \Exception(
                        'Stok tidak mencukupi untuk produk: ' . $product->product_name .
                        '. Stok tersisa: ' . $product->stock_quantity
                    );
                }

                $totalProducts += $product->price * $item->quantity;
            }

            // TOTAL + ONGKIR
            $grandTotal = $totalProducts + $shippingCost;

            // BUAT ORDER
            $order = Order::create([
                'userID'           => $user->userID,
                'order_date'       => now(),
                'status'           => 'Pending',
                'total_amount'     => $grandTotal,
                'shipping_address' => $request->shipping_address,
            ]);

            // ORDER ITEMS + KURANGI STOK
            foreach ($cartItems as $item) {
                $product = Product::find($item->productID);

                OrderItem::create([
                    'orderID'   => $order->orderID,
                    'productID' => $item->productID,
                    'quantity'  => $item->quantity,
                    'price'     => $product->price,
                ]);

                $product->stock_quantity -= $item->quantity;
                $product->save();
            }

            // PAYMENT
            Payment::create([
                'orderID'    => $order->orderID,
                'amount'     => $grandTotal,
                'pay_date'   => now(),
                'pay_method' => $request->payment_method,
                'status'     => 'Pending',
            ]);

            // SHIPPING  (INI YANG NGISI shipping_cost)
            Shipping::create([
                'orderID'            => $order->orderID,
                'tracking_number'    => 'TRK-' . strtoupper(uniqid()),
                'carrier'            => $request->courier,
                'shipping_cost'      => $shippingCost,      // <── WAJIB
                'status'             => 'Processing',
                'estimated_delivery' => now()->addDays(3),
            ]);

            // HAPUS ITEM YANG DI-CHECKOUT DARI CART
            Cart::where('userID', $user->userID)
                ->whereIn('productID', $productIds)
                ->delete();

            DB::commit();

            return redirect()
                ->route('profile', ['section' => 'order'])
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    //Buy Now
    public function buyNow(Request $request, $productId)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        $userId    = Auth::id();
        $productId = (int) $productId;
        $quantity  = max(1, (int) $request->input('quantity', 1));

        $product = Product::find($productId);
        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        // Cek stok (biar konsisten sama addToCart)
        if ($quantity > $product->stock_quantity) {
            return back()->with(
                'error',
                'Stok tidak mencukupi. Stok tersedia: ' . $product->stock_quantity . ' unit.'
            );
        }

        // Simpan / update ke tabel cart, supaya fungsi checkout & placeOrder yang lama tetap bisa dipakai
        $cartItem = Cart::where('userID', $userId)
                        ->where('productID', $productId)
                        ->first();

        if ($cartItem) {
            // pakai quantity yang dipilih di Buy Now
            $cartItem->quantity = $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'userID'    => $userId,
                'productID' => $productId,
                'quantity'  => $quantity,
            ]);
        }

        // Redirect ke halaman checkout, tapi hanya bawa 1 product ini
        return redirect()->route('checkout', [
            'items' => $productId,   // OrderController::checkout sudah ngerti param "items"
        ]);
    }

}