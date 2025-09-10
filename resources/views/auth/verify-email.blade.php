@extends('layout')

@section('title', 'Verify Email')

@section('content')
<div class="d-flex flex-column align-items-center justify-content-start"
     style="min-height: 100vh; background-image: url('{{ asset('images/Background.jpg') }}'); background-size: cover; background-position: center;">

    <a href="{{ route('home') }}" class="btn btn-secondary"
       style="position: absolute; top: 10px; left: 10px; padding: 10px 20px; font-size: 14px; display: flex; align-items: center; background-color: transparent; border: none; color: #000; text-decoration: none;">
        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>Back to Home
    </a>

    <div class="content-box text-center bg-light bg-opacity-75 p-4 rounded shadow"
         style="max-width: 480px; width: 90%; margin-top: 100px; border: 3px solid #000; border-radius: 15px; box-shadow: 0 0 10px 2px rgba(0, 0, 0, 0.5);">

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="alert alert-danger">{{ session('error') }}</div>   @endif
        @if (session('status'))  <div class="alert alert-success">{{ session('status') }}</div> @endif

        <h3 class="mb-3">Enter the 6-digit code</h3>
        <p class="text-muted mb-4">
            @if(!empty($email))
              We sent a code to <strong>{{ $email }}</strong>. The code expires in 10 minutes.
            @else
              Enter your email and the 6-digit code. The code expires in 10 minutes.
            @endif
        </p>

        <form method="POST" action="{{ route('verify.email.confirm') }}">
            @csrf
            @if(!empty($email))
                <input type="hidden" name="email" value="{{ old('email', $email) }}">
            @else
                <div class="mb-3 text-start mx-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            @endif

            <div class="mb-3 text-start mx-3">
                <label class="form-label">OTP</label>
                <input type="text" name="otp" class="form-control" maxlength="6" pattern="\d{6}" placeholder="123456" required>
                @error('otp') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Verify Email</button>
        </form>

        <form method="POST" action="{{ route('verify.email.send') }}">
            @csrf
            @if(!empty($email))
                <input type="hidden" name="email" value="{{ $email }}">
            @else
                <div class="mb-2 text-start mx-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
            @endif
            <button type="submit" class="btn btn-link">Resend code</button>
        </form>
    </div>
</div>
@endsection