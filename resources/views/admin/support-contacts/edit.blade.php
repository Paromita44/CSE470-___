{{-- admin/support-contacts/edit.blade.php --}}
@extends('admin.layouts')

@section('title', 'Edit Support Contact - Admin')

@section('content')
<style>
    .card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(15px);
        border-radius: 12px;
        padding: 18px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 900px;
        margin: 0 auto;
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .form-grid .full { grid-column: 1 / -1; }
    label { display:block; color:#fff; font-weight:600; margin-bottom:6px; }
    input, select, textarea {
        width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.3);
        background: rgba(0,0,0,0.35); color:#fff;
    }
    .pill {
        display:inline-block; padding:6px 10px; border-radius:999px; font-size:.8rem; margin-right:6px;
        border:1px solid rgba(255,255,255,0.25); color:#fff;
    }
    .actions { display:flex; gap:10px; margin-top:18px; }
    .btn {
        border:none; padding:10px 18px; border-radius:8px; font-weight:600; cursor:pointer; text-decoration:none;
    }
    .btn-primary { background:#6366f1; color:#fff; }
    .btn-secondary { background:rgba(108,117,125,.3); color:#fff; }
    .btn-danger { background:#ef4444; color:#fff; }
    .header {
        display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;
        background: rgba(255,255,255,0.1); padding:12px 16px; border-radius:12px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .title { color:#fff; margin:0; font-size:1.3rem; font-weight:800; }
    .errors { background:rgba(239,68,68,.15); border:1px solid rgba(239,68,68,.4); color:#fff; padding:10px; border-radius:8px; margin-bottom:12px; }
    @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<div class="card">
    <div class="header">
        <h1 class="title">✏️ Edit Support Contact</h1>
        <div class="pill">ID: {{ $supportContact->id }}</div>
        <a href="{{ route('admin.support-contacts.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if ($errors->any())
        <div class="errors">
            <strong>Please fix the following:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.support-contacts.update', $supportContact) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div>
                <label>Organization Name *</label>
                <input type="text" name="name" required
                       value="{{ old('name', $supportContact->name) }}">
            </div>

            <div>
                <label>Type *</label>
                <select name="type" required>
                    @php $type = old('type', $supportContact->type); @endphp
                    <option value="ngo" {{ $type==='ngo' ? 'selected' : '' }}>NGO / Women’s Organization</option>
                    <option value="police" {{ $type==='police' ? 'selected' : '' }}>Police Station</option>
                    <option value="helpline" {{ $type==='helpline' ? 'selected' : '' }}>Emergency Helpline</option>
                    <option value="legal_aid" {{ $type==='legal_aid' ? 'selected' : '' }}>Legal Aid</option>
                    <option value="medical" {{ $type==='medical' ? 'selected' : '' }}>Medical Support</option>
                </select>
            </div>

            <div>
                <label>Contact Person</label>
                <input type="text" name="contact_person"
                       value="{{ old('contact_person', $supportContact->contact_person) }}">
            </div>

            <div>
                <label>Primary Phone *</label>
                <input type="text" name="phone_primary" required
                       value="{{ old('phone_primary', $supportContact->phone_primary) }}">
            </div>

            <div>
                <label>Secondary Phone</label>
                <input type="text" name="phone_secondary"
                       value="{{ old('phone_secondary', $supportContact->phone_secondary) }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $supportContact->email) }}">
            </div>

            <div class="full">
                <label>Address *</label>
                <input type="text" name="address" required
                       value="{{ old('address', $supportContact->address) }}">
            </div>

            <div>
                <label>Area/District *</label>
                <input type="text" name="area" required
                       value="{{ old('area', $supportContact->area) }}">
            </div>

            <div>
                <label>Availability *</label>
                <input type="text" name="availability" required
                       value="{{ old('availability', $supportContact->availability ?? '24/7') }}">
            </div>

            <div class="full">
                <label>Services Offered *</label>
                <textarea name="services_offered" rows="3" required>{{ old('services_offered', $supportContact->services_offered) }}</textarea>
            </div>

            <div class="full">
                <label>Description</label>
                <textarea name="description" rows="2">{{ old('description', $supportContact->description) }}</textarea>
            </div>

            <div>
                <label>Website</label>
                <input type="url" name="website"
                       value="{{ old('website', $supportContact->website) }}">
            </div>

            <div style="display:flex; align-items:center; gap:14px;">
                <label style="display:flex; align-items:center; gap:8px; margin:0;">
                    <input type="checkbox" name="is_verified" value="1"
                        {{ old('is_verified', $supportContact->is_verified) ? 'checked' : '' }}>
                    <span style="color:#fff;">Verified</span>
                </label>
                <label style="display:flex; align-items:center; gap:8px; margin:0;">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $supportContact->is_active ?? true) ? 'checked' : '' }}>
                    <span style="color:#fff;">Active</span>
                </label>
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">
                💾 Save Changes
            </button>

            {{-- Optional: quick delete --}}
            <form method="POST" action="{{ route('admin.support-contacts.destroy', $supportContact) }}"
                  onsubmit="return confirm('Delete this contact? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Delete</button>
            </form>

            <a href="{{ route('admin.support-contacts.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection