@extends('frontend.includes.master')
@section('title', 'Enterprise Formation & GCC Services | SZORZO')
@section('meta_description', 'End-to-end enterprise formation and GCC setup services in India. Scale operations, optimize structure, and accelerate growth with SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Enterprise <span style="color:var(--primary-brand);">Formation</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">GCC Services</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Enabling Business Foundations Globally</span>
                <h2 class="section-title" style="margin-top:16px;">
                    We Help In <span class="accent">Setting Up Your GCC</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Establishing a Global Capability Center (GCC) in India enables organizations to harness a highly skilled talent pool, cost efficiencies, and a strong innovation ecosystem&mdash;driving digital transformation, AI adoption, and operational excellence.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Setting Up Your Business</h3>
                    <ul class="bullet-list">
                        <li>Formation of Company as per the Business Needs i.e., LLP / Pvt Ltd Company / Ltd Company</li>
                        <li>Company Law Advisory</li>
                        <li>Secretarial Services &amp; Compliance</li>
                        <li>Cross Border Taxation Advisory</li>
                        <li>FDI Investments with FEMA &amp; RBI Regulation</li>
                        <li>Factory Set-Up Support</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Accounting &amp; Business Support Services</h3>
                    <ul class="bullet-list">
                        <li>Financial Accounting</li>
                        <li>Payroll Administration</li>
                        <li>Regulatory Compliance</li>
                        <li>Virtual CFO</li>
                        <li>Internal Control</li>
                        <li>Internal Audit</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Societies and Trust Formation</h3>
                    <ul class="bullet-list">
                        <li>Financial Accounting</li>
                        <li>Regulatory Compliance</li>
                        <li>Internal Audit</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Appointment of Statutory Auditors &amp; Tax Advisory</h3>
                    <ul class="bullet-list">
                        <li>Income Tax</li>
                        <li>Transfer Pricing</li>
                        <li>Cross-Border Statutory &amp; Tax Compliance</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Ready to Establish Your India GCC?</h2>
                    <p>Partner with SZORZO for seamless business formation, FEMA &amp; RBI compliance, accounting, and tax advisory.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'GCC Services & Enterprise Formation']) }}" class="btn-pill">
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
