<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth; 
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;

class ProductController extends Controller
{
    // Helper function private untuk mengambil wishlist user yang sedang login
    private function getUserWishlist()
    {
        if (Auth::check()) {
            // Jika user login, ambil array productID dari tabel wishlist database
            return Wishlist::where('userID', Auth::id())
                           ->pluck('productID')
                           ->toArray();
        }
        // Jika tidak login, kembalikan array kosong
        return [];
    }

    // =======================================================
    // HALAMAN UTAMA & KATEGORI
    // =======================================================

    public function dashboard(Request $request)
    { 
        // PERBAIKAN: Ambil dari Database via helper
        $wishlist = $this->getUserWishlist();

        $products = DB::table('product')
                    ->inRandomOrder()
                    ->limit(20)
                    ->get();

        return view('dashboard', compact('products', 'wishlist'));
    }

    public function women(Request $request)
    {
        // PERBAIKAN: Ambil dari Database
        $wishlist = $this->getUserWishlist();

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
        // PERBAIKAN: Ambil dari Database
        $wishlist = $this->getUserWishlist();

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
        // PERBAIKAN: Ambil dari Database
        $wishlist = $this->getUserWishlist();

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
    // 1. DETAIL PRODUK (show)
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

        // 2. PERBAIKAN: Ambil wishlist dari DATABASE (bukan Cookie)
        $wishlist = $this->getUserWishlist();
        
        // Cek apakah ID produk ini ada di database wishlist user
        $isWishlisted = in_array($product->productID, $wishlist); 

        // 3. Kirim ke view
        return view('product-detail', compact('product', 'isWishlisted'));
    }

    // =======================================================
    // 2. WISHLIST ACTIONS
    // =======================================================
    public function toggleWishlist($id, Request $request)
    {
        // Pastikan user login
        if (!Auth::check()) {
            // Jika request AJAX (misal dari product detail)
            if ($request->wantsJson()) {
                return Response::json(['error' => 'Unauthorized'], 401);
            }
            // Jika request biasa (form submit), redirect ke login
            return redirect()->route('login');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $action = '';

        // Cari item di database
        $wishlistItem = Wishlist::where('userID', $userId)
                            ->where('productID', $productId)
                            ->first();

        if ($wishlistItem) {
            // Hapus dari database
            $wishlistItem->delete();
            $action = 'removed';
        } else {
            // Tambahkan ke database
            Wishlist::create([
                'userID' => $userId,
                'productID' => $productId,
            ]);
            $action = 'added';
        }

        // Response JSON untuk AJAX (halaman detail)
        if ($request->wantsJson()) {
            return Response::json([
                'success' => true, 
                'action' => $action, 
                'isWishlisted' => ($action === 'added'),
            ]);
        }
        
        // Redirect back untuk form submit biasa (halaman kategori)
        return back();
    }
    
    public function wishlist(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();

        // 1. Ambil ID produk dari DB
        $wishlistProductIds = Wishlist::where('userID', $userId)
                                    ->pluck('productID')
                                    ->toArray(); 

        // 2. Ambil detail produk
        if (empty($wishlistProductIds)) {
            $products = collect([]);
        } else {
            $products = Product::whereIn('productID', $wishlistProductIds)->get();
        }
        
        // Kirim $wishlist juga agar tombol love di halaman wishlist (jika ada) tetap sinkron
        return view('wishlist', [
            'products' => $products, 
            'wishlist' => $wishlistProductIds 
        ]);
    }

    public function removeFromWishlist($id, Request $request){
        if (!Auth::check()) return back();

        // Hapus langsung dari database
        Wishlist::where('userID', Auth::id())
                ->where('productID', $id)
                ->delete();

        return back();
    }


    // =======================================================
    // 3. CART ACTIONS
    // =======================================================
    public function addToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $quantity = $request->input('quantity', 1); 

        $cartItem = Cart::where('userID', $userId)
                        ->where('productID', $productId)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'userID' => $userId,
                'productID' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    
    public function removeFromCart($id)
    {
        if (!Auth::check()) return back();

        Cart::where('userID', Auth::id())
            ->where('productID', $id)
            ->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }


    public function cart(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();
        
        $cartItems = Cart::where('userID', $userId)->get();
        $productIds = $cartItems->pluck('productID')->toArray();
        $products = Product::whereIn('productID', $productIds)->get();
        $cartMap = $cartItems->keyBy('productID'); 

        return view('cart', [
            'products' => $products,
            'cartMap' => $cartMap,
        ]);
    }


    public function updateCart($id, Request $request)
    {
        if (!Auth::check()) return back();

        $cartItem = Cart::where('userID', Auth::id())
                        ->where('productID', $id)
                        ->first();

        if (!$cartItem) return back();

        if ($request->action === 'increase') {
            $cartItem->quantity++;
        } elseif ($request->action === 'decrease' && $cartItem->quantity > 1) {
            $cartItem->quantity--;
        }

        $cartItem->save();
        return back();
    }

    public function search(Request $request)
    {
        $keyword = $request->input('query'); 

        // PERBAIKAN: Ambil wishlist dari database
        $wishlist = $this->getUserWishlist();

        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where(function ($query) use ($keyword) {
                        $query->where('product_name', 'like', "%{$keyword}%")
                              ->orWhere('description', 'like', "%{$keyword}%")
                              ->orWhere('category.category_name', 'like', "%{$keyword}%")
                              ->orWhere('sub_category.subCategory_name', 'like', "%{$keyword}%");
                    })
                    ->orderBy('productID', 'DESC')
                    ->get();
        
        return view('search_result', compact('products', 'wishlist', 'keyword'));
    }
}