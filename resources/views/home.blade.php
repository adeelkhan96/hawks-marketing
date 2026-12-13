@extends('layouts.base')
@section('title','Hawks Marketing | Digital Marketing Agency')
@section('meta-title','Hawks Marketing | Digital Marketing Agency')
@section('meta-description','Hawks Marketing is a results-driven digital marketing agency specialising in SEO, social media management, content writing, PPC advertising, and custom web development. Grow your brand with us.')
@section('body-class','has-hero')
@php use App\Models\PageContent; @endphp


@section('head')
  {{-- LCP: let the browser fetch the first hero image straight from the HTML (it is a CSS background) --}}
  @php $lcpSlide = \App\Models\BannerSlide::where('active', true)->orderBy('sort_order')->orderBy('id')->first(); @endphp
  @if($lcpSlide)
    <link rel="preload" as="image" href="{{ asset($lcpSlide->image) }}" fetchpriority="high"@if($lcpSlide->mobile_image) media="(min-width: 768px)"@endif>
    @if($lcpSlide->mobile_image)
    <link rel="preload" as="image" href="{{ asset($lcpSlide->mobile_image) }}" fetchpriority="high" media="(max-width: 767px)">
    @endif
  @endif
@endsection

@section('content')


  <!-- ***** Main Banner Area Start ***** -->
  @php
    $bannerSlides = \App\Models\BannerSlide::where('active', true)->orderBy('sort_order')->orderBy('id')->get();
    $bannerCount  = $bannerSlides->count();
    $defaultHeading = 'Transform Your <em>Vision</em> into Digital Success with <em>Hawks Marketing</em>';
    $defaultSubtext = 'At Hawks Marketing, we combine years of experience with modern, data-driven strategies to deliver real, measurable results. Our full-service, customized approach ensures your brand stands out, grows sustainably, and achieves lasting success in the digital space.';
    $defaultImage   = PageContent::getValue('home', 'banner', 'image', 'assets/images/slide-01.jpg');
  @endphp
  <div class="swiper-container" id="top">
    <div class="swiper-wrapper">
      @if($bannerCount > 0)
        @foreach($bannerSlides as $slide)
        <div class="swiper-slide">
          <div class="slide-inner {{ $slide->mobile_image ? '' : 'no-mobile-banner' }}"
               style="background-image:url({{ asset($slide->image) }});{{ $slide->mobile_image ? ' --mobile-bg:url('.asset($slide->mobile_image).');' : '' }}">
            <div class="container">
              <div class="row">
                <div class="col-lg-8">
                  <div class="header-text">
                    @if($slide->heading)
                    <h2>{!! $slide->heading !!}</h2>
                    <div class="div-dec"></div>
                    @endif
                    @if($slide->subtext)
                    <p>{{ $slide->subtext }}</p>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      @else
        <div class="swiper-slide">
          <div class="slide-inner no-mobile-banner" style="background-image:url({{ asset($defaultImage) }})">
            <div class="container">
              <div class="row">
                <div class="col-lg-8">
                  <div class="header-text">
                    <h2>{!! $defaultHeading !!}</h2>
                    <div class="div-dec"></div>
                    <p>{{ $defaultSubtext }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
    @if($bannerCount !== 1)
    <div class="swiper-button-next swiper-button-white"></div>
    <div class="swiper-button-prev swiper-button-white"></div>
    @endif
  </div>
  <!-- ***** Main Banner Area End ***** -->

  <section class="services-grid-section" id="services">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading">
            <h2 class="as-h4">{{ PageContent::getValue('home', 'services', 'heading', 'Digital Marketing Services in Islamabad') }}</h2>
          </div>
        </div>
      </div>
      <div class="row">

        {{-- Digital Marketing Services --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-bullhorn"></i></span>
              <a href="{{ route('our-services') }}#digital-marketing">Digital Marketing Services</a>
            </h3>
            <ul>
              <li><a href="{{ route('seo-services') }}">Search Engine Optimization (SEO)</a></li>
              <li><a href="{{ route('social-media') }}">Social Media Marketing &amp; Management</a></li>
              <li><a href="{{ route('ppc-advertising') }}">Pay-Per-Click Advertising (PPC)</a></li>
              <li><a href="{{ route('google-meta-advertising') }}">Google &amp; Meta Advertisement</a></li>
            </ul>
          </div>
        </div>

        {{-- Designing --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-paintbrush"></i></span>
              <a href="{{ route('our-services') }}#designing">Designing</a>
            </h3>
            <ul>
              <li><a href="{{ route('graphic-designing') }}">Graphic Designing</a></li>
              <li><a href="{{ route('ui-ux-designing') }}">UI/UX Designing</a></li>
              <li><a href="{{ route('video-editing') }}">Video Editing</a></li>
              <li><a href="{{ route('social-media-design') }}">Social Media Design</a></li>
              <li><a href="{{ route('logo-designing') }}">Logo Designing</a></li>
            </ul>
          </div>
        </div>

        {{-- Branding --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-certificate"></i></span>
              <a href="{{ route('our-services') }}#branding">Branding</a>
            </h3>
            <ul>
              <li><a href="{{ route('branding-strategy') }}">Branding Strategy Services</a></li>
              <li><a href="{{ route('branding-service') }}">Branding Service</a></li>
              <li><a href="{{ route('brand-manual') }}">Brand Manual Document</a></li>
            </ul>
          </div>
        </div>

        {{-- IT Solution --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-laptop-code"></i></span>
              <a href="{{ route('our-services') }}#it-solution">IT Solution</a>
            </h3>
            <ul>
              <li><a href="{{ route('web-development') }}">Website Design and Development</a></li>
              <li><a href="{{ route('custom-website-development') }}">Custom Website Development</a></li>
              <li><a href="{{ route('ecommerce-development') }}">Ecommerce Web Development</a></li>
              <li><a href="{{ route('app-development') }}">App Development</a></li>
            </ul>
          </div>
        </div>

        {{-- Content Creation --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-pen-nib"></i></span>
              <a href="{{ route('our-services') }}#content-creation">Content Creation</a>
            </h3>
            <ul>
              <li><a href="{{ route('social-media-content-marketing') }}">Social Media Content Marketing</a></li>
              <li><a href="{{ route('social-media-content-creation') }}">Social Media Content Creation</a></li>
              <li><a href="{{ route('content-writing') }}">Website Content Writing</a></li>
              <li><a href="{{ route('blog-writing') }}">Blog Writing</a></li>
            </ul>
          </div>
        </div>

        {{-- Other Services --}}
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="service-category-card">
            <h3>
              <span class="scc-icon"><i class="fas fa-handshake"></i></span>
              <a href="{{ route('our-services') }}#other-services">Other Services</a>
            </h3>
            <ul>
              <li><a href="{{ route('business-analysis') }}">Business Analysis</a></li>
              <li><a href="{{ route('consultation') }}">Consultation</a></li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="simple-cta">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <h2>Ready to <em>Accelerate</em> Your <strong>Digital Success?</strong></h2>
        </div>
        <div class="col-lg-7">
          <div class="buttons">
            <div class="orange-button">
              <a href="{{ route('contact') }}">Get Started Today</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-us" id="about">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading">
            <p class="eyebrow">About Us</p>
            <h2 class="as-h4">{{ PageContent::getValue('home', 'about', 'heading', 'Know Us Better') }}</h2>
          </div>
        </div>
        <div class="col-lg-8">
          {{-- <div class="naccs">
            <div class="tabs">
              <div class="row">
                <div class="col-lg-12">
                  <div class="menu">
                    <div class="active gradient-border"><span>Web Design</span></div>
                    <div class="gradient-border"><span>Graphics</span></div>
                    <div class="gradient-border"><span>Web Coding</span></div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <ul class="nacc">
                    <li class="active">
                      <div>
                        <div class="main-list">
                          <span class="title">Project Title</span>
                          <span class="title">Budget</span>
                          <span class="title">Deadline</span>
                          <span class="title">Client</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Website Redesign</span>
                          <span class="item">$1,500 to $2,200</span>
                          <span class="item">2022 Dec 12</span>
                          <span class="item">Web Biz</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Website Renovation</span>
                          <span class="item">$2,500 to $3,600</span>
                          <span class="item">2022 Dec 10</span>
                          <span class="item">Online Ads</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Marketing Plan</span>
                          <span class="item">$2,500 to $4,200</span>
                          <span class="item">2022 Dec 8</span>
                          <span class="item">Web Biz</span>
                        </div>
                        <div class="list-item last-item">
                          <span class="item item-title">All-new Website</span>
                          <span class="item">$3,000 to $6,600</span>
                          <span class="item">2022 Dec 2</span>
                          <span class="item">Web Presence</span>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div>
                        <div class="main-list">
                          <span class="title">Project Title</span>
                          <span class="title">Budget</span>
                          <span class="title">Deadline</span>
                          <span class="title">Client</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Graphics Redesign</span>
                          <span class="item">$500 to $800</span>
                          <span class="item">2022 Nov 24</span>
                          <span class="item">Media One</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Digital Graphics</span>
                          <span class="item">$1,500 to $3,000</span>
                          <span class="item">2022 Nov 18</span>
                          <span class="item">Second Media</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">New Artworks</span>
                          <span class="item">$2,200 to $4,400</span>
                          <span class="item">2022 Nov 10</span>
                          <span class="item">Artwork Push</span>
                        </div>
                        <div class="list-item last-item">
                          <span class="item item-title">Complex Arts</span>
                          <span class="item">$1,100 to $2,400</span>
                          <span class="item">2022 Nov 3</span>
                          <span class="item">Media One</span>
                        </div>
                    </li>
                    <li>
                      <div>
                        <div class="main-list">
                          <span class="title">Project Title</span>
                          <span class="title">Budget</span>
                          <span class="title">Estimated</span>
                          <span class="title">Technology</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Backend Coding</span>
                          <span class="item">$2,000 to $5,000</span>
                          <span class="item">2022 Nov 28</span>
                          <span class="item">PHP MySQL</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">New Web App</span>
                          <span class="item">$1,500 to $3,000</span>
                          <span class="item">2022 Nov 18</span>
                          <span class="item">Python Programming</span>
                        </div>
                        <div class="list-item">
                          <span class="item item-title">Frontend Interactions</span>
                          <span class="item">$3,000 to $6,000</span>
                          <span class="item">2022 Nov 10</span>
                          <span class="item">JavaScripts</span>
                        </div>
                        <div class="list-item last-item">
                          <span class="item item-title">Video Creations</span>
                          <span class="item">$1,800 to $4,400</span>
                          <span class="item">2022 Nov 3</span>
                          <span class="item">Multimedia</span>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div> --}}
          <h1 class="h2">{{ PageContent::getValue('home', 'about', 'subheading', \App\Support\Seo::h1('home')) }}</h1>
          <p style="margin-top: 2rem">{{ PageContent::getValue('home', 'about', 'body', 'With proven track record and industry expertise, Hawks Marketing ranks among the premier digital marketing agencies, empowering organizations with goal-oriented digital strategies. Our talented professionals understand your unique vision and develop customized marketing initiatives that deliver quantifiable growth. We blend innovation, insights, and execution to enhance your brand\'s visibility and performance. At Hawks Marketing, your growth is our mission—we succeed when you thrive.') }}</p>
        </div>
        <div class="col-lg-4">
          <div class="right-content">
            <h2>{{ PageContent::getValue('home', 'about', 'right_heading', 'Our Approach') }}</h2>
            <p><strong>Data-Powered</strong> — {{ PageContent::getValue('home', 'about', 'data_powered', 'Decisions backed by analytics and validated metrics, guaranteeing genuine ROI and continuous expansion.') }}</p>
            <p><strong>Client-Centered</strong> — {{ PageContent::getValue('home', 'about', 'client_centered', 'Your audience, objectives, and marketplace at the heart of every strategy we craft.') }}</p>
            <p><strong>Results-Focused</strong> — {{ PageContent::getValue('home', 'about', 'results_focused', 'Every interaction, view, and transaction contributes to tangible business results for your organization.') }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- <section class="calculator">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div class="left-image">
            <img src="{{ asset('assets/images/calculator-image.png') }}" alt="">
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>Your Freedom</h6>
            <h4>Get a Financial Plan</h4>
          </div>
          <form id="calculate" action="" method="get">
            <div class="row">
              <div class="col-lg-6">
                <fieldset>
                  <label for="name">Your Name</label>
                  <input type="name" name="name" id="name" placeholder="" autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset>
                  <label for="email">Your Email</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Subject</label>
                  <input type="subject" name="subject" id="subject" placeholder="" autocomplete="on" >
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="chooseOption" class="form-label">Your Reason</label>
                  <select name="Category" class="form-select" aria-label="Default select example" id="chooseOption" onchange="this.form.click()">
                      <option selected>Choose an Option</option>
                      <option type="checkbox" name="option1" value="Online Banking">Online Banking</option>
                      <option value="Financial Control">Financial Control</option>
                      <option value="Yearly Profit">Yearly Profit</option>
                      <option value="Crypto Investment">Crypto Investment</option>
                  </select>
              </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Submit Now</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section> --}}

  <section class="stats-section">
    <div class="container">
      <div class="row text-center">
        <div class="col-lg-3 col-sm-6">
          <div class="stat-item">
            <div class="stat-num">{{ PageContent::getValue('home', 'stats', 'clients_num', '50+') }}</div>
            <p>{{ PageContent::getValue('home', 'stats', 'clients_label', 'Happy Clients') }}</p>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-item">
            <div class="stat-num">{{ PageContent::getValue('home', 'stats', 'projects_num', '100+') }}</div>
            <p>{{ PageContent::getValue('home', 'stats', 'projects_label', 'Projects Completed') }}</p>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-item">
            <div class="stat-num">{{ PageContent::getValue('home', 'stats', 'services_num', '9+') }}</div>
            <p>{{ PageContent::getValue('home', 'stats', 'services_label', 'Core Services') }}</p>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-item">
            <div class="stat-num">{{ PageContent::getValue('home', 'stats', 'experience_num', '5+') }}</div>
            <p>{{ PageContent::getValue('home', 'stats', 'experience_label', 'Years Experience') }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @php $testimonials = \App\Models\Testimonial::where('active', true)->orderBy('sort_order')->orderBy('id')->get(); @endphp
  @if($testimonials->isNotEmpty())
  <section class="testimonials" id="testimonials">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading">
            <h6>Testimonials</h6>
            <h2 class="as-h4">What Our Clients Say</h2>
          </div>
        </div>
        <div class="col-lg-10 offset-lg-1">
          <div class="owl-testimonials owl-carousel" style="position:relative; z-index:5;">
            @foreach($testimonials as $t)
            <div class="item">
              <i class="fa fa-quote-left"></i>
              <p>“{{ $t->message }}”</p>
              <h4>{{ $t->name }}</h4>
              <span>{{ $t->position }}</span>
              @if($t->image)
              <div class="right-image">
                <img src="{{ asset($t->image) }}" alt="{{ $t->name }}">
              </div>
              @endif
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  @php $companies = \App\Models\Company::where('active', true)->orderBy('sort_order')->orderBy('id')->get(); @endphp
  <section class="partners" style="background:#212741;margin-top:0;padding:55px 0 65px;">
    <div class="container">
      <div class="text-center mb-4">
        <p style="color:#f1a51e;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">Trusted By</p>
        <h2 style="color:#fff;font-size:22px;font-weight:700;margin:0;">Our Clients</h2>
      </div>
      <div class="owl-carousel owl-clients">
        @if($companies->isNotEmpty())
          @foreach($companies as $company)
          <div class="item text-center">
            <img src="{{ asset($company->logo) }}" alt="{{ $company->name }} logo" loading="lazy"
                 style="max-height:90px;width:auto;max-width:180px;margin:0 auto;display:block;object-fit:contain;opacity:.85;transition:opacity .3s;">
          </div>
          @endforeach
        @else
          @for($i = 0; $i < 6; $i++)
          <div class="item text-center">
            <img src="{{ asset('assets/images/client-01.png') }}" alt="" loading="lazy"
                 style="max-height:90px;width:auto;max-width:180px;margin:0 auto;display:block;object-fit:contain;opacity:.85;">
          </div>
          @endfor
        @endif
      </div>
    </div>
  </section>

@endsection
  @section('js')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/swiper.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}?v=5"></script>
    <script>
        var interleaveOffset = 0.5;
        var bannerCount = {{ $bannerCount > 0 ? $bannerCount : 1 }};
        var multiSlide  = bannerCount > 1;

      var swiperOptions = {
        loop: multiSlide,
        speed: 1000,
        grabCursor: multiSlide,
        watchSlidesProgress: true,
        mousewheelControl: false,
        keyboardControl: multiSlide,
        autoplay: multiSlide ? { delay: 5000, disableOnInteraction: false } : false,
        navigation: multiSlide ? {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev"
        } : false,
        on: {
          progress: function() {
            var swiper = this;
            for (var i = 0; i < swiper.slides.length; i++) {
              var slideProgress = swiper.slides[i].progress;
              var innerOffset = swiper.width * interleaveOffset;
              var innerTranslate = slideProgress * innerOffset;
              swiper.slides[i].querySelector(".slide-inner").style.transform =
                "translate3d(" + innerTranslate + "px, 0, 0)";
            }
          },
          touchStart: function() {
            var swiper = this;
            for (var i = 0; i < swiper.slides.length; i++) {
              swiper.slides[i].style.transition = "";
            }
          },
          setTransition: function(speed) {
            var swiper = this;
            for (var i = 0; i < swiper.slides.length; i++) {
              swiper.slides[i].style.transition = speed + "ms";
              swiper.slides[i].querySelector(".slide-inner").style.transition =
                speed + "ms";
            }
          }
        }
      };

      var swiper = new Swiper(".swiper-container", swiperOptions);

      // Override nav background scroll logic � use banner height, not header-text height.
      // custom.js registers its handler first; this one fires after and corrects the class.
      (function() {
        function updateNav() {
          var scroll    = $(window).scrollTop();
          var threshold = ($('#top').outerHeight() || 620) - ($('header').outerHeight() || 80);
          if (scroll < threshold) {
            $('header').removeClass('background-header');
          } else {
            $('header').addClass('background-header');
          }
        }
        $(window).on('scroll.homeNav', updateNav);
        updateNav(); // initialise on page load
      })();

      // Client logos carousel
      if ($('.owl-clients').length) {
        $('.owl-clients').owlCarousel({
          loop: true,
          autoplay: true,
          autoplayTimeout: 2500,
          autoplayHoverPause: true,
          smartSpeed: 700,
          nav: false,
          dots: false,
          margin: 30,
          responsive: {
            0:    { items: 2 },
            480:  { items: 3 },
            768:  { items: 4 },
            1000: { items: 6 }
          }
        });
      }

      // Testimonials carousel
      if ($('.owl-testimonials').length) {
        $('.owl-testimonials').owlCarousel({
          items: 1,
          loop: true,
          autoplay: true,
          autoplayTimeout: 6000,
          smartSpeed: 700,
          nav: false,
          dots: true,
          animateOut: 'fadeOut',
        });
      }
    </script>
@endsection
