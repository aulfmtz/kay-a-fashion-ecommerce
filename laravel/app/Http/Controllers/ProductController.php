<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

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
    public function toggleWishlist($id, Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);

        if (!is_array($wishlist)) {
            $wishlist = [];
        }

        $wishlist = array_flatten($wishlist);
        $action = '';

        if (in_array((int)$id, $wishlist)) {
            // Hapus dari wishlist
            $wishlist = array_filter($wishlist, fn($item) => $item != $id);
            $action = 'removed';
        } else {
            // Tambahkan ke wishlist
            $wishlist[] = (int)$id; 
            $action = 'added';
        }

        // Encode kembali dan buat cookie baru
        $newWishlistCookie = cookie(
            'wishlist',
            json_encode(array_values($wishlist)),
            60 * 24 * 7 // 7 hari
        );
        
        // Jika request datang dari AJAX (wantsJson), kembalikan JSON
        if ($request->wantsJson()) {
            return Response::json([
                'success' => true, 
                'action' => $action, 
                'isWishlisted' => ($action === 'added'),
            ])->withCookie($newWishlistCookie);
        }

        // Jika bukan AJAX, redirect kembali (untuk tombol di halaman kategori)
        return back()->withCookie($newWishlistCookie);
    }
    
    public function wishlist(Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        if (!is_array($wishlist)) $wishlist = [];
        $wishlist = array_flatten($wishlist);

        if (empty($wishlist)) {
            $products = collect([]); // Gunakan collect() untuk array kosong yang kompatibel
        } else {
            $products = DB::table('product')
                        ->whereIn('productID', $wishlist)
                        ->get();
        }

        return view('wishlist', compact('products', 'wishlist'));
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
    public function addToCart($id, Request $request) // Tambahkan $request di sini
    {
        $cart = session()->get('cart', []);

        // Ambil kuantitas dari request (default 1 jika tidak ada/dari form kategori)
        $quantityToAdd = $request->input('quantity', 1); 
        $quantityToAdd = max(1, (int)$quantityToAdd); // Pastikan minimal 1 dan tipe integer

        $product = DB::table('product')->where('productID', $id)->first();

        if (!$product) return back()->with('error', 'Produk tidak ditemukan.');

        if (isset($cart[$id])) {
            // Jika produk sudah ada, tambahkan kuantitasnya
            $cart[$id]['quantity'] += $quantityToAdd;
        } else {
            // Jika produk belum ada, tambahkan produk baru
            $cart[$id] = [
                'id' => $id,
                'name' => $product->product_name,
                'price' => $product->price,
                'image' => $product->image_url,
                'quantity' => $quantityToAdd,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', $quantityToAdd . 'x ' . $product->product_name . ' telah ditambahkan ke keranjang!');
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
        $cart = session()->get('cart', []);

        if (!is_array($cart)) $cart = [];

        $cartIDs = array_keys($cart);

        if (empty($cartIDs)) {
            $products = [];
        } else {
            $products = DB::table('product')
                        ->whereIn('productID', $cartIDs)
                        ->get();
        }

        return view('cart', [
            'products' => $products,
            'cart' => $cart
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