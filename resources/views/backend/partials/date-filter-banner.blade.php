{{--
    Shown above a list opened from a dashboard card (?from=&to=), so it's
    clear the list is narrowed and how to see everything again.
--}}
@php
    $dateFilter = \App\Support\ReportRange::fromDates(request('from'), request('to'));
@endphp
@if ($dateFilter)
    <div class="alert alert-info d-flex align-items-center justify-content-between py-2 mb-3" role="status">
        <span><i class="ri-calendar-line align-middle me-1"></i> Showing submissions from <strong>{{ $dateFilter->label() }}</strong></span>
        <a href="{{ url()->current() }}" class="btn btn-sm btn-soft-info">Show all</a>
    </div>
@endif
