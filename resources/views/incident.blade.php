@extends('layout')

@section('content')
<style>
    .report-container {
        min-height: 100vh;
        padding: 20px;
    }

    .report-content-box {
        background: rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        margin: 20px auto;
        padding: 30px;
        max-width: 900px;
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .report-header {
        text-align: center;
        margin-bottom: 25px;
        position: relative;
    }

    .back-button {
        position: absolute;
        top: 0;
        left: 0;
        background: rgba(108, 117, 125, 0.1);
        border: 1px solid rgba(108, 117, 125, 0.3);
        color: #495057;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .back-button:hover {
        background: rgba(108, 117, 125, 0.2);
        transform: translateX(-3px);
        text-decoration: none;
    }

    .report-title {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: bold;
        margin: 20px 0 10px 0;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.9);
        transition: all 0.3s ease;
        margin-bottom: 15px;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    .form-check-label {
        color: #495057;
        font-size: 0.9rem;
    }

    .submit-section {
        background: rgba(99, 102, 241, 0.1);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .submit-btn {
        background: linear-gradient(135deg, #dc3545, #ff6b6b);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: bold;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        min-width: 200px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
    }

    .alert {
        border-radius: 10px;
        border: none;
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        margin-bottom: 20px;
    }

    .alert-success {
        background: rgba(40, 167, 69, 0.15);
        border: 1px solid rgba(40, 167, 69, 0.3);
        color: #155724;
    }

    .alert-danger {
        background: rgba(220, 53, 69, 0.15);
        border: 1px solid rgba(220, 53, 69, 0.3);
        color: #721c24;
    }
</style>

<div class="report-container">
    <div class="report-content-box">

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Error!</strong> Please fix the following:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div class="report-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 class="report-title">Report an Incident</h1>
        </div>

        <!-- Form -->
        <form action="{{ route('incident.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" name="location" id="location" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="incident_time">Date & Time of Incident:</label>
                <input type="datetime-local" name="incident_time" id="incident_time" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea name="description" id="description" rows="4" class="form-control" required></textarea>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="is_anonymous" value="1" id="is_anonymous">
                <label class="form-check-label" for="is_anonymous">
                    Submit Anonymously
                </label>
            </div>

            <div class="submit-section">
                <button type="submit" class="submit-btn">Submit Report</button>
            </div>
        </form>
    </div>
</div>
@endsection