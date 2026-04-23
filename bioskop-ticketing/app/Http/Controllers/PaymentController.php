<?php

namespace App\Http\Controllers;

use App\Mail\TicketBookedMail;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function pay(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeBookingAccess($booking);

        if ($booking->isPaid()) {
            return redirect()->route('bookings.ticket', $booking);
        }

        if ($booking->isExpired()) {
            $booking->update(['payment_status' => 'expired']);

            return redirect()->route('bookings.checkout', $booking)
                ->with('error', 'Booking kedaluwarsa, silakan buat booking baru.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,ewallet,bank_transfer'],
        ]);

        $booking->load(['user', 'schedule.movie']);
        $booking->update(['payment_method' => $validated['payment_method']]);

        if ($this->midtransConfigured()) {
            try {
                $token = $this->createMidtransToken($booking, $validated['payment_method']);

                $payload = $booking->payment_payload ?? [];
                $payload['snap_token'] = $token;
                $payload['provider'] = 'midtrans';

                $booking->update([
                    'payment_status' => 'pending',
                    'payment_reference' => 'MID-'.$booking->booking_code,
                    'payment_payload' => $payload,
                ]);

                return redirect()->route('bookings.checkout', $booking)
                    ->with('success', 'Token pembayaran berhasil dibuat. Silakan lanjutkan bayar sekarang.');
            } catch (\Throwable $exception) {
                Log::error('Midtrans token error', [
                    'booking_code' => $booking->booking_code,
                    'message' => $exception->getMessage(),
                ]);

                return redirect()->route('bookings.checkout', $booking)
                    ->with('error', 'Gagal membuat token Midtrans. Coba lagi beberapa saat lagi.');
            }
        }

        $this->markAsPaid($booking, [
            'provider' => 'manual-dev',
            'note' => 'MIDTRANS keys are not configured.',
        ]);

        return redirect()->route('bookings.ticket', $booking)
            ->with('success', 'Pembayaran simulasi berhasil. Tiket digital Anda sudah terbit.');
    }

    public function finish(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeBookingAccess($booking);

        $result = $request->input('result', []);
        $status = $result['transaction_status'] ?? 'settlement';

        if (in_array($status, ['capture', 'settlement'], true)) {
            $this->markAsPaid($booking, [
                'provider' => 'midtrans',
                'finish_payload' => $result,
            ]);

            return redirect()->route('bookings.ticket', $booking)
                ->with('success', 'Pembayaran berhasil diproses.');
        }

        if ($status === 'pending') {
            $booking->update([
                'payment_status' => 'pending',
                'payment_payload' => array_merge($booking->payment_payload ?? [], ['finish_payload' => $result]),
            ]);

            return redirect()->route('bookings.checkout', $booking)
                ->with('success', 'Pembayaran pending. Selesaikan pembayaran di aplikasi Anda.');
        }

        $booking->update([
            'payment_status' => 'expired',
            'payment_payload' => array_merge($booking->payment_payload ?? [], ['finish_payload' => $result]),
        ]);

        return redirect()->route('bookings.checkout', $booking)
            ->with('error', 'Pembayaran dibatalkan atau kedaluwarsa.');
    }

    public function callback(Request $request): JsonResponse
    {
        $payload = $request->all();
        $orderId = $payload['order_id'] ?? null;

        if (! $orderId) {
            return response()->json(['message' => 'Invalid payload'], 422);
        }

        $booking = Booking::query()->where('booking_code', $orderId)->first();

        if (! $booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $status = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if (in_array($status, ['capture', 'settlement'], true) && ($fraudStatus === null || $fraudStatus === 'accept')) {
            $this->markAsPaid($booking, [
                'provider' => 'midtrans',
                'callback_payload' => $payload,
            ]);

            return response()->json(['message' => 'Payment settled']);
        }

        if ($status === 'pending') {
            $booking->update([
                'payment_status' => 'pending',
                'payment_payload' => array_merge($booking->payment_payload ?? [], ['callback_payload' => $payload]),
            ]);

            return response()->json(['message' => 'Payment pending']);
        }

        $booking->update([
            'payment_status' => 'expired',
            'payment_payload' => array_merge($booking->payment_payload ?? [], ['callback_payload' => $payload]),
        ]);

        return response()->json(['message' => 'Payment not successful']);
    }

    private function authorizeBookingAccess(Booking $booking): void
    {
        $user = request()->user();

        if ($user && ($booking->user_id === $user->id || $user->hasRole('admin'))) {
            return;
        }

        abort(403);
    }

    private function midtransConfigured(): bool
    {
        return filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key'));
    }

    private function createMidtransToken(Booking $booking, string $method): string
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = (bool) config('services.midtrans.is_3ds');

        $enabledPayments = match ($method) {
            'qris' => ['qris', 'gopay'],
            'ewallet' => ['gopay', 'shopeepay'],
            default => ['bank_transfer'],
        };

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) round((float) $booking->total),
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
            ],
            'item_details' => [
                [
                    'id' => 'TICKET-'.$booking->schedule->movie->id,
                    'name' => $booking->schedule->movie->title,
                    'price' => (int) round((float) $booking->subtotal),
                    'quantity' => 1,
                ],
                [
                    'id' => 'ADMIN_FEE',
                    'name' => 'Biaya Admin',
                    'price' => (int) round((float) $booking->admin_fee),
                    'quantity' => 1,
                ],
            ],
            'enabled_payments' => $enabledPayments,
        ]);
    }

    private function markAsPaid(Booking $booking, array $payload = []): void
    {
        $booking->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'expires_at' => null,
            'payment_reference' => $booking->payment_reference ?: ('PAY-'.$booking->booking_code),
            'payment_payload' => array_merge($booking->payment_payload ?? [], $payload),
        ]);

        try {
            Mail::to($booking->user->email)->send(new TicketBookedMail($booking));
        } catch (\Throwable $exception) {
            Log::warning('Ticket email failed', [
                'booking_code' => $booking->booking_code,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
