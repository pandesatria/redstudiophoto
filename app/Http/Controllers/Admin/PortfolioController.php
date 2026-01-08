<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('admin.portfolio.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
            'page' => 'required',
            'slot' => 'required',
        ]);

        $path = $request->file('image')->store('portfolio', 'public');

        Portfolio::updateOrCreate(
            [
                'page' => $request->page,
                'slot' => $request->slot,
            ],
            [
                'image' => $path,
            ]
        );

        return back()->with('success', 'Berhasil upload');
    }
}
