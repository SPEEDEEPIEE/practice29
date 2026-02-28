<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller {
    public function index() { return view('categories.index',['items'=>Category::all()]); }
    public function create() { return view('categories.create'); }
    public function store(Request $r) { Category::create($r->all()); return redirect()->route('categories.index'); }
    public function show(Category $category) { return view('categories.show',compact('category')); }
    public function edit(Category $category) { return view('categories.edit',compact('category')); }
    public function update(Request $r, Category $category) { $category->update($r->all()); return redirect()->route('categories.index'); }
    public function destroy(Category $category) { $category->delete(); return redirect()->route('categories.index'); }
}
