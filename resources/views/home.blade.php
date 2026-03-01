@extends('layouts.site')

@section('content')

@php
  // =========================================================
  // FALLBACK DATA (safe, never breaks)
  // =========================================================
  $services = $services ?? [
    [
      'title' => 'Web Design',
      'text'  => 'Modern, mobile-first websites designed to convert and reflect your brand.',
      'icon'  => 'fa-solid fa-pen-ruler',
    ],
    [
      'title' => 'Web Development',
      'text'  => 'Custom Laravel builds, portals, dashboards, and integrations — clean and scalable.',
      'icon'  => 'fa-solid fa-code',
    ],
    [
      'title' => 'App Development',
      'text'  => 'iOS & Android apps, MVPs, and companion apps — built fast with a product mindset.',
      'icon'  => 'fa-solid fa-mobile-screen-button',
    ],
  ];

  // Normalize controller-provided services to ALWAYS have an icon
  $services = collect($services)->map(function ($s) {
    $title = strtolower($s['title'] ?? '');

    $defaultIcon =
      str_contains($title, 'design') ? 'fa-solid fa-pen-ruler' :
      (str_contains($title, 'app') ? 'fa-solid fa-mobile-screen-button' :
      (str_contains($title, 'develop') ? 'fa-solid fa-code' : 'fa-solid fa-circle'));

    $s['icon'] = $s['icon'] ?? $defaultIcon;
    $s['text'] = $s['text'] ?? ($s['description'] ?? '');
    $s['title'] = $s['title'] ?? 'Service';

    return $s;
  })->toArray();

  $reviews = $reviews ?? [
    [
      'text' => 'Cre8Hub delivered exactly what we needed — fast, professional, and super responsive throughout.',
      'name' => 'Sarah A.',
      'website' => 'sarahandco.co.uk',
      'url' => 'https://sarahandco.co.uk',
    ],
    [
      'text' => 'Our site is now clean, modern, and loads instantly. The process was smooth from start to finish.',
      'name' => 'Michael T.',
      'website' => 'mtconsulting.co.uk',
      'url' => 'https://mtconsulting.co.uk',
    ],
    [
      'text' => 'Great communication, great execution. We launched our MVP quickly and it looks premium.',
      'name' => 'Amina K.',
      'website' => 'aminastudio.com',
      'url' => 'https://aminastudio.com',
    ],
  ];

  $process = $process ?? [
    ['title' => 'Discovery', 'text' => 'Clarify goals, users, scope, and what “success” looks like.'],
    ['title' => 'Design', 'text' => 'Wireframes + clean UI that’s simple, modern, and conversion-focused.'],
    ['title' => 'Build', 'text' => 'Fast, reliable delivery with clean code and regular updates.'],
    ['title' => 'Launch', 'text' => 'Deploy, test, and support improvements after go-live.'],
  ];
@endphp

{{-- =========================================================
  HERO
========================================================= --}}
<section id="home" class="relative min-h-[86vh] overflow-hidden">
  <div class="absolute inset-0">
    <img src="{{ asset('images/hero.jpg') }}" alt="" class="h-full w-full object-cover object-center" />
    <div class="absolute inset-0 bg-slate-950/20"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/55 to-brand-900/35"></div>
    <div class="absolute inset-0 opacity-40 [background:radial-gradient(700px_circle_at_30%_30%,rgba(139,61,255,.35),transparent_60%)]"></div>
  </div>

  <div class="relative max-w-[1200px] mx-auto px-4 py-20 md:py-28">
    <div class="max-w-2xl">
      <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/10 px-4 py-2 text-sm font-extrabold text-white/90">
        Web Design • Development • App Development • Consulting
      </div>

      <h1 class="mt-8 text-4xl md:text-6xl font-extrabold leading-tight text-white">
        Cre8 High-impact<br class="hidden md:block" />
        Websites & Apps
      </h1>

      <p class="mt-6 text-white/80 text-lg leading-relaxed">
        Bespoke websites and mobile apps that look professional, load fast, and convert —
        built clean, lean, and ready to scale.
      </p>

      <div class="mt-10 flex flex-wrap gap-4">
        <a href="#contact"
           class="inline-flex items-center justify-center rounded-xl bg-brand-600 px-7 py-3 font-extrabold text-white hover:bg-brand-700 transition">
          Get Quote
        </a>

        <a href="#services"
           class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/5 px-7 py-3 font-extrabold text-white hover:bg-white/10 transition">
          View Services
        </a>
      </div>

      <div class="mt-10 grid gap-3 sm:grid-cols-3 text-white/80">
        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
          <div class="text-white font-extrabold">Fast delivery</div>
          <div class="text-sm">MVPs and launches</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
          <div class="text-white font-extrabold">Clean builds</div>
          <div class="text-sm">No bloat, no builders</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
          <div class="text-white font-extrabold">Growth ready</div>
          <div class="text-sm">SEO + performance first</div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- =========================================================
  ABOUT
========================================================= --}}
<section id="about" class="bg-white">
  <div class="max-w-[1200px] mx-auto px-4 py-16 md:py-20">
    <div class="grid gap-10 md:grid-cols-2 md:items-center">
      <div>
        <p class="text-sm font-extrabold uppercase tracking-wide text-brand-700">About</p>
        <h2 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">
          Clean design. Fast builds. Real results.
        </h2>

        <p class="mt-4 text-slate-600 leading-relaxed">
          Cre8Hub is a web & app development studio focused on building modern digital products that look sharp,
          run fast, and help businesses grow. No page builders. No unnecessary complexity — just solid execution.
        </p>

        <ul class="mt-6 space-y-3 text-slate-700 font-semibold">
          <li>✅ Mobile-first websites & landing pages</li>
          <li>✅ iOS/Android apps (MVP → v1 → growth)</li>
          <li>✅ Fast performance + SEO foundations</li>
        </ul>

        <div class="mt-8 flex flex-wrap gap-3">
          <span class="inline-flex items-center rounded-full bg-slate-50 border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Laravel</span>
          <span class="inline-flex items-center rounded-full bg-slate-50 border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">APIs & Integrations</span>
          <span class="inline-flex items-center rounded-full bg-slate-50 border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">React / Flutter (as needed)</span>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 shadow-soft">
        <p class="text-sm font-extrabold uppercase tracking-wide text-slate-500">What you get</p>
        <div class="mt-5 grid gap-4">
          <div class="rounded-2xl bg-white border border-slate-200 p-5">
            <div class="font-extrabold text-slate-900">A product that converts</div>
            <div class="mt-1 text-slate-600">Clear messaging, strong UX, and call-to-actions that make sense.</div>
          </div>
          <div class="rounded-2xl bg-white border border-slate-200 p-5">
            <div class="font-extrabold text-slate-900">Reliable engineering</div>
            <div class="mt-1 text-slate-600">Performance, security, and a setup you can maintain.</div>
          </div>
          <div class="rounded-2xl bg-white border border-slate-200 p-5">
            <div class="font-extrabold text-slate-900">Ongoing improvements</div>
            <div class="mt-1 text-slate-600">Iterate after launch — features, fixes, and upgrades.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- =========================================================
  SERVICES
========================================================= --}}
<section id="services" class="bg-slate-50 border-y border-slate-200">
  <div class="max-w-[1200px] mx-auto px-4 py-16 md:py-20">
    <div class="max-w-2xl">
      <p class="text-sm font-extrabold uppercase tracking-wide text-brand-700">Services</p>
      <h2 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">
        Websites, apps, and clean builds
      </h2>
      <p class="mt-4 text-slate-600 leading-relaxed">
        Choose a service or combine them into a complete package.
      </p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
      @foreach($services as $s)
        <div class="rounded-3xl bg-white border border-slate-200 p-7 shadow-soft">
          <div class="h-12 w-12 rounded-2xl bg-brand-100 border border-brand-200 flex items-center justify-center">
            <i class="{{ $s['icon'] }} text-brand-700 text-lg"></i>
          </div>

          <h3 class="mt-5 text-xl font-extrabold text-slate-900">{{ $s['title'] }}</h3>
          <p class="mt-2 text-slate-600 leading-relaxed">{{ $s['text'] }}</p>

          <div class="mt-5 text-sm text-slate-500 font-semibold">
            Ideal for: <span class="text-slate-700">startups, SMEs, teams</span>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-14 rounded-3xl bg-white border border-slate-200 p-8 md:p-10 shadow-soft">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
          <p class="text-sm font-extrabold uppercase tracking-wide text-brand-700">Process</p>
          <h3 class="mt-2 text-2xl md:text-3xl font-extrabold text-slate-900">Simple, structured delivery</h3>
        </div>
        <a href="#contact" class="text-sm font-extrabold text-brand-700 hover:text-brand-800 transition">
          Start a project →
        </a>
      </div>

      <div class="mt-8 grid gap-5 md:grid-cols-4">
        @foreach($process as $p)
          <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5">
            <div class="text-brand-700 font-extrabold">{{ $p['title'] }}</div>
            <div class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $p['text'] }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- =========================================================
  REVIEWS
========================================================= --}}
<section id="reviews" class="bg-white">
  <div class="max-w-[1200px] mx-auto px-4 py-16 md:py-20">
    <div class="max-w-2xl">
      <p class="text-sm font-extrabold uppercase tracking-wide text-brand-700">Reviews</p>
      <h2 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">
        Trusted by clients who value speed & quality
      </h2>
      <p class="mt-4 text-slate-600 leading-relaxed">
        Real feedback from websites, apps, and consulting work.
      </p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
      @foreach($reviews as $r)
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-7 shadow-soft">
          <div class="flex items-center gap-1 text-amber-400">
            @for($i=0; $i<5; $i++)
              <i class="fa-solid fa-star"></i>
            @endfor
          </div>

          <p class="mt-4 text-slate-700 leading-relaxed font-semibold">
            “{{ $r['text'] }}”
          </p>

          <div class="mt-6 pt-5 border-t border-slate-200">
            <div class="font-extrabold text-slate-900">{{ $r['name'] }}</div>

            @if(!empty($r['website']))
              <a href="{{ $r['url'] ?? '#' }}" target="_blank" rel="noopener"
                 class="mt-1 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800 transition">
                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                {{ $r['website'] }}
              </a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- =========================================================
  CONTACT
========================================================= --}}
<section id="contact" class="bg-white">
  <div class="max-w-[1200px] mx-auto px-4 py-16 md:py-20">
    <div class="grid gap-10 md:grid-cols-2 md:items-start">
      <div>
        <p class="text-sm font-extrabold uppercase tracking-wide text-brand-700">Contact</p>
        <h2 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">Request a quote</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">
          Tell me what you’re building — a website, mobile app, or a full product. I’ll respond with next steps and a clear estimate.
        </p>

        <div class="mt-8 rounded-3xl bg-slate-50 border border-slate-200 p-7">
          <div class="font-extrabold text-slate-900">Typical turnaround</div>
          <div class="mt-2 text-slate-600">Reply within 24 hours (Mon–Fri).</div>
          <div class="mt-5 text-sm text-slate-500">
            Prefer email? <span class="font-semibold text-brand-700">hello@cre8hub.com</span>
          </div>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white shadow-soft p-8 md:p-10">
        @if(session('success'))
          <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 font-extrabold">
            {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-900">
            <div class="font-extrabold">Please fix the highlighted fields.</div>
          </div>
        @endif

        <form method="POST" action="{{ route('contact.send') }}" class="grid gap-5">
          @csrf

          <div class="hidden">
            <label>Company</label>
            <input name="company" value="" autocomplete="off">
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Name</label>
            <input name="name" value="{{ old('name') }}"
              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-200"
              placeholder="Your full name" required>
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-200"
              placeholder="you@example.com" required>
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Phone (optional)</label>
            <input name="phone" value="{{ old('phone') }}"
              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-200"
              placeholder="+44 ...">
            @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Budget (optional)</label>
            <input name="budget" value="{{ old('budget') }}"
              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-200"
              placeholder="e.g. £500–£1500">
            @error('budget') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Project details</label>
            <textarea name="message" rows="6"
              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-200"
              placeholder="Website, app, portal, timeline… any links?" required>{{ old('message') }}</textarea>
            @error('message') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <button type="submit"
            class="mt-2 inline-flex items-center justify-center rounded-2xl bg-brand-600 px-8 py-3 text-white font-extrabold hover:bg-brand-700 transition">
            Request Quote →
          </button>

          <p class="text-xs text-slate-500">
            By submitting this form, you agree to be contacted regarding your enquiry.
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

@endsection