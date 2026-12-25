@extends('frontend.includes.master')
@section('title', 'Products | SZORZO Technologies')
@section('meta_description', 'Explore SZORZO Technologies enterprise portals: HRTech Portal, Investor Portal, Sales Portal, and Employee & Employer Portal.')

@section('content')
    <!-- Split Products Hero -->
    <section class="hero-products">
        <div class="hero-products__glow"></div>

        <div class="container hero-products__body">
            <div>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('index') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span class="breadcrumb__current">Products</span>
                </nav>
                <h1 class="hero-products__title">
                    Enterprise Portals Built For <span class="accent">Global Scale</span>
                </h1>
                <p class="hero-products__desc">
                    Unified digital platforms connecting your sales pipeline, investor relations, workforce operations, and specialized talent acquisition.
                </p>
                <div style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
                    <a href="#portal-showcase" class="btn-pill btn-pill--angled">
                        <span class="btn-pill__text-wrap">
                            <span class="btn-pill__text btn-pill__text--default">Explore Portals</span>
                            <span class="btn-pill__text btn-pill__text--hover">Explore Portals</span>
                        </span>
                        <span class="btn-pill__arrow"><img src="{{ asset('frontend/images/new-ui/987ce8b099e62fbc.svg') }}" alt="" /></span>
                    </a>
                </div>
            </div>

            <div class="hero-products__quick">
                <a href="https://hrtech.szorzo.com/" target="_blank" rel="noopener noreferrer" class="quick-portal-tile">
                    <span>01 &bull; HRTech Platform</span>
                    <strong>HRTech Portal</strong>
                    <small>hrtech.szorzo.com &rarr;</small>
                </a>
                <a href="https://investors.szorzo.com/" target="_blank" rel="noopener noreferrer" class="quick-portal-tile">
                    <span>02 &bull; Investors</span>
                    <strong>Investor Portal</strong>
                    <small>investors.szorzo.com &rarr;</small>
                </a>
                <a href="https://sales.szorzo.com/" target="_blank" rel="noopener noreferrer" class="quick-portal-tile">
                    <span>03 &bull; Sales</span>
                    <strong>Sales Portal</strong>
                    <small>sales.szorzo.com &rarr;</small>
                </a>
                <a href="https://employers.szorzo.com/" target="_blank" rel="noopener noreferrer" class="quick-portal-tile">
                    <span>04 &bull; Workforce</span>
                    <strong>Employer Portal</strong>
                    <small>employers.szorzo.com &rarr;</small>
                </a>
            </div>
        </div>
    </section>

    <!-- Interactive Master-Detail Portal Showcase -->
    <section id="portal-showcase" class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge">Platform Deep Dive</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        Explore Each <span class="accent">SZORZO</span> Portal
                    </h2>
                </div>
                <p class="section-desc" style="max-width:460px;">
                    Select any portal on the left to inspect its capabilities and launch it directly.
                </p>
            </div>

            <div class="portal-split">
                <div class="portal-nav-list" role="tablist" aria-label="SZORZO Portals">
                    <button type="button" class="portal-nav-item is-active" role="tab" aria-selected="true" data-key="hrtech">
                        <span class="portal-nav-item__num">01</span>
                        <div>
                            <h3>SZORZO HRTech Portal</h3>
                            <p>End-to-end HRMS automation, smart payroll &amp; workforce analytics.</p>
                        </div>
                    </button>

                    <button type="button" class="portal-nav-item" role="tab" aria-selected="false" data-key="investors">
                        <span class="portal-nav-item__num">02</span>
                        <div>
                            <h3>SZORZO Investor Portal</h3>
                            <p>Portfolio dashboards, M&amp;A deal rooms &amp; governance updates.</p>
                        </div>
                    </button>

                    <button type="button" class="portal-nav-item" role="tab" aria-selected="false" data-key="sales">
                        <span class="portal-nav-item__num">03</span>
                        <div>
                            <h3>SZORZO Sales Portal</h3>
                            <p>Unified CRM, partner deal tracking &amp; revenue forecasting.</p>
                        </div>
                    </button>

                    <button type="button" class="portal-nav-item" role="tab" aria-selected="false" data-key="employers">
                        <span class="portal-nav-item__num">04</span>
                        <div>
                            <h3>SZORZO Employee &amp; Employer Portal</h3>
                            <p>HR operations, payroll workflows &amp; statutory compliance.</p>
                        </div>
                    </button>
                </div>

                <div class="portal-detail-card">
                    <div>
                        <div class="portal-detail-card__img" id="pd-img-wrap">
                            <img id="pd-img" src="{{ asset('frontend/images/new-ui/67de1e1967890983.png') }}" alt="SZORZO HRTech Portal" />
                        </div>
                        <span class="section-badge" id="pd-badge" style="margin-top:22px;letter-spacing:0.12em;font-size:12px;">HRTech Platform</span>
                        <h3 id="pd-title" style="font-size:28px;font-weight:800;margin:12px 0 8px;">SZORZO HRTech Portal</h3>
                        <p id="pd-desc" class="section-desc">
                            Next-generation HRMS automation, intelligent payroll processing, statutory compliance, and real-time workforce analytics.
                        </p>
                        <ul class="bullet-list" id="pd-bullets" style="margin-top:16px;">
                            <li>Digital onboarding, org matrix &amp; self-service HRMS</li>
                            <li>Automated payroll runs with PF, ESI &amp; TDS compliance</li>
                            <li>Predictive workforce analytics &amp; shift optimization</li>
                        </ul>
                    </div>

                    <div class="portal-detail-card__foot">
                        <span id="pd-domain" style="font-size:14.5px;font-weight:600;color:var(--gray-1);">hrtech.szorzo.com</span>
                        <a id="pd-link" href="https://hrtech.szorzo.com/" target="_blank" rel="noopener noreferrer" class="btn-pill btn-pill--angled" style="height:44px;font-size:15.5px;padding:3px 4px 3px 18px;">
                            <span class="btn-pill__text-wrap" style="height:22px;line-height:22px;">
                                <span class="btn-pill__text btn-pill__text--default" id="pd-cta-1">Launch HRTech Portal</span>
                                <span class="btn-pill__text btn-pill__text--hover" id="pd-cta-2">Launch HRTech Portal</span>
                            </span>
                            <span class="btn-pill__arrow" style="width:36px;height:36px;"><img src="{{ asset('frontend/images/new-ui/987ce8b099e62fbc.svg') }}" alt="" style="width:16px;height:16px;" /></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Directory + Platform Pillars -->
    <section class="section section--soft">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge section-badge--white">Why SZORZO Platforms</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        Engineered For <span class="accent">Enterprise Reliability</span>
                    </h2>
                </div>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Unified Ecosystem</h3>
                    <p>Seamless workflows across sales, investors, employers, and talent acquisition without fragmented tools.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Role-Based Security</h3>
                    <p>Granular access controls, encrypted data handling, and audit-ready governance across every portal.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Global &amp; India Ready</h3>
                    <p>Purpose-built to support Global Capability Centers, distributed leadership, and rapid market expansion.</p>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:56px;">
                <div>
                    <h2>Need Portal Access or a Custom Enterprise Demo?</h2>
                    <p>Contact our team to request onboarding credentials or schedule a live walkthrough for your organization.</p>
                </div>
                <a href="{{ route('contact') }}" class="btn-pill">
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

@push('scripts')
<script>
(function () {
    const PORTALS = {
        sales: {
            img: @json(asset('frontend/images/new-ui/7fdedc8cf72838a5.png')),
            fit: "cover",
            pad: "0",
            badge: "Sales & Revenue",
            title: "SZORZO Sales Portal",
            desc: "Unified CRM, opportunity tracking, channel partner deal management, and real-time revenue forecasting for global sales teams.",
            bullets: [
                "End-to-end lead, opportunity & account lifecycle tracking",
                "Channel partner & joint-venture deal management",
                "Real-time revenue forecasting & conversion analytics"
            ],
            domain: "sales.szorzo.com",
            url: "https://sales.szorzo.com/",
            cta: "Launch Sales Portal"
        },
        investors: {
            img: @json(asset('frontend/images/new-ui/portal-investors.png')),
            fit: "cover",
            pad: "0",
            badge: "Investor Relations",
            title: "SZORZO Investor Portal",
            desc: "Transparent investor reporting, portfolio performance insights, secure M&A deal rooms, and quarterly governance updates.",
            bullets: [
                "Portfolio & financial performance dashboards",
                "Encrypted due diligence & document vault",
                "Quarterly governance, compliance & market updates"
            ],
            domain: "investors.szorzo.com",
            url: "https://investors.szorzo.com/",
            cta: "Launch Investor Portal"
        },
        employers: {
            img: @json(asset('frontend/images/new-ui/portal-employers.png')),
            fit: "cover",
            pad: "0",
            badge: "Workforce & HR",
            title: "SZORZO Employee & Employer Portal",
            desc: "Centralized employer operations, attendance & payroll workflows, statutory compliance tracking, and employee self-service.",
            bullets: [
                "Global team directory & organizational hierarchy",
                "Payroll, attendance & statutory labor compliance",
                "Operational SLA & workforce performance tracking"
            ],
            domain: "employers.szorzo.com",
            url: "https://employers.szorzo.com/",
            cta: "Launch Employer Portal"
        },
        talent: {
            img: @json(asset('frontend/images/new-ui/portal-talent.png')),
            fit: "cover",
            pad: "0",
            badge: "Talent Acquisition",
            title: "SZORZO Talent Portal",
            desc: "End-to-end talent sourcing, role-based skill assessments, and candidate pipeline management for scaling India GCC teams.",
            bullets: [
                "Pre-vetted engineering, IT & operations talent pool",
                "Role-based skill assessments & screening scorecards",
                "Interview scheduling & seamless onboarding handoff"
            ],
            domain: "talent.szorzo.com",
            url: "https://talent.szorzo.com/",
            cta: "Launch Talent Portal"
        },
        hrtech: {
            img: @json(asset('frontend/images/new-ui/67de1e1967890983.png')),
            fit: "cover",
            pad: "0",
            badge: "HRTech Platform",
            title: "SZORZO HRTech Portal",
            desc: "Next-generation HRMS automation, intelligent payroll processing, statutory compliance, and real-time workforce analytics.",
            bullets: [
                "Digital onboarding, org matrix & self-service HRMS",
                "Automated payroll runs with PF, ESI & TDS compliance",
                "Predictive workforce analytics & shift optimization"
            ],
            domain: "hrtech.szorzo.com",
            url: "https://hrtech.szorzo.com/",
            cta: "Launch HRTech Portal"
        }
    };

    const items = document.querySelectorAll(".portal-nav-item");
    const img = document.getElementById("pd-img");
    const imgWrap = document.getElementById("pd-img-wrap");
    items.forEach((btn) => {
        btn.addEventListener("click", () => {
            const d = PORTALS[btn.getAttribute("data-key")];
            if (!d) return;
            items.forEach((i) => {
                i.classList.remove("is-active");
                i.setAttribute("aria-selected", "false");
            });
            btn.classList.add("is-active");
            btn.setAttribute("aria-selected", "true");
            img.src = d.img;
            img.alt = d.title;
            img.style.objectFit = d.fit;
            imgWrap.style.padding = d.pad;
            document.getElementById("pd-badge").textContent = d.badge;
            document.getElementById("pd-title").textContent = d.title;
            document.getElementById("pd-desc").textContent = d.desc;
            document.getElementById("pd-bullets").innerHTML = d.bullets.map((b) => `<li>${b}</li>`).join("");
            document.getElementById("pd-domain").textContent = d.domain;
            document.getElementById("pd-link").href = d.url;
            document.getElementById("pd-cta-1").textContent = d.cta;
            document.getElementById("pd-cta-2").textContent = d.cta;
        });
    });
})();
</script>
@endpush
