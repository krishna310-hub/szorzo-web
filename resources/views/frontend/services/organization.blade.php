@extends('frontend.includes.master')
@section('title', 'Organization Capacity Assessment | SZORZO')
@section('meta_description', 'Assess organizational capacity and workforce capabilities with SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Organizational Capacity <span style="color:var(--primary-brand);">Assessment</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Organizational Capacity Assessment</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Driving Business Impact Through Global Talent Intelligence</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Organizational Capacity <span class="accent">Assessment Key Services</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    Organizational Capacity Assessment services from a GCC help global enterprises evaluate capabilities, identify gaps, and optimize structures, processes, and talent&mdash;enabling scalable growth, operational efficiency, and strategic alignment across markets.
                </p>
            </div>

            <div class="feature-grid-4">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Workforce Capability Mapping</h3>
                    <p>Identify current skills, roles, and capacity across departments and regions.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Organizational Structure Analysis</h3>
                    <p>Evaluate the efficiency, scalability, and alignment of the existing organizational hierarchy.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Role Clarity &amp; Responsibility Mapping</h3>
                    <p>Review and redefine roles, responsibilities, and reporting lines for optimal performance.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Resource Allocation &amp; Utilization Review</h3>
                    <p>Analyze team workloads, overlaps, and gaps to improve productivity and resource deployment.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">05</div>
                    <h3>Scalability &amp; Growth Readiness Assessment</h3>
                    <p>Assess the organization&rsquo;s ability to support strategic growth or expansion plans.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">06</div>
                    <h3>Leadership &amp; Succession Planning Review</h3>
                    <p>Evaluate leadership depth and succession pipelines to ensure business continuity.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">07</div>
                    <h3>Talent Gaps &amp; Hiring Needs Identification</h3>
                    <p>Recommend recruitment priorities to close critical skill gaps and support future capabilities.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">08</div>
                    <h3>Process &amp; Capability Alignment</h3>
                    <p>Ensure people, processes, and systems are aligned with strategic business objectives.</p>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Benchmark Your Organization&rsquo;s Readiness</h2>
                    <p>Partner with SZORZO for a structured Organizational Capacity Assessment.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Organization Capacity Assessment']) }}" class="btn-pill">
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
