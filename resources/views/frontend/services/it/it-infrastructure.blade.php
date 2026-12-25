@extends('frontend.includes.master')
@section('title', 'IT Infrastructure Services - Design, Build & Maintain | SZORZO')
@section('meta_description', 'Comprehensive IT infrastructure solutions: data center design, cloud computing, cybersecurity, and maintenance services by SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">IT Infrastructure &ndash; <span style="color:var(--primary-brand);">Design, Build &amp; Maintain</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">IT Infrastructure Services</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Transforming IT into a Strategic Asset -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">IT Infrastructure &ndash; Design, Build &amp; Maintain</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Transforming IT Into A <span class="accent">Strategic Asset</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo designs and deploys intelligent IT infrastructure that powers digital transformation. We create secure, scalable, and high-performance environments that support enterprise workloads across on-premises, hybrid, and multi-cloud ecosystems.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Infrastructure Consulting</h3>
                    <ul class="bullet-list">
                        <li>Enterprise IT roadmap development</li>
                        <li>Technology rationalization and modernization</li>
                        <li>Cloud and multi-cloud migration planning</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Design &amp; Implementation</h3>
                    <ul class="bullet-list">
                        <li>Compute, storage &amp; virtualization platforms</li>
                        <li>Enterprise network architecture</li>
                        <li>Unified communications &amp; collaboration systems</li>
                        <li>Containerization and orchestration environments</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Operations &amp; Optimization</h3>
                    <ul class="bullet-list">
                        <li>Infrastructure monitoring &amp; automation</li>
                        <li>Patch management &amp; capacity planning</li>
                        <li>Lifecycle management</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Outcomes We Deliver</h3>
                    <ul class="bullet-list">
                        <li>Increased operational agility</li>
                        <li>Optimized performance</li>
                        <li>Reduced risk &amp; complexity</li>
                        <li>Scalable digital foundation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Transforming Infrastructure into Competitive Advantage -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Enterprise Transformation</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Transforming Infrastructure Into <span class="accent">Competitive Advantage</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    In a digital-first economy, IT infrastructure is no longer a support function &mdash; it is a strategic enabler. Szorzo delivers integrated, secure, and scalable infrastructure ecosystems designed to support enterprise transformation at scale.
                </p>
                <p class="section-desc" style="margin-top:14px;max-width:100%;">
                    We combine deep technical expertise with strategic advisory to modernize core systems and enable hybrid, multi-cloud, and distributed workforce models. We align infrastructure with business objectives &mdash; ensuring technology drives growth, not complexity.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Infrastructure Strategy</h3>
                    <ul class="bullet-list">
                        <li>Enterprise IT roadmap development</li>
                        <li>Technology rationalization and modernization</li>
                        <li>Cloud and multi-cloud strategy alignment</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Design &amp; Implementation</h3>
                    <ul class="bullet-list">
                        <li>High-performance compute and storage architecture</li>
                        <li>Advanced network and connectivity frameworks</li>
                        <li>Virtualization, containerization, and orchestration platforms</li>
                        <li>Unified communications and collaboration systems</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Operations &amp; Optimization</h3>
                    <ul class="bullet-list">
                        <li>Intelligent monitoring and automation</li>
                        <li>Capacity and performance governance</li>
                        <li>Risk mitigation and lifecycle management</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Strategic Benefits</h3>
                    <ul class="bullet-list">
                        <li>Accelerated digital transformation</li>
                        <li>Improved performance and scalability</li>
                        <li>Reduced infrastructure risk</li>
                        <li>Enhanced business agility</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Modernize Your Enterprise IT Backbone</h2>
                    <p>Speak with our infrastructure architects to design a resilient, future-ready IT environment.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'IT Infrastructure Services']) }}" class="btn-pill">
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
