@extends('backend.layouts.app')
@section('title')
    Dashboard
@endsection

@section('contents')
    <div class="row mb-3 pb-1">
        <div class="col-12">
            <h4 class="fs-16 mb-1">Hi, {{ auth()->user()->name }}!</h4>
            <p class="text-muted mb-0">Here's what's happening with your business.</p>
            <div class="mt-2">
                <span class="badge bg-primary">Role: {{ auth()->user()->roles->pluck('name')->implode(', ') }}</span>
            </div>
        </div>
    </div>

    @if (count($stats))
        @include('backend.partials.submission-stats', ['stats' => $stats, 'range' => $range])
        @include('backend.partials.submission-tables', ['stats' => $stats, 'range' => $range])
    @endif
@endsection
