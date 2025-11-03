<?php

namespace App\Http\Controllers\client\home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class IndexController extends Controller
{
    public function view()
    {
        $products = Product::where('status', 'active')
            ->where('price', '>', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        $topFreeProducts = Product::where('status', 'active')
            ->where('price', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(5); // dùng paginate giống products

        return view('client.home.index', compact('products', 'topFreeProducts'));
    }
}
