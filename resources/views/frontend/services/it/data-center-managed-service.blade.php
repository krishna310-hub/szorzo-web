@extends('frontend.includes.master')
@section('title', 'Data Center Managed Services | SZORZO')
@section('meta_description', 'Explore SZORZO managed data center services for infrastructure monitoring, operations, and maintenance.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Data Center &ndash; <span style="color:var(--primary-brand);">Managed Services</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Data Center - Managed Services</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Always-On Infrastructure. Zero Compromise. -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Data Center - Managed Services</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Always-On Infrastructure. <span class="accent">Zero Compromise.</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Our Data Center Managed Services ensure your critical infrastructure operates with maximum uptime, security, and performance. We become your strategic operations partner, enabling your internal teams to focus on innovation while we manage reliability.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Managed Service Offerings</h3>
                    <ul class="bullet-list">
                        <li>24/7 Infrastructure Monitoring</li>
                        <li>Remote &amp; On-site Support</li>
                        <li>Backup &amp; Disaster Recovery Management</li>
                        <li>Virtualization &amp; Cloud Integration</li>
                        <li>Performance Optimization &amp; Reporting</li>
                        <li>Patch &amp; Firmware Management</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Business Benefits</h3>
                    <ul class="bullet-list">
                        <li>Proactive issue detection</li>
                        <li>Reduced operational costs</li>
                        <li>SLA-driven service governance</li>
                        <li>Global support coverage</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Operational Excellence. Assured Availability. -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Managed Operations</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Operational Excellence. <span class="accent">Assured Availability.</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Szorzo&rsquo;s Managed Data Center Services provide enterprise-grade operational oversight, ensuring infrastructure continuity, performance optimization, and compliance integrity. We assume end-to-end accountability for your environment, governed by SLA-driven frameworks and real-time intelligence, enabling your leadership teams to focus on innovation and strategic growth.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Core Managed Services</h3>
                    <ul class="bullet-list">
                        <li>24/7 Infrastructure &amp; Environmental Monitoring</li>
                        <li>Proactive Incident &amp; Problem Management</li>
                        <li>Backup &amp; Disaster Recovery Governance</li>
                        <li>Virtualization &amp; Hybrid Cloud Operations</li>
                        <li>Patch, Firmware &amp; Lifecycle Management</li>
                        <li>Performance Analytics &amp; Executive Reporting</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Business Outcomes</h3>
                    <ul class="bullet-list">
                        <li>Improved service reliability and uptime</li>
                        <li>Reduced operational complexity</li>
                        <li>Strengthened governance and transparency</li>
                        <li>Predictable, measurable service delivery</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Keep Your Critical Infrastructure Always On</h2>
                    <p>Let SZORZO manage uptime, reliability, and performance around the clock.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Data Center - Managed Services']) }}" class="btn-pill">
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
