@extends('layout')

@section('title', 'Emergency Contacts')

@section('content')
<style>
    .page-container{min-height:100vh;padding:20px}
    .card-glass{
        background:rgba(255,255,255,0.45);
        backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
        margin:20px auto;max-width:1100px;padding:30px;border-radius:15px;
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
    .alert{border-radius:10px;border:none;backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
    .alert-success{background:rgba(40,167,69,.15);border:1px solid rgba(40,167,69,.3);color:#155724}
    .table-wrap{overflow-x:auto;border-radius:12px;border:1px solid rgba(0,0,0,.08)}
    table.table{margin:0;background:rgba(255,255,255,.9)}
    thead tr{background:rgba(99,102,241,.08)}
    th,td{vertical-align:middle}
    .btn-primary{background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none}
    .btn-warning{background:linear-gradient(135deg,#f59e0b,#fbbf24);border:none;color:#111827}
    .btn-danger{background:linear-gradient(135deg,#dc3545,#ff6b6b);border:none}
    .actions{width:190px}
</style>

<div class="page-container">
    <div class="card-glass">

        <!-- Header -->
        <div class="page-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1 class="page-title">Your Emergency Contacts</h1>
        </div>

        <!-- Success -->
        @if(session('success'))
            <div class="alert alert-success mb-3">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        @endif

        <!-- Add Button -->
        <a href="{{ route('contacts.create') }}" class="btn btn-primary mb-3">Add New Contact</a>

        <!-- Table -->
        <div class="table-wrap">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Relationship</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>{{ $contact->contact_name }}</td>
                            <td>{{ $contact->contact_phone }}</td>
                            <td>{{ $contact->relationship }}</td>
                            <td>
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('contacts.destroy', $contact->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Delete this contact?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No contacts yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection