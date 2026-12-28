@extends('frontend.includes.master')
@section('title', 'SZORZO India\'s #1 GCC Launchpad | Global AI Partner')
@section('meta_description', 'SZORZO is India\'s leading GCC launchpad and global business transformation partner specializing in GCC setup, AI solutions, engineering services, market expansion, talent consolidation, and technology-driven business growth.')

@section('content')
    <!-- Hero Section -->
    <section class="hero-home">
        <div class="hero-home__bg">
            <img src="{{ asset('frontend/images/new-ui/c6a217acd72c2e16.png') }}" alt="" />
        </div>

        <div class="container hero-home__content">
            <div class="hero-home__left">
                <div class="welcome-pill">
                    <span>Welcome to SZORZO</span>
                    <img src="{{ asset('frontend/images/new-ui/582ca625e6d6e95c.png') }}" alt="" />
                </div>
                <h1 class="hero-home__title">
                    WE HELP IN SETTING UP YOUR <span class="accent">GCC</span><br />
                    IN <span class="accent">INDIA</span>
                </h1>
                <p class="hero-home__desc">
                    From Establishing Businesses to Driving Digital Transformation and Operational Excellence, We Empower Global Enterprises to scale, evolve, and succeed at every stage of their growth journey.
                </p>
            </div>

            <div class="hero-home__visual">
                <img src="{{ asset('frontend/images/new-ui/330f0f23e5b95076.png') }}" alt="SZORZO Cyber Rhino" class="hero-home__rhyno" />
                <div class="hero-home__tags">
                    <span class="hero-tag">Build to Scale</span>
                    <span class="hero-tag">Structured to Exit</span>
                    <span class="hero-tag">Engineered to Grow</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Home About Section -->
    <section class="home-about">
        <div class="container">
            <span class="section-badge">About Us</span>
            <h2 class="home-about__statement" style="margin-bottom:0;">
                <span class="accent">SZORZO</span> Is A Global Business Transformation And Engineering Services Partner, Enabling Businesses To Expand, Innovate, And Thrive Particularly In The Dynamic Indian Market.
            </h2>
        </div>
    </section>

    <!-- Our Impact Section -->
    <section class="impact-v2">
        <svg class="impact-v2__skyline-top" viewBox="0 0 520 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M40 40 C160 10, 290 20, 410 65" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4"/>
            <path d="M120 75 C230 30, 340 35, 450 85" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4"/>
            <rect x="290" y="130" width="42" height="90" fill="#cbd5e1"/><rect x="342" y="100" width="52" height="120" fill="#94a3b8"/>
            <rect x="404" y="118" width="46" height="102" fill="#cbd5e1"/><rect x="460" y="90" width="54" height="130" fill="#64748b"/>
        </svg>
        <div class="container" style="position:relative;z-index:2;">
            <div class="impact-v2__head">
                <div>
                    <div class="impact-v2__badge-row">
                        <span class="section-badge section-badge--white" style="border:1px solid #fecaca;">Our Impact</span>
                        <span class="impact-v2__badge-line"></span>
                    </div>
                    <h2 class="impact-v2__title">
                        Let&rsquo;s Build Together.<br />
                        <span class="accent">Stronger GCCs. A Smarter India.</span>
                    </h2>
                </div>
                <p class="impact-v2__lead">
                    Enabling global organizations to set up and scale Global Capability Centers (GCCs) in India with the right talent, technology and trusted partnership.
                </p>
            </div>

            <div class="impact-v2__grid">
                <!-- Card 1: Red -->
                <div class="iv2-card iv2-card--red">
                    <img src="{{ asset('frontend/images/new-ui/2671f947fd86f0c7.png') }}" alt="" class="iv2-card__bg-img" />
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <h3 class="iv2-card__title">Build High-Performance GCC Teams</h3>
                    </div>
                    <div class="iv2-inset" style="position:relative;z-index:2;">
                        <div class="iv2-num">7000+</div>
                        <div style="font-size:17px;font-weight:800;margin-top:4px;">Man Days</div>
                        <p class="iv2-sub" style="margin-top:4px;">Ready to fuel your GCC journey</p>
                    </div>
                </div>

                <!-- Card 2: White -->
                <div class="iv2-card iv2-card--white">
                    <svg class="iv2-card__wm" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="18" y="74" width="14" height="32" rx="3" fill="#94a3b8"/>
                        <rect x="40" y="56" width="14" height="50" rx="3" fill="#94a3b8"/>
                        <rect x="62" y="40" width="14" height="66" rx="3" fill="#94a3b8"/>
                        <rect x="84" y="22" width="14" height="84" rx="3" fill="#94a3b8"/>
                        <path d="M16 64 L52 38 L76 44 L104 12" stroke="#64748b" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                        </div>
                        <h3 class="iv2-card__title">Enable Operational Excellence</h3>
                    </div>
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-num">97%</div>
                        <div class="iv2-divider"></div>
                        <p class="iv2-sub">Delivery Excellence across GCC initiatives</p>
                    </div>
                </div>

                <!-- Card 3: White -->
                <div class="iv2-card iv2-card--white">
                    <svg class="iv2-card__wm" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity:0.22;" aria-hidden="true">
                        <path d="M54 12 L68 18 L74 34 L94 42 L88 60 L72 72 L64 98 L54 110 L44 90 L38 68 L24 54 L34 38 L46 28 Z" fill="#fca5a5"/>
                        <circle cx="88" cy="48" r="7" fill="#dc2626"/>
                    </svg>
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                        </div>
                        <h3 class="iv2-card__title">Scale Your GCC in India</h3>
                    </div>
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-num">5+</div>
                        <div class="iv2-divider"></div>
                        <p class="iv2-sub">Global Enterprises Trust Us</p>
                    </div>
                </div>

                <!-- Card 4: Navy -->
                <div class="iv2-card iv2-card--navy">
                    <img src="{{ asset('frontend/images/new-ui/55c2a2d01118fa59.png') }}" alt="" class="iv2-card__globe" />
                    <div style="position:relative;z-index:2;">
                        <div class="iv2-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z"/>
                            </svg>
                        </div>
                        <h3 class="iv2-card__title">Your Strategic GCC Partner</h3>
                    </div>
                    <div style="position:relative;z-index:2;">
                        <div style="display:flex;align-items:center;gap:14px;">
                            <div style="font-size:16px;font-weight:700;line-height:22px;">Across<br />Industries</div>
                            <span class="iv2-num" style="line-height:1;">5+</span>
                        </div>
                        <div class="iv2-divider" style="width:100%;height:1.5px;opacity:0.75;"></div>
                        <p class="iv2-sub" style="font-size:13.5px;">Tech | BFSI | Automotive | Aerospace<br />Telecom | Manufacturing &amp; More</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Feature Strip -->
            <div class="impact-v2__strip">
                <div class="iv2-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>
                    <span>Faster<br />Time-to-Value</span>
                </div>
                <div class="iv2-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/></svg>
                    <span>Scalable<br />Talent Strategy</span>
                </div>
                <div class="iv2-strip-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Trusted &amp; Compliant<br />Operations</span>
                </div>
                <div class="iv2-strip-item" style="border-right:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                    <span>Sustainable<br />Business Growth</span>
                </div>
                <svg viewBox="0 0 180 56" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:50px;opacity:0.45;" aria-hidden="true">
                    <path d="M10 54 V34 H22 V24 H34 V54 M44 54 V28 H62 V54 M74 54 V36 C74 22 96 22 96 36 V54 M108 54 V24 L120 14 L132 24 V54 M142 54 V32 H166 V54" fill="#94a3b8"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Our Services Section -->
    <section class="section section--soft">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge section-badge--white">Our Services</span>
                    <h2 class="section-title" style="margin-top:16px; max-width:754px;">
                        <span class="accent">Take A Brief</span> Look At Some Of The Services We Offer
                    </h2>
                </div>
                <a href="{{ route('enterprice.formation') }}" class="btn-pill btn-pill--angled">
                    <span class="btn-pill__text-wrap">
                        <span class="btn-pill__text btn-pill__text--default">View All</span>
                        <span class="btn-pill__text btn-pill__text--hover">View All</span>
                    </span>
                    <span class="btn-pill__arrow">
                        <img src="{{ asset('frontend/images/new-ui/987ce8b099e62fbc.svg') }}" alt="" />
                    </span>
                </a>
            </div>

            <div class="services-grid-3">
                <article class="service-card">
                    <div class="service-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/d9d7a429a7215d8b.svg') }}" alt="GCC Services" />
                    </div>
                    <h3 class="service-card__title">GCC Services</h3>
                    <div class="service-card__line"></div>
                    <p class="service-card__desc">
                        Establish and grow your Global Capability Center in India with strategic guidance, operational excellence, talent acquisition, and technology-driven solutions.
                    </p>
                    <a href="{{ route('enterprice.formation') }}" class="service-card__link">
                        <span>Learn More</span>
                        <img src="{{ asset('frontend/images/new-ui/48a25a3b9461b1da.svg') }}" alt="" style="width:20px;height:20px;" />
                    </a>
                    <img src="{{ asset('frontend/images/new-ui/cb2b174e59bdc26a.png') }}" alt="" class="service-card__watermark" />
                </article>

                <article class="service-card">
                    <div class="service-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/40141ae4609f21e6.svg') }}" alt="IT Services" />
                    </div>
                    <h3 class="service-card__title">IT Services</h3>
                    <div class="service-card__line"></div>
                    <p class="service-card__desc">
                        Custom technology solutions designed to modernize your business, streamline operations, enhance efficiency, and accelerate digital transformation for sustainable growth.
                    </p>
                    <a href="{{ route('it.infrastructure') }}" class="service-card__link">
                        <span>Learn More</span>
                        <img src="{{ asset('frontend/images/new-ui/48a25a3b9461b1da.svg') }}" alt="" style="width:20px;height:20px;" />
                    </a>
                    <img src="{{ asset('frontend/images/new-ui/c0f907bf0a89496d.png') }}" alt="" class="service-card__watermark" />
                </article>

                <article class="service-card">
                    <div class="service-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/d1ee6c4d8a0f8144.svg') }}" alt="Telecom Services" />
                    </div>
                    <h3 class="service-card__title">Telecom Services</h3>
                    <div class="service-card__line"></div>
                    <p class="service-card__desc">
                        We provide comprehensive telecom engineering solutions, network infrastructure management, and reliable support services to improve connectivity &amp; business performance.
                    </p>
                    <a href="{{ route('telecom.services') }}" class="service-card__link">
                        <span>Learn More</span>
                        <img src="{{ asset('frontend/images/new-ui/48a25a3b9461b1da.svg') }}" alt="" style="width:20px;height:20px;" />
                    </a>
                    <img src="{{ asset('frontend/images/new-ui/636536c8ae390752.png') }}" alt="" class="service-card__watermark" />
                </article>
            </div>
        </div>
    </section>

    <!-- Global Partner Section -->
    <section class="section">
        <div class="container partner-grid">
            <div class="partner-left">
                <span class="section-badge">Global Partner</span>
                <h2 class="section-title" style="margin-top:16px;">
                    <span class="accent">We Inspire</span> The World By Taking Action
                </h2>
                <p class="section-desc">
                    SZORZO is a global digital transformation and engineering services partner, empowering businesses to expand their global presence, embrace innovation, and achieve sustainable growth. With a strong focus on the dynamic Indian market, we help organizations navigate business expansion, establish Global Capability Centers (GCCs), develop effective talent strategies, and leverage technology-driven solutions to accelerate their business success.
                </p>
                <img src="{{ asset('frontend/images/new-ui/d1b10a7cf95a5f34.png') }}" alt="" style="margin-top:32px;opacity:0.06;max-width:260px;" />
            </div>

            <div class="partner-cards">
                <div class="partner-card">
                    <div class="partner-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/9ce8ddc88eabc155.png') }}" alt="Our Scope" />
                    </div>
                    <div>
                        <h3 class="partner-card__title">Our Scope</h3>
                        <div class="partner-card__line"></div>
                        <p class="section-desc">
                            SZORZO is a global digital transformation and engineering services partner, enabling businesses to expand, innovate, and thrive in the Indian market through GCC setup, market entry, talent strategy and technology solutions.
                        </p>
                    </div>
                </div>

                <div class="partner-card">
                    <div class="partner-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/ec2714a88a2d748a.png') }}" alt="Vision" />
                    </div>
                    <div>
                        <h3 class="partner-card__title">Vision</h3>
                        <div class="partner-card__line" style="width:35px;"></div>
                        <p class="section-desc">
                            We aspire to be a trusted global digital transformation partner, recognized for building resilient and forward-thinking Technology &amp; Engineering Services models that empower business transformation.
                        </p>
                    </div>
                </div>

                <div class="partner-card">
                    <div class="partner-card__icon">
                        <img src="{{ asset('frontend/images/new-ui/a9f5bd44723a673c.png') }}" alt="Mission" />
                    </div>
                    <div>
                        <h3 class="partner-card__title">Mission</h3>
                        <div class="partner-card__line"></div>
                        <p class="section-desc">
                            Our mission is to build a profitable and purpose-driven organization anchored in strong ethics, transparent governance, and social responsibility, delivering sustainable value to all our stakeholders.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section section--soft">
        <div class="container why-grid">
            <div>
                <span class="section-badge section-badge--white">Why Choose Us?</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Why Choose <span class="accent">SZORZO</span> Technologies?
                </h2>

                <div class="why-cards">
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/484c0435b2cc949d.png') }}" alt="Truly Global, Deeply Local" />
                        <h3>Truly Global, Deeply Local</h3>
                    </div>
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/f88c08fff12e309c.png') }}" alt="Compliance Across Jurisdictions" />
                        <h3>Compliance Across Jurisdictions</h3>
                    </div>
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/459e7819f9635553.png') }}" alt="Aligned with Your Growth Plans" />
                        <h3>Aligned with Your Growth Plans</h3>
                    </div>
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/c9ffccee0ddf138f.png') }}" alt="Global, Multilingual Expertise" />
                        <h3>Global, Multilingual Expertise</h3>
                    </div>
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/5ef5db66d249abdb.png') }}" alt="Proven Track Record" />
                        <h3>Proven Track Record</h3>
                    </div>
                    <div class="why-card">
                        <img src="{{ asset('frontend/images/new-ui/dc91adb0ddff3e63.png') }}" alt="Seamless Global Collaboration" />
                        <h3>Seamless Global Collaboration</h3>
                    </div>
                </div>
            </div>

            <div class="why-copy">
                <p class="section-desc">
                    We provide comprehensive, end-to-end GCC advisory services to global companies looking to establish, acquire, expand, or transform their Global Capability Centers (GCCs) in India and other strategic global locations. Our approach combines strategic insights, operational expertise, legal guidance, and financial advisory to help organizations make informed decisions and navigate every stage of their GCC journey.
                </p>
                <p class="section-desc">
                    From identifying the right market opportunities and evaluating business potential to developing expansion strategies, structuring operations, and managing acquisitions, we provide tailored solutions aligned with your business objectives. Our team supports organizations through location assessment, business setup, regulatory compliance, financial planning, talent strategy, and operational optimization.
                </p>
                <p class="section-desc">
                    We also provide dedicated support throughout the transaction lifecycle, including due diligence, mergers and acquisitions, integration planning, and post-merger integration. By bringing together the right expertise and resources, we help businesses minimize risks, simplify complex processes, optimize investments, and accelerate their market entry.
                </p>
            </div>
        </div>
    </section>
@endsection
