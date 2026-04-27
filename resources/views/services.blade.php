<x-layout :active="$active" title="Services | DIGITRELL Studios">

{{-- ══════ 1 — HERO ══════ --}}
<div class="relative min-h-screen bg-black flex items-center justify-center py-20 px-5 md:p-20 overflow-hidden">

    {{-- Orbs --}}
    <div class="absolute top-1/3 left-1/4 w-[45vw] max-w-[550px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-10 animate-orb pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[30vw] max-w-[380px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.06] animate-orb-delay pointer-events-none"></div>

    {{-- Grid texture --}}
    <div class="absolute inset-0 pointer-events-none opacity-[0.025]"
         style="background-image:linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px);background-size:60px 60px;">
    </div>

    <div class="relative z-10 text-center max-w-5xl mx-auto">
        {{-- Label --}}
        <div class="flex items-center justify-center gap-4 mb-8 clip-reveal">
            <span class="w-8 h-px bg-[#068FFF]"></span>
            <span class="font-barlow text-[0.6rem] tracking-[0.45em] uppercase text-[#068FFF] font-bold">What We Do</span>
            <span class="w-8 h-px bg-[#068FFF]"></span>
        </div>

        {{-- Headline --}}
        <div class="clip-reveal delay-200">
            <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-white">
                Transform Your Vision
            </h1>
        </div>
        <div class="clip-reveal delay-400">
            <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-[#068FFF]">
                Into Reality
            </h1>
        </div>

        {{-- Sub --}}
        <div class="clip-reveal delay-600 mt-6">
            <p class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wider uppercase text-white/50 max-w-2xl mx-auto">
                From concept to delivery, we provide cutting-edge AI-powered media production services that bring your stories to life with cinematic precision.
            </p>
        </div>

        {{-- CTAs --}}
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mt-10 clip-reveal delay-600">
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-transparent hover:text-[#068FFF] hover:shadow-[0_0_28px_rgba(6,143,255,.4)] transition-all duration-300">
                Explore Services <i class="fa-solid fa-arrow-right text-xs ml-2"></i>
            </button>
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-transparent text-[#068FFF] border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-[#068FFF] hover:text-white transition-all duration-300">
                Get In Touch
            </button>
        </div>

        {{-- Scroll --}}
        <div class="flex flex-col items-center gap-3 mt-16 clip-reveal delay-600">
            <span class="font-barlow text-[0.55rem] tracking-[0.45em] uppercase text-white/25">Scroll to Discover</span>
            <div class="w-px h-10 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
        </div>
    </div>
</div>

{{-- ══════ 2 — WHAT WE OFFER ══════ --}}
<div class="bg-neutral-950 text-white py-24 px-5 md:px-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto">
        <div class="text-center sm:mb-16" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Services</span>
            <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white">
                What We <span class="text-[#068FFF]">Offer</span>
            </h2>
            <p class="mt-4 font-barlow font-light text-sm tracking-wider uppercase text-white/50 max-w-2xl mx-auto">
                Comprehensive media production services powered by cutting-edge AI technology and creative excellence.
            </p>
        </div>

        {{-- <div class="grid lg:grid-cols-3 sm:grid-cols-2 gap-px bg-white/5">
            @foreach($services as $serv)
            <div class="service-card relative bg-neutral-950 p-8 sm:p-10 flex flex-col gap-5 overflow-hidden border border-white/5 hover:border-[#068FFF]/30 transition-all duration-300" data-aos="fade-up">
                <span class="w-12 h-12 flex items-center justify-center bg-[#068FFF]/10 text-[#068FFF] text-xl rounded-none">
                    <i class="{{ $serv['icon'] }}"></i>
                </span>
                <div>
                    <p class="font-barlow font-bold text-sm uppercase tracking-wider text-white mb-2">{{ $serv['title'] }}</p>
                    <p class="font-barlow font-light text-xs leading-relaxed tracking-wider uppercase text-white/50">{{ $serv['summary'] }}</p>
                </div>
                <a href="{{ route('getAservice', $serv['id']) }}"
                   class="mt-auto inline-flex items-center gap-2 font-barlow font-bold text-[0.7rem] tracking-[0.25em] uppercase text-[#068FFF] border-b border-[#068FFF]/30 pb-0.5 w-fit hover:border-[#068FFF] transition-colors">
                    Learn More <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            @endforeach
        </div> --}}
        <div class="relative grid sm:grid-cols-2">
            @foreach($services as $serv)

            <div class="flex sm:justify-center justify-start items-center mt-5 sm:mt-10 relative group/item hover-service-img z-99 w-full" data-image="{{ $serv['image'] }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="flex flex-col gap-3 justify-center md:items-start items-start">
                    <div class="flex gap-2 cursor-pointer items-start ">
                        

                        <a href="{{ route('getAservice', $serv['id']) }}" class=" flex flex-wrap items-center w-full">
                            <span class="w-full uppercase transition-all duration-500 ease-[cubic-bezier(.77,0,.175,1)] delay-75
                                translate-y-0 opacity-100
                                group-hover/item:-translate-y-full group-hover/item:opacity-0 font-anton text-[clamp(1rem,8vw,1rem)] leading-none text-[#068FFF] flex-shrink-0">{{ $loop->iteration }}</span>
                            {{-- Title --}}
                            <span class="w-full font-anton text-2xl sm:text-4xl lg:text-6xl uppercase leading-none text-white transition-all duration-500 ease-[cubic-bezier(.77,0,.175,1)] delay-75
                                translate-y-0 opacity-100
                                group-hover/item:-translate-y-full group-hover/item:opacity-0">
                                {{ $serv['title'] }}
                            </span>

                            {{-- Desc --}}
                            <span class="font-barlow font-light md:text text-sm tracking-wider leading-relaxed uppercase w-full
                                absolute top-0 left-0
                                translate-y-full opacity-0
                                transition-all duration-500 ease-[cubic-bezier(.77,0,.175,1)] delay-75
                                group-hover/item:translate-y-0 group-hover/item:opacity-100 h-auto text-center">
                                {{ $serv['summary'] }}
                            </span>

                            {{-- View more: only shows on small screens, below title --}}
                            <span class="sm:hidden font-barlow text-xs uppercase tracking-wider text-[#068FFF] mt-1">
                                View Details →
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════ 3 — OUR PROCESS ══════ --}}
<div class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">How It Works</span>
            <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white">
                Our <span class="text-[#068FFF]">Process</span>
            </h2>
            <p class="mt-4 font-barlow font-light text-sm tracking-wider uppercase text-white/50 max-w-xl mx-auto">
                A streamlined workflow that transforms your ideas into exceptional media content.
            </p>
        </div>

        {{-- Timeline --}}
        <div class="relative process-line">
            @foreach([
                ['01', 'Discovery & Strategy',    'We dive deep into your vision, goals, and target audience to craft a strategic roadmap for your project.',              'fa-regular fa-lightbulb',   'service1'],
                ['02', 'Concept Development',     'Our creative team develops compelling concepts, storyboards, and visual treatments that bring your story to life.',     'fa-solid fa-pen-ruler',     'service2'],
                ['03', 'Production & Creation',   'Using AI-powered tools and professional expertise, we produce high-quality content with precision and efficiency.',     'fa-solid fa-clapperboard',  'service3'],
                ['04', 'Post & Polish',           'Meticulous editing, color grading, VFX, and sound design ensure broadcast-quality final deliverables.',                 'fa-solid fa-ranking-star',  'service4'],
                ['05', 'Delivery & Support',      'We deliver optimized files for all platforms and provide ongoing support to ensure your success.',                      'fa-solid fa-rocket',        'service5'],
            ] as $i => [$num, $title, $desc, $icon, $img])

            @php $isEven = $i % 2 !== 0; @endphp
            <div class="grid md:grid-cols-2 relative my-16 md:my-24" data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}">

                {{-- Text: left on odd, right on even --}}
                @if(!$isEven)
                <div class="flex flex-col gap-3 justify-center md:items-end items-start md:pr-20 pl-10 md:pl-0">
                    <p class="font-anton text-[clamp(3rem,8vw,6rem)] leading-none text-[#068FFF]/20">{{ $num }}</p>
                    <h3 class="font-anton text-2xl sm:text-4xl uppercase leading-none text-white md:text-right">{{ $title }}</h3>
                    <p class="font-barlow font-light text-sm tracking-wider leading-relaxed uppercase text-white/50 md:text-right max-w-sm">{{ $desc }}</p>
                </div>
                @else
                <div class="md:pl-20 px-10 flex justify-center items-center" data-aos="fade-right">
                    <div class="overflow-hidden border border-white/10 w-full">
                        <img src="{{ asset('/images/' . $img . '.jpg') }}" alt="" class="w-full object-cover grayscale brightness-75 hover:grayscale-0 hover:brightness-90 transition-all duration-700">
                    </div>
                </div>
                @endif

                {{-- Image: right on odd, left on even --}}
                @if(!$isEven)
                <div class="md:pl-20 px-10 flex justify-center items-center" data-aos="fade-left">
                    <div class="overflow-hidden border border-white/10 w-full">
                        <img src="{{ asset('/images/' . $img . '.jpg') }}" alt="" class="w-full object-cover grayscale brightness-75 hover:grayscale-0 hover:brightness-90 transition-all duration-700">
                    </div>
                </div>
                @else
                <div class="flex flex-col gap-3 justify-center md:items-start items-start md:pl-20 pl-10">
                    <p class="font-anton text-[clamp(3rem,8vw,6rem)] leading-none text-[#068FFF]/20">{{ $num }}</p>
                    <h3 class="font-anton text-2xl sm:text-4xl uppercase leading-none text-white">{{ $title }}</h3>
                    <p class="font-barlow font-light text-sm tracking-wider leading-relaxed uppercase text-white/50 max-w-sm">{{ $desc }}</p>
                </div>
                @endif

                {{-- Timeline dot --}}
                <div class="absolute md:left-1/2 left-5 top-1/2 -translate-x-1/2 -translate-y-1/2 w-10 h-10 md:w-14 md:h-14 rounded-full bg-[#068FFF] border-4 border-black flex items-center justify-center text-white text-sm z-10 shadow-[0_0_20px_rgba(6,143,255,.5)]">
                    <i class="{{ $icon }}"></i>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-white/5 mt-24" data-aos="fade-up">
            @foreach([['500','+','Projects Completed'],['98','%','Client Satisfaction'],['50','+','Team Members'],['24','/7','Support Available']] as [$num,$pre,$label])
            <div class="bg-black p-8 sm:p-10 text-center hover:bg-[#068FFF]/5 transition-colors duration-500">
                <p class="stat-num text-[var(--blue)]" data-target="{{ $num }}" data-suffix="{{ $pre }}">0</p>
                <p class="font-barlow font-light text-xs tracking-[0.25em] uppercase text-white/50 mt-3">{{ $label }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════ 4 — WHY CHOOSE DIGITRELL ══════ --}}
<div class="bg-neutral-950 text-white py-24 px-5 sm:px-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Our Edge</span>
            <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white">
                Why Choose <span class="text-[#068FFF]">DIGITRELL</span>
            </h2>
            <p class="mt-4 font-barlow font-light text-sm tracking-wider uppercase text-white/50 max-w-xl mx-auto">
                We combine cutting-edge AI technology with creative excellence to deliver unmatched results.
            </p>
        </div>

        {{-- Stacking Cards --}}
        <div id="why-stack" class="relative">
            <div class="sticky top-0 h-screen flex items-center justify-center overflow-hidden">
                <div class="relative w-full max-w-2xl mx-auto" style="height: 480px;">

                    @foreach([
                        ['fa-solid fa-bolt-lightning',   'Lightning Fast',        'AI-powered automation reduces production time by up to 70% without compromising quality.',        '01'],
                        ['fa-solid fa-crown',            'Premium Quality',       'Broadcast-ready output that meets the highest industry standards every single time.',             '02'],
                        ['fa-solid fa-infinity',         'Unlimited Revisions',   'Perfect your project with unlimited revisions until you\'re 100% satisfied.',                     '03'],
                        ['fa-solid fa-shield-halved',    'Secure & Confidential', 'Enterprise-grade security ensures your projects and data remain completely protected.',           '04'],
                        ['fa-solid fa-users',            'Expert Team',           'Work with award-winning creatives who understand your vision and brand identity.',                '05'],
                        ['fa-solid fa-dollar-sign',      'Cost Effective',        'Premium production value at a fraction of traditional studio costs. No hidden fees.',            '06'],
                    ] as $ci => [$icon, $title, $desc, $num])
                    <div
                        class="why-stack-card absolute inset-0 w-full bg-neutral-900 border border-white/10 p-10 sm:p-14 flex flex-col justify-between"
                        data-index="{{ $ci }}"
                        style="top: 0; transform-origin: top center;"
                    >
                        {{-- Top row --}}
                        <div class="flex justify-between items-start">
                            <span class="w-14 h-14 flex items-center justify-center bg-[#068FFF]/10 text-[#068FFF] text-2xl">
                                <i class="{{ $icon }}"></i>
                            </span>
                            <span class="font-anton text-6xl text-white/5">{{ $num }}</span>
                        </div>

                        {{-- Content --}}
                        <div>
                            <p class="font-anton text-3xl sm:text-5xl uppercase text-white leading-none mb-4">{{ $title }}</p>
                            <p class="font-barlow font-light text-sm tracking-wider uppercase text-white/50 max-w-lg leading-relaxed">{{ $desc }}</p>
                        </div>

                        {{-- Bottom accent --}}
                        <div class="h-px w-full bg-gradient-to-r from-[#068FFF]/40 to-transparent"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Testimonial --}}
        <div class="mt-16 border border-white/10 p-8 sm:p-12 relative" data-aos="fade-up">
            <div class="absolute top-6 left-8 font-anton text-[5rem] leading-none text-[#068FFF]/10 select-none">"</div>
            <p class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wider text-white/70 text-center max-w-3xl mx-auto relative z-10 italic">
                "DIGITRELL transformed our brand story into a stunning visual experience. The AI-powered production process was incredibly efficient, and the results exceeded all expectations."
            </p>
            <div class="flex justify-center items-center gap-4 mt-8">
                <div class="w-10 h-10 rounded-full bg-[#068FFF] flex items-center justify-center font-barlow font-bold text-white text-sm">JD</div>
                <div>
                    <p class="font-barlow font-bold text-xs uppercase tracking-wider text-white">John Doe</p>
                    <p class="font-barlow font-light text-xs tracking-wider uppercase text-white/40">CEO, TechCorp</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════ 5 — CTA ══════ --}}
<div class="relative min-h-screen bg-black flex items-center justify-center px-5 sm:px-20 py-24 overflow-hidden border-t border-white/5">

    {{-- Ambient glows --}}
    <div class="absolute inset-0 pointer-events-none"
         style="background:radial-gradient(ellipse 55% 60% at 15% 50%,rgba(6,143,255,.12),transparent 70%),radial-gradient(ellipse 55% 60% at 85% 50%,rgba(255,0,205,.08),transparent 70%);">
    </div>

    <div class="relative z-10 max-w-4xl mx-auto text-center w-full" data-aos="fade-up">
        <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Let's Build Together</span>
        <h2 class="font-anton text-4xl sm:text-6xl xl:text-8xl uppercase leading-none text-white mb-6">
            Ready to Create<br>Something <span class="text-[#068FFF]">Extraordinary?</span>
        </h2>

        <div class="relative h-px w-40 mx-auto my-8 bg-gradient-to-r from-transparent via-[#068FFF] to-transparent">
            <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_10px_#068FFF]"></span>
        </div>

        <p class="font-barlow font-light text-sm tracking-[0.25em] uppercase text-white/50 max-w-xl mx-auto mb-10">
            Let's bring your vision to life with AI-powered media production. Start your project today and experience the future of storytelling.
        </p>

        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-20">
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-transparent hover:text-[#068FFF] hover:shadow-[0_0_28px_rgba(6,143,255,.35)] transition-all duration-300">
                Start Your Project <i class="fa-solid fa-arrow-right text-xs ml-2"></i>
            </button>
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-transparent text-[#068FFF] border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-[#068FFF] hover:text-white transition-all duration-300">
                View Our Work
            </button>
        </div>

        {{-- Trust badges --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-white/5 mb-16">
            @foreach([
                ['fa-solid fa-clock',       'Fast Delivery',   'Quick turnaround'],
                ['fa-solid fa-certificate', 'Certified Pros',  'Expert team'],
                ['fa-solid fa-headset',     '24/7 Support',    'Always available'],
                ['fa-solid fa-star',        'Top Rated',       '5-star reviews'],
            ] as [$icon,$title,$sub])
            <div class="bg-black p-6 sm:p-8 flex flex-col items-center gap-2 hover:bg-white/[0.02] transition-colors duration-300">
                <i class="{{ $icon }} text-[#068FFF] text-xl"></i>
                <p class="font-barlow font-bold text-xs uppercase tracking-wider text-white mt-1">{{ $title }}</p>
                <p class="font-barlow font-light text-[0.6rem] tracking-[0.25em] uppercase text-white/30">{{ $sub }}</p>
            </div>
            @endforeach
        </div>

        {{-- Contact line --}}
        <div class="border-t border-white/5 pt-10">
            <p class="font-barlow font-light text-xs tracking-[0.3em] uppercase text-white/30 mb-5">Prefer to talk? Get in touch with our team</p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                <a href="mailto:hello@digitrell.com" class="flex items-center gap-2 font-barlow text-xs tracking-wider uppercase text-white/60 hover:text-[#068FFF] transition-colors">
                    <i class="fa-solid fa-envelope text-[#068FFF]"></i> hello@digitrell.com
                </a>
                <span class="hidden sm:block w-px h-4 bg-white/10"></span>
                <a href="tel:+1234567890" class="flex items-center gap-2 font-barlow text-xs tracking-wider uppercase text-white/60 hover:text-[#068FFF] transition-colors">
                    <i class="fa-solid fa-phone-flip text-[#068FFF]"></i> +1 (234) 567-890
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const statEls = document.querySelectorAll('.stat-num[data-target]');

    const animateCounter = (el) => {
        const target = +el.dataset.target;
        const suffix = el.dataset.suffix ?? '';
        const duration = 2000;
        const frameRate = 60;
        const totalFrames = Math.round((duration / 1000) * frameRate);
        let frame = 0;

        const counter = setInterval(() => {
            frame++;
            // Ease-out curve
            const progress = 1 - Math.pow(1 - frame / totalFrames, 3);
            const current = Math.round(target * progress);

            // Format thousands as K
            el.textContent = suffix === 'K+'
                ? (current >= 1000 ? (current / 1000).toFixed(0) + 'K+' : current)
                : current + suffix;

            if (frame === totalFrames) clearInterval(counter);
        }, 1000 / frameRate);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, { threshold: 0.3 });

    statEls.forEach(el => observer.observe(el));

    // Sliding Hover Effect for Why Cards
    const whyGrid = document.getElementById('why-grid');
    const whyHover = document.getElementById('why-hover');
    const whyCards = document.querySelectorAll('.why-card');

    if (whyGrid && whyHover) {
        whyCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                const rect = card.getBoundingClientRect();
                const gridRect = whyGrid.getBoundingClientRect();

                whyHover.style.width = `${rect.width}px`;
                whyHover.style.height = `${rect.height}px`;
                whyHover.style.left = `${rect.left - gridRect.left}px`;
                whyHover.style.top = `${rect.top - gridRect.top}px`;
                whyHover.style.opacity = '1';
            });
        });

        whyGrid.addEventListener('mouseleave', () => {
            whyHover.style.opacity = '0';
        });
    }
});

(function () {
  const stack = document.getElementById('why-stack');
  if (!stack) return;

  const cards = Array.from(stack.querySelectorAll('.why-stack-card'));
  const total = cards.length;
  const TILTS = [-6, 6, -6, 6, -6, 6];
  const DUR = 700;
  const EASE = `transform ${DUR}ms cubic-bezier(.77,0,.175,1), opacity ${DUR}ms ease`;

  let active    = 0;
  let animating = false;
  let pageLocked = false;
  let savedY    = 0;

  // ── Init ──
  function initCards() {
    cards.forEach((card, i) => {
      card.style.transition = 'none';
      card.style.zIndex     = total - i;
      if (i === 0) {
        card.style.transform = `translateY(0px) rotate(${TILTS[0]}deg) scale(1)`;
        card.style.opacity   = '1';
      } else {
        card.style.transform = `translateY(100px) rotate(${TILTS[i] * 0.4}deg) scale(${1 - i * 0.04})`;
        card.style.opacity   = '0';
      }
    });
  }

  function refreshWaiting() {
    cards.forEach((card, i) => {
      if (i <= active) return;
      const behind = i - active;
      card.style.transition = EASE;
      card.style.zIndex     = total - behind;
      card.style.transform  = `translateY(${80 + (behind - 1) * 18}px) rotate(${TILTS[i] * 0.4}deg) scale(${1 - behind * 0.04})`;
      card.style.opacity    = behind <= 2 ? (0.5 - (behind - 1) * 0.15) : 0;
    });
  }

  initCards();
  refreshWaiting();

  // ── Page lock — keeps window.scrollY frozen ──
  function lockPage() {
    if (pageLocked) return;
    pageLocked = true;
    if (window.lenis) window.lenis.stop();
  }

  function unlockPage() {
    if (!pageLocked) return;
    pageLocked = false;
    if (window.lenis) window.lenis.start();
  }

  // Prevent native touchmove when locked, but allow exit at bounds
  let touchY = 0;
  window.addEventListener('touchstart', e => { 
      touchY = e.touches[0].clientY; 
  }, { passive: true });

  window.addEventListener('touchmove', (e) => {
    if (pageLocked) {
      const dy = touchY - e.touches[0].clientY;
      // If swiping down (scroll up) at first card, unlock and let it scroll
      if (dy < -10 && active === 0 && !animating) {
         unlockPage();
         return;
      }
      // If swiping up (scroll down) at last card, unlock and let it scroll
      if (dy > 10 && active === total - 1 && !animating) {
         unlockPage();
         return;
      }
      e.preventDefault();
    }
  }, { passive: false });

  // ── Scroll Intersection Logic ──
  let lastTop = null;
  function checkScroll() {
      if (pageLocked) return;
      const rect = stack.getBoundingClientRect();
      
      if (lastTop !== null) {
          // Scrolling down past the top
          if (lastTop >= 0 && rect.top < 0 && active < total - 1) {
              if (window.lenis) {
                  window.lenis.scrollTo(stack, { immediate: true });
                  requestAnimationFrame(() => lockPage());
              } else {
                  window.scrollTo({ top: window.scrollY + rect.top });
                  lockPage();
              }
          }
          // Scrolling up past the top
          else if (lastTop <= 0 && rect.top > 0 && active > 0) {
              if (window.lenis) {
                  window.lenis.scrollTo(stack, { immediate: true });
                  requestAnimationFrame(() => lockPage());
              } else {
                  window.scrollTo({ top: window.scrollY + rect.top });
                  lockPage();
              }
          }
      }
      lastTop = rect.top;
  }
  
  if (window.lenis) {
      window.lenis.on('scroll', checkScroll);
  } else {
      window.addEventListener('scroll', checkScroll, { passive: true });
  }

  // ── Card actions ──
  function nextCard() {
    const out = cards[active];
    out.style.zIndex      = total + 2;
    out.style.transition  = EASE;
    out.style.transform   = `translateY(-110%) rotate(${TILTS[active]}deg) scale(1)`;
    out.style.opacity     = '0';

    active++;
    const inn = cards[active];
    inn.style.zIndex      = total + 1;
    inn.style.transition  = EASE;
    inn.style.transform   = `translateY(0px) rotate(${TILTS[active]}deg) scale(1)`;
    inn.style.opacity     = '1';
    refreshWaiting();
  }

  function prevCard() {
    const cur = cards[active];
    cur.style.transition  = EASE;
    cur.style.transform   = `translateY(100px) rotate(${TILTS[active] * 0.4}deg) scale(0.96)`;
    cur.style.opacity     = '0';

    active--;
    const prev = cards[active];
    prev.style.zIndex     = total + 1;
    prev.style.transition = EASE;
    prev.style.transform  = `translateY(0px) rotate(${TILTS[active]}deg) scale(1)`;
    prev.style.opacity    = '1';
    refreshWaiting();
  }

  // ── Wheel ──
  window.addEventListener('wheel', (e) => {
    if (!pageLocked) return;
    
    const goingDown = e.deltaY > 0;

    if (goingDown) {
      if (active < total - 1) {
        e.preventDefault();
        if (animating) return;
        animating = true;
        setTimeout(() => animating = false, DUR + 60);
        nextCard();
      } else {
        // At last card, going down
        if (animating) {
           e.preventDefault();
           return;
        }
        unlockPage();
      }
    } else {
      if (active > 0) {
        e.preventDefault();
        if (animating) return;
        animating = true;
        setTimeout(() => animating = false, DUR + 60);
        prevCard();
      } else {
        // At first card, going up
        if (animating) {
           e.preventDefault();
           return;
        }
        unlockPage();
      }
    }
  }, { passive: false });

  // ── Touch ──
  window.addEventListener('touchend', e => {
    if (!pageLocked) return;
    const dy = touchY - e.changedTouches[0].clientY;
    if (Math.abs(dy) < 30) return;

    if (dy > 0 && active < total - 1) {
      if (animating) return;
      animating = true;
      setTimeout(() => animating = false, DUR + 60);
      nextCard();
    } else if (dy < 0 && active > 0) {
      if (animating) return;
      animating = true;
      setTimeout(() => animating = false, DUR + 60);
      prevCard();
    }
  }, { passive: false });

})();

</script>

</x-layout>