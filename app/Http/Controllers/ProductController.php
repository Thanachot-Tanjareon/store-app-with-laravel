<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller {
	public function index() {
		$products = Product::all();

		return view("products.index", compact("products"));
	}

	public function create() {
		return view("products.create");
	}

	public function store(Request $req) {
		Product::create([
			"name" => $req->name,
			"price" => $req->price,
			"description" => $req->description,
			"image" => $req->imageURL
		]);

		return redirect()->route("products.index");
	}
}
