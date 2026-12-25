@extends('frontend.includes.master')
@section('title', 'Sitemap | SZORZO')
@section('meta_description', 'Browse SZORZO company information, enterprise solutions, and IT services.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Website <span style="color:var(--primary-brand);">Sitemap</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Sitemap</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:40px;">
                <span class="section-badge">Navigation Directory</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Explore <span class="accent">SZORZO</span> Pages &amp; Services
                </h2>
                <p class="section-desc" style="margin-top:14px;">
                    Browse SZORZO company information, enterprise portals, GCC transformation solutions, and IT services.
                </p>
            </div>

            <div class="feature-grid-4">
                @foreach($siteMap as $section => $links)
                    <div class="info-card">
                        <h3>{{ $section }}</h3>
                        <ul class="bullet-list">
                            @foreach($links as $link)
                                <li><a href="{{ $link['url'] }}" style="font-weight:500;">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
