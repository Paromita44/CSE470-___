{{-- admin/support-contacts/index.blade.php --}}
@extends('admin.layouts')

@section('title', 'Manage Support Contacts - Admin')

@section('content')
<style>
    html, body {
        height: 100vh;
        overflow: hidden;
    }

    .admin-container {
        height: 100vh;
        padding: 15px;
        display: flex;
        flex-direction: column;
    }

    .admin-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    .admin-title {
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(15px);
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: white;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.8rem;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
    }

    .admin-actions {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    .add-contact-btn {
        background: rgba(34, 197, 94, 0.8);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .add-contact-btn:hover {
        background: rgba(34, 197, 94, 1);
        transform: translateY(-2px);
    }

    /* Updated table design matching reports page */
    .contacts-table {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(15px);
        border-radius: 12px;
        padding: 20px;
        flex: 1;
        overflow-y: auto;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .table {
        color: white;
        margin: 0;
    }

    .table th {
        background: rgba(0, 0, 0, 0.5);
        color: #FFFFFF;
        font-weight: 600;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 12px 8px;
        font-size: 0.9rem;
    }

    .table td {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 10px 8px;
        font-size: 0.85rem;
        color: #FFFFFF;
    }

    .table tbody tr:nth-child(odd) td {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
    }

    .table tbody tr:hover td {
        background: rgba(0, 0, 0, 0.4);
    }

    .status-badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: bold;
    }

    .verified { background: rgba(34, 197, 94, 0.8); color: white; }
    .unverified { background: rgba(239, 68, 68, 0.8); color: white; }
    .active { background: rgba(59, 130, 246, 0.8); color: white; }
    .inactive { background: rgba(107, 114, 128, 0.8); color: white; }

    .action-buttons {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .btn-sm {
        padding: 4px 8px;
        font-size: 0.7rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background: rgba(251, 191, 36, 0.8);
        color: white;
        border: 1px solid rgba(251, 191, 36, 0.5);
    }

    .btn-edit:hover {
        background: rgba(251, 191, 36, 1);
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: rgba(239, 68, 68, 0.8);
        color: white;
        border: 1px solid rgba(239, 68, 68, 0.5);
    }

    .btn-delete:hover {
        background: rgba(239, 68, 68, 1);
        color: white;
    }

    .btn-toggle {
        background: rgba(139, 92, 246, 0.8);
        color: white;
        border: 1px solid rgba(139, 92, 246, 0.5);
    }

    .btn-toggle:hover {
        background: rgba(139, 92, 246, 1);
        color: white;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .admin-container {
            padding: 10px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .table {
            font-size: 0.7rem;
        }

        .table th, .table td {
            padding: 6px 4px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="admin-container">
    <!-- Header -->
    <div class="admin-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 class="admin-title">🛡️ Manage Support Contacts</h1>
                <p style="color: rgba(255, 255, 255, 0.9); margin: 5px 0 0 0; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);">
                    Verified NGOs & Emergency Contacts Directory
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}" style="background: rgba(108, 117, 125, 0.3); color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>



    <!-- Actions -->
    <div class="admin-actions">
        <button class="add-contact-btn" onclick="showAddContactModal()">
            <i class="fas fa-plus"></i> Add New Contact
        </button>
    </div>

    <!-- Contacts Table -->
    <div class="contacts-table">
        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.2); border: 1px solid rgba(34, 197, 94, 0.4); color: white; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);">
                ✅ {{ session('success') }}
            </div>
        @endif

        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Type</th>
                    <th>Phone</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts ?? [] as $contact)
                <tr>
                    <td>
                        <strong>{{ $contact->name }}</strong>
                        @if($contact->contact_person)
                            <br><small style="color: rgba(255, 255, 255, 0.7);">{{ $contact->contact_person }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="type-badge badge-{{ $contact->type }}">
                            {{ ucfirst(str_replace('_', ' ', $contact->type)) }}
                        </span>
                    </td>
                    <td>{{ $contact->phone_primary }}</td>
                    <td>{{ $contact->area }}</td>
                    <td>
                        <span class="status-badge {{ $contact->is_verified ? 'verified' : 'unverified' }}">
                            {{ $contact->is_verified ? 'Verified' : 'Unverified' }}
                        </span>
                        <br>
                        <span class="status-badge {{ $contact->is_active ? 'active' : 'inactive' }}">
                            {{ $contact->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.support-contacts.edit', $contact) }}" class="btn-sm btn-edit">
                                Edit
                            </a>
                            <form style="display: inline;" method="POST" action="{{ route('admin.support-contacts.toggle-verification', $contact) }}">
                                @csrf
                                <button type="submit" class="btn-sm btn-toggle">
                                    {{ $contact->is_verified ? 'Unverify' : 'Verify' }}
                                </button>
                            </form>
                            <form style="display: inline;" method="POST" action="{{ route('admin.support-contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">
                        <div style="color: rgba(255, 255, 255, 0.8);">
                            No support contacts found. Click "Add New Contact" to get started.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Contact Modal -->
<div id="addContactModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1000;">
    <div style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); margin: 2% auto; padding: 30px; border-radius: 15px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #333; margin: 0;">➕ Add New Support Contact</h3>
            <span onclick="closeAddContactModal()" style="cursor: pointer; font-size: 28px; color: #aaa;">&times;</span>
        </div>

        <form action="{{ route('admin.support-contacts.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Organization Name *</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Type *</label>
                    <select name="type" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                        <option value="">Select Type</option>
                        <option value="ngo">NGO / Women's Organization</option>
                        <option value="police">Police Station</option>
                        <option value="helpline">Emergency Helpline</option>
                        <option value="legal_aid">Legal Aid</option>
                        <option value="medical">Medical Support</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Contact Person</label>
                    <input type="text" name="contact_person" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Primary Phone *</label>
                    <input type="text" name="phone_primary" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" placeholder="+880-2-XXXXXXX">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Secondary Phone</label>
                    <input type="text" name="phone_secondary" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Address *</label>
                    <input type="text" name="address" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Area/District *</label>
                    <input type="text" name="area" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" placeholder="e.g., Dhaka, Chittagong">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Availability *</label>
                    <input type="text" name="availability" required style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" value="24/7">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Services Offered *</label>
                    <textarea name="services_offered" required rows="3" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" placeholder="Describe what services this organization provides..."></textarea>
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Description</label>
                    <textarea name="description" rows="2" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" placeholder="Additional information about this organization..."></textarea>
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Website</label>
                    <input type="url" name="website" style="width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px;" placeholder="https://example.org">
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="is_verified" value="1" id="is_verified" style="transform: scale(1.2);">
                    <label for="is_verified" style="margin: 0; font-weight: 600;">Mark as Verified</label>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 25px;">
                <button type="submit" style="background: #6366f1; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-save"></i> Add Contact
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showAddContactModal() {
        document.getElementById('addContactModal').style.display = 'block';
    }

    function closeAddContactModal() {
        document.getElementById('addContactModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('addContactModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }

    // Confirm delete actions
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this contact? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endsection