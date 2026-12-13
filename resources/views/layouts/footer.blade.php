
<footer class="hawks-footer">
  <div class="container">
    <div class="row footer-top">

      {{-- Brand --}}
      <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
        <div class="footer-brand">
          <a href="{{ route('home') }}" aria-label="Hawks Marketing home">
            <img src="{{ asset('assets/images/logo-130.webp') }}" alt="" class="footer-logo" width="60" height="60" loading="lazy">
          </a>
          <p class="footer-tagline">Connecting Brands To The Future</p>
          <div class="footer-social">
            <a href="https://www.instagram.com/hawksmarketing.pk" target="_blank" rel="noopener" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com/profile.php?id=61577364703717" target="_blank" rel="noopener" title="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/company/the-hawks-marketing" target="_blank" rel="noopener" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>

      {{-- Quick Links --}}
      <div class="col-lg-2 col-md-6 mb-5 mb-lg-0">
        <h2 class="footer-col-heading">Quick Links</h2>
        <ul class="footer-links">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about-us') }}">About Us</a></li>
          <li><a href="{{ route('our-services') }}">Our Services</a></li>
          <li><a href="{{ route('clients') }}">Clients</a></li>
          <li><a href="{{ route('career') }}">Career</a></li>
          <li><a href="{{ route('blogs') }}">Blogs</a></li>
          <li><a href="{{ route('packages') }}">Packages</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </div>

      {{-- Services --}}
      <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
        <h2 class="footer-col-heading">Our Services</h2>
        <div class="row">
          <div class="col-6">
            <ul class="footer-links">
              <li><a href="{{ route('seo-services') }}">SEO Services</a></li>
              <li><a href="{{ route('social-media') }}">Social Media Management</a></li>
              <li><a href="{{ route('ppc-advertising') }}">PPC Advertising</a></li>
              <li><a href="{{ route('graphic-designing') }}">Graphic Designing</a></li>
              <li><a href="{{ route('ui-ux-designing') }}">UI/UX Design</a></li>
              <li><a href="{{ route('video-editing') }}">Video Editing</a></li>
              <li><a href="{{ route('logo-designing') }}">Logo Designing</a></li>
            </ul>
          </div>
          <div class="col-6">
            <ul class="footer-links">
              <li><a href="{{ route('web-development') }}">Web Development</a></li>
              <li><a href="{{ route('app-development') }}">App Development</a></li>
              <li><a href="{{ route('branding-service') }}">Branding</a></li>
              <li><a href="{{ route('content-writing') }}">Content Creation</a></li>
              <li><a href="{{ route('blog-writing') }}">Blog Writing</a></li>
              <li><a href="{{ route('business-analysis') }}">Business Analysis</a></li>
              <li><a href="{{ route('consultation') }}">Consultation</a></li>
            </ul>
          </div>
        </div>
      </div>

      {{-- Contact --}}
      <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
        <h2 class="footer-col-heading">Contact Us</h2>
        @php $nap = \App\Support\Seo::config('nap'); @endphp
        <ul class="footer-contact-list">
          <li>
            <i class="fas fa-map-marker-alt"></i>
            <span>{{ $nap['address'] }}</span>
          </li>
          <li>
            <i class="fas fa-phone-alt"></i>
            <span>Phone: <a href="tel:{{ $nap['phone_e164'] }}">{{ $nap['phone'] }}</a></span>
          </li>
          <li>
            <i class="fab fa-whatsapp"></i>
            <span>WhatsApp: <a href="{{ $nap['whatsapp_url'] }}" target="_blank" rel="noopener">{{ $nap['whatsapp'] }}</a></span>
          </li>
          <li>
            <i class="fas fa-envelope"></i>
            <a href="mailto:{{ $nap['email'] }}">{{ $nap['email'] }}</a>
          </li>
        </ul>
      </div>

    </div>{{-- /.row footer-top --}}

    <div class="footer-bottom">
      <p>&copy; 2026 Hawks Marketing. All Rights Reserved.</p>
    </div>

  </div>
</footer>
