@extends('admin.layouts.master')
@section('title', 'Activity Log Detail')
@section('page-title', 'Activity Log Detail')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-1">Activity Log #{{ $activity->id }}</h4>
        <div class="text-muted small">Review what changed, who made the change, and when it happened.</div>
    </div>
    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-label-secondary">
        <i class="ti ti-arrow-left me-1"></i>Back to Activity Logs
    </a>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Activity Summary</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Action</small>
                    <span class="badge bg-label-primary text-capitalize">{{ $activity->description ?: '-' }}</span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Performed By</small>
                    <div class="fw-medium">{{ $activity->causer?->name ?? 'System' }}</div>
                    <div class="small text-muted">{{ $activity->causer?->email ?? '' }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Subject</small>
                    <div class="fw-medium">{{ class_basename((string) $activity->subject_type) ?: '-' }}</div>
                    <div class="small text-muted">ID: {{ $activity->subject_id ?? '-' }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Date & Time</small>
                    <div>{{ $activity->created_at?->format('d M Y, h:i A') ?? '-' }}</div>
                    <div class="small text-muted">{{ $activity->created_at?->diffForHumans() }}</div>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block mb-1">Log Name</small>
                    <div>{{ $activity->log_name ?? 'default' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Changes</h5>
                <span class="badge bg-label-secondary">{{ $changes->count() }} field(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width:180px;">Field</th>
                            <th>Old Value</th>
                            <th>New Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($changes as $change)
                            @php
                                $formatValue = function ($value) {
                                    if (is_null($value) || $value === '') return '-';
                                    if (is_bool($value)) return $value ? 'Yes' : 'No';
                                    if (is_array($value) || is_object($value)) return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                                    return (string) $value;
                                };
                                $old = $formatValue($change['old']);
                                $new = $formatValue($change['new']);
                            @endphp
                            <tr>
                                <td class="fw-medium text-capitalize">{{ str_replace(['_', '.'], ' ', $change['field']) }}</td>
                                <td>
                                    <div class="small {{ $change['changed'] ? 'text-danger' : 'text-muted' }}" style="white-space:pre-wrap;word-break:break-word;">{{ $old }}</div>
                                </td>
                                <td>
                                    <div class="small {{ $change['changed'] ? 'text-success fw-medium' : 'text-muted' }}" style="white-space:pre-wrap;word-break:break-word;">{{ $new }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No field-level changes recorded for this activity.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Raw Properties</h5>
            </div>
            <div class="card-body">
                <pre class="mb-0 p-3 bg-label-secondary rounded" style="white-space:pre-wrap;word-break:break-word;font-size:12px;">{{ json_encode($properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    </div>
</div>
@endsection
