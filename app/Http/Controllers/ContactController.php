<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Page;

class ContactController extends Controller
{
    public function show()
    {
        $page = Page::active()->where('slug', 'contact-us')->first();
        $faqs = Faq::active()->orderBy('sort_order')->take(5)->get();
        return view('pages.contact', compact('page', 'faqs'));
    }

    public function store(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());
        return back()->with('success', 'Thank you for reaching out. We will get back to you soon.');
    }
}
