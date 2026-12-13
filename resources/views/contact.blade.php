@extends('layouts.base')
@section('title','Contact Us | Hawks Marketing')
@section('meta-title','Contact Us | Hawks Marketing')
@section('meta-description','Get in touch with Hawks Marketing. Whether you need SEO, social media management, content writing, or web development, our team is ready to help your brand grow.')

@section('head')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <style>
    #contact select.contact-select { width: 100%; height: 50px; background-color: #f7f7f7; color: #212741; border-radius: 5px; border: none; padding: 0 15px; font-size: 14px; outline: none; margin-bottom: 30px; appearance: auto; cursor: pointer; }
    #contact select.contact-select:invalid { color: #6b7280; }
  </style>
@endsection

@section('content')
@php use App\Models\PageContent as PC; $p = 'contact'; @endphp

  {{-- Page Intro --}}
  <section class="contact-us-form page-top-offset">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading">
            <h6>Get In Touch</h6>
            <h1>{{ PC::getValue($p, 'intro', 'heading', \App\Support\Seo::h1('contact')) }}</h1>
          </div>
        </div>
        <div class="col-lg-10 offset-lg-1">
          <p class="text-center mb-4" style="color:#666;">{{ PC::getValue($p, 'intro', 'description', 'For inquiries, collaborations, or project discussions, reach out to Hawks Marketing. Our team is available to understand your requirements and provide tailored marketing solutions for your business needs.') }}</p>
        </div>
      </div>

      {{-- Contact Form --}}
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <form id="contact" action="{{ route('contact.submit') }}" method="post">
            @csrf
            {{-- Bot traps: a field people never see, and when the form was opened --}}
            <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
              <label for="company_website">Leave this field empty</label>
              <input type="text" name="company_website" id="company_website" tabindex="-1" autocomplete="off" value="">
            </div>
            <input type="hidden" name="form_token" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
            @php
              $packages = ['basic' => 'Basic (Rs 30,000/month)', 'standard' => 'Standard (Rs 40,000/month)', 'advanced' => 'Advanced (Rs 55,000/month)', 'premium' => 'Premium (Rs 70,000/month)'];
              $package  = old('package', request('package'));
              $package  = array_key_exists($package, $packages) ? $package : null;
            @endphp
            @if($package)
              <input type="hidden" name="package" value="{{ $package }}">
              <p class="text-center mb-3" style="color:#212741;font-weight:600;">Package: {{ $packages[$package] }}</p>
            @endif
            <div class="row">
              <div class="col-lg-6">
                <fieldset>
                  <label for="name" class="visually-hidden">Name</label>
                  <input type="text" name="name" id="name" placeholder="Name..." autocomplete="name" required value="{{ old('name') }}">
                  @error('name')<span style="color:#f1a51e; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>@enderror
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset>
                  <label for="email" class="visually-hidden">Email</label>
                  <input type="email" name="email" id="email" placeholder="Email..." autocomplete="email" required value="{{ old('email') }}">
                  @error('email')<span style="color:#f1a51e; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>@enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="phone" class="visually-hidden">Phone number</label>
                  <input type="tel" name="phone" id="phone" placeholder="Phone / WhatsApp Number..." autocomplete="tel" required value="{{ old('phone') }}">
                  @error('phone')<span style="color:#f1a51e; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>@enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  @php $service = old('service', $package ? 'Monthly Marketing Package' : ''); @endphp
                  <label for="service" class="visually-hidden">What do you need help with?</label>
                  <select name="service" id="service" required class="contact-select">
                    <option value="" disabled {{ $service ? '' : 'selected' }}>What do you need help with?</option>
                    @foreach(\App\Http\Controllers\ContactController::SERVICES as $opt)
                      <option value="{{ $opt }}" {{ $service === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                  </select>
                  @error('service')<span style="color:#f1a51e; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>@enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message" class="visually-hidden">Message (optional)</label>
                  <textarea name="message" id="message" placeholder="Message (Optional)...">{{ old('message') }}</textarea>
                  @error('message')<span style="color:#f1a51e; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>@enderror
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Send</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  {{-- Contact Details --}}
  <section class="map">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1 mb-5">
          <div class="row text-center">
            <div class="col-lg-4">
              <div class="info-item">
                <i class="fa fa-map-marked-alt"></i>
                <h4>Address</h4>
                @php $nap = \App\Support\Seo::config('nap'); @endphp
                <p style="color:#666; font-size:14px; line-height:1.7; margin:0;">{{ PC::getValue($p, 'info', 'address', $nap['address']) }}</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="info-item">
                <i class="fa fa-envelope"></i>
                <h4>Email</h4>
                @php $email = PC::getValue($p, 'info', 'email1', $nap['email']); @endphp
                <a href="mailto:{{ $email }}">{{ $email }}</a>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="info-item">
                <i class="fa fa-phone"></i>
                <h4>Contact</h4>
                @php $phone = PC::getValue($p, 'info', 'phone1', $nap['phone']); $whatsapp = PC::getValue($p, 'info', 'phone2', $nap['whatsapp']); @endphp
                Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a><br>
                WhatsApp: <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ $whatsapp }}</a>
              </div>
            </div>
          </div>
        </div>

        {{-- Social Links --}}
        <div class="col-lg-10 offset-lg-1 text-center mb-5">
          <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
            <a href="https://www.instagram.com/hawksmarketing.pk" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:50%;background:#212741;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;text-decoration:none;transition:background .2s;" onmouseover="this.style.background='#f1a51e'" onmouseout="this.style.background='#212741'"><i class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com/profile.php?id=61577364703717" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:50%;background:#212741;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;text-decoration:none;transition:background .2s;" onmouseover="this.style.background='#f1a51e'" onmouseout="this.style.background='#212741'"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/company/the-hawks-marketing" target="_blank" rel="noopener" style="width:44px;height:44px;border-radius:50%;background:#212741;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;text-decoration:none;transition:background .2s;" onmouseover="this.style.background='#f1a51e'" onmouseout="this.style.background='#212741'"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>

        <div class="col-lg-12">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d212644.89172859892!2d72.92129590323809!3d33.61629290045467!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38dfbfd07891722f%3A0x6059515c3bdb02b6!2sIslamabad%2C%20Pakistan!5e0!3m2!1sen!2sde!4v1753904067987!5m2!1sen!2sde" width="100%" height="420px" frameborder="0" style="border:0; border-radius:10px; position:relative; z-index:2;" allowfullscreen=""></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection

@section('js')
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}?v=5"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  @if(session('success'))
  <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'generate_lead', form: 'contact', package_tier: @json(session('package')) });
    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: 'toast-bottom-right',
      timeOut: 6000,
      extendedTimeOut: 2000,
      showEasing: 'swing',
      hideEasing: 'linear',
      showMethod: 'fadeIn',
      hideMethod: 'fadeOut'
    };
    toastr.success(@json(session('success')), 'Message Sent!');
  </script>
  @endif
@endsection

