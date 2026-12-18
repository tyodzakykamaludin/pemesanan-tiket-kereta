<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with('schedule.train')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking): View
    {
        $booking = $request->user()
            ->bookings()
            ->with('schedule.train')
            ->whereKey($booking->getKey())
            ->firstOrFail();

        return view('bookings.show', compact('booking'));
    }

    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'seat_count' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $booking = DB::transaction(function () use ($request, $schedule, $validated) {
            $lockedSchedule = Schedule::query()->lockForUpdate()->findOrFail($schedule->id);

            if ($lockedSchedule->departure_at->isPast()) {
                throw ValidationException::withMessages([
                    'schedule' => 'Jadwal ini sudah melewati waktu keberangkatan.',
                ]);
            }

            if ($validated['seat_count'] > $lockedSchedule->available_seats) {
                throw ValidationException::withMessages([
                    'seat_count' => 'Jumlah kursi melebihi kursi yang tersedia.',
                ]);
            }

            $lockedSchedule->decrement('available_seats', $validated['seat_count']);

            return Booking::create([
                'booking_code' => 'RN'.now()->format('ymd').Str::upper(Str::random(6)),
                'user_id' => $request->user()->id,
                'schedule_id' => $lockedSchedule->id,
                'seat_count' => $validated['seat_count'],
                'total_price' => (float) $lockedSchedule->price * $validated['seat_count'],
                'status' => 'pending',
            ]);
        });

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat. Simpan kode booking Anda.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking) {
            $ownedBooking = $request->user()
                ->bookings()
                ->lockForUpdate()
                ->whereKey($booking->getKey())
                ->firstOrFail();

            if ($ownedBooking->status === 'cancelled') {
                return;
            }

            $schedule = Schedule::query()
                ->lockForUpdate()
                ->findOrFail($ownedBooking->schedule_id);

            $schedule->available_seats = min(
                $schedule->total_seats,
                $schedule->available_seats + $ownedBooking->seat_count,
            );
            $schedule->save();

            $ownedBooking->update(['status' => 'cancelled']);
        });

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pesanan telah dibatalkan.');
    }

    public function uploadPaymentProof(Request $request, Booking $booking): RedirectResponse
    {
        $ownedBooking = $request->user()->bookings()->whereKey($booking->getKey())->firstOrFail();
        abort_unless($ownedBooking->status === 'pending', 403, 'Bukti pembayaran hanya dapat diunggah untuk pesanan yang menunggu.');

        $validated = $request->validate([
            'payment_proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $newPath = $validated['payment_proof']->store('payment-proofs', 'local');
        if ($ownedBooking->payment_proof) {
            Storage::disk('local')->delete($ownedBooking->payment_proof);
        }
        $ownedBooking->update(['payment_proof' => $newPath]);

        return to_route('bookings.show', $ownedBooking)->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }
}
