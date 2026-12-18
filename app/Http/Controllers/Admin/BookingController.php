<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['user', 'schedule.train'])->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['confirmed', 'cancelled'])]]);

        DB::transaction(function () use ($booking, $data): void {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless($locked->status === 'pending', 409, 'Pesanan ini sudah diproses.');

            if ($data['status'] === 'cancelled') {
                $schedule = Schedule::query()->lockForUpdate()->findOrFail($locked->schedule_id);
                $schedule->available_seats = min($schedule->total_seats, $schedule->available_seats + $locked->seat_count);
                $schedule->save();
            }

            $locked->update(['status' => $data['status']]);
        });

        return to_route('admin.bookings.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function paymentProof(Booking $booking): StreamedResponse
    {
        abort_unless($booking->payment_proof && Storage::disk('local')->exists($booking->payment_proof), 404);
        return Storage::disk('local')->response($booking->payment_proof, 'bukti-pembayaran-'.$booking->booking_code);
    }
}
