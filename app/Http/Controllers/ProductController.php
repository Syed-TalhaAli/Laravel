<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController
{
    public function index()
    {
        $products = Product::with("category")->paginate(10);
        return view('admin.products.products', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:1,0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|mimes:jpeg,png,jpg,gif,webp,bmp,svg,mp4,mov,avi,wmv,flv,mkv,webm|max:30720',
            'description' => 'nullable|string|max:1000',
        ]);

        $product = Product::create($request->except('image'));

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
            $product->save();
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.view', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::with("category")->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.update', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:1,0',
            'stock' => 'required|integer|min:0|nullable',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,webp,bmp,svg,mp4,mov,avi,wmv,flv,mkv,webm|max:30720',
            'description' => 'nullable|string|max:1000',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
