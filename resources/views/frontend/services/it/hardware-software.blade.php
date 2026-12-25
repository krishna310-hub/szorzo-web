@extends('frontend.includes.master')
@section('title', 'Hardware & Software Integration | SZORZO')
@section('meta_description', 'Connect enterprise hardware and software with SZORZO integration services.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Hardware + Software <span style="color:var(--primary-brand);">Integration</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Hardware + Software Integration</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Seamless Technology Ecosystems -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Hardware + Software Integration</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Seamless <span class="accent">Technology Ecosystems</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    We integrate best-in-class hardware and software platforms to create unified, high-performing enterprise environments. Szorzo ensures compatibility, scalability, and optimal performance across your technology landscape.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Integration Capabilities</h3>
                    <ul class="bullet-list">
                        <li>Enterprise Server &amp; Storage Integration</li>
                        <li>Network Hardware Deployment</li>
                        <li>Security Appliance Integration</li>
                        <li>ERP, CRM &amp; Business Applications Deployment</li>
                        <li>Cloud &amp; On-Prem Hybrid Integration</li>
                        <li>Automation &amp; Orchestration Solutions</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Why Choose Szorzo?</h3>
                    <ul class="bullet-list">
                        <li>Vendor-neutral approach</li>
                        <li>End-to-end implementation</li>
                        <li>Reduced deployment time</li>
                        <li>Long-term scalability</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Unified Technology. Seamless Performance. -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Vendor-Neutral Integration</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Unified Technology. <span class="accent">Seamless Performance.</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo integrates enterprise-grade hardware and software ecosystems to create high-performance, secure, and scalable environments. Our vendor-neutral approach ensures interoperability, longevity, and optimized return on investment.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Integration Expertise</h3>
                    <ul class="bullet-list">
                        <li>Enterprise Server &amp; Storage Solutions</li>
                        <li>Network Infrastructure Deployment</li>
                        <li>Security Appliance Integration</li>
                        <li>Enterprise Application Deployment (ERP, CRM, Business Platforms)</li>
                        <li>Hybrid Cloud &amp; On-Premise Integration</li>
                        <li>Automation &amp; Orchestration Frameworks</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Business Outcomes</h3>
                    <ul class="bullet-list">
                        <li>Accelerated deployment cycles</li>
                        <li>Reduced integration risk</li>
                        <li>Optimized system performance</li>
                        <li>Future-proof enterprise architecture</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Unify Your Enterprise Hardware &amp; Software Stack</h2>
                    <p>Work with SZORZO to deploy interoperable, high-performing enterprise systems.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Hardware + Software Integration']) }}" class="btn-pill">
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
