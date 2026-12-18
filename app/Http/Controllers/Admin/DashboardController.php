<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DrinkSlide;
use App\Models\FeaturedItem;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'categories' => Category::count(),
            'visible_items' => MenuItem::where('status', 'visible')->count(),
            'needs_review' => MenuItem::where('status', 'needs_review')->count(),
            'drink_slides' => DrinkSlide::count(),
            'hero_slides' => HeroSlide::count(),
            'featured_items' => FeaturedItem::count(),
            'sold_out' => MenuItem::where('status', 'sold_out')->count(),
            'total_items' => MenuItem::count(),
        ];

        $reviewItems = MenuItem::needsReview()->with('category')->ordered()->get();

        return view('admin.dashboard', compact('counts', 'reviewItems'));
    }
}
