<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;

class PageController extends Controller
{
    public function about()
    {
        $page = Page::active()->where('slug', 'about-our-brand')->firstOrFail();
        return view('pages.about', compact('page'));
    }

    public function craftsmanship()
    {
        $page = Page::active()->where('slug', 'our-craftsmanship')->firstOrFail();
        return view('pages.craftsmanship', compact('page'));
    }

    public function faqs()
    {
        $page = Page::active()->where('slug', 'faqs')->first();
        $faqs = Faq::active()->orderBy('sort_order')->get();
        return view('pages.faqs', compact('page', 'faqs'));
    }

    public function shippingPolicy()
    {
        $page = Page::active()->where('slug', 'shipping-policy')->firstOrFail();
        return view('pages.policy', compact('page'));
    }

    public function returnPolicy()
    {
        $page = Page::active()->where('slug', 'return-policy')->firstOrFail();
        return view('pages.policy', compact('page'));
    }

    public function privacyPolicy()
    {
        $page = Page::active()->where('slug', 'privacy-policy')->firstOrFail();
        return view('pages.policy', compact('page'));
    }
}
