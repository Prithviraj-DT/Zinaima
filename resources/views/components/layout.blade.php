<!DOCTYPE html>
<html lang="en" class="{{ strtolower($active ?? '') === 'home' ? 'no-scroll' : '' }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Alpine -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Swiper -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Mogra&display=swap"
    rel="stylesheet">

  <title>{{ $title ?? 'DIGITRELL Studios' }}</title>

  {{ $styles ?? '' }}
</head>

<body class="{{ strtolower($active ?? '') === 'home' ? 'no-scroll' : '' }}">
  <div class="font-dmsans">
    <x-nav-bar :active="$active ?? ''"></x-nav-bar>

    {{ $slot }}

    {{-- Image Follower (about page) --}}
    <div id="img-follower"
      class="fixed top-0 left-0 z-[9999] pointer-events-none opacity-0 transition-opacity duration-300 w-48 h-32 overflow-hidden shadow-2xl border border-white/10">
      <img id="img-follower-src" src="" alt="" class="w-full h-full object-cover">
    </div>

    {{-- Service follower (larger, with tilt) --}}
    <div id="img-follower-service"
      class="fixed top-0 left-0 pointer-events-none opacity-0 transition-opacity duration-300 w-96 h-64 overflow-hidden shadow-2xl border border-white/10">
      <div class="absolute inset-0 bg-black/50"></div>
      <img id="img-follower-service-src" src="" alt="" class="w-full h-full object-cover">
    </div>

    <!-- footer -->
    <x-footer></x-footer>
  </div>

  <!-- Core Scripts -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script>
    AOS.init({
      once: true,
      duration: 1000
    });
  </script>

  {{ $scripts ?? '' }}
</body>

</html>
