<?php

namespace App\Http\Controllers;

use App\Exceptions\CategoryException;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
       
        $categories = Category::limit(3)
            ->get();
        $products = Product::limit(4)
            ->get();

        return view("pages.home", compact("categories", "products"));
    }
}
