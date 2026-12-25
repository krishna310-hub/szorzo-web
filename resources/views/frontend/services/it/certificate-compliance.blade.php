@extends('frontend.includes.master')
@section('title', 'Certification & Compliance | SZORZO')
@section('meta_description', 'Explore SZORZO certification and compliance services for enterprise IT infrastructure.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Certification &amp; <span style="color:var(--primary-brand);">Compliance</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Certification &amp; Compliance</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Achieve Compliance. Build Trust. -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Certification &amp; Compliance</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Achieve Compliance. <span class="accent">Build Trust.</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Navigating global regulatory landscapes can be complex. Szorzo simplifies certification and compliance processes, ensuring your organization meets international standards while strengthening governance and risk management.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Compliance &amp; Certification Services</h3>
                    <ul class="bullet-list">
                        <li>ISO 27001 (Information Security)</li>
                        <li>ISO 22301 (Business Continuity)</li>
                        <li>ISO 20000 (IT Service Management)</li>
                        <li>GDPR Readiness &amp; Data Protection Advisory</li>
                        <li>SOC 2 Advisory</li>
                        <li>Risk Assessment &amp; Internal Audits</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Our Methodology</h3>
                    <ul class="bullet-list">
                        <li>Gap Assessment</li>
                        <li>Policy &amp; Control Implementation</li>
                        <li>Documentation &amp; Audit Readiness</li>
                        <li>Continuous Compliance Monitoring</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Value to Your Business</h3>
                    <ul class="bullet-list">
                        <li>Increased market credibility</li>
                        <li>Regulatory risk reduction</li>
                        <li>Improved operational maturity</li>
                        <li>Stronger client confidence</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Governance. Risk. Assurance. -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Audit-Ready Frameworks</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Governance. Risk. <span class="accent">Assurance.</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    In highly regulated markets, compliance is not optional &mdash; it is foundational to trust and sustainability. Szorzo provides structured, audit-ready frameworks that align your operations with international standards and regulatory mandates. We deliver end-to-end advisory, implementation, and ongoing governance support to ensure sustained compliance maturity.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Certification &amp; Advisory Services</h3>
                    <ul class="bullet-list">
                        <li>ISO 27001 &ndash; Information Security Management</li>
                        <li>ISO 22301 &ndash; Business Continuity</li>
                        <li>ISO 20000 &ndash; IT Service Management</li>
                        <li>GDPR &amp; Data Protection Advisory</li>
                        <li>SOC 2 Readiness &amp; Compliance</li>
                        <li>Enterprise Risk Assessments &amp; Internal Audits</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Strategic Value</h3>
                    <ul class="bullet-list">
                        <li>Increased global market credibility</li>
                        <li>Reduced regulatory exposure</li>
                        <li>Strengthened governance maturity</li>
                        <li>Improved stakeholder confidence</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Simplify Global Certification &amp; Compliance</h2>
                    <p>Strengthen enterprise governance and accelerate audit readiness with SZORZO.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Certification & Compliance']) }}" class="btn-pill">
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
