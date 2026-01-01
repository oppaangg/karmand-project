<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::where('is_active', true)
            ->orderBy('project_date', 'desc')
            ->paginate(12);
            
        $categories = Portfolio::where('is_active', true)
            ->select('category')
            ->distinct()
            ->get()
            ->pluck('category');
        
        return view('frontend.portfolio.index', compact('portfolios', 'categories'));
    }
    
    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
            
        $relatedPortfolios = Portfolio::where('category', $portfolio->category)
            ->where('id', '!=', $portfolio->id)
            ->where('is_active', true)
            ->take(3)
            ->get();
        
        return view('frontend.portfolio.show', compact('portfolio', 'relatedPortfolios'));
    }
}