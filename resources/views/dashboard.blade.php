@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 bg-dark text-white p-3">
            <h4 class="text-center">Dashboard</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('profile') }}">
                        <i class="fas fa-user"></i> Edit Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('incident') }}">
                        <i class="fas fa-exclamation-circle"></i> Report Incident
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('contacts.index') }}">
                        <i class="fas fa-users"></i> Emergency Contacts
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content Area -->
        <div class="col-md-9">
            <div class="content-box p-4" style="background: rgba(245, 240, 240, 0.8); border-radius: 8px; min-height: 71vh; opacity: 0.9;">

                @php
                    $areas = $weeklyAlertAreas ?? collect();
                    $weekRange = $weeklyAlertWeekRange ?? '';
                @endphp

                <!-- Alert Icon Button -->
                <div class="d-flex justify-content-end mb-4">
                    <button class="btn btn-light position-relative rounded-circle shadow-sm"
                            style="width: 50px; height: 50px;"
                            data-bs-toggle="modal" data-bs-target="#alertsModal"
                            title="Weekly Safety Alerts">
                        <i class="fas fa-bell fa-lg text-danger"></i>
                        @if($areas->isNotEmpty())
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $areas->count() }}
                            </span>
                        @endif
                    </button>
                </div>

                <!-- Emergency Support Section -->
                <div class="d-flex align-items-center justify-content-center" style="min-height: 60vh;">
                    <div class="text-center">
                        <div class="emergency-support-container" style="background: linear-gradient(135deg, #dc3545, #c82333); border-radius: 20px; padding: 50px; box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3); max-width: 450px;">
                            <div class="mb-3">
                                <i class="fas fa-phone-alt fa-5x text-white mb-4" style="animation: pulse 2s infinite;"></i>
                            </div>
                            <h2 class="text-white mb-3 fw-bold">Emergency Support</h2>
                            <p class="text-white-50 mb-4 fs-5">Access comprehensive support services, helplines, and emergency contacts</p>
                            <a href="{{ route('support.directory') }}" class="btn btn-light btn-lg px-5 py-3" style="border-radius: 50px; font-weight: 600; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); transition: all 0.3s ease;">
                                <i class="fas fa-headset me-2"></i> Get Support Now
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Alerts Modal -->
<div class="modal fade" id="alertsModal" tabindex="-1" aria-labelledby="alertsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="alertsModalLabel">
            <i class="fas fa-bell me-2"></i> Weekly Safety Alerts
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted">Week: <strong>{{ $weekRange }}</strong></p>

        @if($areas->isEmpty())
            <div class="alert alert-success mb-0">
                No high-risk areas flagged this week 🎉
            </div>
        @else
            <ul class="list-group">
                @foreach($areas as $row)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>{{ $row->location }}
                        </span>
                        <span class="badge bg-danger rounded-pill">{{ $row->incident_count }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-2 text-muted" style="font-size: 0.9rem;">
                These alerts are also emailed to your registered email every Sunday at 9:00 AM.
            </div>
        @endif
      </div>
      <div class="modal-footer">
        @if (Route::has('alerts.index'))
            <a href="{{ route('alerts.index') }}" class="btn btn-outline-primary">
                View full report
            </a>
        @endif
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<style>
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.emergency-support-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(220, 53, 69, 0.4) !important;
    transition: all 0.3s ease;
}

.emergency-support-container .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3) !important;
}
</style>
@endsection