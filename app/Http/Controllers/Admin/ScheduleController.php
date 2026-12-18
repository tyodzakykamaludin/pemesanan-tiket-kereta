<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Train;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::with('train')->withCount('bookings')->orderByDesc('departure_at')->paginate(15);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        return view('admin.schedules.form', ['schedule' => new Schedule(), 'trains' => Train::orderBy('code')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['available_seats'] = $data['total_seats'];
        Schedule::create($data);
        return to_route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        return view('admin.schedules.form', ['schedule' => $schedule, 'trains' => Train::orderBy('code')->get()]);
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $data = $this->validated($request);
        $bookedSeats = $schedule->total_seats - $schedule->available_seats;
        if ($data['total_seats'] < $bookedSeats) {
            return back()->withErrors(['total_seats' => 'Kapasitas tidak boleh lebih kecil dari kursi yang sudah dipesan.'])->withInput();
        }
        $data['available_seats'] = $data['total_seats'] - $bookedSeats;
        $schedule->update($data);
        return to_route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->bookings()->exists()) {
            return back()->withErrors(['schedule' => 'Jadwal memiliki riwayat pesanan dan tidak dapat dihapus.']);
        }
        $schedule->delete();
        return to_route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'train_id' => ['required', 'integer', 'exists:trains,id'],
            'origin' => ['required', 'string', 'max:100', 'different:destination'],
            'destination' => ['required', 'string', 'max:100'],
            'departure_at' => ['required', 'date', 'after:now'],
            'arrival_at' => ['required', 'date', 'after:departure_at'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);
    }
}
