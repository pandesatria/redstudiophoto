<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Models\Faq;
use App\Models\Portfolio;

class HomeController extends Controller
{
    public function index()
    {
        $works = Work::where('is_active', true)
            ->latest()
            ->get();

        $faqs = Faq::latest()->get();

        return view('welcome', compact('works', 'faqs'));
    }
    public function works()
{
    $images = Portfolio::where('page', 'works')
        ->get()
        ->keyBy('slot');

    return view('works', compact('images'));
}
public function works2()
{
    $images = Portfolio::where('page', 'works2')
        ->get()
        ->keyBy('slot');

    return view('works2', compact('images'));
}

public function works3()
{
    $images = Portfolio::where('page', 'works3')
        ->get()
        ->keyBy('slot');

    return view('works3', compact('images'));
}

public function works4()
{
    $images = Portfolio::where('page', 'works4')
        ->get()
        ->keyBy('slot');

    return view('works4', compact('images'));
}
}
