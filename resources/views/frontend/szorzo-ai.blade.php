@extends('frontend.includes.master')
@section('title', 'SZORZO AI | Enterprise Artificial Intelligence Solutions & Strategy')
@section('meta_description', 'From AI confusion to AI clarity. A practical 3-stage engagement that helps your leadership team understand, prioritize, and implement AI with measurable outcomes.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">SZORZO <span style="color:var(--primary-brand);">AI</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Szorzo AI</span>
            </nav>
        </div>
    </section>

    <!-- The AI Challenge -->
    <section class="section">
        <div class="container">
            <div class="content-split">
                <div>
                    <span class="section-badge">The AI Challenge</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        Most Organisations Face <span class="accent">The AI Challenge</span>
                    </h2>
                    <p class="section-desc" style="margin-top:18px;">
                        Employees across your organisation are already using AI tools informally without governance, data policy or security controls. Leadership wants to act but doesn&rsquo;t have a clear framework. Vendors are pitching tools, not solutions aligned to your business strategy.
                    </p>
                </div>
                <div class="feature-grid-2" style="grid-template-columns:1fr;">
                    <div class="info-card info-card--soft" style="display:flex;gap:18px;align-items:flex-start;">
                        <img src="{{ asset('frontend/images/new-ui/6bbf18c5c8dbd1b8.svg') }}" alt="AI" style="width:44px;height:44px;flex-shrink:0;" />
                        <div>
                            <h3>Scattered Adoption</h3>
                            <p>AI delivers ROI only when mapped to real workflows. Without process discovery, adoption is scattered.</p>
                        </div>
                    </div>
                    <div class="info-card info-card--soft" style="display:flex;gap:18px;align-items:flex-start;">
                        <img src="{{ asset('frontend/images/new-ui/8c8c2e0074bde5eb.svg') }}" alt="Risk" style="width:44px;height:44px;flex-shrink:0;" />
                        <div>
                            <h3>Ungoverned AI Risk</h3>
                            <p>No policy on AI tool permissions, data usage or risk management leaving the organisation exposed.</p>
                        </div>
                    </div>
                    <div class="info-card info-card--soft" style="display:flex;gap:18px;align-items:flex-start;">
                        <img src="{{ asset('frontend/images/new-ui/7cf4e961cdcd751f.svg') }}" alt="Change" style="width:44px;height:44px;flex-shrink:0;" />
                        <div>
                            <h3>Low Usage &amp; Wasted Spend</h3>
                            <p>Technology without training, SOP redesign and change management leads to low usage and wasted spend.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3-Stage AI Transformation Journey -->
    <section class="section section--soft">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge section-badge--white">OUR AI Transformation Journey</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        3-Stage <span class="accent">AI Transformation</span> Framework
                    </h2>
                </div>
                <p class="section-desc" style="max-width:460px;">
                    From first conversation to measurable results &mdash; vendor-neutral, practical, and built for organisations with 50+ to 1000+ employees.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Stage 01 &ndash; 30-Minute Discovery</h3>
                    <p>Learn about your organisation and how the AI Transformation Framework applies to your context. No obligation and no technology sales pitch.</p>
                    <ul class="bullet-list">
                        <li>30 min leadership session</li>
                        <li>AI Readiness Brief delivered</li>
                        <li>Board presentation ready</li>
                    </ul>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Stage 02 &ndash; AI Readiness &amp; Roadmap</h3>
                    <p>3&ndash;5 day practical deployment &amp; organisational diagnostic with fixed-price clarity scoped to your size, sector and priorities.</p>
                    <ul class="bullet-list">
                        <li>Full workflow &amp; risk diagnostic</li>
                        <li>AI risks, security &amp; governance review</li>
                        <li>AI Adoption Blueprint delivered</li>
                    </ul>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Stage 03 &ndash; AI Tools Implementation &amp; Adoption</h3>
                    <p>Priority AI solutions deployed with training, governance and adoption support to drive measurable productivity &amp; efficiency.</p>
                    <ul class="bullet-list">
                        <li>Live AI solutions in production</li>
                        <li>SOP redesign &amp; team enablement</li>
                        <li>Measurable ROI &amp; governance controls</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline & Fit -->
    <section class="section">
        <div class="container">
            <div class="content-split">
                <div>
                    <span class="section-badge">Who Is This Engagement For?</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        Best Suited For <span class="accent">50+ To 1000+</span> Employee Organisations
                    </h2>
                    <p class="section-desc" style="margin-top:16px;">
                        Where leadership is ready to move from AI awareness to structured action. You&rsquo;re a perfect fit if a past AI initiative didn&rsquo;t deliver expected ROI or you want to act but don&rsquo;t know where to start.
                    </p>
                    <div class="feature-grid-2" style="margin-top:24px;">
                        <div class="info-card info-card--soft"><h3>Banking &amp; Financial Services</h3></div>
                        <div class="info-card info-card--soft"><h3>IT &amp; Engineering Services</h3></div>
                        <div class="info-card info-card--soft"><h3>Telecom &amp; Utilities</h3></div>
                        <div class="info-card info-card--soft"><h3>Healthcare &amp; Life Sciences</h3></div>
                        <div class="info-card info-card--soft"><h3>Logistics &amp; Supply Chain</h3></div>
                        <div class="info-card info-card--soft"><h3>Education &amp; Large SMEs</h3></div>
                    </div>
                </div>

                <div>
                    <span class="section-badge">Why SZORZO AI?</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        From <span class="accent">AI Curiosity</span> To <span class="accent">AI Clarity</span>
                    </h2>
                    <div class="feature-grid-2" style="margin-top:24px;">
                        <div class="info-card">
                            <div class="info-card__num">30m</div>
                            <h3>Discovery Call</h3>
                            <p>Learn how the framework applies to your organisation.</p>
                        </div>
                        <div class="info-card">
                            <div class="info-card__num">1 Day</div>
                            <h3>Fixed Price Scope</h3>
                            <p>Clear deliverables scoped to your size &amp; sector.</p>
                        </div>
                        <div class="info-card">
                            <div class="info-card__num">3&ndash;5d</div>
                            <h3>Full Diagnostic</h3>
                            <p>AI Adoption Blueprint you can present to your board.</p>
                        </div>
                        <div class="info-card">
                            <div class="info-card__num">100%</div>
                            <h3>Vendor-Neutral</h3>
                            <p>Productivity, efficiency, risk &amp; strategic position.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:72px;">
                <div>
                    <h2>Ready to Move from AI Curiosity to AI Clarity?</h2>
                    <p>We&rsquo;ll show you exactly how the framework applies to your organisation with no obligation and no technology sales pitch.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Szorzo AI Transformation']) }}" class="btn-pill">
                    <span class="btn-pill__text-wrap">
                        <span class="btn-pill__text btn-pill__text--default">Book a Discovery Call</span>
                        <span class="btn-pill__text btn-pill__text--hover">Book a Discovery Call</span>
                    </span>
                    <span class="btn-pill__arrow"><img src="{{ asset('frontend/images/new-ui/bc6a03eea5290efa.svg') }}" alt="" /></span>
                </a>
            </div>
        </div>
    </section>
@endsection
