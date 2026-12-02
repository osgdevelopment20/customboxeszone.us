@extends('site.layouts.app')

@section('schema')
    @include('site.partials.faq-schema', ['faqs' => default_faqs()])
@endsection

@section('content')
    <livewire:home-page />
@endsection
