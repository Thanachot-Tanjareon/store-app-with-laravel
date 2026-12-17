<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $req)
    {
        Product::create([
            'name' => $req->name,
            'price' => $req->price,
            'description' => $req->description,
            'image' => $req->imageURL,
        ]);

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $req, Product $product)
    {
        $product->update([
            'name' => $req->name,
            'price' => $req->price,
            'description' => $req->description,
            'image' => $req->imageURL,
        ]);

        return redirect()->route('products.index');
    }

    public function delete(Product $product): RedirectResponse
		{
        $product->delete();

        return redirect()->route('products.index');
    }
}
