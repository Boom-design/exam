<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::all();
        return view('product.index', ['products' => $products]);
    }

    // Show form to create new product
    public function create()
    {
        return view('product.create');
    }

    // Store product in database
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'product_code' => 'required|unique:products',
            'product_name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        $imageName = null;
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('uploads'), $imageName);
        }

        // Create product
        Product::create([
            'product_code' => $request->product_code,
            'product_name' => $request->product_name,
            'category' => $request->category,
            'price' => $request->price,
            'product_image' => $imageName
        ]);

        return redirect()->route('products.index')->with('success', 'Product Added Successfully');
    }

    // Show single product
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }
        return view('product.show', ['product' => $product]);
    }

    // Show form to edit product
    public function edit($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }
        return view('product.edit', ['product' => $product]);
    }

    // Update product in database
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }

        // Validate input
        $request->validate([
            'product_code' => 'required|unique:products,product_code,' . $id,
            'product_name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('product_image')) {
            // Delete old image
            if ($product->product_image && file_exists(public_path('uploads/' . $product->product_image))) {
                unlink(public_path('uploads/' . $product->product_image));
            }

            $file = $request->file('product_image');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('uploads'), $imageName);
            $product->product_image = $imageName;
        }

        // Update product
        $product->product_code = $request->product_code;
        $product->product_name = $request->product_name;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product Updated Successfully');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }

        // Delete image
        if ($product->product_image && file_exists(public_path('uploads/' . $product->product_image))) {
            unlink(public_path('uploads/' . $product->product_image));
        }

        // Delete product
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product Deleted Successfully');
    }
}
