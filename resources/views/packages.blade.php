@extends('layouts.base')
@section('title', 'Digital Marketing Packages in Pakistan | Hawks Marketing')
@section('meta-description', 'Monthly digital marketing packages from Rs 30,000 to Rs 70,000 for small and medium businesses in Pakistan. Ad spend is billed separately.')

@php
  $tiers = [
    'basic' => [
      'name' => 'Basic', 'focus' => 'Visibility', 'price' => 30000,
      'items' => ['16 creative posts (static images)', '3 motion graphics / short videos', 'Content creation (2 reels)', 'Social media page creation', 'Social media page management', 'Content calendar'],
    ],
    'standard' => [
      'name' => 'Standard', 'focus' => 'Engagement & Activity', 'price' => 40000,
      'items' => ['20 creative posts (static images)', '4 motion graphics / short videos', '2 Instagram stories + highlights per week', 'Content creation (3 reels)', '1 Meta ad campaign (creation & management)', 'Social media page creation', 'Social media page management', 'Content calendar'],
    ],
    'advanced' => [
      'name' => 'Advanced', 'focus' => 'Conversion', 'price' => 55000,
      'items' => ['24 creative posts (static images)', '5 motion graphics / short videos', 'Content creation (4 reels)', '3 Instagram stories + highlights per week', '2 Meta ad campaigns (creation & management)', 'Social media page creation', 'Social media page management', 'Content calendar', 'Monthly report & consultancy'],
    ],
    'premium' => [
      'name' => 'Premium', 'focus' => 'Growth', 'price' => 70000,
      'items' => ['28 creative posts (static images)', '6 motion graphics / short videos', 'Content creation (6 reels)', 'Influencer collaboration (1 shoutout)', '4 Instagram stories + highlights per week', '3 Meta ad campaigns (creation & management)', 'SEO setup & management', 'Social media page creation', 'Social media page management', 'Content calendar', 'Monthly report & consultancy', 'Marketing plan'],
    ],
  ];

  // Comparison table: row label => value per tier (number, true = included, false = not included)
  $compare = [
    'Creative posts (static images)'              => [16, 20, 24, 28],
    'Motion graphics / short videos'              => [3, 4, 5, 6],
    'Reels (content creation)'                    => [2, 3, 4, 6],
    'Instagram stories + highlights per week'     => [false, 2, 3, 4],
    'Meta ad campaigns (creation & management)'   => [false, 1, 2, 3],
    'Influencer collaboration (shoutout)'         => [false, false, false, 1],
    'SEO setup & management'                      => [false, false, false, true],
    'Social media page creation & management'     => [true, true, true, true],
    'Content calendar'                            => [true, true, true, true],
    'Monthly report & consultancy'                => [false, false, true, true],
    'Marketing plan'                              => [false, false, false, true],
  ];

  $nap = \App\Support\Seo::config('nap');
  $faqs = [
    ['Is ad spend included in the package price?', 'No. Ad spend is not included and is charged separately, on top of the monthly package.'],
    ['How do I pay?', 'Full payment is made in advance for each month.'],
    ['How soon do you start?', 'Campaigns start within 3 business days of confirmation.'],
    ['What if I need work outside my package?', 'Extra work is charged separately. We agree it with you before starting.'],
    ['Can I get a custom package?', 'Yes. Custom packages are available if none of the four fits.'],
    ['Which packages include Meta ads management?', 'Standard (1 campaign), Advanced (2) and Premium (3). Basic does not include ad campaigns.'],
    ['Do I get a monthly report?', 'Advanced and Premium include a monthly report and consultancy.'],
    ['Is SEO included?', 'SEO setup and management is included in Premium.'],
    ['How do I start?', 'Choose a package and send the form, call ' . $nap['phone'] . ', or message us on WhatsApp at ' . $nap['whatsapp'] . '.'],
  ];
  $siteUrl = \App\Support\Seo::siteUrl();
@endphp

@section('head')
<script>window.dataLayer = window.dataLayer || []; window.dataLayer.push({event: 'packages_view'});</script>
<script type="application/ld+json">
{!! json_encode([
    '@@context'   => 'https://schema.org',
    '@@type'      => 'Service',
    '@@id'        => $siteUrl . '/packages#service',
    'name'        => 'Digital marketing packages',
    'serviceType' => 'Social media and digital marketing',
    'provider'    => ['@@id' => $siteUrl . '/#organization'],
    'areaServed'  => [['@@type' => 'City', 'name' => 'Islamabad'], ['@@type' => 'Country', 'name' => 'Pakistan']],
    'offers'      => collect($tiers)->map(fn ($t) => [
        '@@type'             => 'Offer',
        'name'               => $t['name'] . ' package',
        'price'              => (string) $t['price'],
        'priceCurrency'      => 'PKR',
        'description'        => implode(', ', $t['items']) . '. Focus: ' . strtolower($t['focus']) . '.',
        'priceSpecification' => [
            '@@type'            => 'UnitPriceSpecification',
            'price'             => (string) $t['price'],
            'priceCurrency'     => 'PKR',
            'unitText'          => 'MONTH',
            'referenceQuantity' => ['@@type' => 'QuantitativeValue', 'value' => 1, 'unitCode' => 'MON'],
        ],
        'url'                => $siteUrl . '/packages',
        'availability'       => 'https://schema.org/InStock',
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@@context'  => 'https://schema.org',
    '@@type'     => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($f) => [
        '@@type'         => 'Question',
        'name'           => $f[0],
        'acceptedAnswer' => ['@@type' => 'Answer', 'text' => $f[1]],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
<style>
.pkg-card { background:#fff; border-radius:16px; padding:32px 28px; height:100%; display:flex; flex-direction:column; box-shadow:0 4px 24px rgba(33,39,65,.08); border-top:5px solid #212741; }
.pkg-card.pkg-premium { border-top-color:#f1a51e; }
.pkg-card .pkg-name { font-size:22px; font-weight:800; color:#212741; margin:0; }
.pkg-card .pkg-focus { font-size:12px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#f1a51e; margin:4px 0 18px; }
.pkg-card .pkg-price { font-size:34px; font-weight:800; color:#212741; line-height:1; }
.pkg-card .pkg-price small { font-size:14px; font-weight:600; color:#6b7280; }
.pkg-card .pkg-note { font-size:12px; color:#9ca3af; margin:6px 0 20px; }
.pkg-card ul { list-style:none; padding:0; margin:0 0 24px; flex-grow:1; }
.pkg-card li { font-size:14px; color:#4b5563; padding:7px 0 7px 26px; position:relative; border-bottom:1px solid #f3f4f6; line-height:1.5; }
.pkg-card li:before { content:'\f00c'; font-family:'Font Awesome 6 Free'; font-weight:900; color:#f1a51e; position:absolute; left:0; top:8px; font-size:13px; }
.pkg-card .pkg-btn { display:block; text-align:center; background:#f1a51e; color:#fff; padding:13px; border-radius:10px; font-weight:700; text-decoration:none; }
.pkg-card .pkg-btn:hover { background:#d4901a; color:#fff; }
.pkg-compare { background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 4px 20px rgba(33,39,65,.06); }
.pkg-compare table { width:100%; margin:0; font-size:14px; }
.pkg-compare th, .pkg-compare td { padding:13px 16px; border-bottom:1px solid #f1f2f6; text-align:center; color:#4b5563; }
.pkg-compare th:first-child, .pkg-compare td:first-child { text-align:left; color:#212741; font-weight:600; }
.pkg-compare thead th { background:#212741; color:#fff !important; font-weight:700; }
.pkg-compare .fa-check { color:#f1a51e; }
.pkg-compare .fa-minus { color:#d1d5db; }
.pkg-faq details { background:#fff; border-radius:12px; padding:18px 22px; margin-bottom:12px; box-shadow:0 2px 12px rgba(33,39,65,.05); }
.pkg-faq summary { font-weight:700; color:#212741; cursor:pointer; font-size:16px; }
.pkg-faq details p { margin:12px 0 0; color:#4b5563; font-size:15px; line-height:1.75; }
</style>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section style="background:linear-gradient(135deg,#212741 0%,#1a2155 100%);padding:130px 0 70px;">
  <div class="container">
    <div class="row">
      <div class="col-lg-9">
        <p style="color:#f1a51e;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin-bottom:12px;">
          <i class="fas fa-box-open me-2"></i>Monthly Packages
        </p>
        <h1 style="color:#fff;font-size:40px;font-weight:800;line-height:1.25;margin-bottom:18px;">
          {{ \App\Support\Seo::h1('packages') }}
        </h1>
        <p style="color:rgba(255,255,255,.75);font-size:16px;line-height:1.8;max-width:680px;margin:0;">
          Monthly social media and digital marketing packages for small and medium businesses in Pakistan, from
          Hawks Marketing in I-10/3, Islamabad, working with clients since 2019. Pick the package that fits your
          stage: each one covers content, design and page management, and the higher tiers add Meta ad campaigns,
          reporting and SEO. Meta ad spend is charged separately, on top of the package price.
        </p>
      </div>
    </div>
  </div>
</section>

{{-- ===== TIER CARDS ===== --}}
<section style="background:#f8f9fc;padding:70px 0;">
  <div class="container">
    <div class="row g-4">
      @foreach($tiers as $key => $tier)
      <div class="col-xl-3 col-md-6">
        <div class="pkg-card {{ $key === 'premium' ? 'pkg-premium' : '' }}">
          <h2 class="pkg-name">{{ $tier['name'] }}</h2>
          <div class="pkg-focus">Focus: {{ $tier['focus'] }}</div>
          <div class="pkg-price">Rs {{ number_format($tier['price']) }} <small>/ month</small></div>
          <div class="pkg-note">Ad spend billed separately</div>
          <ul>
            @foreach($tier['items'] as $item)
            <li>{{ $item }}</li>
            @endforeach
          </ul>
          <a class="pkg-btn" href="{{ route('contact', ['package' => $key]) }}" data-package="{{ $key }}">Get this package</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ===== COMPARISON TABLE ===== --}}
<section style="background:#fff;padding:70px 0;">
  <div class="container">
    <div class="section-heading text-center" style="margin-bottom:36px;">
      <h6>Side by Side</h6>
      <h2 class="as-h4">Compare the Packages</h2>
    </div>
    <div class="pkg-compare table-responsive">
      <table>
        <thead>
          <tr>
            <th scope="col">Included</th>
            @foreach($tiers as $tier)<th scope="col">{{ $tier['name'] }}<br><small style="font-weight:500;opacity:.8;">Rs {{ number_format($tier['price']) }}</small></th>@endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($compare as $label => $values)
          <tr>
            <td>{{ $label }}</td>
            @foreach($values as $v)
            <td>
              @if($v === true)<i class="fas fa-check" aria-hidden="true"></i><span class="visually-hidden">Included</span>
              @elseif($v === false)<i class="fas fa-minus" aria-hidden="true"></i><span class="visually-hidden">Not included</span>
              @else{{ $v }}@endif
            </td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="row g-4 mt-4">
      <div class="col-md-6">
        <div style="background:#f8f9fc;border-radius:14px;padding:26px;height:100%;">
          <h3 style="font-size:18px;font-weight:800;color:#212741;margin-bottom:12px;">Notes</h3>
          <ul style="margin:0;padding-left:18px;color:#4b5563;font-size:15px;line-height:1.8;">
            <li>Ad spend is not included in any package and is charged separately.</li>
            <li>Custom packages are available.</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div style="background:#f8f9fc;border-radius:14px;padding:26px;height:100%;">
          <h3 style="font-size:18px;font-weight:800;color:#212741;margin-bottom:12px;">Terms</h3>
          <ul style="margin:0;padding-left:18px;color:#4b5563;font-size:15px;line-height:1.8;">
            <li>Full payment in advance for each month.</li>
            <li>Campaigns start within 3 business days of confirmation.</li>
            <li>Extra work outside the package is charged separately.</li>
          </ul>
        </div>
      </div>
    </div>

    {{-- Custom package --}}
    <div class="packages-callout">
      <div>
        <strong>Need something different?</strong>
        We build a custom package around your goals and budget.
      </div>
      <a href="{{ route('contact') }}">Ask for a custom package</a>
    </div>
  </div>
</section>

{{-- ===== FAQ ===== --}}
<section style="background:#f8f9fc;padding:70px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="section-heading text-center" style="margin-bottom:36px;">
          <h6>FAQ</h6>
          <h2 class="as-h4">Questions About Our Packages</h2>
        </div>
        <div class="pkg-faq">
          @foreach($faqs as $i => $faq)
          <details {{ $i === 0 ? 'open' : '' }}>
            <summary>{{ $faq[0] }}</summary>
            <p>{{ $faq[1] }}</p>
          </details>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== RELATED ===== --}}
<section style="background:#fff;padding:60px 0 80px;">
  <div class="container">
    <div class="section-heading text-center" style="margin-bottom:30px;">
      <h6>Services and Guides</h6>
      <h2 class="as-h4">Learn More Before You Choose</h2>
    </div>
    <div class="row g-3 justify-content-center">
      @php
        $links = [
          [route('social-media'), 'Social media marketing agency in Islamabad'],
          [route('google-meta-advertising'), 'Facebook and Instagram ads'],
          [route('seo-services'), 'SEO services in Pakistan'],
          [route('web-development'), 'Web development company in Islamabad'],
          [url('/blogs/facebook-ads-price-pakistan'), 'Facebook ads price in Pakistan'],
          [url('/blogs/seo-services-price-pakistan'), 'SEO services price in Pakistan'],
          [url('/blogs/social-media-marketing-packages-pakistan'), 'What a social media package includes'],
          [route('contact'), 'Contact Hawks Marketing'],
        ];
      @endphp
      @foreach($links as $l)
      <div class="col-lg-3 col-md-6">
        <a href="{{ $l[0] }}" style="display:block;background:#f8f9fc;border-left:4px solid #f1a51e;border-radius:10px;padding:16px 18px;color:#212741;font-weight:600;text-decoration:none;height:100%;">{{ $l[1] }}</a>
      </div>
      @endforeach
    </div>
  </div>
</section>

@endsection

@section('js')
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}?v=5"></script>
@endsection
