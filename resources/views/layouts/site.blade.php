<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Cre8Hub') }} — Web Design & Consulting</title>
  <meta name="description" content="Cre8Hub builds modern websites that convert. Web design, development, and consulting.">
  <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer" />

  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-white text-slate-900">

  {{-- NAV --}}
  <header
    x-data="{ open:false }"
    class="fixed top-0 inset-x-0 z-50 bg-black/95 backdrop-blur border-b border-white/10"
  >
    <div class="max-w-[1200px] mx-auto px-4 h-16 flex items-center justify-between">
      <a href="#home" class="flex items-center gap-2 font-extrabold text-white">
        <span class="text-xl tracking-tight">cre8hub</span>
      </a>

      {{-- Desktop nav --}}
      <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-white/85">
        <a class="hover:text-white transition" href="#home">Home</a>
        <a class="hover:text-white transition" href="#about">About</a>
        <a class="hover:text-white transition" href="#services">Services</a>
        <a class="hover:text-white transition" href="#contact">Contact</a>
      </nav>

      <div class="flex items-center gap-3">
        {{-- Desktop CTA --}}
        <a href="#contact"
          class="hidden md:inline-flex items-center justify-center rounded-xl bg-brand-600 px-4 py-2 text-sm font-extrabold text-white hover:bg-brand-700 transition">
          Request Quote
        </a>

        {{-- Mobile hamburger --}}
        <button
          type="button"
          @click="open = !open"
          class="md:hidden inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 p-2 text-white hover:bg-white/10 transition"
          aria-label="Toggle menu"
        >
          {{-- icon --}}
          <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
          </svg>
          <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    {{-- Mobile dropdown --}}
    <div
      x-show="open"
      x-cloak
      x-transition.opacity
      class="md:hidden border-t border-white/10 bg-slate-950/70 backdrop-blur"
    >
      <div class="max-w-[1200px] mx-auto px-4 py-4 grid gap-2 text-white/90 font-semibold">
        <a @click="open=false" class="rounded-xl px-3 py-2 hover:bg-white/10 transition" href="#home">Home</a>
        <a @click="open=false" class="rounded-xl px-3 py-2 hover:bg-white/10 transition" href="#about">About</a>
        <a @click="open=false" class="rounded-xl px-3 py-2 hover:bg-white/10 transition" href="#services">Services</a>
        <a @click="open=false" class="rounded-xl px-3 py-2 hover:bg-white/10 transition" href="#contact">Contact</a>

        <a @click="open=false"
          class="mt-2 inline-flex items-center justify-center rounded-xl bg-brand-600 px-4 py-3 font-extrabold text-white hover:bg-brand-700 transition"
          href="#contact">
          Request Quote
        </a>
      </div>
    </div>
  </header>

  <main class="pt-16">
    @yield('content')
  </main>

  <footer class="border-t bg-black/95 border-slate-200">
    <div class="max-w-[1200px] mx-auto px-4 py-10 text-sm text-white flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
      <div>© {{ date('Y') }} Cre8Hub. All rights reserved.</div>
      <div class="flex gap-4">
        <a class="hover:text-brand-700 font-semibold" href="{{ route('privacy') }}">Privacy</a>
        <a class="hover:text-brand-700 font-semibold" href="{{ route('terms') }}">Terms</a>
      </div>
    </div>
  </footer>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>