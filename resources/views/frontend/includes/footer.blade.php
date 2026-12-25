@php
    $footerArrow = asset('frontend/images/new-ui/b50a511fe7053d86.svg');
@endphp

<footer id="site-footer" class="site-footer">
    <div class="footer-watermark-top">sZORZO</div>
    <div class="footer-glow-left"></div>
    <div class="footer-glow-right"></div>

    <div class="container footer-top-grid">
        <div class="footer-brand">
            <a href="{{ route('index') }}" class="brand-logo">
                <img src="{{ asset('frontend/images/new-ui/43394dd25ddfabc3.png') }}" alt="SZORZO" />
            </a>
            <p>Your Global Partner for Enterprise, IT and GCC Services.</p>
            <div class="social-row">
                <span>Follow us:</span>
                <div class="social-row__icons">
                    <a href="#youtube" aria-label="YouTube"><img src="{{ asset('frontend/images/new-ui/46df1732f1126408.png') }}" alt="YouTube" /></a>
                    <a href="#instagram" aria-label="Instagram"><img src="{{ asset('frontend/images/new-ui/1e545559246cf673.png') }}" alt="Instagram" /></a>
                    <a href="#linkedin" aria-label="LinkedIn"><img src="{{ asset('frontend/images/new-ui/015a12b1a0e8b88f.png') }}" alt="LinkedIn" /></a>
                    <a href="#x" aria-label="X"><img src="{{ asset('frontend/images/new-ui/bb1fcd834970a42f.png') }}" alt="X" /></a>
                </div>
            </div>
            <img src="{{ asset('frontend/images/new-ui/dc569eecec864ea4.png') }}" alt="" class="footer-rhino" />
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <div class="footer-links">
                <a href="{{ route('about.us') }}"><img src="{{ $footerArrow }}" alt="" />About Us</a>
                <a href="{{ route('contact') }}"><img src="{{ asset('frontend/images/new-ui/a28e86917a5d28c8.svg') }}" alt="" />Contact Us</a>
                <a href="{{ route('szorzo.ai') }}"><img src="{{ $footerArrow }}" alt="" />SZORZO AI</a>
                <a href="{{ route('products') }}"><img src="{{ $footerArrow }}" alt="" />Products</a>
                <a href="{{ route('enterprice.formation') }}"><img src="{{ $footerArrow }}" alt="" />GCC Services</a>
                <a href="{{ route('telecom.services') }}"><img src="{{ $footerArrow }}" alt="" />Telecom Services</a>
                <a href="{{ route('careers') }}"><img src="{{ $footerArrow }}" alt="" />Careers</a>
                <a href="{{ route('about.us') }}#industries"><img src="{{ $footerArrow }}" alt="" />Industries</a>
                <a href="{{ route('site.map') }}"><img src="{{ $footerArrow }}" alt="" />Sitemap</a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Enterprise Services</h4>
            <div class="footer-links">
                <a href="{{ route('enterprice.formation') }}"><img src="{{ $footerArrow }}" alt="" />Enterprise Formation</a>
                <a href="{{ route('enterprise.digitalization') }}"><img src="{{ $footerArrow }}" alt="" />Enterprise Digitalization</a>
                <a href="{{ route('enterprise.learning.solution') }}"><img src="{{ $footerArrow }}" alt="" />Enterprise Learning Solutions</a>
                <a href="{{ route('marketing.service') }}"><img src="{{ $footerArrow }}" alt="" />Marketing As A Service (MaaS)</a>
                <a href="{{ route('org.capacity.ass') }}"><img src="{{ $footerArrow }}" alt="" />Organization Capacity Assessment</a>
                <a href="{{ route('opt.infra.off') }}"><img src="{{ $footerArrow }}" alt="" />Operations And HR Infrastructure Offerings</a>
                <a href="{{ route('strategic.advisory') }}"><img src="{{ $footerArrow }}" alt="" />Merger And Acquisition Services</a>
            </div>
        </div>

        <div class="footer-col">
            <h4>IT Services</h4>
            <div class="footer-links">
                <a href="{{ route('it.infrastructure') }}"><img src="{{ $footerArrow }}" alt="" />IT Infrastructure Services</a>
                <a href="{{ route('data.center.design') }}"><img src="{{ $footerArrow }}" alt="" />Data Center - Design, Built &amp; Maintain</a>
                <a href="{{ route('data.center.managed.service') }}"><img src="{{ $footerArrow }}" alt="" />Data Center - Managed Services</a>
                <a href="{{ route('cyber.security') }}"><img src="{{ $footerArrow }}" alt="" />Cyber Security Services</a>
                <a href="{{ route('certificate.compliance') }}"><img src="{{ $footerArrow }}" alt="" />Certification &amp; Compliance</a>
                <a href="{{ route('hardware.software') }}"><img src="{{ $footerArrow }}" alt="" />Hardware + Software Integration</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <div>&copy; 2026 <span style="color:var(--primary-brand);font-weight:700;">SZORZO</span> Technologies. All Rights Reserved</div>
            <div class="footer-bottom__links">
                <a href="#privacy">Privacy Policy</a>
                <span>|</span>
                <a href="#terms">Terms of Use</a>
                <span>|</span>
                <a href="#cookies">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
