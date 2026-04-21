<!DOCTYPE html>
<html lang="en">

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

<body>
  <div class="font-dmsans">
    <x-nav-bar :active="$active ?? ''"></x-nav-bar>

    {{ $slot }}

    <div id="img-follower"
      class="fixed top-0 left-0 z-[9999] pointer-events-none opacity-0 transition-opacity duration-300 w-48 h-32 overflow-hidden shadow-2xl border border-white/10">
      <img id="img-follower-src" src="" alt="" class="w-full h-full object-cover">
    </div>

    <script>
      const follower = document.getElementById('img-follower');
      const followerImg = document.getElementById('img-follower-src');

      let targetX = 0, targetY = 0;
      let currentX = 0, currentY = 0;
      let isLerping = false;

      // You can adjust the "floatiness" by tweaking the 0.1 value in the lerp function
      function lerp(start, end, amt) {
        return (1 - amt) * start + amt * end;
      }

      function updateFollower() {
        currentX = lerp(currentX, targetX, 0.1);
        currentY = lerp(currentY, targetY, 0.1);

        follower.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;

        if (isLerping) {
          requestAnimationFrame(updateFollower);
        }
      }

      document.querySelectorAll('.hover-img-card').forEach(card => {
        const imgSrc = card.dataset.image;

        card.addEventListener('mouseenter', (e) => {
          followerImg.src = imgSrc;
          follower.style.opacity = '1';

          // Initialize positions to avoid flying in from (0,0)
          targetX = e.clientX + 20;
          targetY = e.clientY - 60;
          currentX = targetX;
          currentY = targetY;

          if (!isLerping) {
            isLerping = true;
            updateFollower();
          }
        });

        card.addEventListener('mousemove', (e) => {
          let x = e.clientX + 20;
          let y = e.clientY - 60;
          if (x + 192 > window.innerWidth) x = e.clientX - 192 - 20;
          if (y + 128 > window.innerHeight) y = e.clientY - 128 + 60;

          targetX = x;
          targetY = y;
        });

        card.addEventListener('mouseleave', () => {
          follower.style.opacity = '0';
          isLerping = false;
        });
      });
    </script>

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