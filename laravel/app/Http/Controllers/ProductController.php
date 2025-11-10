<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function women()
    {
        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 1)
                    ->get();

        return view('women', compact('products'));
    }

    public function men()
    {
        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 2)
                    ->get();

        return view('men', compact('products'));
    }

    public function accessories()
    {
        $products = DB::table('product')
                    ->join('category', 'product.categoryID', '=', 'category.categoryID')
                    ->leftJoin('sub_category', 'product.subCategoryID', '=', 'sub_category.subCategoryID')
                    ->select('product.*', 'category.category_name', 'sub_category.subCategory_name')
                    ->where('product.categoryID', 3) 
                    ->get();

        return view('accessories', compact('products'));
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

    public function dashboard()
    {
        $products = DB::table('product')
                    ->inRandomOrder()
                    ->limit(10)
                    ->get();

        return view('dashboard', compact('products'));
    }

}
