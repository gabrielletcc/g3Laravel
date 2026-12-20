{{-- Admin > Logs. --}}
@extends('admin.layouts.app')

@section('title', 'Activity logs')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Admin only</p>
            <h1 class="ad-title">Activity logs</h1>
            <p class="ad-lead">Every add, edit, approval and login is recorded here. Logs are read-only.</p>
        </div>
        <div class="ad-page-actions">
            <button type="button" class="ad-btn ad-btn-lg" data-export-open>Export CSV</button>
        </div>
    </header>

    {{-- Filters are a plain GET form: admin.js submits it when a field changes. --}}
    <form class="ad-log-filters" method="GET" action="{{ route('admin.logs') }}" data-log-filters>
        <label class="ad-field">
            <span class="ad-label">User</span>
            <select name="user">
                <option value="">All users</option>
                @foreach ($staff as $person)
                    <option value="{{ $person->user_id }}" @selected((string) $filters['user'] === (string) $person->user_id)>{{ $person->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="ad-field">
            <span class="ad-label">From</span>
            <input type="date" name="from" value="{{ $filters['from'] }}">
        </label>
        <label class="ad-field">
            <span class="ad-label">To</span>
            <input type="date" name="to" value="{{ $filters['to'] }}">
        </label>
        <label class="ad-field ad-field-grow">
            <span class="ad-label">Action contains</span>
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="e.g. approved">
        </label>
        <noscript><button type="submit" class="ad-btn">Apply</button></noscript>
    </form>

    <div class="ad-card ad-table-wrap">
        <table class="ad-table" id="log-table">
            <thead>
                <tr><th>Log ID</th><th>User</th><th>Action</th><th>Date &amp; time</th></tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="ad-log-id">{{ $log->code }}</td>
                        <td>{{ $log->user?->name ?? 'Deleted user' }}</td>
                        <td>{{ $log->action }}</td>
                        <td class="ad-nowrap">{{ $log->dateTime->format('M j, Y · g:i A') }}</td>
                    </tr>
                @empty
                    <tr class="ad-empty-row">
                        <td colspan="4">
                            <strong>No log entries match these filters</strong><br>
                            <span class="ad-small">Widen the date range or clear the action text.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ad-pager">
        <p class="ad-footnote ad-mt-0">
            @if ($logs->total())
                Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} entries
            @else
                Showing 0 entries
            @endif
        </p>
        <div class="ad-pager-btns">
            @if ($logs->onFirstPage())
                <button type="button" class="ad-btn" disabled>Previous</button>
            @else
                <a class="ad-btn" href="{{ $logs->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
            @if ($logs->hasMorePages())
                <a class="ad-btn" href="{{ $logs->nextPageUrl() }}" rel="next">Next</a>
            @else
                <button type="button" class="ad-btn" disabled>Next</button>
            @endif
        </div>
    </div>
@endsection

@section('dialogs')
    @php
        $staffName = $filters['user'] ? $staff->firstWhere('user_id', (int) $filters['user'])?->name : null;
        $range = match (true) {
            $filters['from'] && $filters['to'] => \Illuminate\Support\Carbon::parse($filters['from'])->format('M j').' – '.\Illuminate\Support\Carbon::parse($filters['to'])->format('M j, Y'),
            (bool) $filters['from'] => 'From '.\Illuminate\Support\Carbon::parse($filters['from'])->format('M j, Y'),
            (bool) $filters['to'] => 'Until '.\Illuminate\Support\Carbon::parse($filters['to'])->format('M j, Y'),
            default => 'All dates',
        };
    @endphp
    <dialog class="ad-modal" id="dlg-export" aria-labelledby="export-title">
        <div class="ad-modal-body">
            <h2 class="ad-modal-title" id="export-title">Export activity logs</h2>
            <dl class="ad-summary">
                <div><dt>User</dt><dd>{{ $staffName ?? 'All users' }}</dd></div>
                <div><dt>Date range</dt><dd>{{ $range }}</dd></div>
                <div><dt>Action contains</dt><dd>{{ $filters['q'] ?: '—' }}</dd></div>
                <div><dt>Entries</dt><dd class="ad-strong">{{ $logs->total() }}</dd></div>
            </dl>
            <p class="ad-muted ad-small">Columns: log_id, user, action, date and time.</p>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <a class="ad-btn ad-btn-dark" href="{{ route('admin.logs.export', array_filter($filters)) }}" data-export-download>Download CSV</a>
            </div>
        </div>
    </dialog>
@endsection
