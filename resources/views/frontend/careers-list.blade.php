@extends('frontend.includes.master')
@section('title', 'Open Positions & Careers | SZORZO')
@section('meta_description', 'Browse available positions and career opportunities at SZORZO.')

@section('content')
    <section class="hero-inner">
        <div class="hero-inner__glow"></div>
        <div class="container hero-inner__body">
            <h1 class="hero-inner__title">Open <span style="color:var(--primary-brand);">Positions</span></h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('careers') }}">Careers</a>
                <span>&rsaquo;</span>
                <span class="breadcrumb__current">Open Positions</span>
            </nav>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <link rel="stylesheet" href="https://static.zohocdn.com/recruit/embed_careers_site/css/v1.1/embed_jobs.css" type="text/css">

            <div class="embed_jobs_head embed_jobs_with_style_3">
                <div class="embed_jobs_head2">
                    <div class="embed_jobs_head3">
                        <div id="rec_job_listing_div"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script type="text/javascript" src="https://static.zohocdn.com/recruit/embed_careers_site/javascript/v1.1/embed_jobs.js"></script>
<script type="text/javascript">
    if (typeof rec_embed_js !== 'undefined') {
        rec_embed_js.load({
            widget_id: "rec_job_listing_div",
            page_name: "Careers",
            source: "CareerSite",
            site: "https://szorzo.zohorecruit.in",
            brand_color: "#dc2626",
            empty_job_msg: "No current Openings"
        });
    }

    setTimeout(() => {
        const emptyMsg = document.querySelector("#rec_job_listing_div .no_jobs_div");
        if (emptyMsg) {
            emptyMsg.innerHTML = "<h2 style='text-align:center;color:#6b7280;'>No current Openings</h2>";
        }
    }, 1000);
</script>
@endpush
