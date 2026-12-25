@php
    $gccMenu = [
        ['title' => 'Enterprise Formation', 'desc' => 'End-to-end India GCC setup & legal entity formation', 'route' => 'enterprice.formation'],
        ['title' => 'Enterprise Digitalization', 'desc' => 'AI-led transformation & modern cloud architecture', 'route' => 'enterprise.digitalization'],
        ['title' => 'Marketing As A Service (MaaS)', 'desc' => 'Full-funnel B2B & brand growth engines', 'route' => 'marketing.service'],
        ['title' => 'Organization Capacity Assessment', 'desc' => 'Workforce readiness, gap analysis & scaling plans', 'route' => 'org.capacity.ass'],
        ['title' => 'Enterprise Learning Solutions', 'desc' => 'Role-based upskilling & leadership academies', 'route' => 'enterprise.learning.solution'],
        ['title' => 'Operation & Infrastructure Offerings', 'desc' => 'HR, payroll, workspace & operational backbone', 'route' => 'opt.infra.off'],
        ['title' => 'Merger And Acquisition Services', 'desc' => 'Due diligence, integration & M&A execution', 'route' => 'strategic.advisory'],
    ];

    $itMenu = [
        ['title' => 'Data Center - Design, Built & Maintain', 'desc' => 'Turnkey tier-ready data center engineering', 'route' => 'data.center.design'],
        ['title' => 'IT Infrastructure Services', 'desc' => 'Resilient enterprise networks, cloud & endpoints', 'route' => 'it.infrastructure'],
        ['title' => 'Data Center - Managed Services', 'desc' => '24/7 NOC monitoring, SLA uptime & optimization', 'route' => 'data.center.managed.service'],
        ['title' => 'Cyber Security Services', 'desc' => 'Zero-trust defense, SOC & threat intelligence', 'route' => 'cyber.security'],
        ['title' => 'Certification & Compliance', 'desc' => 'ISO, SOC2, GDPR & regulatory readiness', 'route' => 'certificate.compliance'],
        ['title' => 'Hardware + Software Integration', 'desc' => 'Seamless OEM systems & enterprise stack delivery', 'route' => 'hardware.software'],
    ];

    $isGccActive = request()->routeIs(
        'enterprice.formation',
        'enterprise.digitalization',
        'marketing.service',
        'org.capacity.ass',
        'enterprise.learning.solution',
        'opt.infra.off',
        'strategic.advisory',
        'target.identification.evaluation',
        'due.diligence',
        'valuation.deal.structuring',
        'negotiation.deal.execution',
        'post.merger.integration'
    );

    $isItActive = request()->routeIs(
        'data.center.design',
        'it.infrastructure',
        'data.center.managed.service',
        'cyber.security',
        'certificate.compliance',
        'hardware.software'
    );

    $activeArrow = asset('frontend/images/new-ui/9305af19d143fdb4.svg');
    $defaultArrow = asset('frontend/images/new-ui/36750f555a735a94.svg');
@endphp

<header id="site-header" class="site-header">
    <nav class="main-nav" aria-label="Primary Navigation">
        <div class="container main-nav__inner">
            <a href="{{ route('index') }}" class="brand-logo" aria-label="SZORZO Home">
                <img src="{{ asset('frontend/images/new-ui/43394dd25ddfabc3.png') }}" alt="SZORZO" />
            </a>

            <div class="nav-menu">
                <a href="{{ route('index') }}" class="nav-link {{ request()->routeIs('index') ? 'is-active' : '' }}">Home</a>

                <div class="nav-item-has-mega" data-mega="gcc">
                    <a href="{{ route('enterprice.formation') }}" class="nav-link {{ $isGccActive ? 'is-active' : '' }}">
                        <span>GCC Services</span>
                        <img src="{{ asset('frontend/images/new-ui/982478a1e824c48f.svg') }}" alt="" class="nav-link__chevron" />
                    </a>
                    <div class="mega-menu" role="region" aria-label="GCC Services Mega Menu">
                        <div class="mega-menu__grid">
                            <div>
                                <div class="mega-menu__col-title">GCC &amp; Enterprise Offerings</div>
                                <div class="mega-menu__list">
                                    @foreach($gccMenu as $item)
                                        @php($itemActive = request()->routeIs($item['route']))
                                        <a href="{{ route($item['route']) }}" class="mega-menu__item {{ $itemActive ? 'is-active' : '' }}">
                                            <img src="{{ $itemActive ? $activeArrow : $defaultArrow }}" alt="" class="mega-menu__arrow" />
                                            <div>
                                                <div class="mega-menu__item-title">{{ $item['title'] }}</div>
                                                <div class="mega-menu__item-desc">{{ $item['desc'] }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mega-menu__promo">
                                <div>
                                    <span class="mega-menu__promo-badge">India GCC Hub</span>
                                    <h4>Build to Scale. Structured to Exit.</h4>
                                    <p>Launch and scale your Global Capability Center in India with legal, talent, digital, and operational excellence.</p>
                                </div>
                                <a href="{{ route('enterprice.formation') }}" class="mega-menu__promo-link">
                                    Explore GCC Services &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-item-has-mega" data-mega="it">
                    <a href="{{ route('it.infrastructure') }}" class="nav-link {{ $isItActive ? 'is-active' : '' }}">
                        <span>IT Services</span>
                        <img src="{{ asset('frontend/images/new-ui/982478a1e824c48f.svg') }}" alt="" class="nav-link__chevron" />
                    </a>
                    <div class="mega-menu" role="region" aria-label="IT Services Mega Menu">
                        <div class="mega-menu__grid">
                            <div>
                                <div class="mega-menu__col-title">Technology &amp; Infrastructure</div>
                                <div class="mega-menu__list">
                                    @foreach($itMenu as $item)
                                        @php($itemActive = request()->routeIs($item['route']))
                                        <a href="{{ route($item['route']) }}" class="mega-menu__item {{ $itemActive ? 'is-active' : '' }}">
                                            <img src="{{ $itemActive ? $activeArrow : $defaultArrow }}" alt="" class="mega-menu__arrow" />
                                            <div>
                                                <div class="mega-menu__item-title">{{ $item['title'] }}</div>
                                                <div class="mega-menu__item-desc">{{ $item['desc'] }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mega-menu__promo">
                                <div>
                                    <span class="mega-menu__promo-badge">Enterprise IT</span>
                                    <h4>Resilient Infrastructure &amp; Zero-Trust Security</h4>
                                    <p>From turnkey data centers to 24/7 managed operations, compliance, and hardware-software integration.</p>
                                </div>
                                <a href="{{ route('it.infrastructure') }}" class="mega-menu__promo-link">
                                    Explore IT Services &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('szorzo.ai') }}" class="nav-link {{ request()->routeIs('szorzo.ai') ? 'is-active' : '' }}">Szorzo AI</a>
                <a href="{{ route('products') }}" class="nav-link {{ request()->routeIs('products') ? 'is-active' : '' }}">Products</a>
                <a href="{{ route('telecom.services') }}" class="nav-link {{ request()->routeIs('telecom.services') ? 'is-active' : '' }}">Telecom Services</a>
                <a href="{{ route('about.us') }}" class="nav-link {{ request()->routeIs('about.us') ? 'is-active' : '' }}">About Us</a>
            </div>

            <a href="{{ route('contact') }}" class="btn-pill main-nav__cta">
                <span class="btn-pill__text-wrap">
                    <span class="btn-pill__text btn-pill__text--default">Get in Touch</span>
                    <span class="btn-pill__text btn-pill__text--hover">Get in Touch</span>
                </span>
                <span class="btn-pill__arrow">
                    <img src="{{ asset('frontend/images/new-ui/bc6a03eea5290efa.svg') }}" alt="" />
                </span>
            </a>

            <button type="button" class="mobile-toggle" id="mobile-menu-open" aria-label="Open menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </nav>

    <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
        <div class="mobile-drawer__head">
            <a href="{{ route('index') }}" class="brand-logo">
                <img src="{{ asset('frontend/images/new-ui/43394dd25ddfabc3.png') }}" alt="SZORZO" />
            </a>
            <button type="button" class="mobile-drawer__close" id="mobile-menu-close" aria-label="Close menu">&times;</button>
        </div>
        <div class="mobile-nav-list">
            <a href="{{ route('index') }}" class="mobile-nav-link {{ request()->routeIs('index') ? 'is-active' : '' }}">Home</a>
            <div>
                <button type="button" class="mobile-nav-link" data-accordion="gcc" style="width:100%;border:none;cursor:pointer;font-family:inherit;">
                    <span>GCC Services</span><span>+</span>
                </button>
                <div class="mobile-sub-list" id="mobile-sub-gcc">
                    @foreach($gccMenu as $item)
                        <a href="{{ route($item['route']) }}">{{ $item['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <button type="button" class="mobile-nav-link" data-accordion="it" style="width:100%;border:none;cursor:pointer;font-family:inherit;">
                    <span>IT Services</span><span>+</span>
                </button>
                <div class="mobile-sub-list" id="mobile-sub-it">
                    @foreach($itMenu as $item)
                        <a href="{{ route($item['route']) }}">{{ $item['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('szorzo.ai') }}" class="mobile-nav-link {{ request()->routeIs('szorzo.ai') ? 'is-active' : '' }}">SZORZO AI</a>
            <a href="{{ route('products') }}" class="mobile-nav-link {{ request()->routeIs('products') ? 'is-active' : '' }}">Products</a>
            <a href="{{ route('telecom.services') }}" class="mobile-nav-link {{ request()->routeIs('telecom.services') ? 'is-active' : '' }}">Telecom Services</a>
            <a href="{{ route('about.us') }}" class="mobile-nav-link {{ request()->routeIs('about.us') ? 'is-active' : '' }}">About Us</a>
            <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Get in Touch</a>
        </div>
    </div>
</header>
