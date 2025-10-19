<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function index(){ $products = Product::with('category')->paginate(10); return view('products.index', compact('products')); }
    public function create(){ return view('products.form', ['action'=>route('products.store'),'isEdit'=>false]); }
    public function store(Request $r){ $r->validate(['name'=>'required','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0']); Product::create($r->all()); return redirect()->route('products.index'); }
    public function edit(Product $product){ return view('products.form',['product'=>$product,'action'=>route('products.update',$product),'isEdit'=>true]); }
    public function update(Request $r, Product $product){ $r->validate(['name'=>'required','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0']); $product->update($r->all()); return redirect()->route('products.index'); }
    public function destroy(Product $product){ $product->delete(); return back(); }
}
