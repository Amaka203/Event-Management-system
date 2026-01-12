
@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h4 class="text-slate-900 dark:text-slate-200 text-lg font-medium">Bookings</h4>
    </div>

    <div class="card">
        <div class="p-6">
            <div class="flex gap-4 mb-4">
                <a href="{{ route('admin.bookings.index') }}" class="btn {{ !request('status') ? 'bg-primary text-white' : 'bg-gray-200' }}">
                    All ({{ array_sum($counts) }})
                </a>
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" 
                   class="btn {{ request('status') === 'pending' ? 'bg-primary text-white' : 'bg-gray-200' }}">
                    Pending ({{ $counts['pending'] ?? 0 }})
                </a>
                <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}"
                   class="btn {{ request('status') === 'confirmed' ? 'bg-primary text-white' : 'bg-gray-200' }}">
                    Confirmed ({{ $counts['confirmed'] ?? 0 }})
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th>Booking Ref</th>
                            <th>Event</th>
                            <th>User</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_reference }}</td>
                                <td>{{ $booking->event->title }}</td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->quantity }}</td>
                                <td>₦{{ number_format($booking->amount, 2) }}</td>
                                <td>{{ ucfirst($booking->status) }}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn bg-primary text-white">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">No bookings found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection