
@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h4 class="text-slate-900 dark:text-slate-200 text-lg font-medium">Booking Details</h4>
        <a href="{{ route('admin.bookings.index') }}" class="btn bg-secondary text-white">
            Back to Bookings
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card">
            <div class="p-6">
                <h5 class="text-lg font-medium mb-4">Booking Information</h5>
                <div class="space-y-4">
                    <div>
                        <label class="font-medium">Reference:</label>
                        <p>{{ $booking->booking_reference }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Status:</label>
                        <p>{{ ucfirst($booking->status) }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Quantity:</label>
                        <p>{{ $booking->quantity }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Amount:</label>
                        <p>₦{{ number_format($booking->amount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="p-6">
                <h5 class="text-lg font-medium mb-4">Event Details</h5>
                <div class="space-y-4">
                    <div>
                        <label class="font-medium">Event:</label>
                        <p>{{ $booking->event->title }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Date:</label>
                        <p>{{ $booking->event->event_date->format('F j, Y g:i A') }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Location:</label>
                        <p>{{ $booking->event->location }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if($booking->transaction)
        <div class="card">
            <div class="p-6">
                <h5 class="text-lg font-medium mb-4">Transaction Details</h5>
                <div class="space-y-4">
                    <div>
                        <label class="font-medium">Reference:</label>
                        <p>{{ $booking->transaction->transaction_reference }}</p>
                    </div>
                    <div>
                        <label class="font-medium">Status:</label>
                        <p>{{ ucfirst($booking->transaction->status) }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection