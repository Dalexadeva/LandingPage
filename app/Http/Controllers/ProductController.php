<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $response = Http::get('https://fakestoreapi.com/products');
        $products = $response->json();

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $response = Http::get("https://fakestoreapi.com/products/{$id}");
        $product = $response->json();

        return view('products.show', compact('product'));
    }
}
