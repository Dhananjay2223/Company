@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mt-2 mb-2">All Bookings</h2>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">+ Add Booking</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>Customer Name</th><th>Email</th><th>Date</th><th>Type</th><th>Slot</th><th>Time</th>
            </tr>
        </thead>
        <tbody>
        @foreach($bookings as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->customer_name }}</td>
                <td>{{ $b->customer_email }}</td>
                <td>{{ $b->booking_date }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$b->booking_type)) }}</td>
                <td>{{ $b->booking_slot ?? '-' }}</td>
                <td>{{ $b->from_time ? $b->from_time.' - '.$b->to_time : '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $bookings->links() }}
</div>
@endsection
