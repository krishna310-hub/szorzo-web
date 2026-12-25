@extends('frontend.includes.master')
@section('title', 'Operations & HR Infrastructure | SZORZO')
@section('meta_description', 'Build operations and HR infrastructure for enterprise growth with SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Operation &amp; Infrastructure <span style="color:var(--primary-brand);">Offerings</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Operation &amp; Infrastructure Offerings</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Driving Efficiency Through Intelligent Infrastructure</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Operation &amp; <span class="accent">Infrastructure Offerings</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    SZORZO assesses organizational structure, talent, and capabilities to optimize performance, scalability, and readiness for growth, transformation, or market expansion.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Office Location &amp; Setup Support</h3>
                    <p>Assistance in identifying strategic office locations, negotiating leases, and managing physical infrastructure setup.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>IT Infrastructure &amp; Support</h3>
                    <p>Planning and deploying scalable IT systems, network infrastructure, software tools, and ongoing technical support tailored to your business needs.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Vendor &amp; Partner Management</h3>
                    <p>Identification, evaluation, and onboarding of local vendors, suppliers, and service providers to streamline your supply chain and operations.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Facility Management</h3>
                    <p>Coordination of office services including utilities, security, maintenance, and housekeeping to ensure a smooth workplace experience.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">05</div>
                    <h3>Compliance With Local Regulations</h3>
                    <p>Ensuring operational activities comply with local zoning laws, safety regulations, and environmental norms.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">06</div>
                    <h3>Logistics &amp; Supply Chain Coordination</h3>
                    <p>Managing import/export procedures, customs clearance, and warehousing support relevant to your engineering or technology operations.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">07</div>
                    <h3>Business Continuity &amp; Risk Management</h3>
                    <p>Establishing contingency plans, risk assessments, and disaster recovery protocols to safeguard operations.</p>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Launch Operations Without Friction</h2>
                    <p>Let SZORZO manage your office setup, vendor ecosystem, compliance, and operational infrastructure while you focus on core delivery.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Operation & Infrastructure Offerings']) }}" class="btn-pill">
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
