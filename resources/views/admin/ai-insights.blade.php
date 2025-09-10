<!-- @extends('admin.layouts') -->

@section('title', 'AI Insights')

@section('styles')
<style>
    .admin-container {
        padding: 20px;
        min-height: 100vh;
    }

    .admin-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-align: center;
        position: relative;
    }

    .back-button {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(108, 117, 125, 0.3);
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .back-button:hover {
        background: rgba(108, 117, 125, 0.5);
        color: white;
        text-decoration: none;
        transform: translateX(-3px);
    }

    .admin-title {
        color: white;
        font-size: 2rem;
        font-weight: bold;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
        margin: 10px 0 5px 0;
    }

    .admin-subtitle {
        color: rgba(255, 255, 255, 0.9);
        margin: 0;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
    }

    .admin-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    .table-dark {
        background: rgba(0, 0, 0, 0.6);
        border-radius: 12px;
        overflow: hidden;
    }

    .table-dark th {
        background: rgba(0, 0, 0, 0.8);
        border-color: rgba(255, 255, 255, 0.2);
        color: white;
        font-weight: 600;
        padding: 15px 12px;
        font-size: 14px;
    }

    .table-dark td {
        border-color: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.95);
        padding: 12px;
        font-size: 13px;
        vertical-align: middle;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(255, 255, 255, 0.05);
    }

    .badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 12px;
    }

    /* Compact Pagination */
    .pagination {
        justify-content: center;
        margin: 20px 0 0 0;
        gap: 4px;
    }

    .pagination .page-item {
        margin: 0;
    }

    .pagination .page-link {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        min-width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .pagination .page-link:hover {
        background: rgba(102, 126, 234, 0.6);
        border-color: rgba(102, 126, 234, 0.5);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .pagination .page-item.active .page-link {
        background: rgba(102, 126, 234, 0.8);
        border-color: rgba(102, 126, 234, 0.6);
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.4);
        cursor: not-allowed;
    }

    .pagination .page-item.disabled .page-link:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: none;
    }

    /* Pagination Info */
    .pagination-info {
        text-align: center;
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        margin-bottom: 10px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .admin-container {
            padding: 15px;
        }

        .admin-header {
            padding: 20px;
            position: relative;
        }

        .back-button {
            position: static;
            display: inline-block;
            margin-bottom: 15px;
        }

        .admin-title {
            font-size: 1.5rem;
        }

        .table-dark th,
        .table-dark td {
            padding: 8px 6px;
            font-size: 12px;
        }

        .pagination .page-link {
            padding: 4px 8px;
            font-size: 12px;
            min-width: 30px;
            height: 30px;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Header -->
    <div class="admin-header">
        <a href="{{ route('admin.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <div>
            <div style="font-size: 3rem; margin-bottom: 15px;">🤖</div>
            <h1 class="admin-title">AI Insights</h1>
            <p class="admin-subtitle">Incident Reports – AI Classification & Risk Analysis</p>
        </div>
    </div>

    <!-- Table -->
    <div class="admin-card">
        @if($reports->hasPages())
        <div class="pagination-info">
            Showing {{ $reports->firstItem() }} to {{ $reports->lastItem() }} of {{ $reports->total() }} reports
        </div>
        @endif

        <div style="overflow-x: auto;">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Description</th>
                        <th>AI Category</th>
                        <th>Severity</th>
                        <th>Sentiment</th>
                        <th>Keywords</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td><strong>#{{ $r->id }}</strong></td>
                            <td style="max-width: 300px;">
                                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $r->description }}">
                                    {{ Str::limit($r->description ?? 'No description', 80) }}
                                </div>
                            </td>
                            <td>
                                @if($r->ai_category)
                                    <span class="badge bg-info">{{ ucfirst($r->ai_category) }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($r->ai_severity >= 4)
                                    <span class="badge bg-danger">High ({{ $r->ai_severity }})</span>
                                @elseif($r->ai_severity == 3)
                                    <span class="badge bg-warning text-dark">Medium (3)</span>
                                @elseif($r->ai_severity)
                                    <span class="badge bg-success">Low ({{ $r->ai_severity }})</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if(!is_null($r->ai_sentiment))
                                    @if($r->ai_sentiment < -0.3)
                                        <span style="color: #ff6b6b; font-weight: bold;">Negative</span>
                                    @elseif($r->ai_sentiment > 0.3)
                                        <span style="color: #51cf66; font-weight: bold;">Positive</span>
                                    @else
                                        <span style="color: #adb5bd;">Neutral</span>
                                    @endif
                                    <br><small style="color: #6c757d;">({{ number_format($r->ai_sentiment, 2) }})</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td style="max-width: 200px;">
                                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ is_array($r->ai_keywords) ? implode(', ', $r->ai_keywords) : '' }}">
                                    @if(is_array($r->ai_keywords) && count($r->ai_keywords) > 0)
                                        {{ implode(', ', array_slice($r->ai_keywords, 0, 3)) }}
                                        @if(count($r->ai_keywords) > 3)
                                            <small class="text-muted">+{{ count($r->ai_keywords) - 3 }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $r->created_at->format('M d, Y') }}<br>
                                <small style="color: #6c757d;">{{ $r->created_at->format('H:i') }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 40px;">
                                <div style="opacity: 0.7;">
                                    <div style="font-size: 2rem; margin-bottom: 10px;">📊</div>
                                    <p style="margin: 0;">No AI-analyzed reports found.</p>
                                    <small>Reports will be processed automatically when AI features are enabled.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Compact Pagination -->
        @if($reports->hasPages())
        <nav aria-label="AI Reports Pagination">
            <ul class="pagination">
                {{-- Previous Page --}}
                @if ($reports->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">‹</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $reports->previousPageUrl() }}">‹</a>
                    </li>
                @endif

                {{-- Page Numbers (show max 5 pages) --}}
                @php
                    $start = max(1, $reports->currentPage() - 2);
                    $end = min($reports->lastPage(), $reports->currentPage() + 2);
                @endphp

                @if($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="{{ $reports->url(1) }}">1</a>
                    </li>
                    @if($start > 2)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $reports->currentPage())
                        <li class="page-item active">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $reports->url($page) }}">{{ $page }}</a>
                        </li>
                    @endif
                @endfor

                @if($end < $reports->lastPage())
                    @if($end < $reports->lastPage() - 1)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="{{ $reports->url($reports->lastPage()) }}">{{ $reports->lastPage() }}</a>
                    </li>
                @endif

                {{-- Next Page --}}
                @if ($reports->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $reports->nextPageUrl() }}">›</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">›</span>
                    </li>
                @endif
            </ul>
        </nav>
        @endif
    </div>
</div>
@endsection