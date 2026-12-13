{{-- Related services + packages call-out (internal linking). Anchor text is the target page's keyword. --}}
<section class="related-services">
  <div class="container">
    <div class="section-heading text-center mb-4">
      <h6>Keep Exploring</h6>
      <h2 class="as-h4">Related Services</h2>
    </div>
    <div class="row g-4 justify-content-center">
      @foreach($related as $routeName => $anchor)
        @continue(! Route::has($routeName))
        <div class="col-lg-3 col-md-6">
          <a class="rs-card" href="{{ route($routeName) }}">
            <span>{{ \App\Support\Seo::config("pages.$routeName.crumb", 'Service') }}</span>
            <strong>{{ ucfirst($anchor) }}</strong>
          </a>
        </div>
      @endforeach
    </div>

    <div class="packages-callout">
      <div>
        <strong>Monthly packages from Rs 30,000</strong>
        Four fixed social media and digital marketing packages. Ad spend is billed separately.
      </div>
      <a href="{{ route('packages') }}">See our monthly packages</a>
    </div>
  </div>
</section>
