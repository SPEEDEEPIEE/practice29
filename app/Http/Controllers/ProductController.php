<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index() { return view('products.index',['items'=>Product::all()]); }
    public function create() { return view('products.create',['categories'=>Category::all()]); }
    public function store(Request $r) { Product::create($r->all()); return redirect()->route('products.index'); }
    public function show(Product $product) { return view('products.show',compact('product')); }
    public function edit(Product $product) { return view('products.edit',compact('product')); }
    public function update(Request $r, Product $product) { $product->update($r->all()); return redirect()->route('products.index'); }
    public function destroy(Product $product) { $product->delete(); return redirect()->route('products.index'); }
}
