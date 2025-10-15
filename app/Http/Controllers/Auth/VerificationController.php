<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Carbon;

class VerificationController extends Controller
{
    public function verify($id)
    {
        $user = User::findOrFail($id);

        if (!$user->email_verified_at) {
            $user->email_verified_at = Carbon::now();
            $user->save();
        }

        return redirect()->route('login')
            ->with('success', '✅ Your email has been verified! You can now log in.');
    }
}
