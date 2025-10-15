@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Booking</h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
        </div>

        <div class="mb-3">
            <label>Customer Email</label>
            <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}" required>
        </div>

        <div class="mb-3">
            <label>Booking Date</label>
            <input type="date" name="booking_date" class="form-control"
                value="{{ old('booking_date', \Carbon\Carbon::today()->toDateString()) }}" required>
        </div>

        <div class="mb-3">
            <label>Booking Type</label>
            <select name="booking_type" id="booking_type" class="form-control" required>
                <option value="full" {{ old('booking_type') == 'full' ? 'selected' : '' }}>Full Day</option>
                <option value="half" {{ old('booking_type') == 'half' ? 'selected' : '' }}>Half Day</option>
                <option value="custom" {{ old('booking_type') == 'custom' ? 'selected' : '' }}>Custom</option>
            </select>
        </div>

        <div class="mb-3" id="slot_wrap" style="display:none;">
            <label>Booking Slot</label>
            <select name="slot" id="slot" class="form-control">
                <option value="first_half">First Half</option>
                <option value="second_half">Second Half</option>
            </select>
        </div>

        <div id="custom_time_wrap" style="display:none;">
            <div class="mb-3">
                <label>From Time</label>
                <input type="time" name="from_time" class="form-control" value="{{ old('from_time') }}">
            </div>
            <div class="mb-3">
                <label>To Time</label>
                <input type="time" name="to_time" class="form-control" value="{{ old('to_time') }}">
            </div>
        </div>

        <button class="btn btn-primary">Book</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('booking_type');
    const slotWrap = document.getElementById('slot_wrap');
    const customWrap = document.getElementById('custom_time_wrap');

    function toggleFields() {
        const t = typeSelect.value;
        slotWrap.style.display = t === 'half' ? '' : 'none';
        customWrap.style.display = t === 'custom' ? '' : 'none';
    }

    typeSelect.addEventListener('change', toggleFields);
    toggleFields(); // initial
});
</script>
@endsection