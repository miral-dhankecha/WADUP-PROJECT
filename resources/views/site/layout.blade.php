<!DOCTYPE html><html lang="en" data-def="light"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Celestial Dynasty')</title><script>document.documentElement.classList.add('js')</script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('css/app.css') }}"><script src="{{ asset('js/theme.js') }}"></script></head><body>
<div class="ann">🌿 100% Pure Veg · 🕘 Open daily 9 AM – 12 AM · ❌ Closed every Tuesday · 📞 {{ config('celestial.info.phone') }}</div>
<header class="snav" id="snav"><img src="{{ asset('images/logo.png') }}" alt="Celestial Dynasty"><nav><a href="{{ url('/') }}">Home</a><a href="{{ url('/#menu') }}">Menu</a><a href="{{ url('reserve') }}">Book a Table</a><a href="{{ url('feedback') }}">Feedback</a><a href="{{ url('login') }}">Staff Login</a></nav>@include('partials.theme')</header>
<section class="s" style="max-width:860px;margin:0 auto"><span class="eyebrow">Celestial Dynasty</span><h2>@yield('heading')</h2><p class="sub">@yield('sub')</p>
@if(session('ok'))<p class="msg ok">{{ session('ok') }}</p>@endif @foreach($errors->all() as $e)<p class="msg err">{{ $e }}</p>@endforeach
@yield('content')</section>
<footer class="ft"><div class="edu">🎓 {{ config('celestial.note') }}</div><div class="cp">© {{ date('Y') }} Celestial Dynasty · 100% Pure Veg</div></footer></body></html>
