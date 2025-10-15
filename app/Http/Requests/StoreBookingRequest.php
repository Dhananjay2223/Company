<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class StoreBookingRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'booking_date' => 'required|date',
            'booking_type' => ['required', Rule::in(['full','half','custom'])],
            'slot' => ['nullable', Rule::in(['first_half','second_half'])],
            'from_time' => 'nullable|date_format:H:i',
            'to_time' => 'nullable|date_format:H:i|after:from_time',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function($v) {
            $type = $this->input('booking_type');
            if ($type === 'half' && !$this->filled('slot')) {
                $v->errors()->add('slot', 'Slot is required for half day bookings.');
            }
            if ($type === 'custom' && (!$this->filled('from_time') || !$this->filled('to_time'))) {
                $v->errors()->add('from_time', 'From and To times are required for custom bookings.');
            }
        });
    }
}
