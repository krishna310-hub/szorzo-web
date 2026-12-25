@extends('frontend.includes.master')
@section('title', 'Data Center Design, Build & Maintenance | SZORZO')
@section('meta_description', 'Plan, build, and maintain data center infrastructure with SZORZO data center design and engineering services.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Data Center &ndash; <span style="color:var(--primary-brand);">Design, Build &amp; Maintain</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('it.infrastructure') }}">IT Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Data Center - Design, Build &amp; Maintain</span>
            </nav>
        </div>
    </section>

    <!-- Section 1: Build the Foundation of Digital Resilience -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Data Center - Design, Build &amp; Maintain</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Build The Foundation Of <span class="accent">Digital Resilience</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    At Szorzo, we design, build, and maintain high-performance data centers engineered for scalability, efficiency, and uninterrupted operations. From greenfield development to modernization of legacy facilities, we deliver secure, compliant, and energy-optimized data center environments tailored to your business growth.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Strategic Planning &amp; Design</h3>
                    <ul class="bullet-list">
                        <li>Tier-based architecture (Tier I&ndash;IV aligned design)</li>
                        <li>Capacity planning &amp; scalability modeling</li>
                        <li>Energy-efficient &amp; sustainable infrastructure design</li>
                        <li>High-density rack and hybrid-cloud ready architecture</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Build &amp; Deployment</h3>
                    <ul class="bullet-list">
                        <li>Power &amp; cooling systems implementation</li>
                        <li>Structured cabling &amp; network backbone setup</li>
                        <li>Physical security systems integration</li>
                        <li>Modular &amp; prefabricated data center solutions</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Operations &amp; Maintenance</h3>
                    <ul class="bullet-list">
                        <li>24/7 monitoring &amp; predictive maintenance</li>
                        <li>Power usage effectiveness (PUE) optimization</li>
                        <li>Asset lifecycle management</li>
                        <li>Disaster recovery &amp; business continuity support</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Why Szorzo?</h3>
                    <ul class="bullet-list">
                        <li>Reduced downtime risk</li>
                        <li>Optimized operational expenditure</li>
                        <li>Global compliance alignment</li>
                        <li>Future-ready digital infrastructure</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Engineering Mission-Critical Infrastructure for Global Enterprises -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge section-badge--white">Enterprise Infrastructure</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Engineering Mission-Critical Infrastructure <span class="accent">For Global Enterprises</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    At Szorzo, we architect, construct, and sustain enterprise-class data centers that power digital economies. Our approach combines engineering precision, operational discipline, and strategic foresight to deliver resilient, scalable, and future-ready infrastructure environments.
                </p>
                <p class="section-desc" style="margin-top:14px;max-width:100%;">
                    We partner with organizations to design high-availability facilities aligned to Tier standards, optimized for energy efficiency, and engineered for uninterrupted performance across mission-critical workloads.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <h3>Advisory &amp; Architecture</h3>
                    <ul class="bullet-list">
                        <li>Tier-aligned infrastructure design (I&ndash;IV)</li>
                        <li>Sustainable, high-density facility planning</li>
                        <li>Hybrid and cloud-ready architectural frameworks</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Engineering &amp; Deployment</h3>
                    <ul class="bullet-list">
                        <li>Redundant power and advanced cooling systems</li>
                        <li>Structured cabling and core network architecture</li>
                        <li>Physical security and access governance</li>
                        <li>Modular and hyperscale-ready deployment models</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Lifecycle Operations</h3>
                    <ul class="bullet-list">
                        <li>24/7 monitoring and predictive maintenance</li>
                        <li>PUE optimization and energy governance</li>
                        <li>Asset lifecycle and capacity management</li>
                        <li>Business continuity and disaster recovery integration</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Executive Impact</h3>
                    <ul class="bullet-list">
                        <li>Enhanced operational resilience</li>
                        <li>Reduced infrastructure risk exposure</li>
                        <li>Optimized capital and operational expenditure</li>
                        <li>Long-term scalability aligned to enterprise growth</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Build a Resilient, High-Availability Data Center</h2>
                    <p>Connect with our data center engineering team for greenfield builds, modernization, or lifecycle operations.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Data Center - Design, Built & Maintain']) }}" class="btn-pill">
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
