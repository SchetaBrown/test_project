<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::get();
        $new_category = '1221312312312yjnbdbjkfabjkcz';

        return view('pages/home', compact(['categories', 'new_category']));
        // return view('pages/home', [
        //     'categories' => $categories,
        //     'new_category' => $new_category,
        // ]);
        // return view('pages/home')->with(['categories', 'new_category']);
    }
}
