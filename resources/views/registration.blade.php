@extends('layout')

@section('title', 'Register')

@section('content')
<style>
    .auth-bg{
        min-height:100vh;
        background-image:url('{{ asset('images/Background.jpg') }}');
        background-size:cover;background-position:center;background-repeat:no-repeat;
        display:flex;align-items:flex-start;justify-content:center;padding:40px 16px;position:relative;
    }
    .back-button{
        position:absolute;top:10px;left:10px;display:flex;align-items:center;gap:8px;
        padding:10px 20px;border-radius:25px;font-weight:500;text-decoration:none;
        background:rgba(108,117,125,.1);border:1px solid rgba(108,117,125,.3);color:#212529;
        transition:all .3s ease
    }
    .back-button:hover{background:rgba(108,117,125,.2);transform:translateX(-3px);text-decoration:none;color:#212529}
    .card-glass{
        background:rgba(255,255,255,.45);
        backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
        border:1px solid rgba(255,255,255,.35);
        box-shadow:0 8px 32px rgba(0,0,0,.2);
        width:100%;max-width:520px;margin-top:80px;border-radius:15px;padding:28px;
    }
    .card-title{color:#2c3e50;font-weight:700;text-align:center;margin-bottom:18px}
    .form-label{font-weight:600;color:#495057}
    .form-control{
        border:2px solid #dee2e6;border-radius:8px;background:rgba(255,255,255,.9);
        padding:10px 12px;transition:all .3s ease
    }
    .form-control:focus{outline:none;border-color:#6366f1;box-shadow:0 0 0 .2rem rgba(99,102,241,.25)}
    .btn-gradient{
        background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;color:#fff;
        width:100%;padding:12px;border-radius:25px;font-weight:700;
        box-shadow:0 4px 15px rgba(99,102,241,.3);transition:all .3s ease
    }
    .btn-gradient:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(99,102,241,.4)}
    .alert{border-radius:10px;border:none;backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
    .alert-success{background:rgba(40,167,69,.15);border:1px solid rgba(40,167,69,.3);color:#155724}
    .alert-danger{background:rgba(220,53,69,.15);border:1px solid rgba(220,53,69,.3);color:#721c24}
    .helper-text{color:#6c757d;font-size:.9rem;text-align:center;margin-top:8px}
</style>

<div class="auth-bg">

    <!-- Back to Home -->
    <a href="{{ route('home') }}" class="back-button">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <!-- Registration Card -->
    <div class="card-glass">
        <h3 class="card-title">Create your account</h3>

        <!-- Alerts -->
        @if(session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('registration.post') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="form-control"
                       required>
            </div>

            <button type="submit" class="btn btn-gradient mb-2">Register</button>

            <div class="helper-text">
                After registering, we’ll email you a verification link to activate your account.
            </div>
        </form>
    </div>
</div>
@endsection