<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Blog;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();
            
        $portfolios = Portfolio::where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();
            
        $blogs = Blog::published()
            ->where('is_featured', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        
        return view('frontend.home', compact('featuredProducts', 'portfolios', 'blogs'));
    }
}
