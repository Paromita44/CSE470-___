{{-- resources/views/admin/reports/index.blade.php --}}

@extends('admin.layouts')

@section('title', 'Manage Reports - Admin')

@section('content')
<style>
    html, body { min-height: 100vh; overflow: auto; }
    .admin-container {
        min-height: 100vh;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* Header */
    .admin-header {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(20px);
        border-radius: 14px;
        padding: 18px;
        border: 1px solid rgba(255,255,255,0.25);
    }
    .admin-title {
        color: #111827;          /* black title */
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        text-shadow: none;
    }

    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .stat-card {
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .stat-number { font-size: 1.6rem; color:#111827; font-weight: 800; text-shadow: none; }
    .stat-label  { color:#374151; font-size:.85rem; }

    /* Filters */
    .filter-section {
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 12px;
        padding: 14px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 10px;
        align-items: end;
    }
    .filter-input, .filter-select {
        padding: 9px 12px;
        border-radius: 8px;
        border: 2px solid rgba(255,255,255,0.35);
        background: rgba(255,255,255,0.70);
        color: #111827;    /* black text */
        font-size: .92rem;
        backdrop-filter: blur(8px);
    }
    .filter-input::placeholder { color: #6B7280; }
    .filter-input:focus, .filter-select:focus {
        outline: none; border-color: rgba(34,197,94,.9);
        box-shadow: 0 0 0 3px rgba(34,197,94,.25);
    }
    .filter-checkbox { display:flex; align-items:center; gap:8px; color:#111827; font-size:.92rem; }
    .filter-btn {
        background: rgba(34,197,94,.9); color: #fff;
        border: none; border-radius: 8px; padding: 10px 14px;
        font-weight: 700; cursor: pointer; transition: .2s ease;
    }
    .filter-btn:hover { filter: brightness(1.05); transform: translateY(-1px); }

    /* ---------- TABLE: Light black blur background with white text ---------- */

    /* Table wrapper with dark theme */
    .reports-table {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        overflow: hidden;
    }
    .reports-scroll { max-height: calc(100vh - 360px); overflow: auto; }

    table { width: 100%; border-collapse: separate; border-spacing: 0; }

    /* Header cells: darker black with white text */
    thead th {
        position: sticky; top: 0; z-index: 2;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #FFFFFF;
        font-weight: 700;
        padding: 12px 10px; font-size: .92rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Body cells: light black blur with white text */
    tbody td {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #FFFFFF;
        padding: 10px;
        font-size: .9rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* All rows same light black blur */
    tbody tr:nth-child(odd) td {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Hover: slightly lighter */
    tbody tr:hover td { background: rgba(0, 0, 0, 0.4); }

    /* Badges (unchanged palettes) */
    .status-badge {
        display:inline-block; padding: 4px 10px; border-radius: 12px;
        font-size: .72rem; font-weight: 800;
    }
    .status-open{ background: rgba(251,191,36,.9); color:#1a1a1a; }
    .status-under_review{ background: rgba(59,130,246,.9); color:#fff; }
    .status-resolved{ background: rgba(34,197,94,.9); color:#fff; }
    .flagged-yes{ background: rgba(239,68,68,.9); color:#fff; }
    .flagged-no{ background: rgba(107,114,128,.9); color:#fff; }

    /* Buttons */
    .action-buttons{ display:flex; flex-wrap:wrap; gap:6px; }
    .btn-sm{ padding: 5px 9px; font-size: .72rem; border-radius: 6px;
             border: none; cursor: pointer; font-weight: 700; }
    .btn-flag{ background: rgba(239,68,68,.9); color: #fff; }
    .btn-unflag{ background: rgba(34,197,94,.9); color: #fff; }
    .btn-update{ background: rgba(139,92,246,.9); color: #fff; }
    .btn-delete{ background: rgba(239,68,68,.9); color: #fff; }
    .status-select{
        background: rgba(255,255,255,.92); border: 1px solid rgba(0,0,0,.15);
        padding: 4px 6px; border-radius: 6px; font-size: .78rem; color: #111827;
    }

    /* Custom pagination */
    .pagination-wrapper{
        background: rgba(0,0,0,.22);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 12px;
        padding: 10px;
        display: flex; justify-content: center; align-items: center;
        gap: 12px; margin-top: 14px;
    }
    .pager-btn{
        background: rgba(34,197,94,.9);
        color:#fff; text-decoration:none; font-weight:700;
        padding: 8px 12px; border-radius: 8px;
    }
    .pager-btn[aria-disabled="true"]{
        background: rgba(107,114,128,.6); pointer-events:none; cursor:not-allowed;
    }
    .pager-info{ color:#F3F4F6; font-weight:700; }

    @media (max-width: 768px){
        .stats-grid{ grid-template-columns: repeat(2,1fr); }
        .reports-scroll{ max-height: calc(100vh - 420px); }
        thead th, tbody td{ padding: 8px 6px; font-size: .8rem; }
    }
</style>

<div class="admin-container">

    {{-- Header --}}
    <div class="admin-header">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
            <div>
                <h1 class="admin-title">🛡️ Manage Incident Reports</h1>
                <p style="color:#374151;margin:.35rem 0 0 0;">
                    Review and manage safety incident reports
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
               style="background: rgba(108,117,125,.28); color:#111827; padding:8px 14px;
                      border-radius: 8px; text-decoration:none; font-weight:700;">
                ← Back
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number">{{ $reports->total() }}</div><div class="stat-label">Total Reports</div></div>
        <div class="stat-card"><div class="stat-number">{{ $reports->where('status','open')->count() }}</div><div class="stat-label">Open</div></div>
        <div class="stat-card"><div class="stat-number">{{ $reports->where('status','under_review')->count() }}</div><div class="stat-label">Under Review</div></div>
        <div class="stat-card"><div class="stat-number">{{ $reports->where('status','resolved')->count() }}</div><div class="stat-label">Resolved</div></div>
        <div class="stat-card"><div class="stat-number">{{ $reports->where('flagged', true)->count() }}</div><div class="stat-label">Flagged</div></div>
        <div class="stat-card"><div class="stat-number">{{ $reports->where('is_anonymous', true)->count() }}</div><div class="stat-label">Anonymous</div></div>
    </div>

    {{-- Filters --}}
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="filter-input" placeholder="Start Date">
            <input type="date" name="end_date"   value="{{ request('end_date')   }}" class="filter-input" placeholder="End Date">
            <input type="text"  name="location"  value="{{ request('location')  }}" class="filter-input" placeholder="Location">

            <select name="status" class="filter-select">
                <option value="">Any Status</option>
                @foreach(['open','under_review','resolved'] as $s)
                    <option value="{{ $s }}" {{ (request('status')===$s) ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>

            <label class="filter-checkbox">
                <input type="checkbox" name="flagged" value="1" {{ (request('flagged')) ? 'checked' : '' }}> Flagged Only
            </label>
            <label class="filter-checkbox">
                <input type="checkbox" name="anonymous" value="1" {{ (request('anonymous')) ? 'checked' : '' }}> Anonymous Only
            </label>

            <button type="submit" class="filter-btn">
                <i class="fas fa-filter"></i> Apply Filters
            </button>
        </form>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div style="background: rgba(34,197,94,.2); border:1px solid rgba(34,197,94,.45);
                    color:#fff; padding:10px; border-radius:10px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="reports-table">
        <div class="reports-scroll">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date / Time</th>
                        <th>Location</th>
                        <th>Reporter</th>
                        <th>Status</th>
                        <th>Flagged</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td><a href="{{ route('admin.reports.show', $r) }}" style="color:#fff; font-weight:700;">#{{ $r->id }}</a></td>
                            <td>
                                {{ $r->incident_time ? \Carbon\Carbon::parse($r->incident_time)->format('M d, Y H:i')
                                                     : $r->created_at->format('M d, Y H:i') }}
                            </td>
                            <td>{{ $r->location ?? 'N/A' }}</td>
                            <td>
                                @if($r->is_anonymous || empty($r->user))
                                    <span class="status-badge" style="background: rgba(139,92,246,.9); color:#fff;">ANONYMOUS</span>
                                @else
                                    {{ $r->user->name }}
                                @endif
                            </td>
                            <td><span class="status-badge status-{{ $r->status }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                            <td><span class="status-badge {{ $r->flagged ? 'flagged-yes' : 'flagged-no' }}">{{ $r->flagged ? 'Yes' : 'No' }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    {{-- Flag / Unflag --}}
                                    <form method="POST" action="{{ route('admin.reports.flag', $r) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-sm {{ $r->flagged ? 'btn-unflag' : 'btn-flag' }}">
                                            {{ $r->flagged ? 'Unflag' : 'Flag' }}
                                        </button>
                                    </form>

                                    {{-- Status update --}}
                                    <form method="POST" action="{{ route('admin.reports.status', $r) }}">
                                        @csrf @method('PATCH')
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            @foreach(['open','under_review','resolved'] as $s)
                                                <option value="{{ $s }}" {{ ($r->status===$s) ? 'selected' : '' }}>
                                                    {{ ucfirst(str_replace('_',' ',$s)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    {{-- Delete --}}
                                    <form method="POST" action="{{ route('admin.reports.destroy', $r) }}"
                                          onsubmit="return confirm('Delete this report permanently?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-sm btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:28px; background: rgba(0,0,0,.28); color:#F3F4F6;">
                                No reports found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Custom Pagination --}}
    @if($reports instanceof \Illuminate\Contracts\Pagination\Paginator && $reports->hasPages())
        <div class="pagination-wrapper">
            <a class="pager-btn"
               href="{{ $reports->previousPageUrl() ?? '#' }}"
               aria-disabled="{{ $reports->onFirstPage() ? 'true' : 'false' }}">
               « Previous
            </a>

            <span class="pager-info">
                Page {{ $reports->currentPage() }} of {{ $reports->lastPage() }}
            </span>

            <a class="pager-btn"
               href="{{ $reports->hasMorePages() ? $reports->nextPageUrl() : '#' }}"
               aria-disabled="{{ $reports->hasMorePages() ? 'false' : 'true' }}">
               Next »
            </a>
        </div>
    @endif
</div>
@endsection