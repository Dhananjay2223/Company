<h2>Welcome {{ $user->first_name }}!</h2>
<p>Click the link below to verify your email:</p>
<p><a href="{{ $verificationUrl }}">Verify Email</a></p>
<p>Once verified, you can log in.</p>
