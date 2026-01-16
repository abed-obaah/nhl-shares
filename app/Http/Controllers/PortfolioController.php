<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $shares = \App\Models\Share::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('portfolio.index', compact('shares'));
    }
}
