<?php


namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    //fetch products
    public function index()
    {
        // Fetch only non-deleted products
        $products = Product::where('isDeleted', 0)->get();
        return response()->json($products);
    }
    
    

    // Create a new product
    public function store(Request $request)
    {
        $request->validate([
            'productName' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'description' => 'required',
            'category' => 'required',
        ]);


        return Product::create($request->all()); // Create and return the new product
    }


    // Show a specific product
    public function show(Product $product)
    {
        return $product; // Return the product details
    }


    // Update a specific product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'productName' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'description' => 'required',
            'category' => 'required',
        ]);


        $product->update($request->all()); // Update the product
        return $product; // Return the updated product
    }


    public function uploadImage(Request $request, Product $product)
    {
        // Validate the image
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Ensure it's an image and within size limits
        ]);


        // Store the image
        $image = $request->file('image');
        $imagePath = $image->store('products', 'public'); // Store in the 'public' disk under the 'products' folder


        // Update the product with the image path
        $product->image = $imagePath;
        $product->save();


        return response()->json(['message' => 'Image uploaded successfully', 'image' => $imagePath]);
    }


    public function destroy(Product $product)
    {
        $product->update(['isDeleted' => 1]); // Mark as deleted
        return response()->json(['message' => 'Product marked as deleted'], 200);
    }
    
}


