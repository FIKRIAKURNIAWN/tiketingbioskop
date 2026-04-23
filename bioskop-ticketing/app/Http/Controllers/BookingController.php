<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Promo;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Schedule $schedule): View|RedirectResponse
    {
        $schedule->load(['movie', 'studio.cinema']);

        if ($schedule->showDateTime()->isPast()) {
            return redirect()->route('schedules.index')->with('error', 'Jadwal ini sudah lewat.');
        }

        $seatMap = $schedule->studio->seatMap();
        $occupiedSeats = $schedule->occupiedSeats();

        return view('bookings.create', compact('schedule', 'seatMap', 'occupiedSeats'));
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'seats' => ['required', 'array', 'min:1', 'max:8'],
            'seats.*' => ['required', 'string', 'max:10'],
        ]);

        $schedule->load(['movie', 'studio.cinema']);

        if ($schedule->showDateTime()->isPast()) {
            return redirect()->route('schedules.index')->with('error', 'Jadwal ini sudah lewat.');
        }

        $requestedSeats = collect($validated['seats'])
            ->map(fn ($seat) => strtoupper(trim((string) $seat)))
            ->unique()
            ->values()
            ->all();

        $availableSeats = collect($schedule->studio->seatMap())->flatten()->all();
        $invalidSeats = array_values(array_diff($requestedSeats, $availableSeats));

        if ($invalidSeats !== []) {
            throw ValidationException::withMessages([
                'seats' => 'Kursi tidak valid: '.implode(', ', $invalidSeats),
            ]);
        }

        $occupiedSeats = $schedule->occupiedSeats();
        $clashing = array_values(array_intersect($requestedSeats, $occupiedSeats));

        if ($clashing !== []) {
            throw ValidationException::withMessages([
                'seats' => 'Kursi berikut sudah terisi: '.implode(', ', $clashing),
            ]);
        }

        $seatCount = count($requestedSeats);
        $subtotal = $seatCount * (float) $schedule->price;
        $adminFee = 4000;

        $booking = DB::transaction(function () use ($request, $schedule, $requestedSeats, $seatCount, $subtotal, $adminFee) {
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'schedule_id' => $schedule->id,
                'booking_code' => $this->generateBookingCode(),
                'seat_count' => $seatCount,
                'subtotal' => $subtotal,
                'admin_fee' => $adminFee,
                'discount' => 0,
                'total' => $subtotal + $adminFee,
                'payment_status' => 'unpaid',
                'expires_at' => now()->addMinutes(15),
            ]);

            foreach ($requestedSeats as $seatNumber) {
                $booking->seats()->create([
                    'seat_number' => $seatNumber,
                ]);
            }

            return $booking;
        });

        return redirect()
            ->route('bookings.checkout', $booking)
            ->with('success', 'Kursi berhasil dipilih. Silakan lanjutkan pembayaran.');
    }

    public function checkout(Booking $booking): View
    {
        $this->authorizeBookingAccess($booking);

        if ($booking->isExpired()) {
            $booking->update(['payment_status' => 'expired']);
        }

        $booking->load(['schedule.movie', 'schedule.studio.cinema', 'seats', 'promo']);

        $promos = Promo::query()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('amount')
            ->get();

        return view('bookings.checkout', [
            'booking' => $booking,
            'promos' => $promos,
            'midtransClientKey' => config('services.midtrans.client_key'),
            'midtransProduction' => (bool) config('services.midtrans.is_production'),
        ]);
    }

    public function applyPromo(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeBookingAccess($booking);

        if ($booking->isPaid() || $booking->isExpired()) {
            return back()->with('error', 'Promo tidak bisa diterapkan pada booking ini.');
        }

        $validated = $request->validate([
            'promo_code' => ['required', 'string', 'max:50'],
        ]);

        $promo = Promo::query()->whereRaw('UPPER(code) = ?', [strtoupper($validated['promo_code'])])->first();

        if (! $promo || ! $promo->isValidFor((float) $booking->subtotal)) {
            return back()->with('error', 'Kode promo tidak valid atau tidak memenuhi syarat.');
        }

        $discount = $promo->calculateDiscount((float) $booking->subtotal);
        $newTotal = max(0, ((float) $booking->subtotal + (float) $booking->admin_fee) - $discount);

        $booking->update([
            'promo_id' => $promo->id,
            'discount' => $discount,
            'total' => $newTotal,
        ]);

        return back()->with('success', 'Promo berhasil diterapkan.');
    }

    public function ticket(Booking $booking): View|RedirectResponse
    {
        $this->authorizeBookingAccess($booking);

        if (! $booking->isPaid()) {
            return redirect()->route('bookings.checkout', $booking)->with('error', 'Tiket digital tersedia setelah pembayaran berhasil.');
        }

        $booking->load(['schedule.movie', 'schedule.studio.cinema', 'seats', 'user']);

        return view('tickets.show', compact('booking'));
    }

    public function downloadPdf(Booking $booking)
    {
        $this->authorizeBookingAccess($booking);

        if (! $booking->isPaid()) {
            return redirect()->route('bookings.checkout', $booking)->with('error', 'PDF tiket tersedia setelah pembayaran berhasil.');
        }

        $booking->load(['schedule.movie', 'schedule.studio.cinema', 'seats', 'user']);

        return Pdf::loadView('tickets.pdf', compact('booking'))
            ->download($booking->booking_code.'.pdf');
    }

    public function history(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = Booking::query()
            ->with(['schedule.movie', 'schedule.studio.cinema', 'seats'])
            ->where('user_id', $request->user()->id)
            ->latest();

        if ($status === 'active') {
            $query->whereIn('payment_status', ['unpaid', 'pending', 'paid']);
        }

        if ($status === 'completed') {
            $query->where('payment_status', 'paid');
        }

        if ($status === 'refund') {
            $query->where('payment_status', 'refunded');
        }

        $bookings = $query->paginate(12)->withQueryString();

        return view('bookings.history', compact('bookings', 'status'));
    }

    private function authorizeBookingAccess(Booking $booking): void
    {
        $user = request()->user();

        if ($booking->user_id !== $user->id && ! $user->hasRole('admin')) {
            abort(403);
        }
    }

    private function generateBookingCode(): string
    {
        do {
            $code = 'BK'.now()->format('ymd').Str::upper(Str::random(6));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
