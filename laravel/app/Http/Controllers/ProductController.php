<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

function array_flatten($array) {
        $result = [];
        foreach ($array as $item) {
            if (is_array($item)) {
                $result = array_merge($result, array_flatten($item));
            } else {
                $result[] = $item;
            }
        }
        return $result;
}

class ProductController extends Controller
{
    public function women(Request $request)
    {
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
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
        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 3) 
                    ->orderBy('productID', 'DESC')
                    ->get();

        return view('accessories', compact('products', 'wishlist'));
    }

    public function show($id)
    {
        $product = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.productID', $id)
                    ->first();

        return view('product-detail', compact('product'));
    }

    public function dashboard(Request $request)
    {   
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);
        $products = DB::table('product')
                    ->inRandomOrder()
                    ->limit(20)
                    ->get();

        return view('dashboard', compact('products', 'wishlist'));
    }


   public function toggleWishlist($id, Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);

        if (!is_array($wishlist)) {
            $wishlist = [];
        }

        $wishlist = array_flatten($wishlist);

        if (in_array($id, $wishlist)) {
            $wishlist = array_filter($wishlist, fn($item) => $item != $id);
        } else {
            $wishlist[] = $id;
        }

        return back()->withCookie(cookie(
            'wishlist',
            json_encode(array_values($wishlist)),
            60 * 24 * 7
        ));
    }


    public function wishlist(Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);

        if (!is_array($wishlist)) {
            $wishlist = [];
        }

        $wishlist = array_flatten($wishlist);

        if (empty($wishlist)) {
            $products = [];
        } else {
            $products = DB::table('product')
                        ->whereIn('productID', $wishlist)
                        ->get();
        }

        return view('wishlist', compact('products', 'wishlist'));
    }

    public function removeFromWishlist($id, Request $request){
        $wishlist = json_decode($request->cookie('wishlist', '[]'), true);

        if (!is_array($wishlist)) {
            $wishlist = [];
        }

        $wishlist = array_filter($wishlist, fn($item) => $item != $id);

        return back()->withCookie(cookie(
            'wishlist',
            json_encode(array_values($wishlist)),
            60 * 24 * 7
        ));
    }

    public function addToCart($id)
    {
        $cart = session()->get('cart', []);

        $product = DB::table('product')->where('productID', $id)->first();

        if (!$product) return back();

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $product->product_name,
                'price' => $product->price,
                'image' => $product->image_url,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back();
    }

    
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back();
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

}
