<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        // optionally show bookings
        $bookings = Booking::where('booking_date', today())->paginate(20);
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        //   echo "<pre>";
        //   print_r($request->all());
        //   die;

        $data = $request->all();
        
        $bookingDate = Carbon::parse($data['booking_date'])->toDateString();

        if ($data['booking_type'] === 'full') {
            $starts = Carbon::parse($bookingDate . ' 00:00:00');
            $ends = Carbon::parse($bookingDate . ' 23:59:59');
        } elseif ($data['booking_type'] === 'half') {
            if ($data['slot'] === 'first_half') {
                $starts = Carbon::parse($bookingDate . ' 00:00:00');
                $ends = Carbon::parse($bookingDate . ' 11:59:59');
            } else {
                $starts = Carbon::parse($bookingDate . ' 12:00:00');
                $ends = Carbon::parse($bookingDate . ' 23:59:59');
            }
        } else {

            $starts = Carbon::parse($bookingDate . ' ' . $data['from_time'] . ':00');
            $ends = Carbon::parse($bookingDate . ' ' . $data['to_time'] . ':00');
        }
        
        $lockName = 'booking_' . $bookingDate;
        $gotLock = DB::selectOne('SELECT GET_LOCK(?, 10) as got_lock', [$lockName])->got_lock ?? 0;
        if (!$gotLock) {
            return back()->withErrors(['system' => 'Could not acquire lock, please try again.'])->withInput();
        }

        try {
            $overlap = Booking::whereDate('booking_date', $bookingDate)
                ->where(function($q) use ($starts, $ends) {
                    $q->where(function($q2) use ($starts, $ends) {
                        $q2->where('starts_at', '<', $ends)->where('ends_at', '>', $starts);
                    });
                })
                ->exists();

            if ($overlap) {
                return back()->withErrors(['overlap' => 'Booking overlaps with existing booking.'])->withInput();
            }
            
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'booking_date' => $bookingDate,
                'starts_at' => $starts,
                'ends_at' => $ends,
                'booking_type' => $data['booking_type'],
                'slot' => $data['booking_type'] === 'half' ? $data['slot'] : null,
            ]);

            // return redirect()->route('bookings.create')->with('success', 'Booking created successfully.');
        } finally {
            // release lock
            // DB::select('SELECT RELEASE_LOCK(?)', [$lockName]);
        }
    }
}
