@extends('web.frontend.dom')

@section('title') {{ trans('frontend.errors.not_found_title') }} | Mathmpr @endsection

@section('head')
    <meta name="robots" content="noindex, follow">
    <link rel="stylesheet" href="/css/frontend.css">
    <link rel="stylesheet" href="/css/frontend/home.css">
@endsection

@section('main')
    <div class="container error-page">
        <h1>{{ trans('frontend.errors.not_found_title') }}</h1>
        <p>{{ trans('profile.not_found') }}</p>
        <a href="/{{ $lang }}">{{ trans('frontend.nav.home') }}</a>
    </div>
@overwrite
