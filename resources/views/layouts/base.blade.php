<!DOCTYPE html>
<html lang="en">

  <head>
    <!-- Google tag -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TPX2DXVC"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @if(request()->is('/'))
    <!-- ChatGPT business listing verification -->
    <meta name="business-profile-verification" content="Ak7ubs71CE3S9j51VCZ38oZdr4TPkqEc0_Ko2wuIhdY">
    @endif

    @php
        // @section('x', '...') stores its value already HTML-escaped; decode once so {{ }} below
        // escapes exactly once (this is what printed &#039; in titles and metas).
        $yielded = fn ($name) => html_entity_decode(trim(strip_tags($__env->yieldContent($name))), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $pageTitle       = \App\Support\Seo::value('title', $yielded('title') ?: 'Hawks Marketing');
        $metaTitle       = \App\Support\Seo::page() ? $pageTitle : ($yielded('meta-title') ?: $pageTitle);
        $metaDescription = \App\Support\Seo::limitMeta(\App\Support\Seo::value('meta_description', $yielded('meta-description') ?: 'Hawks Marketing is a digital marketing agency in Islamabad helping businesses across Pakistan with SEO, social media, ads and websites since 2019.'));
        $metaImage       = $__env->yieldContent('meta-image') ?: asset('assets/images/logo.png');
        $canonicalUrl    = \App\Support\Seo::canonical();
        $nap             = \App\Support\Seo::config('nap');
        $siteUrl         = \App\Support\Seo::siteUrl();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="Hawks Marketing">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <!-- Open Graph (Facebook / LinkedIn / WhatsApp) -->
    <meta property="og:type"        content="website">
    <meta property="og:site_name"   content="Hawks Marketing">
    <meta property="og:title"       content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image"       content="{{ $metaImage }}">
    <meta property="og:url"         content="{{ $canonicalUrl }}">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image"       content="{{ $metaImage }}">

    <!-- Schema.org JSON-LD: Organization (one @id, literal production host on every page).
         Opening hours and geo coordinates are left out until confirmed against Google Business Profile. -->
    <script type="application/ld+json">
    {!! json_encode([
        '@@context'      => 'https://schema.org',
        '@@type'         => ['ProfessionalService', 'LocalBusiness'],
        '@@id'           => $siteUrl . '/#organization',
        'name'          => $nap['name'],
        'alternateName' => 'The Hawks Marketing',
        'url'           => $siteUrl,
        'logo'          => $siteUrl . '/assets/images/logo.png',
        'image'         => $siteUrl . '/assets/images/logo.png',
        'description'   => 'Hawks Marketing is a digital marketing agency in Islamabad, Pakistan, offering SEO, social media management, Google and Meta advertising, web development, logo design and branding for small and medium businesses.',
        'telephone'     => $nap['phone_e164'],
        'email'         => $nap['email'],
        'contactPoint'  => [[
            '@@type'       => 'ContactPoint',
            'contactType' => 'customer service',
            'name'        => 'WhatsApp',
            'telephone'   => '+923135934637',
            'url'         => $nap['whatsapp_url'],
            'areaServed'  => 'PK',
        ]],
        'foundingDate'  => '2019',
        'priceRange'    => 'Rs 30,000 - Rs 70,000 per month',
        'address'       => [
            '@@type'           => 'PostalAddress',
            'streetAddress'   => $nap['street'],
            'addressLocality' => $nap['city'],
            'addressRegion'   => 'Islamabad Capital Territory',
            'postalCode'      => $nap['postcode'],
            'addressCountry'  => 'PK',
        ],
        'areaServed'    => [
            ['@@type' => 'City', 'name' => 'Islamabad'],
            ['@@type' => 'City', 'name' => 'Rawalpindi'],
            ['@@type' => 'Country', 'name' => 'Pakistan'],
        ],
        'sameAs'        => [
            'https://www.instagram.com/hawksmarketing.pk',
            'https://www.facebook.com/profile.php?id=61577364703717',
            'https://www.linkedin.com/company/the-hawks-marketing',
        ],
        'founder'       => ['@@type' => 'Person', 'name' => 'Aashir Khan Jadoon', 'jobTitle' => 'Founder & CEO'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @php $seoPage = \App\Support\Seo::page(); $seoRoute = optional(request()->route())->getName(); @endphp
    @if($seoPage && $seoRoute !== 'home')
    <!-- Schema.org JSON-LD: BreadcrumbList{{ isset($seoPage['service']) ? ' + Service' : '' }} -->
    <script type="application/ld+json">
    {!! json_encode(array_values(array_filter([
        [
            '@@context'        => 'https://schema.org',
            '@@type'           => 'BreadcrumbList',
            'itemListElement' => array_values(array_filter([
                ['@@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
                isset($seoPage['service'])
                    ? ['@@type' => 'ListItem', 'position' => 2, 'name' => 'Our Services', 'item' => $siteUrl . '/our-services']
                    : null,
                ['@@type' => 'ListItem', 'position' => isset($seoPage['service']) ? 3 : 2, 'name' => $seoPage['crumb'] ?? $pageTitle, 'item' => $canonicalUrl],
            ])),
        ],
        isset($seoPage['service']) ? [
            '@@context'    => 'https://schema.org',
            '@@type'       => 'Service',
            'name'        => $seoPage['service'],
            'url'         => $canonicalUrl,
            'description' => $metaDescription,
            'provider'    => ['@@id' => $siteUrl . '/#organization'],
            'areaServed'  => [
                ['@@type' => 'City', 'name' => 'Islamabad'],
                ['@@type' => 'City', 'name' => 'Rawalpindi'],
                ['@@type' => 'Country', 'name' => 'Pakistan'],
            ],
        ] : null,
    ])), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">


    <!-- Additional CSS Files -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="{{ asset('assets/css/templatemo-574-mexant.css') }}?v=3">
<link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7.4.1/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/hawks-custom.css') }}?v=9">
<!--

TemplateMo 574 Mexant

https://templatemo.com/tm-574-mexant

-->
    @yield('head')
<style>
/* =====================================================
   OVERRIDE STYLES — loaded inline to guarantee delivery
   ===================================================== */

/* --- Global brand color: force gold over any cached CSS orange --- */
.orange-button a,
.orange-button a:link,
.orange-button a:visited,
button.orange-button,
#calculate button.orange-button,
#contact button.orange-button { background-color: #f1a51e !important; color: #fff !important; }
.orange-button a:hover,
button.orange-button:hover { background-color: #d4901a !important; }
.slide-inner .header-text h2 em,
.header-text h2 em,
h2 em, h3 em, h4 em, h5 em { color: #f1a51e !important; font-style: normal !important; }
.colored, a.colored { color: #f1a51e !important; }
.nav li a.active,
.nav li.active a,
header .navbar-nav .nav-item > a.active,
header nav a.active { color: #f1a51e !important; }
.div-dec { background-color: #f1a51e !important; }
.section-heading h6,
.section-heading span { color: #f1a51e !important; }
/* hawks-custom.css rules (server file may be cached — override here) */
.stats-section .stat-item h2 { color: #f1a51e !important; }
.feature-card { border-left-color: #f1a51e !important; }
.feature-card i { color: #f1a51e !important; }
.intro-highlight { border-left-color: #f1a51e !important; }
.intro-highlight strong { color: #f1a51e !important; }
.platform-tag { background-color: #f1a51e !important; }
.tp-stars i, .tp-badge { color: #f1a51e !important; }
.testimonial-placeholder-card i { color: #f1a51e !important; }

/* --- Banner: height is locked to the required upload ratio (1920x700) instead of a fixed
   px value, so background-size:cover never has to crop the sides on any screen width —
   the banner simply gets proportionally shorter on narrow phones. max-height keeps ultra-wide
   monitors from stretching it too tall. Uploads are validated to this ratio in BannerManager. --- */
.swiper-container {
  height: auto !important;
  aspect-ratio: 1920 / 700 !important;
  max-height: 700px !important;
}
.slide-inner {
  background-size: cover !important;
  background-position: center center !important;
}
/* Gradient fade so the bottom edge blends into the dark section below (proportional, not fixed px) */
.slide-inner::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 30%;
  background: linear-gradient(to bottom, transparent, #212741);
  z-index: 1;
  pointer-events: none;
}
/* HTML content (subtext + button) anchored to bottom-left of banner.
   bottom/left use % (not px) so the offset stays proportional to the banner's own height —
   the banner height now varies continuously (aspect-ratio locked), and a fixed px offset
   would drift into the image's baked-in tagline text at in-between (laptop) heights. */
.slide-inner .header-text {
  top: auto !important;
  bottom: 14% !important;
  left: 4% !important;
  transform: none !important;
  width: 55% !important;
  z-index: 10 !important;
}
/* Mobile: the wide 2.74:1 desktop image cannot show without heavy cropping on a narrow
   phone, so slides use a separate, optional square (1080x1080) mobile-specific image
   instead (--mobile-bg custom property, set inline per-slide). Slides without one fall
   back to a plain brand gradient rather than force-cropping the desktop image. */
@media (max-width: 767px) {
  .swiper-container {
    aspect-ratio: unset !important;
    height: 380px !important;
    max-height: none !important;
  }
  .slide-inner {
    background-image: var(--mobile-bg, none) !important;
    background-position: center center !important;
  }
  .slide-inner.no-mobile-banner {
    background-image: linear-gradient(135deg, #212741 0%, #2d3561 100%) !important;
  }
  .swiper-button-next, .swiper-button-prev {
    display: none !important;
  }
  .slide-inner .header-text {
    width: 90% !important;
    bottom: 24px !important;
    left: 16px !important;
    z-index: 10 !important;
  }
  .slide-inner .header-text h2 {
    font-size: 19px !important;
    line-height: 25px !important;
    margin-bottom: 8px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
  }
  .slide-inner .header-text .div-dec { display: none !important; }
  .services-grid-section { padding: 50px 0 !important; }
}

/* --- Mobile: nav should be just the hamburger icon, nothing else — no logo, no bar
   background. Header shrinks to a slim transparent strip with only the trigger visible. --- */
@media (max-width: 767px) {
  .header-area,
  .background-header {
    height: 56px !important;
    background: none !important;
    background-image: none !important;
    box-shadow: none !important;
  }
  .header-area .main-nav { min-height: 56px !important; }
  .header-area .main-nav .logo { display: none !important; }
  .header-area .main-nav .menu-trigger,
  .background-header .main-nav .menu-trigger { top: 8px !important; }
}

/* --- Home: Partners / Client Logos --- */
.partners { margin-top: 0 !important; }

/* --- Home: Services Grid --- */
.services-grid-section {
  background: #212741 !important;
  padding: 90px 0 !important;
  margin-top: 0 !important;
}
.services-grid-section .section-heading h4 { color: #fff !important; }
.services-grid-section .section-heading h6 { color: #f1a51e !important; }
.service-category-card {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
  border-left: 4px solid #f1a51e !important;
  border-radius: 10px !important;
  padding: 28px 26px !important;
  transition: all 0.3s ease !important;
  height: 100% !important;
}
.service-category-card:hover {
  background: rgba(255,255,255,0.09) !important;
  border-color: rgba(241,165,30,0.5) !important;
  border-left-color: #f1a51e !important;
  transform: translateY(-5px) !important;
  box-shadow: 0 16px 40px rgba(0,0,0,0.25) !important;
}
.service-category-card h3 {
  font-size: 15px !important;
  font-weight: 700 !important;
  color: #fff !important;
  margin-bottom: 14px !important;
  padding-bottom: 12px !important;
  border-bottom: 1px solid rgba(255,255,255,0.1) !important;
  display: flex !important;
  align-items: center !important;
  gap: 12px !important;
}
.service-category-card h3 a,
.service-category-card h3 a:link,
.service-category-card h3 a:visited {
  color: #fff !important;
  text-decoration: none !important;
}
.service-category-card h3 a:hover { color: #f1a51e !important; }
.service-category-card .scc-icon {
  width: 38px !important;
  height: 38px !important;
  background: rgba(241,165,30,0.2) !important;
  border-radius: 8px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  flex-shrink: 0 !important;
}
.service-category-card .scc-icon i { color: #f1a51e !important; font-size: 16px !important; }
.service-category-card ul {
  list-style: none !important;
  padding: 0 !important;
  margin: 0 !important;
}
.service-category-card ul li {
  padding: 7px 0 !important;
  border-bottom: 1px solid rgba(255,255,255,0.06) !important;
  display: flex !important;
  align-items: center !important;
  gap: 8px !important;
  font-size: 13.5px !important;
}
.service-category-card ul li:last-child { border-bottom: none !important; }
.service-category-card ul li::before {
  content: '\203A' !important;
  color: #f1a51e !important;
  font-size: 18px !important;
  font-weight: 700 !important;
  flex-shrink: 0 !important;
  line-height: 1 !important;
}
.service-category-card ul li a,
.service-category-card ul li a:link,
.service-category-card ul li a:visited {
  color: rgba(255,255,255,0.65) !important;
  text-decoration: none !important;
}
.service-category-card ul li a:hover { color: #f1a51e !important; }

/* --- Footer --- */
.hawks-footer {
  background: #181f36 !important;
}
.hawks-footer a,
.hawks-footer a:link,
.hawks-footer a:visited {
  color: rgba(255,255,255,0.6) !important;
  text-decoration: none !important;
}
.hawks-footer a:hover { color: #f1a51e !important; }
.hawks-footer .footer-col-heading {
  color: #ffffff !important;
  font-size: 13px !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
  letter-spacing: 1.5px !important;
  margin-bottom: 20px !important;
  padding-bottom: 10px !important;
  border-bottom: 2px solid #f1a51e !important;
}
.hawks-footer .footer-col-heading::after { display: none !important; }
.hawks-footer .footer-links {
  list-style: none !important;
  padding: 0 !important;
  margin: 0 !important;
}
.hawks-footer .footer-links li { margin-bottom: 8px !important; }
.hawks-footer .footer-links li a,
.hawks-footer .footer-links li a:link,
.hawks-footer .footer-links li a:visited {
  color: rgba(255,255,255,0.6) !important;
  font-size: 13px !important;
}
.hawks-footer .footer-links li a:hover { color: #f1a51e !important; }
.hawks-footer .footer-contact-list {
  list-style: none !important;
  padding: 0 !important;
  margin: 0 !important;
}
.hawks-footer .footer-contact-list li {
  color: rgba(255,255,255,0.65) !important;
  font-size: 13px !important;
  margin-bottom: 12px !important;
  display: flex !important;
  align-items: flex-start !important;
  gap: 10px !important;
  line-height: 1.5 !important;
}
.hawks-footer .footer-contact-list li i { color: #f1a51e !important; margin-top: 2px !important; flex-shrink: 0 !important; }
.hawks-footer .footer-contact-list li a,
.hawks-footer .footer-contact-list li a:link,
.hawks-footer .footer-contact-list li a:visited {
  color: rgba(255,255,255,0.65) !important;
}
.hawks-footer .footer-contact-list li a:hover { color: #f1a51e !important; }
.hawks-footer .footer-tagline { color: rgba(255,255,255,0.72) !important; }
.hawks-footer .footer-bottom { text-align: center !important; padding: 18px 0 !important; border-top: 1px solid rgba(255,255,255,0.07) !important; }
.hawks-footer .footer-bottom p, .hawks-footer .footer-bottom a { color: rgba(255,255,255,0.65) !important; font-size: 13px !important; margin: 0 !important; }
.hawks-footer .footer-social a {
  background: rgba(255,255,255,0.08) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: rgba(255,255,255,0.7) !important;
}
.hawks-footer .footer-social a:hover { background: #f1a51e !important; border-color: #f1a51e !important; color: #fff !important; }

/* =====================================================
   SEO audit (Dec 2026) — inline because public_html assets only refresh on a full deploy
   ===================================================== */
html { scroll-padding-top: 96px; }

/* One H1 per page: promoted headings keep the look of the h3/h4/h2 they replaced */
.intro-section h1 { font-size: 28px; font-weight: 700; color: #212741; margin-bottom: 20px; line-height: 1.4; }
.section-heading h1 { margin-top: 10px; line-height: 40px; font-size: 36px; font-weight: 700; color: #212741; }
.section-heading h2.as-h4 { margin-top: 10px; line-height: 40px; font-size: 36px; font-weight: 700; text-transform: capitalize; color: #212741; }
.services-grid-section .section-heading h2.as-h4 { color: #fff !important; }
/* Heading order (Lighthouse): lower headings promoted to h2/h3 keep the look of the h4/h5/h6 they replaced */
.section-heading .eyebrow { font-size: 16px; text-transform: uppercase; color: #f1a51e; font-weight: 700; margin: 0; }
section.simple-cta h2 { font-size: 36px; font-weight: 700; color: #fff; line-height: 50px; }
section.simple-cta h2 em { font-style: normal; color: #43ba7f; }
section.simple-cta h2 strong { color: #f1a51e; font-weight: 700; }
section.about-us .right-content h2 { font-size: 22px; font-weight: 700; line-height: 40px; margin-bottom: 40px; }
.hawks-footer h2.footer-col-heading { line-height: 1.4 !important; margin-top: 0 !important; }
.stats-section .stat-item .stat-num { font-size: 52px; font-weight: 700; color: #f1a51e; margin-bottom: 8px; line-height: 1; }
.hero-subline { display: block; font-size: 15px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: #f1a51e; margin-bottom: 10px; }

/* Mobile drawer: the template hides the last item (Contact Us) below 992px — show it as the accent button */
@media (max-width: 992px) {
  .header-area .main-nav .nav li:last-child { display: block !important; }
  .header-area .main-nav .nav li:last-child a { display: block !important; background: #f1a51e !important; color: #fff !important; border-radius: 0 !important; padding: 0 !important; }
}

/* Tap targets of at least 44x44 on touch screens */
.hawks-footer .footer-social a { min-width: 44px; min-height: 44px; display: inline-flex !important; align-items: center; justify-content: center; }
.hawks-footer .footer-contact-list li a { display: inline-block; padding: 6px 0; }
.hawks-footer .footer-links li a { display: inline-block; padding: 5px 0; }
.header-area .main-nav .menu-trigger { min-width: 44px; min-height: 44px; }

/* Related services / packages call-out (internal linking) */
.related-services { background: #f8f9fc; padding: 70px 0; }
.related-services .rs-card { display: block; background: #fff; border-radius: 12px; padding: 24px; height: 100%; border-left: 4px solid #f1a51e; box-shadow: 0 4px 20px rgba(33,39,65,.06); text-decoration: none; transition: transform .2s, box-shadow .2s; }
.related-services .rs-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(33,39,65,.12); }
.related-services .rs-card span { display: block; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #f1a51e; margin-bottom: 6px; }
.related-services .rs-card strong { color: #212741; font-size: 17px; }
.packages-callout { background: #212741; border-radius: 14px; padding: 28px 32px; margin-top: 40px; color: rgba(255,255,255,.8); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
.packages-callout strong { color: #fff; font-size: 18px; display: block; margin-bottom: 4px; }
.packages-callout a { background: #f1a51e; color: #fff !important; padding: 12px 24px; border-radius: 8px; font-weight: 700; text-decoration: none !important; white-space: nowrap; }
.packages-callout a:hover { background: #d4901a; }
</style>
  </head>

  <body class="@yield('body-class')">
    @include('layouts.header')
    <main id="main-content">
    @yield('content')
    @if(!empty($seoPage['related']))
      @include('partials.related-services', ['related' => $seoPage['related']])
    @endif
    </main>
    @include('layouts.footer')
    @yield('js')
    <script>
      // GTM lead events (D20): phone and WhatsApp taps, package buttons. Contact form success
      // pushes generate_lead from the contact page itself.
      document.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a[href]');
        if (!a) return;
        var href = a.getAttribute('href') || '';
        window.dataLayer = window.dataLayer || [];
        if (href.indexOf('tel:') === 0) {
          window.dataLayer.push({ event: 'tel_click', link_url: href });
        } else if (href.indexOf('wa.me/') !== -1) {
          window.dataLayer.push({ event: 'whatsapp_click', link_url: href });
        } else if (a.hasAttribute('data-package')) {
          window.dataLayer.push({ event: 'package_cta_click', package_tier: a.getAttribute('data-package') });
        }
      });
    </script>
  </body>
</html>
