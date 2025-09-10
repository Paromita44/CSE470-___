@extends('layout')

@section('title', 'Edit Emergency Contact')

@section('content')
<style>
    .page-container{min-height:100vh;padding:20px}
    .card-glass{
        background:rgba(255,255,255,0.45);
        backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
        margin:20px auto;max-width:900px;padding:30px;border-radius:15px;
        box-shadow:0 8px 32px rgba(0,0,0,.2);border:1px solid rgba(255,255,255,.35)
    }
    .page-header{position:relative;text-align:center;margin-bottom:25px}
    .back-button{
        position:absolute;top:0;left:0;display:flex;align-items:center;gap:8px;
        padding:10px 20px;border-radius:25px;font-weight:500;text-decoration:none;
        background:rgba(108,117,125,.1);border:1px solid rgba(108,117,125,.3);color:#495057;
        transition:all .3s ease
    }
    .back-button:hover{background:rgba(108,117,125,.2);transform:translateX(-3px);text-decoration:none;color:#495057}
    .page-title{color:#2c3e50;font-size:2rem;font-weight:700;margin:20px 0 10px}
    .form-label{font-weight:600;color:#495057}
    .form-control{
        border:2px solid #dee2e6;border-radius:8px;background:rgba(255,255,255,.9);
        padding:10px 12px;transition:all .3s ease
    }
    .form-control:focus{outline:none;border-color:#6366f1;box-shadow:0 0 0 .2rem rgba(99,102,241,.25)}
    .alert{border-radius:10px;border:none;backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
    .alert-danger{background:rgba(220,53,69,.15);border:1px solid rgba(220,53,69,.3);color:#721c24}
    .submit-section{
        background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.2);
        border-radius:12px;padding:25px;text-align:center;margin-top:10px
    }
    .btn-gradient{
        background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;color:#fff;
        padding:12px 28px;border-radius:25px;font-weight:700;box-shadow:0 4px 15px rgba(99,102,241,.3);
        transition:all .3s ease
    }
    .btn-gradient:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(99,102,241,.4)}
</style>

<div class="page-container">
    <div class="card-glass">
        <!-- Header -->
        <div class="page-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 class="page-title">Edit Emergency Contact</h1>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <strong>Error!</strong> Please fix the following:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('contacts.update', $contact->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text"
                       name="contact_name"
                       class="form-control"
                       value="{{ old('contact_name', $contact->contact_name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text"
                       name="contact_phone"
                       class="form-control"
                       value="{{ old('contact_phone', $contact->contact_phone) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Relationship</label>
                <input type="text"
                       name="relationship"
                       class="form-control"
                       value="{{ old('relationship', $contact->relationship) }}"
                       required>
            </div>

            <div class="submit-section">
                <button type="submit" class="btn-gradient">Update Contact</button>
            </div>
        </form>
    </div>
</div>
@endsection
