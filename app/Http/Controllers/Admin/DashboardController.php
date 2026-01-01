<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Career;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'portfolios' => Portfolio::count(),
            'blogs' => Blog::count(),
            'careers' => Career::active()->count(),
        ];
        
        $recentBlogs = Blog::latest()->take(5)->get();
        $recentProducts = Product::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentBlogs', 'recentProducts'));
    }
}