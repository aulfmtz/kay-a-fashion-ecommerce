<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth; // <-- 🎯 TAMBAHKAN BARIS INI 🎯
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;

/**
 * Helper function untuk meratakan array (digunakan untuk memproses cookie wishlist)
 * Ini adalah fungsi yang Anda definisikan di kode sebelumnya.
 */
function array_flatten($array) {
    $result = [];
    foreach ($array as $item) {
        if (is_array($item)) {
            $result = array_merge($result, array_flatten($item));
        } else {
            // Pastikan ID produk adalah integer jika disimpan sebagai string di cookie
            $result[] = (int)$item; 
        }
    }
    return $result;
}

class ProductController extends Controller
{
    // =======================================================
    // HALAMAN UTAMA & KATEGORI
    // =======================================================

    public function dashboard(Request $request)
    { 
        // Ambil wishlist untuk menampilkan status ikon hati di dashboard
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];

        $products = DB::table('product')
                    ->inRandomOrder()
                    ->limit(20)
                    ->get();

        return view('dashboard', compact('products', 'wishlist'));
    }

    public function women(Request $request)
    {
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];

        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 1)
                    ->orderBy('productID', 'DESC')
                    ->get();

        return view('women', compact('products', 'wishlist'));
    }

    public function men(Request $request)
    {
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];

        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 2)
                    ->orderBy('productID', 'DESC')
                    ->get();

        return view('men', compact('products', 'wishlist'));
    }

    public function accessories(Request $request)
    { 
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];

        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 3) 
                    ->orderBy('productID', 'DESC')
                    ->get();

        return view('accessories', compact('products', 'wishlist'));
    }

    // =======================================================
    // 1. DETAIL PRODUK (show) - DILENGKAPI
    // =======================================================
    public function show($id, Request $request)
    {
        // 1. Ambil data produk
        $product = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.productID', $id)
                    ->first();

        if (!$product) {
            abort(404, 'Product not found.');
        }

        // 2. Cek status Wishlist
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        $wishlist = array_flatten($wishlist);
        
        // Cek apakah productID ada di dalam array wishlist
        $isWishlisted = in_array($product->productID, $wishlist); 

        // 3. Kirim data ke view
        return view('product-detail', compact('product', 'isWishlisted'));
    }

    // =======================================================
    // 2. WISHLIST ACTIONS (toggleWishlist) - DILENGKAPI UNTUK AJAX
    // =======================================================
    public function toggleWishlist($id, Request $request)
    {
        // Pastikan user login
        if (!Auth::check()) {
            return $request->wantsJson() 
                ? Response::json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $action = '';

        // Cari item wishlist di tabel 'wishlist' yang terkait dengan USER INI
        $wishlistItem = Wishlist::where('userID', $userId)
                            ->where('productID', $productId)
                            ->first();

        if ($wishlistItem) {
            // Hapus (memastikan hanya user ini yang bisa menghapus itemnya)
            $wishlistItem->delete();
            $action = 'removed';
        } else {
            // Tambahkan ke tabel 'wishlist'
            Wishlist::create([
                'userID' => $userId, // INI yang mengaitkan ke user
                'productID' => $productId,
            ]);
            $action = 'added';
        }

        // Response
        if ($request->wantsJson()) {
            return Response::json([
                'success' => true, 
                'action' => $action, 
                'isWishlisted' => ($action === 'added'),
            ]);
        }
        return back();
    }
    
    public function wishlist(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();

        // 1. Ambil semua ID produk dari tabel 'wishlist' untuk user ini
        $wishlistProductIds = Wishlist::where('userID', $userId)
                                    ->pluck('productID')
                                    ->toArray(); 

        // 2. Ambil detail produk yang sesuai
        if (empty($wishlistProductIds)) {
            $products = collect([]);
        } else {
            // Menggunakan Model Product (asumsi terhubung ke tabel 'product')
            $products = Product::whereIn('productID', $wishlistProductIds)->get();
        }
        
        return view('wishlist', [
            'products' => $products, 
            'wishlist' => $wishlistProductIds 
        ]);
    }
    public function removeFromWishlist($id, Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];

        $wishlist = array_filter($wishlist, fn($item) => $item != $id);

        return back()->withCookie(cookie(
            'wishlist',
            json_encode(array_values($wishlist)),
            60 * 24 * 7
        ));
    }


    // =======================================================
    // 3. CART ACTIONS (addToCart) - DILENGKAPI UNTUK KUANTITAS
    // =======================================================
    public function addToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Silakan login untuk menambahkan item ke keranjang.');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $quantity = $request->input('quantity', 1); 

        // Cari Cart Item di tabel 'cart' yang terkait dengan USER INI
        $cartItem = Cart::where('userID', $userId)
                        ->where('productID', $productId)
                        ->first();

        if ($cartItem) {
            // Jika sudah ada, tambahkan quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Jika belum ada, buat item baru
            Cart::create([
                'userID' => $userId, // INI yang mengaitkan ke user
                'productID' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }


    public function cart(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();
        
        // Ambil semua item cart (termasuk quantity) user ini dari tabel 'cart'
        $cartItems = Cart::where('userID', $userId)->get();

        $productIds = $cartItems->pluck('productID')->toArray();
        
        // Ambil detail produk
        $products = Product::whereIn('productID', $productIds)->get();

        // Buat mapping: productID => Cart Item Object (untuk akses quantity cepat di view)
        $cartMap = $cartItems->keyBy('productID'); 

        return view('cart', [
            'products' => $products,
            'cartMap' => $cartMap, // Kirim map quantity/item cart
        ]);
    }


    public function updateCart($id, Request $request)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back();
        }

        if ($request->action === 'increase') {
            $cart[$id]['quantity']++;
        } elseif ($request->action === 'decrease' && $cart[$id]['quantity'] > 1) {
            $cart[$id]['quantity']--;
        }

        session()->put('cart', $cart);
        return back();
    }

    public function search(Request $request)
    {
        // 1. Ambil keyword pencarian dari input 'query'
        $keyword = $request->input('query'); 

        // 2. Ambil wishlist untuk ikon hati
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];
        $wishlist = array_flatten($wishlist);

        // 3. Lakukan pencarian di database
        // Kita mencari di product_name, description, category_name, dan subCategory_name
        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where(function ($query) use ($keyword) {
                        // Mencari di product_name
                        $query->where('product_name', 'like', "%{$keyword}%")
                              // Mencari di description
                              ->orWhere('description', 'like', "%{$keyword}%")
                              // Mencari di category_name
                              ->orWhere('category.category_name', 'like', "%{$keyword}%")
                              // Mencari di subCategory_name
                              ->orWhere('sub_category.subCategory_name', 'like', "%{$keyword}%");
                    })
                    ->orderBy('productID', 'DESC')
                    ->get();
        
        // 4. Kirim data ke view baru (misalnya, search_results.blade.php)
        return view('search_result', compact('products', 'wishlist', 'keyword'));
    }

}