@extends('frontend.includes.master')
@section('title', 'Enterprise Digitalization | SZORZO Technologies')
@section('meta_description', 'Modernize legacy operations, unify enterprise data, and deploy scalable cloud and automation architectures tailored to global and India GCC teams with SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Enterprise <span style="color:var(--primary-brand);">Digitalization</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Enterprise Digitalization</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Digital Transformation</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Accelerate Growth Through <span class="accent">Enterprise Digitalization</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Modernize legacy operations, unify enterprise data, and deploy scalable cloud &amp; automation architectures tailored to global and India GCC teams.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Cloud &amp; Application Modernization</h3>
                    <p>Migrate and re-architect legacy applications into resilient, cloud-native microservices and APIs.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Process Automation &amp; Workflows</h3>
                    <p>Eliminate manual bottlenecks with intelligent workflow automation, ERP/CRM integration, and real-time reporting.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Data Platforms &amp; Analytics</h3>
                    <p>Build unified data pipelines, executive KPI dashboards, and governance frameworks for data-driven decisions.</p>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Ready to Digitalize Your Enterprise Operations?</h2>
                    <p>Connect with our digital transformation architects to build your modernization roadmap.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Enterprise Digitalization']) }}" class="btn-pill">
                    <span class="btn-pill__text-wrap">
                        <span class="btn-pill__text btn-pill__text--default">Get in Touch</span>
                        <span class="btn-pill__text btn-pill__text--hover">Get in Touch</span>
                    </span>
                    <span class="btn-pill__arrow"><img src="{{ asset('frontend/images/new-ui/bc6a03eea5290efa.svg') }}" alt="" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection
