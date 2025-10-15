@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Email Verification</h2>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            A new verification link has been sent to your email.
        </div>
    @endif

    <p>Please verify your email address by clicking the link we sent to your email.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Resend Verification Email</button>
    </form>
</div>
@endsection
