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
    private function getUserWishlist()
    {
        if (Auth::check()) {
            return Wishlist::where('userID', Auth::id())
                           ->pluck('productID')
                           ->toArray();
        }
        return [];
    }

    public function dashboard(Request $request)
    { 
        $wishlist = $this->getUserWishlist();

        $products = DB::table('product')
                    ->inRandomOrder()
                    ->limit(20)
                    ->get();

        return view('dashboard', compact('products', 'wishlist'));
    }

    public function women(Request $request)
    {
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

    public function show($id, Request $request)
    {
        $product = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.productID', $id)
                    ->first();

        if (!$product) {
            abort(404, 'Product not found.');
        }

        $wishlist = $this->getUserWishlist();
        
        $isWishlisted = in_array($product->productID, $wishlist); 

        return view('product-detail', compact('product', 'isWishlisted'));
    }

    public function toggleWishlist($id, Request $request)
    {
        if (!Auth::check()) {
            if ($request->wantsJson()) {
                return Response::json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $action = '';

        $wishlistItem = Wishlist::where('userID', $userId)
                             ->where('productID', $productId)
                             ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            $action = 'removed';
        } else {
            Wishlist::create([
                'userID' => $userId,
                'productID' => $productId,
            ]);
            $action = 'added';
        }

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

        $wishlistProductIds = Wishlist::where('userID', $userId)
                                     ->pluck('productID')
                                     ->toArray(); 

        if (empty($wishlistProductIds)) {
            $products = collect([]);
        } else {
            $products = Product::whereIn('productID', $wishlistProductIds)->get();
        }
        
        return view('wishlist', [
            'products' => $products, 
            'wishlist' => $wishlistProductIds 
        ]);
    }

    public function removeFromWishlist($id, Request $request){
        if (!Auth::check()) return back();

        Wishlist::where('userID', Auth::id())
                ->where('productID', $id)
                ->delete();

        return back();
    }


    public function addToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }
        
        $userId = Auth::id(); 
        $productId = (int) $id; 
        $quantity = $request->input('quantity', 1); 
        $quantity = max(1, (int)$quantity);

        $product = Product::find($productId);
        if (!$product) {
             return back()->with('error', 'Produk tidak ditemukan.');
        }

        $cartItem = Cart::where('userID', $userId)
                         ->where('productID', $productId)
                         ->first();
        
        // Hitung kuantitas total yang akan ada di keranjang setelah penambahan
        $currentCartQuantity = $cartItem ? $cartItem->quantity : 0;
        $newTotalQuantity = $currentCartQuantity + $quantity;

        // --- VALIDASI STOK ---
        if ($newTotalQuantity > $product->stock_quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock_quantity . ' unit.');
        }
        // --- END VALIDASI STOK ---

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

        if (!$cartItem) return back()->with('error', 'Item keranjang tidak ditemukan.');

        $product = Product::find($id);
        if (!$product) return back()->with('error', 'Produk tidak ditemukan.');

        $newQuantity = $cartItem->quantity;

        if ($request->action === 'increase') {
            $newQuantity++;
        } elseif ($request->action === 'decrease' && $cartItem->quantity > 1) {
            $newQuantity--;
        }

        // --- VALIDASI STOK ---
        if ($request->action === 'increase' && $newQuantity > $product->stock_quantity) {
             return back()->with('error', 'Tidak bisa menambahkan lagi. Stok maksimum: ' . $product->stock_quantity . ' unit.');
        }
        // --- END VALIDASI STOK ---

        if ($newQuantity > 0) {
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        }
        
        return back();
    }

    public function search(Request $request)
    {
        $keyword = $request->input('query'); 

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