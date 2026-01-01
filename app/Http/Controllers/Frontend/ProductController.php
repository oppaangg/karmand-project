<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->paginate(12);
            
        $categories = ProductCategory::where('is_active', true)
            ->withCount('products')
            ->get();
        
        return view('frontend.products.index', compact('products', 'categories'));
    }
    
    public function category($slug)
    {
        $category = ProductCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
            
        $products = $category->products()
            ->where('is_active', true)
            ->paginate(12);
            
        $categories = ProductCategory::where('is_active', true)
            ->withCount('products')
            ->get();
        
        return view('frontend.products.category', compact('products', 'category', 'categories'));
    }
    
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();
            
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();
        
        return view('frontend.products.show', compact('product', 'relatedProducts'));
    }
}
