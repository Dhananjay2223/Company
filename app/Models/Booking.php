<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'booking_date',
        'starts_at',
        'ends_at',
        'booking_type',
        'slot',
    ];

    protected $dates = ['booking_date', 'starts_at', 'ends_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
