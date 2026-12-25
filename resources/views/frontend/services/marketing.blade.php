@extends('frontend.includes.master')
@section('title', 'Marketing as a Service | SZORZO')
@section('meta_description', 'Explore SZORZO marketing services to support market expansion and business growth.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Marketing As A Service <span style="color:var(--primary-brand);">(MaaS)</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Marketing As A Service (MaaS)</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Accelerating Brand Growth Through Scalable Marketing</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Marketing As A Service <span class="accent">(MaaS)</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    SZORZO helps in positioning your brand for success in India and global markets, ensuring your investment and growth strategies are supported by strong market visibility, localized messaging, and strategic lead generation.
                </p>
            </div>

            <div class="feature-grid-2" style="margin-bottom:40px;">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Market Launch Strategy</h3>
                    <ul class="bullet-list">
                        <li>Go-To-Market (GTM) for new geographies</li>
                        <li>Competitive positioning analysis</li>
                        <li>Value proposition localization</li>
                        <li>Channel partner marketing strategy (for JV or distribution models)</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Brand Localization &amp; Messaging</h3>
                    <ul class="bullet-list">
                        <li>Localized Brand Strategy</li>
                        <li>Industry-Specific Messaging Frameworks</li>
                        <li>Multilingual Asset Development</li>
                        <li>Employer Brand Localization</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Lead Generation &amp; Sales Enablement</h3>
                    <ul class="bullet-list">
                        <li>B2B demand generation</li>
                        <li>Account-based marketing</li>
                        <li>Sales collateral, pitch decks, and whitepapers</li>
                        <li>CRM integration &amp; performance tracking setup</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Digital Marketing &amp; Online</h3>
                    <ul class="bullet-list">
                        <li>Website adaptation or development</li>
                        <li>Content marketing</li>
                        <li>Paid media strategy (LinkedIn Ads, Google Ads, Facebook Ads)</li>
                        <li>Social media management</li>
                    </ul>
                </div>
            </div>

            <div class="feature-grid-4">
                <div class="info-card info-card--soft"><h3>Deep understanding of engineering/tech sector buyers</h3></div>
                <div class="info-card info-card--soft"><h3>Proven track record in India market and global M&amp;A advisory</h3></div>
                <div class="info-card info-card--soft"><h3>Integrated with your business expansion roadmap</h3></div>
                <div class="info-card info-card--soft"><h3>Flexible monthly retainer or outcomes-based engagement models</h3></div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Scale Your Market Presence in India &amp; Globally</h2>
                    <p>Launch faster with dedicated MaaS squads integrated directly into your business expansion roadmap.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Marketing As A Service (MaaS)']) }}" class="btn-pill">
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
