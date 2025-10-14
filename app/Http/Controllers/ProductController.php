<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\View\View;


class ProductController extends Controller
{
    public function index(): View
    {
    $aProduct = Product::all();
    return view('product.index', compact('aProduct'));
    }
}
