@extends('frontend.includes.master')
@section('title', 'Telecom Services | SZORZO - Connectivity & Network Solutions')
@section('meta_description', 'Explore comprehensive telecom engineering, infrastructure management, and next-generation connectivity solutions powered by SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Telecom <span style="color:var(--primary-brand);">Services</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Telecom Services</span>
            </nav>
        </div>
    </section>

    <!-- Operations & Infrastructure Offerings -->
    <section class="section">
        <div class="container">
            <div style="margin-bottom:44px;">
                <span class="section-badge">Global Technology Services Partner</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Operations &amp; <span class="accent">Infrastructure Offerings</span>
                </h2>
                <p class="section-desc" style="margin-top:18px;max-width:100%;">
                    We deliver end-to-end IT and network solutions for global customers, spanning network design and engineering, wireless deployments, telco data centers, and end-to-end provisioning and change management.
                </p>
            </div>

            <div class="feature-grid-3" style="margin-bottom:64px;">
                <div class="info-card">
                    <div class="info-card__num">01</div>
                    <h3>Infrastructure</h3>
                    <p>Network Design and Engineering, Wireless network deployment, Telco Data Centers, provisioning and change management.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">02</div>
                    <h3>Network Monitoring</h3>
                    <p>Autonomous Networks, Network Monitoring, Anomaly Detection, Proactive and Predictive Monitoring.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">03</div>
                    <h3>Security Services</h3>
                    <p>Threat Detection and response, AI-based threat intelligence categorization, Managed SOC services with threat intelligence integration.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">04</div>
                    <h3>L1, L2 and L3 Support</h3>
                    <p>Cognitive NOC support, Manage NOC/SOC and build AIOps support system which is essential to run operations.</p>
                </div>
                <div class="info-card">
                    <div class="info-card__num">05</div>
                    <h3>IT Modernization</h3>
                    <p>BSS/OSS transformation, Automation and DevOps, Advanced Data Analytics and AI Integration, Hybrid and Edge Computing Solutions.</p>
                </div>
            </div>

            <!-- Network Planning Services -->
            <div style="margin-bottom:36px;">
                <span class="section-badge">Future-Ready Digital Infrastructure</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Network <span class="accent">Planning Services</span>
                </h2>
                <p class="section-desc" style="margin-top:14px;max-width:100%;">
                    SZORZO delivers strategic network planning services, optimizing architecture, capacity, performance, scalability, resilience, and cost-efficiency.
                </p>
            </div>

            <div class="feature-grid-2">
                <div class="info-card info-card--soft">
                    <h3>AI-Driven Network Planning</h3>
                    <ul class="bullet-list">
                        <li>AI-enabled capacity planning and traffic prediction</li>
                        <li>Zero-touch network provisioning</li>
                    </ul>
                </div>
                <div class="info-card info-card--soft">
                    <h3>Organizational Structure Analysis</h3>
                    <ul class="bullet-list">
                        <li>Refarming spectrum from LTE to 5G</li>
                        <li>End-to-end migration planning</li>
                        <li>Infrastructure consolidation and greenfield design</li>
                    </ul>
                </div>
                <div class="info-card info-card--soft">
                    <h3>Site Acquisition &amp; Regulatory Compliance</h3>
                    <ul class="bullet-list">
                        <li>Site candidate evaluation, acquisition and permitting</li>
                        <li>RF exposure and compliance assessments</li>
                        <li>As-built documentation aligned with TIMS or CSP databases</li>
                    </ul>
                </div>
                <div class="info-card info-card--soft">
                    <h3>Energy-Efficient Network Design</h3>
                    <ul class="bullet-list">
                        <li>Cell switch-off strategies and load-aware coverage</li>
                        <li>Green RAN principles &amp; RAN sharing for lower carbon footprint</li>
                        <li>Energy KPIs tracked post-deployment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Network Assurance, SON, Security & 5G -->
    <section class="section section--soft">
        <div class="container">
            <div style="margin-bottom:36px;">
                <span class="section-badge section-badge--white">Wireless Network Excellence</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Network Assurance &amp; <span class="accent">5G Deployment</span>
                </h2>
                <p class="section-desc" style="margin-top:14px;max-width:100%;">
                    Delivering proactive wireless network assurance and performance optimization through real-time monitoring, analytics, fault management, and continuous quality improvement.
                </p>
            </div>

            <div class="feature-grid-3">
                <div class="info-card">
                    <h3>NOC Support for Wireless Networks</h3>
                    <ul class="bullet-list">
                        <li>Ensure network uptime, performance, and reliability</li>
                        <li>Multi-vendor capabilities for structured T1, T2 and T3 support</li>
                        <li>Set SLAs and ensure 100% compliance</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>RF Performance Optimization Support</h3>
                    <ul class="bullet-list">
                        <li>Pre- and post-launch optimization (drive-based &amp; drive-less)</li>
                        <li>Multi-vendor parameter tuning &amp; benchmarking analysis</li>
                        <li>Special Event Optimization and Support</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Fault Diagnosis &amp; Troubleshooting</h3>
                    <ul class="bullet-list">
                        <li>Fault trace from syslog.log, app.log and alarm logs</li>
                        <li>RRC, RACH, S1/X2/XN, handover &amp; E-RAB/QoS log collection</li>
                        <li>Field HW troubleshooting &amp; vendor SW bug coordination</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Self-Optimizing Network (SON)</h3>
                    <p>Performance optimization through SON, Adaptive Load Balancing, Inter-RAT &amp; Inter-Frequency Optimization, Traffic Steering to avoid cell congestion, and Zero-touch provisioning.</p>
                </div>

                <div class="info-card">
                    <h3>Security, Config &amp; Change Management</h3>
                    <ul class="bullet-list">
                        <li>Security patch implementation &amp; user access/role management</li>
                        <li>eNB/gNB parameter configuration &amp; feature activation testing</li>
                        <li>Regulatory compliance checks &amp; BTS integration/commissioning</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Cloud-Native RAN &amp; 5G Infra</h3>
                    <ul class="bullet-list">
                        <li>5G RAN Deployment &amp; Optimization</li>
                        <li>RAN Audits &amp; Optimization</li>
                        <li>5G Core (SA/NSA) &amp; CNF Operations</li>
                        <li>QoS &amp; Slice Validation</li>
                    </ul>
                </div>
            </div>

            <div class="cta-banner" style="margin-top:64px;">
                <div>
                    <h2>Modernize Your Telecom Network</h2>
                    <p>Partner with SZORZO for network assurance, 5G rollout, RF performance, and security &amp; compliance management.</p>
                </div>
                <a href="{{ route('contact', ['service' => 'Telecom Services']) }}" class="btn-pill">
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
