<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Date</th>
            <th>Type</th>
            <th>Slot</th>
            <th>From</th>
            <th>To</th>
            <th>Booked By</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $index => $booking)
        <tr>
            <td>{{ $bookings->firstItem() + $index }}</td>
            <td>{{ $booking->customer_name }}</td>
            <td>{{ $booking->customer_email }}</td>
            <td>{{ $booking->booking_date->format('d M Y') }}</td>
            <td>{{ ucfirst($booking->booking_type) }}</td>
            <td>{{ $booking->slot ?? '-' }}</td>
            <td>{{ $booking->starts_at->format('H:i') }}</td>
            <td>{{ $booking->ends_at->format('H:i') }}</td>
            <td>{{ $booking->user ? $booking->user->name : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $bookings->links() }}
