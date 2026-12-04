@extends('layouts.base')

@section('title', 'Page not found')

@section('canvas')
    <section class="page notfound">
        <p class="notfound-code" aria-hidden="true">404</p>
        <h1 class="hero-title">This page never arrived.</h1>
        <p class="lead">The address is wrong or the page has moved. Everything else on the site is still streaming.</p>
        <div class="notfound-actions">
            <a href="{{ url('/') }}" class="btn">Back to the start</a>
            <a href="{{ url('/docs') }}" class="btn ghost">Read the docs</a>
        </div>
    </section>
@endsection
