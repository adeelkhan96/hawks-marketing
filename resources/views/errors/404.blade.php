@extends('layouts.base')
@section('title', 'Page Not Found | Hawks Marketing')
@section('meta-description', 'The page you were looking for does not exist. Browse Hawks Marketing services, packages and guides, or contact our Islamabad team.')
@section('robots', 'noindex, follow')

@section('content')
<section style="background:linear-gradient(135deg,#212741 0%,#1a2155 100%);padding:150px 0 90px;text-align:center;">
  <div class="container">
    <div style="color:#f1a51e;font-size:90px;font-weight:800;line-height:1;">404</div>
    <h1 style="color:#fff;font-size:34px;font-weight:800;margin:16px 0 12px;">This page could not be found</h1>
    <p style="color:rgba(255,255,255,.7);font-size:16px;max-width:520px;margin:0 auto;">
      The link may be old or mistyped. These pages will get you where you need to go.
    </p>
  </div>
</section>
<section style="background:#f8f9fc;padding:60px 0 90px;">
  <div class="container">
    <div class="row g-3 justify-content-center">
      @foreach([
        [route('home'), 'Home', 'fas fa-home'],
        [route('our-services'), 'Our Services', 'fas fa-th-large'],
        [route('packages'), 'Packages', 'fas fa-box-open'],
        [route('blogs'), 'Blog', 'fas fa-newspaper'],
        [route('contact'), 'Contact Us', 'fas fa-envelope'],
      ] as $l)
      <div class="col-lg-2 col-md-4 col-6">
        <a href="{{ $l[0] }}" style="display:block;background:#fff;border-radius:12px;padding:24px 12px;text-align:center;color:#212741;font-weight:700;text-decoration:none;box-shadow:0 4px 20px rgba(33,39,65,.06);">
          <i class="{{ $l[2] }}" style="display:block;color:#f1a51e;font-size:22px;margin-bottom:10px;"></i>{{ $l[1] }}
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection

@section('js')
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}?v=4"></script>
@endsection
