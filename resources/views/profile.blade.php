@extends('layout')

@section('title', 'Edit Profile - Women Safety Platform')

@section('content')
<style>
    /* Profile-specific styles that complement your existing layout */
    .profile-container {
        min-height: 100vh;
        padding: 20px;
    }

    .profile-content-box {
        /* CHANGED: from solid white to white blur glass */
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

    .profile-header {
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
        color: #495057;
        transform: translateX(-3px);
        text-decoration: none;
    }

    .profile-title {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: bold;
        margin: 20px 0 10px 0;
    }

    .profile-subtitle {
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }

    .form-section {
        background: rgba(248, 249, 250, 0.8);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .emergency-section {
        background: rgba(255, 236, 236, 0.8);
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .section-title {
        color: #2c3e50;
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 0;
        border-bottom: 2px solid rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
        font-size: 0.95rem;
    }

    .required-field {
        color: #dc3545;
        font-weight: bold;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.9);
        color: #495057;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        background: rgba(255, 255, 255, 1);
    }

    .form-control.is-valid {
        border-color: #28a745;
        background: rgba(255, 255, 255, 1);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background: rgba(255, 255, 255, 1);
    }

    .emergency-contacts {
        max-height: 280px;
        overflow-y: auto;
    }

    .contact-input-group {
        background: rgba(255, 255, 255, 0.6);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .contact-label {
        color: #dc3545;
        font-size: 0.9rem;
        font-weight: bold;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .contact-help-text {
        color: #6c757d;
        font-size: 0.8rem;
        margin-top: 4px;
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
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: bold;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        min-width: 200px;
        justify-content: center;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    .submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .privacy-notice {
        background: rgba(255, 193, 7, 0.1);
        border: 1px solid rgba(255, 193, 7, 0.3);
        border-radius: 8px;
        padding: 12px;
        margin-top: 15px;
        color: #856404;
        font-size: 0.85rem;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .progress-section {
        background: rgba(139, 92, 246, 0.1);
        border: 1px solid rgba(139, 92, 246, 0.2);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .progress-text {
        color: #6366f1;
        font-weight: bold;
    }

    .progress-bar-container {
        background: rgba(139, 92, 246, 0.2);
        border-radius: 10px;
        height: 8px;
        flex: 1;
        margin: 0 15px;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, #8b5cf6, #6366f1);
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
        width: 0%;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .profile-content-box {
            margin: 10px;
            padding: 20px;
        }

        .back-button {
            position: static;
            margin-bottom: 15px;
            align-self: flex-start;
        }

        .profile-title {
            font-size: 1.5rem;
        }
    }

    /* Alert styling that matches Bootstrap */
    .alert {
        border-radius: 10px;
        border: none;
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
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

<div class="profile-container">
    <div class="profile-content-box">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Please fix the following issues:
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Header Section -->
        <div class="profile-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
            
            <h1 class="profile-title">Edit Profile</h1>
            <p class="profile-subtitle">Update your personal information and emergency contacts</p>
        </div>

        <!-- Progress Section -->
        <div class="progress-section">
            <span class="progress-text">Profile Completion</span>
            <div class="progress-bar-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <span class="progress-text" id="progressText">0%</span>
        </div>

        <!-- Main Form -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <span>👤</span>
                        Personal Information
                    </h3>

                    <div class="form-group">
                        <label for="phone">Phone <span class="required-field">*</span></label>
                        <input type="text" 
                               id="phone"
                               name="phone" 
                               class="form-control" 
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="+880 1712-345678"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="address">Address <span class="required-field">*</span></label>
                        <textarea id="address"
                                  name="address" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Your full address"
                                  required>{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender <span class="required-field">*</span></label>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="">Select</option>
                            <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" 
                               id="dob"
                               name="dob" 
                               class="form-control" 
                               value="{{ old('dob', $user->dob) }}"
                               max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label for="nid">National ID</label>
                        <input type="text" 
                               id="nid"
                               name="nid" 
                               class="form-control" 
                               value="{{ old('nid', $user->nid) }}"
                               placeholder="NID number">
                    </div>
                </div>

               
            </div>

            <!-- Submit Section -->
            <div class="submit-section">
                <div style="margin-bottom: 15px;">
                    <span style="font-size: 1.5rem;" id="submitIcon">💾</span>
                    <h4 style="color: #6366f1; margin: 10px 0 5px 0;">Save Profile Changes</h4>
                    <p style="color: #6c757d; margin: 0;">
                        Make sure all required fields are filled correctly
                    </p>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">
                    <span id="submitText">Update Profile</span>
                </button>
                
                <div style="margin-top: 15px; font-size: 0.85rem; color: #6c757d;">
                    Last updated: {{ $user->updated_at ? $user->updated_at->format('M d, Y \a\t h:i A') : 'Never' }}
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const inputs = form.querySelectorAll('.form-control');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitIcon = document.getElementById('submitIcon');
    
    // Real-time validation with Bootstrap classes
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            validateField(this);
            updateProgress();
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });

    function validateField(field) {
        const isRequired = field.hasAttribute('required');
        const hasValue = field.value.trim() !== '';
        
        // Remove existing validation classes
        field.classList.remove('is-valid', 'is-invalid');
        
        if (isRequired && !hasValue) {
            field.classList.add('is-invalid');
        } else if (hasValue) {
            if (field.type === 'email' && hasValue && !isValidEmail(field.value)) {
                field.classList.add('is-invalid');
            } else if (field.name.includes('phone') && hasValue && !isValidPhone(field.value)) {
                field.classList.add('is-invalid');
            } else {
                field.classList.add('is-valid');
            }
        }
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPhone(phone) {
        const cleanPhone = phone.replace(/\s|-/g, '');
        return /^(\+880|880)?[1-9]\d{8,10}$/.test(cleanPhone);
    }

    function updateProgress() {
        const requiredFields = Array.from(inputs).filter(input => input.hasAttribute('required'));
        const filledRequired = requiredFields.filter(input => input.value.trim()).length;
        const optionalFields = Array.from(inputs).filter(input => !input.hasAttribute('required'));
        const filledOptional = optionalFields.filter(input => input.value.trim()).length;
        
        const requiredPercent = requiredFields.length ? (filledRequired / requiredFields.length) : 1;
        const optionalPercent = optionalFields.length ? (filledOptional / optionalFields.length) : 1;
        const totalPercent = Math.round((requiredPercent * 0.7 + optionalPercent * 0.3) * 100);
        
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        
        progressBar.style.width = totalPercent + '%';
        progressText.textContent = totalPercent + '%';
    }

    // Phone formatting for Bangladesh numbers
    const phoneInputs = document.querySelectorAll('input[name*="phone"], input[name*="contact"]');
    phoneInputs.forEach(phoneInput => {
        phoneInput.addEventListener('input', function() {
            let value = this.value.replace(/[^\d+\s-]/g, '');
            
            if (value.match(/^01\d{9}$/)) {
                value = '+880 ' + value.substring(1);
            } else if (value.match(/^1\d{9}$/)) {
                value = '+880 ' + value;
            } else if (value.match(/^880\d{10}$/) && !value.startsWith('+')) {
                value = '+' + value;
            }
            
            this.value = value;
        });
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let allValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                allValid = false;
            }
        });
        
        if (!allValid) {
            e.preventDefault();
            return;
        }
        
        // Update button state
        submitBtn.disabled = true;
        submitIcon.textContent = '⏳';
        submitText.textContent = 'Updating...';
        submitIcon.style.animation = 'spin 1s linear infinite';
    });

    // Initialize on load
    updateProgress();
    inputs.forEach(input => {
        if (input.value.trim()) {
            validateField(input);
        }
    });
});

// Add spin animation
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
@endsection