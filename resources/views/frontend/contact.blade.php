@extends('frontend.includes.master')
@section('title', 'Contact Us | SZORZO - Connect with GCC & AI Experts')
@section('meta_description', 'Get in touch with SZORZO experts for Global Capability Center (GCC) setup, AI solutions, IT infrastructure, and enterprise transformation services.')

@section('content')
    @php
        $preselectedService = request('service', '');
        $serviceOptions = [
            'GCC Services & Enterprise Formation',
            'Enterprise Digitalization',
            'Szorzo AI Transformation',
            'Marketing As A Service (MaaS)',
            'Organization Capacity Assessment',
            'Enterprise Learning Solutions',
            'Operation & Infrastructure Offerings',
            'Merger And Acquisition Services',
            'IT Infrastructure Services',
            'Data Center - Design, Built & Maintain',
            'Data Center - Managed Services',
            'Cyber Security Services',
            'Certification & Compliance',
            'Hardware + Software Integration',
            'Telecom Services',
        ];
    @endphp

    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Contact <span style="color:var(--primary-brand);">Us</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Contact Us</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container contact-layout">
            <div>
                <span class="section-badge">Global Presence</span>
                <h2 class="section-title" style="margin-top:16px;">
                    Choose Your <span class="accent">Services</span> And Let&rsquo;s Get <span class="accent">Started</span>
                </h2>
                <p class="section-desc" style="margin-top:16px;margin-bottom:32px;">
                    Please select your area of interest below. An SZORZO Expert will contact you shortly after receiving your request.
                </p>

                <div class="partner-cards">
                    <div class="partner-card">
                        <div class="partner-card__icon" style="background:var(--badge-soft);">
                            <img src="{{ asset('frontend/images/new-ui/9b00f61868a5e69f.svg') }}" alt="Phone" style="width:30px;height:30px;" />
                        </div>
                        <div>
                            <h3 class="partner-card__title" style="font-size:20px;">Phone Number</h3>
                            <p class="section-desc"><a href="tel:+919901419393">+91 990 141 9393</a></p>
                        </div>
                    </div>

                    <div class="partner-card">
                        <div class="partner-card__icon" style="background:var(--badge-soft);">
                            <img src="{{ asset('frontend/images/new-ui/bbded6e34e069f38.svg') }}" alt="Email" style="width:30px;height:30px;" />
                        </div>
                        <div>
                            <h3 class="partner-card__title" style="font-size:20px;">Email Us</h3>
                            <p class="section-desc"><a href="mailto:business@szorzo.com">business@szorzo.com</a></p>
                        </div>
                    </div>

                    <div class="partner-card">
                        <div class="partner-card__icon" style="background:var(--badge-soft);">
                            <img src="{{ asset('frontend/images/new-ui/1a81f0d5011516ea.svg') }}" alt="Address" style="width:30px;height:30px;" />
                        </div>
                        <div>
                            <h3 class="partner-card__title" style="font-size:20px;">Our Address</h3>
                            <p class="section-desc">No 81/1, 82/2, 1st Floor, Clayworks Shankara Campus, Doddakallasandra, Kanakapura Road, Bangalore - 560062, India</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h3 style="font-size:24px;font-weight:700;margin-bottom:8px;">Tell Us About Your Business Requirements</h3>
                <p class="section-desc" style="margin-bottom:24px;">Our team will get back to you shortly.</p>

                <form id="szorzo-contact-form" class="form-grid" action="{{ route('contact.store') }}" method="POST" data-laravel-submit="true" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="firstname">First Name</label>
                        <input type="text" id="firstname" name="firstname" placeholder="Enter first name" required />
                        <span class="form-error" id="err-firstname"></span>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Enter last name" required />
                        <span class="form-error" id="err-lastname"></span>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="business@szorzo.com" required />
                        <span class="form-error" id="err-email"></span>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" inputmode="numeric" maxlength="10" required />
                        <span class="form-error" id="err-phone"></span>
                    </div>
                    <div class="form-group form-group--full">
                        <label for="company">Company Name</label>
                        <input type="text" id="company" name="company" placeholder="Enter your company name" required />
                        <span class="form-error" id="err-company"></span>
                    </div>
                    <div class="form-group form-group--full">
                        <label for="relationship">Services Interested</label>
                        <select id="relationship" name="relationship" required>
                            <option value="">Select a service...</option>
                            @foreach($serviceOptions as $opt)
                                <option value="{{ $opt }}" @selected($preselectedService === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                        <span class="form-error" id="err-relationship"></span>
                    </div>
                    <div class="form-group form-group--full">
                        <label for="info">Message</label>
                        <textarea id="info" name="info" rows="4" placeholder="Tell us about your business requirements..."></textarea>
                        <span class="form-error" id="err-info"></span>
                    </div>
                    <div class="form-group form-group--full" style="margin-top:8px;">
                        <button type="submit" id="contactSubmitBtn" class="btn-pill" style="justify-self:start;">
                            <span class="btn-pill__text-wrap">
                                <span class="btn-pill__text btn-pill__text--default">Submit Enquiry</span>
                                <span class="btn-pill__text btn-pill__text--hover">Submit Enquiry</span>
                            </span>
                            <span class="btn-pill__arrow"><img src="{{ asset('frontend/images/new-ui/bc6a03eea5290efa.svg') }}" alt="" /></span>
                        </button>
                        <p id="form-status" class="form-alert"></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('szorzo-contact-form');
    if (!form) return;

    const statusEl = document.getElementById('form-status');
    const submitBtn = document.getElementById('contactSubmitBtn');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.form-error').forEach(el => el.textContent = '');
        if (statusEl) {
            statusEl.className = 'form-alert';
            statusEl.textContent = '';
        }
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearErrors();

        if (submitBtn) submitBtn.disabled = true;

        try {
            const response = await fetch(form.getAttribute('action'), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (response.ok && data.success) {
                if (statusEl) {
                    statusEl.textContent = data.message || 'Your message has been submitted successfully!';
                    statusEl.className = 'form-alert is-success';
                }
                form.reset();
            } else if (response.status === 422 && data.errors) {
                Object.keys(data.errors).forEach(function (field) {
                    const input = document.getElementById(field);
                    const errEl = document.getElementById('err-' + field);
                    if (input) input.classList.add('is-invalid');
                    if (errEl) errEl.textContent = data.errors[field][0] || 'Invalid value.';
                });
                if (statusEl) {
                    statusEl.textContent = 'Please check the highlighted fields and try again.';
                    statusEl.className = 'form-alert is-error';
                }
            } else {
                if (statusEl) {
                    statusEl.textContent = data.message || 'Unable to submit right now. Please try again shortly.';
                    statusEl.className = 'form-alert is-error';
                }
            }
        } catch (err) {
            if (statusEl) {
                statusEl.textContent = 'Network error occurred. Please check your connection and try again.';
                statusEl.className = 'form-alert is-error';
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
});
</script>
@endpush
