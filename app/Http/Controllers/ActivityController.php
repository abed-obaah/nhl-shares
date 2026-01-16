<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = \App\Models\Activity::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);
            
        return view('activity.index', compact('activities'));
    }
}
