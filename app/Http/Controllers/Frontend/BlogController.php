<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::published()
            ->orderBy('published_at', 'desc')
            ->paginate(9);
            
        $categories = Blog::published()
            ->select('category')
            ->distinct()
            ->get()
            ->pluck('category');
            
        $featuredBlogs = Blog::published()
            ->where('is_featured', true)
            ->take(3)
            ->get();
        
        return view('frontend.blog.index', compact('blogs', 'categories', 'featuredBlogs'));
    }
    
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        
        if (!$blog->is_published || $blog->published_at > now()) {
            abort(404);
        }
        
        // Increment views
        $blog->increment('views');
        
        $relatedBlogs = Blog::published()
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->take(3)
            ->get();
        
        return view('frontend.blog.show', compact('blog', 'relatedBlogs'));
    }
}