<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Page;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $hero = Banner::active()->placement('home_hero')->orderBy('sort_order')->get();
        $featuredCategories = Category::active()->featured()->orderBy('sort_order')->take(4)->get();
        $bestSellers = Product::active()->withApprovedReviewStats()->featured()->with(['category', 'primaryImage', 'images'])->latest()->take(4)->get();
        $newArrivals = Product::active()->withApprovedReviewStats()->newArrivals()->with(['category', 'primaryImage', 'images'])->latest()->take(4)->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->take(6)->get();
        $brandStory = Page::active()->where('slug', 'about-our-brand')->first();
        $craftsmanship = Page::active()->where('slug', 'our-craftsmanship')->first();
        $instagramPosts = Banner::active()->placement('instagram')->orderBy('sort_order')->take(6)->get();
        $sections = HomepageSection::orderBy('sort_order')->get()->keyBy('key');

        return view('pages.home', compact(
            'hero', 'featuredCategories', 'bestSellers', 'newArrivals', 'testimonials', 'brandStory', 'craftsmanship', 'instagramPosts', 'sections'
        ));
    }
}
