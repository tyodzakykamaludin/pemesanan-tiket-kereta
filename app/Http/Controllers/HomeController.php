<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $upcomingSchedules = Schedule::query()
            ->with('train')
            ->where('departure_at', '>=', now())
            ->orderBy('departure_at')
            ->limit(3)
            ->get();

        return view('home.index', compact('upcomingSchedules'));
    }
}
