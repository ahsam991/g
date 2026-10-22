<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        // Testimonials table not yet built (slice 12). Pass an empty collection
        // so the view falls back to its hard-coded cards.
        $testimonials = collect();

        return view('public.home', compact('testimonials'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function destinations(): View
    {
        return view('public.destinations');
    }

    public function courses(): View
    {
        return view('public.courses');
    }

    public function services(): View
    {
        return view('public.services');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function privacy(): View
    {
        return view('public.legal', [
            'title' => 'Privacy Policy',
            'body' => view('public.legal-privacy')->render(),
        ]);
    }

    public function terms(): View
    {
        return view('public.legal', [
            'title' => 'Terms of Service',
            'body' => view('public.legal-terms')->render(),
        ]);
    }
}
