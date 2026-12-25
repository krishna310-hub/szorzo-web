@extends('frontend.includes.master')
@section('title', 'Merger & Acquisition Advisory | SZORZO')
@section('meta_description', 'Explore strategic advisory and merger and acquisition services from SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Merger And Acquisition <span style="color:var(--primary-brand);">Advisory Services</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('enterprice.formation') }}">GCC Services</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Merger And Acquisition Services</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Connecting Capital, Strategy, and Opportunity Globally</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Merger &amp; <span class="accent">Acquisition</span> Advisory Services
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    SZORZO supports global clients with comprehensive M&amp;A advisory services, including cross-border deal sourcing, valuation, due diligence, and integration. Our expertise ensures seamless transactions that align with your strategic goals, whether expanding internationally, entering new markets, or divesting assets.
                </p>
            </div>

            <div class="feature-grid-3" style="margin-bottom:48px;">
                <div class="info-card info-card--soft">
                    <h3>Market Entry Strategy</h3>
                    <ul class="bullet-list">
                        <li>Market Opportunity Assessment</li>
                        <li>Entry Strategy Design</li>
                        <li>Regulatory &amp; Legal Navigation</li>
                        <li>Go-to-Market Strategy &amp; Planning</li>
                        <li>Partner Identification &amp; Local Setup</li>
                    </ul>
                </div>
                <div class="info-card info-card--soft">
                    <h3>Business Expansion Advisory</h3>
                    <ul class="bullet-list">
                        <li>Expansion Feasibility &amp; ROI Modeling</li>
                        <li>Geographic Diversification Planning</li>
                        <li>Operational Scaling Strategy</li>
                        <li>Capital Raising for Expansion</li>
                        <li>Strategic Alliances &amp; JV Structuring</li>
                    </ul>
                </div>
                <div class="info-card info-card--soft">
                    <h3>Strategic Advisory Services</h3>
                    <ul class="bullet-list">
                        <li>Strategic Planning &amp; Growth Roadmaps</li>
                        <li>Investor Relations &amp; Board Advisory</li>
                        <li>Turnaround &amp; Restructuring</li>
                    </ul>
                </div>
            </div>

            <span class="section-badge">Our Key M&amp;A Service Offerings</span>
            <h2 class="section-title" style="margin-top:16px;margin-bottom:32px;">
                6-Step <span class="accent">M&amp;A Execution</span> Framework
            </h2>

            <div class="feature-grid-2">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Step 01 &ndash; Strategic Advisory</h3>
                    <p>We develop tailored M&amp;A strategies, assess market entry opportunities, and align deal structures with your long-term business objectives in India &amp; the Global Markets.</p>
                    <ul class="bullet-list">
                        <li>Market entry and sector analysis</li>
                        <li>Buy-side and sell-side strategy formulation</li>
                        <li>Deal structuring &amp; investment roadmap</li>
                        <li>Joint ventures, strategic alliances &amp; partnership planning</li>
                        <li>Cross-border synergy analysis</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Step 02 &ndash; Target Identification &amp; Evaluation</h3>
                    <p>We identify suitable acquisition targets, evaluate strategic fit, and assess financial, operational, and cultural compatibility for successful transactions.</p>
                    <ul class="bullet-list">
                        <li>Identification of Companies (SMEs, Startups, Large Enterprises)</li>
                        <li>In-depth commercial, operational &amp; financial analysis</li>
                        <li>SWOT analysis and strategic fit assessment</li>
                        <li>Management team profiling and cultural compatibility</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Step 03 &ndash; Due Diligence</h3>
                    <p>We conduct comprehensive due diligence across financial, legal, tax, and operational domains to mitigate risks and validate investment assumptions.</p>
                    <ul class="bullet-list">
                        <li>Financial due diligence (FDD) &amp; tax structuring</li>
                        <li>Legal and regulatory due diligence</li>
                        <li>Operational and commercial due diligence</li>
                        <li>ESG, compliance, and risk assessments</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>Step 04 &ndash; Valuation &amp; Deal Structuring</h3>
                    <p>We offer robust business valuation and structure deals to maximize value, ensure compliance, and optimize tax and regulatory outcomes.</p>
                    <ul class="bullet-list">
                        <li>Business and asset valuation (DCF, comparables, market approach)</li>
                        <li>Structuring transactions for tax efficiency and compliance</li>
                        <li>Evaluation of funding options (debt, equity, hybrid instruments)</li>
                        <li>Advice on foreign exchange regulations (FEMA, RBI approvals)</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">05</div>
                    <h3>Step 05 &ndash; Negotiation &amp; Deal Execution</h3>
                    <p>We support contract negotiations, coordinate with stakeholders, and manage documentation and regulatory filings for smooth deal closure.</p>
                    <ul class="bullet-list">
                        <li>Preparation of information memorandums &amp; term sheets</li>
                        <li>Support in SPA, SHA, and definitive agreement negotiations</li>
                        <li>Assistance with regulatory filings (SEBI, RBI, MCA, etc.)</li>
                        <li>End-to-end transaction management and coordination</li>
                    </ul>
                </div>

                <div class="info-card">
                    <div class="info-card__num">06</div>
                    <h3>Step 06 &ndash; Post-Merger Integration (PMI)</h3>
                    <p>We manage integration of people, systems, and operations to unlock synergies, align cultures, and ensure a successful post-deal transition.</p>
                    <ul class="bullet-list">
                        <li>Integration planning across finance, HR, IT, and operations</li>
                        <li>Change management and cultural alignment</li>
                        <li>Synergy realization and performance tracking</li>
                        <li>Legal entity rationalization and corporate restructuring</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Execute Your Next Transaction With Confidence</h2>
                    <p>Connect with our M&amp;A advisory team for target screening, due diligence, and post-merger integration.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Merger And Acquisition Services']) }}" class="btn-pill">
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
