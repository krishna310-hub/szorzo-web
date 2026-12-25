@extends('frontend.includes.master')
@section('title', 'Careers at SZORZO | Join Our Innovation Team')
@section('meta_description', 'Explore open careers and opportunities at SZORZO. Be part of our mission building Global Capability Centers and cutting-edge enterprise AI solutions.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Careers At <span style="color:var(--primary-brand);">SZORZO</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Careers</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <iframe frameborder="0" style="height:200vh;width:100%;border:none;border-radius:16px;"
                src="https://szorzo.zohorecruit.in/forms/7f23c828680a33a6c4c84788bc0d2c428fae72cec5e2d93cdcef2463d62301de">
            </iframe>
        </div>
    </section>
@endsection
