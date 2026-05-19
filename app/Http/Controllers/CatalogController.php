<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index(string $category)
    {
        $products = Product::with(['brand', 'category'])->whereHas('category', function ($q) use ($category) {
            $q->where('slug', $category);
        })->get();

        // $current_category = Category::where('slug', $category)->first();
        // $products = Product::with(['brand', 'category'])->where('category_id', $current_category->id)->get();

        return view('pages.catalog', compact(['products']));
    }
}
