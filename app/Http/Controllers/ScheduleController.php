<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'origin' => ['nullable', 'string', 'max:100'],
            'destination' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date', 'after_or_equal:today'],
            'passengers' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $schedules = collect();

        if (Schema::hasTable('schedules') && Schema::hasTable('trains')) {
            $query = Schedule::query()
                ->with('train')
                ->where('departure_at', '>=', now())
                ->where('available_seats', '>=', $filters['passengers'] ?? 1)
                ->orderBy('departure_at');

            if (! empty($filters['origin'])) {
                $query->where('origin', 'like', '%'.$filters['origin'].'%');
            }

            if (! empty($filters['destination'])) {
                $query->where('destination', 'like', '%'.$filters['destination'].'%');
            }

            if (! empty($filters['date'])) {
                $query->whereDate('departure_at', $filters['date']);
            }

            $schedules = $query->paginate(8)->withQueryString();
        }

        return view('schedules.index', compact('schedules', 'filters'));
    }
}
