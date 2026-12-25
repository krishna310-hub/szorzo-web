@extends('frontend.includes.master')
@section('title', 'About Us | SZORZO - India\'s Leading GCC Launchpad & AI Partner')
@section('meta_description', 'SZORZO is a global business transformation and engineering services partner, enabling businesses to expand, innovate, and thrive with GCC setup, AI solutions, and market entry in India.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">About <span style="color:var(--primary-brand);">Us</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">About Us</span>
            </nav>
        </div>
    </section>

    <!-- Craft GCC Practices + Mission & Vision -->
    <section class="section">
        <div class="container content-split" style="align-items:start;">
            <div>
                <h2 class="section-title">
                    We Craft Compelling GCC Practices For <span class="accent">Global Brands</span>
                </h2>
                <p style="font-size:20px;font-weight:700;margin-top:18px;margin-bottom:14px;">
                    Let&rsquo;s Build Together. <span style="color:var(--primary-brand);">Multiply Faster.</span>
                </p>
                <p style="font-size:21px;line-height:35px;color:var(--gray);letter-spacing:-0.01em;">
                    SZORZO is a global business transformation and engineering services partner. We set up Global Capability Centers (GCCs), shape market entry and expansion, and deliver technology-led solutions that accelerate growth &mdash; especially in the dynamic Indian market.
                </p>
            </div>

            <div style="display:flex;flex-direction:column;gap:22px;">
                <div class="about-mission-card">
                    <div class="about-mv-head">
                        <div class="about-mv-icon">
                            <img src="{{ asset('frontend/images/new-ui/6bf4b2f2dc6ede14.svg') }}" alt="Our Mission" />
                        </div>
                        <h3>Our Mission</h3>
                    </div>
                    <p class="section-desc">
                        Build a profitable, purpose-driven organization anchored in ethics, transparent governance and social responsibility &mdash; creating sustainable value for customers, employees, partners and the wider community.
                    </p>
                </div>

                <div class="about-vision-card">
                    <div class="about-mv-head">
                        <div class="about-mv-icon">
                            <img src="{{ asset('frontend/images/new-ui/eb0f3a961f5b4fb9.svg') }}" alt="Our Vision" />
                        </div>
                        <h3>Our Vision</h3>
                    </div>
                    <p style="font-size:16px;line-height:26px;color:rgba(255,255,255,0.92);">
                        Be the trusted global partner for business transformation &mdash; building resilient, forward-thinking technology and engineering models that create lasting value and set new standards of excellence.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Impact In Numbers -->
    <section class="section impact-numbers-section">
        <div class="container impact-numbers-grid">
            <div>
                <span class="section-badge section-badge--white">Our Impact In Numbers</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Building Brands <span class="accent">Forever</span>
                </h2>

                <div class="metrics-3x3">
                    <div class="metric-cell">
                        <div class="metric-cell__val">25+</div>
                        <div class="metric-cell__label">Years in consulting</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">&#8377;200 Cr</div>
                        <div class="metric-cell__label">Transaction value</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">20</div>
                        <div class="metric-cell__label">Years in HRO services</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">100+</div>
                        <div class="metric-cell__label">Customers trust us</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">40+</div>
                        <div class="metric-cell__label">Industries covered</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">9</div>
                        <div class="metric-cell__label">CoEs established globally</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">500+</div>
                        <div class="metric-cell__label">Talent hired, trained &amp; deployed</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">50+</div>
                        <div class="metric-cell__label">RPO projects delivered</div>
                    </div>
                    <div class="metric-cell">
                        <div class="metric-cell__val">70+</div>
                        <div class="metric-cell__label">Awards for global delivery</div>
                    </div>
                </div>
            </div>

            <div style="text-align:center;">
                <img src="{{ asset('frontend/images/new-ui/723191f2036598eb.png') }}" alt="SZORZO Global Network" style="max-width:440px;width:100%;margin:0 auto;" />
            </div>
        </div>
    </section>

    <!-- Logo Concept & Symbolism: Why The Rhino? -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge">Logo Concept &amp; Symbolism</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        Why The <span class="accent">Rhino</span>?
                    </h2>
                </div>
                <p class="section-desc" style="max-width:480px;">
                    The SZORZO Rhino Logo Represents Strength, Resilience, Focus, And Boldness&mdash;Reflecting Our Purposeful Approach, Powerful Vision, And Commitment To Lasting Impact.
                </p>
            </div>

            <div class="rhino-showcase">
                <div class="rhino-points">
                    <div class="rhino-point">
                        <div class="rhino-point__head">
                            <span class="rhino-point__num">01</span>
                            <span class="rhino-point__bolt"><img src="{{ asset('frontend/images/new-ui/d94465f66ecdec16.svg') }}" alt="" /></span>
                        </div>
                        <h3>Strength &amp; Reliability</h3>
                        <p>A dependable force our clients and partners can count on.</p>
                    </div>

                    <div class="rhino-point">
                        <div class="rhino-point__head">
                            <span class="rhino-point__num">03</span>
                            <span class="rhino-point__bolt"><img src="{{ asset('frontend/images/new-ui/d94465f66ecdec16.svg') }}" alt="" /></span>
                        </div>
                        <h3>Focused Momentum</h3>
                        <p>Deliberate and results-driven &mdash; we charge ahead with clarity.</p>
                    </div>
                </div>

                <div class="rhino-center-ring rhino-center-ring--logo">
                    <img src="{{ asset('frontend/images/new-ui/582ca625e6d6e95c.png') }}" alt="SZORZO Rhino Logo" />
                </div>

                <div class="rhino-points">
                    <div class="rhino-point">
                        <div class="rhino-point__head">
                            <span class="rhino-point__num">02</span>
                            <span class="rhino-point__bolt"><img src="{{ asset('frontend/images/new-ui/d94465f66ecdec16.svg') }}" alt="" /></span>
                        </div>
                        <h3>Resilience</h3>
                        <p>Thick-skinned against market shifts, pressure and competition.</p>
                    </div>

                    <div class="rhino-point">
                        <div class="rhino-point__head">
                            <span class="rhino-point__num">04</span>
                            <span class="rhino-point__bolt"><img src="{{ asset('frontend/images/new-ui/d94465f66ecdec16.svg') }}" alt="" /></span>
                        </div>
                        <h3>Bold Identity</h3>
                        <p>Confident and unconventional in a sea of predictable brands.</p>
                    </div>
                </div>
            </div>

            <div class="rhino-quote-row">
                <span class="rhino-quote-line"></span>
                <div class="rhino-quote-text">
                    &ldquo;Strength In <span class="accent">Motion</span>. Vision With <span class="accent">Impact</span>&rdquo;
                </div>
                <span class="rhino-quote-line"></span>
            </div>
        </div>
    </section>

    <!-- Industries We Serve -->
    <section id="industries" class="section" style="padding-top:16px;">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-badge">Our Industries</span>
                    <h2 class="section-title" style="margin-top:16px;">
                        <span class="accent">Industries</span> We Serve
                    </h2>
                </div>
                <a href="{{ route('contact') }}" class="btn-pill btn-pill--angled">
                    <span class="btn-pill__text-wrap">
                        <span class="btn-pill__text btn-pill__text--default">View All</span>
                        <span class="btn-pill__text btn-pill__text--hover">View All</span>
                    </span>
                    <span class="btn-pill__arrow">
                        <img src="{{ asset('frontend/images/new-ui/987ce8b099e62fbc.svg') }}" alt="" />
                    </span>
                </a>
            </div>

            <div class="industries-grid-32">
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/computer-headset-settings.gif') }}" alt="IT &amp; BPM" /></div>
                    <h3>IT &amp; BPM</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/helpdesk.gif') }}" alt="Services" /></div>
                    <h3>Services</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/infrastructure.gif') }}" alt="Infrastructure" /></div>
                    <h3>Infrastructure</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/car.gif') }}" alt="Automobiles" /></div>
                    <h3>Automobiles</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/factory.gif') }}" alt="Manufacturing" /></div>
                    <h3>Manufacturing</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/bank.gif') }}" alt="Banking" /></div>
                    <h3>Banking</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/health-checkup.gif') }}" alt="Healthcare" /></div>
                    <h3>Healthcare</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/book-airplane.gif') }}" alt="Aviation" /></div>
                    <h3>Aviation</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/pill.gif') }}" alt="Pharmaceuticals" /></div>
                    <h3>Pharmaceuticals</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/ecg-monitor.gif') }}" alt="Medical Devices" /></div>
                    <h3>Medical Devices</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/shopping-cart.gif') }}" alt="FMCG" /></div>
                    <h3>FMCG</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/music.gif') }}" alt="Media &amp; Entertainment" /></div>
                    <h3>Media &amp; Entertainment</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/e-com.gif') }}" alt="E-Commerce" /></div>
                    <h3>E-Commerce</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/wallet.gif') }}" alt="Financial Services" /></div>
                    <h3>Financial Services</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/graduation-cap.gif') }}" alt="Education &amp; Training" /></div>
                    <h3>Education &amp; Training</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/tank.gif') }}" alt="Defence Manufacturing" /></div>
                    <h3>Defence Manufacturing</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/uranus.gif') }}" alt="Science &amp; Technology" /></div>
                    <h3>Science &amp; Technology</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/renewable-energy.gif') }}" alt="Renewable Energy" /></div>
                    <h3>Renewable Energy</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/gear-wrench.gif') }}" alt="Auto Components" /></div>
                    <h3>Auto Components</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/digger.gif') }}" alt="Metals &amp; Mining" /></div>
                    <h3>Metals &amp; Mining</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/oil-pump.gif') }}" alt="Oil &amp; Gas" /></div>
                    <h3>Oil &amp; Gas</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/profile.gif') }}" alt="Consumer Durables" /></div>
                    <h3>Consumer Durables</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/msme.gif') }}" alt="MSME" /></div>
                    <h3>MSME</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/ring.gif') }}" alt="Gems &amp; Jewellery" /></div>
                    <h3>Gems &amp; Jewellery</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/power-lines.gif') }}" alt="Power" /></div>
                    <h3>Power</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/growing-seed.gif') }}" alt="Agriculture &amp; Allied Industries" /></div>
                    <h3>Agriculture &amp; Allied Industries</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/location.gif') }}" alt="Real Estate" /></div>
                    <h3>Real Estate</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/protection.gif') }}" alt="Insurance" /></div>
                    <h3>Insurance</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/piston.gif') }}" alt="Engineering &amp; Capital Goods" /></div>
                    <h3>Engineering &amp; Capital Goods</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/incubator.gif') }}" alt="Biotechnology" /></div>
                    <h3>Biotechnology</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/cheque.gif') }}" alt="Retail" /></div>
                    <h3>Retail</h3>
                </div>
                <div class="industry-box">
                    <div class="icon-box"><img src="{{ asset('frontend/images/new-ui/industries/chip.gif') }}" alt="Electronics System Design &amp; Manufacturing" /></div>
                    <h3>Electronics System Design &amp; Manufacturing</h3>
                </div>
            </div>
        </div>
    </section>
@endsection
