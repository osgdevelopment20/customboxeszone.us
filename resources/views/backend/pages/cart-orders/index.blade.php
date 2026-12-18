@extends('backend.layouts.app')
@section('title')
    Cart Orders
@endsection
@section('contents')
    <div class="row">
        <div class="col-xl-12">
            <div class="card widget widget-stats">
                <div class="card-body">
                    @include('backend.partials.date-filter-banner')
                    {!! $dataTable->table() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
