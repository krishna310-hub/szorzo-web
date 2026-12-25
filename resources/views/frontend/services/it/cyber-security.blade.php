@extends('frontend.includes.master')
@section('title', 'Cyber Security Services | SZORZO')
@section('meta_description', 'Protect business systems and infrastructure with SZORZO cyber security services.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Cyber Security &ndash; <span style="color:var(--primary-brand);">Security Operations Center (SOC)</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Cyber Security Services</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Real-Time Protection in a 24/7 Threat Landscape -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Cyber Security &ndash; Security Operations Center (SOC)</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Real-Time Protection In A <span class="accent">24/7 Threat</span> Landscape
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo&rsquo;s Security Operations Center (SOC) provides continuous monitoring, threat detection, and rapid incident response to safeguard your digital ecosystem. Our cyber defense framework integrates advanced analytics, AI-driven monitoring, and expert analysts to protect your enterprise from evolving threats.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>SOC Capabilities</h3>
                    <ul class="bullet-list">
                        <li>24/7 Security Monitoring</li>
                        <li>Threat Intelligence &amp; Hunting</li>
                        <li>SIEM &amp; Log Management</li>
                        <li>Incident Response &amp; Forensics</li>
                        <li>Vulnerability Management</li>
                        <li>Endpoint Detection &amp; Response (EDR)</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Our Approach</h3>
                    <ul class="bullet-list">
                        <li>Proactive risk mitigation</li>
                        <li>Zero Trust security principles</li>
                        <li>Global regulatory compliance</li>
                        <li>Continuous improvement model</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Business Impact</h3>
                    <ul class="bullet-list">
                        <li>Reduced breach risk</li>
                        <li>Faster incident containment</li>
                        <li>Enhanced regulatory readiness</li>
                        <li>Improved stakeholder trust</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Defending Enterprise Value in a 24/7 Threat Environment -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Executive Assurance</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Defending Enterprise Value In A <span class="accent">24/7 Threat</span> Environment
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo&rsquo;s Security Operations Center (SOC) delivers continuous protection across complex digital ecosystems. We integrate advanced threat intelligence, AI-driven analytics, and seasoned security professionals to safeguard enterprise assets against evolving cyber risks. Our security posture is aligned with global regulatory expectations and Zero Trust principles, ensuring resilience at every layer of your organization.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>SOC Capabilities</h3>
                    <ul class="bullet-list">
                        <li>24/7 Real-Time Threat Monitoring</li>
                        <li>SIEM &amp; Log Intelligence Platforms</li>
                        <li>Advanced Threat Hunting &amp; Intelligence</li>
                        <li>Incident Response &amp; Digital Forensics</li>
                        <li>Vulnerability &amp; Exposure Management</li>
                        <li>Endpoint Detection &amp; Response (EDR)</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Executive Assurance</h3>
                    <ul class="bullet-list">
                        <li>Reduced breach probability</li>
                        <li>Accelerated threat containment</li>
                        <li>Regulatory and compliance alignment</li>
                        <li>Protection of brand equity and stakeholder trust</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Safeguard Your Digital Ecosystem 24/7</h2>
                    <p>Partner with SZORZO&rsquo;s Security Operations Center for proactive cyber resilience.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Cyber Security Services']) }}" class="btn-pill">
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
