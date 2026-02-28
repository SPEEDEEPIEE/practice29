<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index() { return view('orders.index',['items'=>Order::all()]); }
    public function create() { return view('orders.create',['products'=>Product::all()]); }
    public function store(Request $r) { Order::create($r->all()); return redirect()->route('orders.index'); }
    public function show(Order $order) { return view('orders.show',compact('order')); }
    public function edit(Order $order) { return view('orders.edit',compact('order')); }
    public function update(Request $r, Order $order) { $order->update($r->all()); return redirect()->route('orders.index'); }
    public function destroy(Order $order) { $order->delete(); return redirect()->route('orders.index'); }
}
