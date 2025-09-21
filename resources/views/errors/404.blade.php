@extends('errors::minimal')

@section('title', __('Not Found'))
@section('code')
    <img src="{{ asset('admin') }}/assets/img/illustrations/page-misc-error-light.png" alt="page-misc-error-light"
        width="500" class="img-fluid" data-app-dark-img="illustrations/page-misc-error-dark.png"
        data-app-light-img="illustrations/page-misc-error-light.png" />
@endsection
@section('message', __('Not Found'))
