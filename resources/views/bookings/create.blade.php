@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mt-2 mb-2">Create Booking</h1>

    <div id="alertBox"></div>

    <form id="bookingForm">
        @csrf

        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Customer Email</label>
            <input type="email" name="customer_email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Booking Date</label>
            <input type="date" name="booking_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Booking Type</label>
            <select name="booking_type" id="booking_type" class="form-control" required>
                <option value="full_day">Full Day</option>
                <option value="half_day">Half Day</option>
                <option value="custom">Custom</option>
            </select>
        </div>

        <div class="mb-3" id="slot_div" style="display:none;">
            <label>Booking Slot</label>
            <select name="booking_slot" class="form-control">
                <option value="first_half">First Half</option>
                <option value="second_half">Second Half</option>
            </select>
        </div>

        <div class="mb-3" id="time_div" style="display:none;">
            <label>From Time</label>
            <input type="time" name="from_time" class="form-control">
            <label class="mt-2">To Time</label>
            <input type="time" name="to_time" class="form-control">
        </div>

        <button type="submit" class="btn btn-success w-100">Book Now</button>
    </form>
</div>

<script>
    document.getElementById('booking_type').addEventListener('change', function() {
        const type = this.value;
        document.getElementById('slot_div').style.display = (type === 'half_day') ? 'block' : 'none';
        document.getElementById('time_div').style.display = (type === 'custom') ? 'block' : 'none';
    });

    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let form = this;
        let formData = new FormData(form);

        fetch("{{ route('bookings.store') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: formData
        })
        .then(async (response) => {
            if (!response.ok) {
                let err = await response.json();
                throw err;
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('bookings.index') }}";
            }
        })
        .catch(error => {
            let errors = '';
            if (error.errors) {
                Object.values(error.errors).forEach(msg => {
                    errors += `<div class="alert alert-danger mt-2">${msg}</div>`;
                });
            } else {
                errors = `<div class="alert alert-danger mt-2">${error.message || 'Something went wrong'}</div>`;
            }
            document.getElementById('alertBox').innerHTML = errors;
        });
    });
</script>
@endsection
