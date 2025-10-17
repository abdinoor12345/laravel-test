<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $items = Product::orderBy('created_at', 'desc')->get();
        return view('products', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $data['total_value'] = $data['quantity'] * $data['price'];
        Product::create($data);

        $items = Product::orderBy('created_at', 'desc')->get();

        return response()->json(['success' => true, 'items' => $items]);
    }

      public function update(Request $request, $id)
{
     $validated = $request->validate([
        'product_name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
    ]);

     $validated['total_value'] = $validated['quantity'] * $validated['price'];

     $product = Product::findOrFail($id);
    $product->update($validated);

     $items = Product::latest()->get();

     return response()->json([
        'success' => true,
        'message' => 'Product updated successfully!',
        'items' => $items
    ]);
}
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        $items = Product::orderBy('created_at', 'desc')->get();

 return response()->json([
        'success' => true,
        'message' => 'Product deleted successfully!',
        'items' => $items
    ]);    }


}
