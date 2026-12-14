@extends('layouts.app')
@section('title', 'Contact Us - ' . ($siteSettings['brand_name'] ?? 'IK MENGAL'))

@section('content')
    <section class="page-hero">
        <img src="{{ $page->hero_image ?? 'https://images.unsplash.com/photo-1484101403633-562f891dc89a?q=80&w=1800&auto=format&fit=crop' }}" alt="Contact IK MENGAL" class="page-hero-bg">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="breadcrumb-wrap mb-3"><a href="{{ route('home') }}">Home</a> / <span>Contact</span></div>
            <span class="section-eyebrow">Get in Touch</span>
            <h1>Contact Us</h1>
            <p>Have a question, custom request, or order inquiry? We’d love to hear from you.</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <span class="section-eyebrow">{{ $siteSettings['contact_info_title'] ?? 'Contact Information' }}</span>
                    <h2 class="section-title">Let’s Start a Conversation</h2>
                    <p class="section-lead mb-4">Whether you’re looking for a special piece or need help with an order, our team is here to assist.</p>

                    <div class="contact-info-card">
                        <i class="bi bi-geo-alt"></i>
                        <h5>Location</h5>
                        <p>{{ $siteSettings['address'] ?? 'Quetta, Balochistan, Pakistan' }}</p>
                    </div>
                    <div class="contact-info-card">
                        <i class="bi bi-envelope"></i>
                        <h5>Email</h5>
                        <p><a href="mailto:{{ $siteSettings['email'] ?? 'hello@ikmengal.com' }}">{{ $siteSettings['email'] ?? 'hello@ikmengal.com' }}</a></p>
                    </div>
                    <div class="contact-info-card">
                        <i class="bi bi-telephone"></i>
                        <h5>Phone / WhatsApp</h5>
                        <p><a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '+923001234567') }}">{{ $siteSettings['phone'] ?? '+92 300 1234567' }}</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="checkout-card">
                        <h3 class="mb-4" style="font-size:2rem;">{{ $siteSettings['contact_form_title'] ?? 'Send a Message' }}</h3>
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}">
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message *</label>
                                    <textarea name="message" rows="6" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-brand">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
