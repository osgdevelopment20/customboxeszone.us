@extends('site.layouts.app')

@push('preload')
    <link rel="preload" as="image" media="(min-width: 992px)" fetchpriority="high"
          href="https://res.cloudinary.com/dhxnzgb0d/image/upload/f_auto,q_auto,w_460/v1749757805/cbz-banner_ciqlmm.jpg"
          imagesrcset="https://res.cloudinary.com/dhxnzgb0d/image/upload/f_auto,q_auto,w_460/v1749757805/cbz-banner_ciqlmm.jpg 1x, https://res.cloudinary.com/dhxnzgb0d/image/upload/f_auto,q_auto,w_920/v1749757805/cbz-banner_ciqlmm.jpg 2x">
@endpush

@section('content')
    <livewire:home-page />
@endsection
