@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-2xl"><h1 class="text-2xl font-semibold text-zinc-100">Ubah Status Booking</h1><p class="mt-1 text-sm text-zinc-400">{{ $booking->booking_code }} · {{ $booking->user->name }}</p><form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-5 space-y-4">@csrf @method('PUT')
<div><label class="mb-2 block text-xs text-zinc-400">Payment Status</label><select name="payment_status" class="select-dark" required>@foreach(['unpaid','pending','paid','expired','refunded'] as $st)<option value="{{ $st }}" @selected(old('payment_status', $booking->payment_status)===$st)>{{ $st }}</option>@endforeach</select></div>
<div class="flex gap-2"><button class="btn-primary">Update Status</button><a href="{{ route('admin.bookings.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
