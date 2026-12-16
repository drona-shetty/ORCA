<?php

namespace App\Http\Controllers\Event;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EventController extends Controller
{  
    public function index(Request $request)
    {
        $today = Carbon::today();

        // Upcoming events: today and future dates
        $upcomingEvents = Article::with('articleCategory')->where('category', 31)
            ->where('status', 'approved')
            ->whereDate('created_at', '>=', $today)
            ->orderBy('created_at', 'asc')
            ->get();

        $articles = Article::with('articleCategory')->where('category', '31')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        if ($request->ajax()) {
            return view('frontend.events.partial', compact('articles'));
        }

        return view('frontend.events.list', compact('articles', 'upcomingEvents'));
    }

}
