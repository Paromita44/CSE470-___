@extends('admin.layouts')

@section('title', 'Report Details - Admin')

@section('content')
<div class="card p-4" style="max-width: 900px; margin: 0 auto; border-radius: 12px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Report #{{ $report->id }}</h1>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <table class="table">
        <tr><th>Reporter</th><td>{{ $report->is_anonymous || empty($report->user) ? 'Anonymous' : $report->user->name }}</td></tr>
        <tr><th>Location</th><td>{{ $report->location }}</td></tr>
        <tr><th>Incident time</th><td>{{ optional($report->incident_time)->format('M d, Y H:i') }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst(str_replace('_', ' ', $report->status)) }}</td></tr>
        <tr><th>Flagged</th><td>{{ $report->flagged ? 'Yes' : 'No' }}</td></tr>
        <tr><th>Description</th><td style="white-space: pre-line;">{{ $report->description }}</td></tr>
    </table>

    <h2 class="h5 mt-3">AI analysis</h2>
    @if ($report->ai_category)
        <table class="table mb-0">
            <tr><th>Category</th><td>{{ ucfirst($report->ai_category) }}</td></tr>
            <tr><th>Severity</th><td>{{ $report->ai_severity }} / 5</td></tr>
            <tr><th>Sentiment</th><td>{{ $report->ai_sentiment }}</td></tr>
            <tr><th>Keywords</th><td>{{ implode(', ', $report->ai_keywords ?? []) }}</td></tr>
        </table>
    @else
        <p class="mb-0">Not analysed yet.</p>
    @endif
</div>
@endsection
