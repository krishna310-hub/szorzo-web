<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Accessibility + Mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <meta name="description"
        content="@yield('meta_description', 'SZORZO is India\'s leading GCC launchpad and global business transformation partner specializing in GCC setup, AI solutions, engineering services, market expansion, talent consolidation, and technology-driven business growth.')">

    <meta name="keywords"
        content="@yield('meta_keywords', 'SZORZO, GCC launchpad, Global Capability Center, AI partner, business transformation, engineering services, market expansion, talent mapping, India GCC, digital transformation, enterprise solutions')">

    <meta name="author" content="SZORZO">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'SZORZO India\'s #1 GCC Launchpad | Global AI Partner')">
    <meta property="og:description" content="@yield('meta_description', 'SZORZO is India\'s leading GCC launchpad and global business transformation partner specializing in GCC setup, AI solutions, engineering services, market expansion, talent consolidation, and technology-driven business growth.')">
    <meta property="og:image" content="{{ asset('frontend/images/rhino-logo.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'SZORZO India\'s #1 GCC Launchpad | Global AI Partner')">
    <meta name="twitter:description" content="@yield('meta_description', 'SZORZO is India\'s leading GCC launchpad and global business transformation partner specializing in GCC setup, AI solutions, engineering services, market expansion, talent consolidation, and technology-driven business growth.')">
    <meta name="twitter:image" content="{{ asset('frontend/images/rhino-logo.png') }}">

    <meta name="google-site-verification" content="r4xkT9w636WL8NAo0laLro4E6liBlqDzniSN0mjOYSI" />
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3GR0JSC9LC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-3GR0JSC9LC');
    </script>

    <!-- Page Title -->
    <title>@yield('title', 'SZORZO India\'s #1 GCC Launchpad | Global AI Partner')</title>

    <!-- Structured Data (JSON-LD) for Sitelinks, Organization & WebSite -->
    @php
        $baseUrl = rtrim(url('/'), '/');

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $baseUrl . '/#organization',
                    'name' => 'SZORZO Technologies Private Limited',
                    'alternateName' => 'SZORZO',
                    'url' => $baseUrl,
                    'logo' => asset('frontend/images/rhino-logo.webp'),
                    'description' => 'SZORZO provides GCC setup, AI solutions, engineering services, IT infrastructure, telecom services and digital transformation.',
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'customer support',
                        'url' => route('contact'),
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $baseUrl . '/#website',
                    'url' => $baseUrl,
                    'name' => 'SZORZO',
                    'alternateName' => 'SZORZO Technologies',
                    'publisher' => [
                        '@id' => $baseUrl . '/#organization',
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => url()->current() . '#webpage',
                    'url' => url()->current(),
                    'name' => trim($__env->yieldContent(
                        'title',
                        'SZORZO | GCC, AI & IT Solutions'
                    )),
                    'isPartOf' => [
                        '@id' => $baseUrl . '/#website',
                    ],
                    'about' => [
                        '@id' => $baseUrl . '/#organization',
                    ],
                ],
            ],
        ];
    @endphp

    <script type="application/ld+json">
    {!! json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    ) !!}
    </script>
    @yield('structured_data')

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" sizes="200x200" href="{{ asset('frontend/images/rhino-logo.png') }}">
    <link rel="icon" type="image/png" sizes="200x200" href="{{ asset('frontend/images/rhino-logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Figtree:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- New UI Stylesheet -->
    <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="sz-new-ui @yield('body_class')">

    <!-- Header -->
    @include('frontend.includes.header')

    <!-- Main Landmark -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('frontend.includes.footer')

    <!-- Main JS -->
    <script src="{{ asset('frontend/js/main.js') }}" defer></script>
    @yield('scripts')
    @stack('scripts')

</body>

</html>
