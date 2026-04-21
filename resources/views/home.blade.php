

<?php
$h_img1 = [
    asset('images/500.png'),
    asset('images/501.png'),
    asset('images/502.png'),
];
$h_img2 = [
    asset('images/503.png'),
    asset('images/504.png'),
    asset('images/505.png'),
];
$h_img3 = [
    asset('images/506.png'),
    asset('images/507.png'),
    asset('images/508.png'),
];
$m_imgs = [
    asset('images/m1.png'),
    asset('images/m2.png'),
    asset('images/m3.png'),
    asset('images/m4.png'),
];
?>

<x-layout :active="$active" title="Home | DIGITRELL Studios">
<x-slot:styles>

<style>

</style>
</x-slot:styles>

{{-- ── CUSTOM CURSOR ── --}}
<div id="cursor"></div>
<div id="cursor-ring"></div>

{{-- ══════════════════════════════════════════
     SECTION 1 — HERO
══════════════════════════════════════════ --}}
{{-- ═══════════════════════ 1 — HERO ═══════════════════════ --}}
<section class="xl:h-screen min-h-screen bg-black grid xl:grid-cols-2 overflow-hidden relative">
    <div class="absolute top-1/3 -left-24 w-[45vw] max-w-[550px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-10 animate-orb pointer-events-none"></div>
    <div class="absolute bottom-1/4 left-1/4 w-[30vw] max-w-[350px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.06] animate-orb-delay pointer-events-none"></div>
    <div class="absolute inset-0 backdrop-blur-3xl"></div>

    {{-- Left copy --}}
    <div class="text-white flex flex-col justify-center px-8 md:px-20 z-50 py-24 xl:pt-24 xl:pb-0">
        <div class="flex items-center gap-4 mb-8 clip-reveal">
            <span class="w-8 h-px bg-[#068FFF]"></span>
            <span class="font-barlow text-[0.65rem] tracking-[0.35em] uppercase text-white/50 font-light">AI-Powered Media Production</span>
        </div>
        <div class="clip-reveal delay-200">
            <h1 class="font-anton text-[clamp(3rem,7vw,4.5rem)] leading-none uppercase text-white">Limitless<br>Possibilities of</h1>
        </div>
        <div class="clip-reveal delay-400">
            <p class="font-anton text-[clamp(3.5rem,10vw,5rem)] leading-none text-[#068FFF]">Story<span class="text-white">telling</span></p>
        </div>
        <div class="clip-reveal delay-600 mt-6">
            <p class="font-barlow font-light text-[0.75rem] tracking-[0.3em] uppercase text-white/50 max-w-xs">Reimagining media production<br>through Generative AI</p>
        </div>
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6 mt-10 clip-reveal delay-800">
            <button class="font-barlow font-bold text-[0.65rem] sm:text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-6 sm:px-8 py-3 cursor-pointer hover:bg-transparent hover:text-[#068FFF] hover:shadow-[0_0_28px_rgba(6,143,255,0.4)] transition-all duration-300">
                Start a Project <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
            </button>
            <a href="#work" class="font-barlow text-[0.7rem] tracking-[0.25em] uppercase text-white/40 border-b border-white/20 pb-0.5 hover:text-white hover:border-white transition-colors">See Our Work</a>
        </div>
        <div class="mt-14 flex items-center gap-3 clip-reveal delay-800">
            <div class="w-px h-10 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
            <span class="font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/30">Scroll to explore</span>
        </div>
    </div>

    {{-- Right swipers — Desktop --}}
    <div class="xl:block hidden overflow-hidden relative h-screen z-10">
        <div class="pointer-events-none absolute top-0 left-0 w-full h-48 bg-gradient-to-b from-black via-black/70 to-transparent z-10"></div>
        <div class="pointer-events-none absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-black to-transparent z-10"></div>
        <div class="grid grid-cols-3 gap-3 h-full">
            <div class="swiper swiper-up h-full">
                <div class="swiper-wrapper">
                    @foreach($h_img1 as $img)
                    <div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-64 object-cover rounded-xl" alt=""></div>
                    @endforeach
                </div>
            </div>
            <div class="swiper swiper-down h-full mt-16">
                <div class="swiper-wrapper">
                    @foreach($h_img2 as $img)
                    <div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-64 object-cover rounded-xl" alt=""></div>
                    @endforeach
                </div>
            </div>
            <div class="swiper swiper-up h-full">
                <div class="swiper-wrapper">
                    @foreach($h_img3 as $img)
                    <div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-64 object-cover rounded-xl" alt=""></div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="pointer-events-none absolute bottom-0 left-0 w-full h-48 bg-gradient-to-t from-black via-black/70 to-transparent z-10"></div>
    </div>

    {{-- Mobile swiper bg --}}
    <div class="xl:hidden absolute inset-0 overflow-hidden">
        <div class="absolute inset-0 bg-black/80 z-[8]"></div>
        <div class="pointer-events-none absolute top-0 left-0 w-full h-40 bg-gradient-to-b from-black via-black/80 to-transparent z-10"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 w-full h-40 bg-gradient-to-t from-black via-black/80 to-transparent z-10"></div>
        <div class="relative w-full h-full grid grid-cols-3 gap-2 p-2">
            <div class="swiper swiper-up h-full"><div class="swiper-wrapper">@foreach($h_img1 as $img)<div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-32 md:h-48 object-cover rounded-xl" alt=""></div>@endforeach</div></div>
            <div class="swiper swiper-down h-full"><div class="swiper-wrapper">@foreach($h_img2 as $img)<div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-32 md:h-48 object-cover rounded-xl" alt=""></div>@endforeach</div></div>
            <div class="swiper swiper-up h-full"><div class="swiper-wrapper">@foreach($h_img3 as $img)<div class="swiper-slide !h-auto"><img src="{{ $img }}" class="w-full h-32 md:h-48 object-cover rounded-xl" alt=""></div>@endforeach</div></div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ 2 — POWER STATEMENT + LOGOS ═══════════════════════ --}}
<section class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="mx-auto">
        <div class="grid xl:grid-cols-2 gap-16 items-center" data-aos="fade-up">
            <div>
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">What We Do</span>
                <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white">
                    Unlock the Power of<br><span class="text-[#068FFF]">Video Ad Creative</span><br>at Scale
                </h2>
            </div>
            <div>
                <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60 mb-8">
                    From spec ad sales to broadcast-quality video production and plug-and-play platform integrations — we help you transform creativity into measurable business growth with the speed only AI can deliver.
                </p>
                <div class="relative h-px w-24 bg-gradient-to-r from-[#068FFF] to-transparent">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_8px_#068FFF]"></span>
                </div>
            </div>
        </div>
        <div class="flex justify-center items-center">
            <div class="mt-10 sm:mt-16 space-y-6 sm:space-y-8 w-full max-w-6xl" data-aos="fade-up">
                <div class="overflow-hidden">
                    <div class="flex gap-8 sm:gap-16 animate-marquee whitespace-nowrap">
                        @foreach(array_merge($m_imgs,$m_imgs,$m_imgs,$m_imgs) as $img)
                            <img src="{{ $img }}" class="h-10 sm:h-16 md:h-24 object-contain flex-shrink-0 grayscale brightness-50 hover:grayscale-0 hover:brightness-100 transition-all duration-300" alt="">
                        @endforeach
                    </div>
                </div>
                <div class="overflow-hidden">
                    <div class="flex gap-8 sm:gap-16 animate-marquee-rev whitespace-nowrap">
                        @foreach(array_merge($m_imgs,$m_imgs,$m_imgs,$m_imgs) as $img)
                            <img src="{{ $img }}" class="h-10 sm:h-16 md:h-24 object-contain flex-shrink-0 grayscale brightness-50 hover:grayscale-0 hover:brightness-100 transition-all duration-300" alt="">
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ 3 — CREATIVE POSSIBILITIES ═══════════════════════ --}}
<section class="sm:min-h-screen bg-neutral-950 text-white py-16 sm:py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
        <div class="lg:flex hidden gap-6 justify-center items-center" data-aos="fade-right">
            <div class="relative border border-[#068FFF]/30 flex-shrink-0">
                <span class="absolute top-0 right-0 h-2 w-[45%] bg-[#068FFF]"></span>
                <span class="absolute top-0 right-0 h-[45%] w-2 bg-[#068FFF]"></span>
                <img src="{{ asset('images/3rd1.png') }}" class="w-60 xl:w-72 h-80 xl:h-96 object-cover" alt="">
            </div>
            <div class="relative border border-[#FF00CD]/30 flex-shrink-0 mt-16">
                <span class="absolute bottom-0 left-0 h-2 w-[45%] bg-[#FF00CD]"></span>
                <span class="absolute bottom-0 left-0 h-[45%] w-2 bg-[#FF00CD]"></span>
                <img src="{{ asset('images/3rd.png') }}" class="w-60 xl:w-72 h-80 xl:h-96 object-cover" alt="">
            </div>
        </div>
        <div data-aos="fade-left">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Our Edge</span>
            <h2 class="font-anton text-4xl sm:text-5xl uppercase leading-none text-white mb-6">
                Unlimited <span class="text-[#068FFF]">Creative</span><br>
                Possibilities,<br>
                <span class="text-[#FF00CD]">Zero</span> Technical Barriers
            </h2>
            <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">
                Experience a new era of media creation with our Generative AI solutions. Designed for studios, filmmakers, and media teams — our technology streamlines production workflows and enhances storytelling precision at unprecedented speed.
            </p>
            <button class="mt-10 font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-8 py-3 cursor-pointer hover:bg-transparent hover:text-[#068FFF] transition-all duration-300">
                Explore Services <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
            </button>
        </div>
        <div class="flex justify-evenly items-center gap-4 lg:hidden">
            <img src="{{ asset('images/3rd1.png') }}" class="w-36 h-52 sm:w-52 sm:h-72 object-cover border border-[#068FFF]/30" alt="">
            <img src="{{ asset('images/3rd.png') }}"  class="w-36 h-52 sm:w-52 sm:h-72 object-cover border border-[#FF00CD]/30 mt-8" alt="">
        </div>
    </div>
</section>

{{-- ═══════════════════════ 4 — NEW WORK WE LOVE ═══════════════════════ --}}
<section id="work" class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class=" mx-auto">
        <div class="flex justify-between items-end mb-12" data-aos="fade-up">
            <div>
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Portfolio</span>
                <h2 class="font-anton text-4xl sm:text-5xl uppercase leading-none">New Work We <span class="text-[#068FFF]">Love</span></h2>
            </div>
            <a href="#" class="hidden sm:inline-flex items-center gap-2 font-barlow text-[0.7rem] tracking-[0.25em] uppercase text-[#068FFF] border-b border-[#068FFF] pb-0.5 hover:text-white hover:border-white transition-colors">
                View All <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        {{-- Mobile: simple 2-col grid --}}
        <div class="grid grid-cols-2 gap-1 sm:hidden">
            <div class="work-item relative overflow-hidden aspect-square bg-black" data-aos="fade-right">
                <img src="{{ asset('/images/ad1.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-3">
                    <span class="font-barlow text-[0.5rem] tracking-[0.2em] uppercase text-[#068FFF] font-bold mb-0.5">AI Campaign</span>
                    <h3 class="font-anton text-sm uppercase text-white">Brand Story</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden aspect-square bg-black" data-aos="fade-left">
                <img src="{{ asset('/images/ad2.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-3">
                    <span class="font-barlow text-[0.5rem] tracking-[0.2em] uppercase text-[#068FFF] font-bold mb-0.5">Motion Graphics</span>
                    <h3 class="font-anton text-sm uppercase text-white">Identity Reel</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden aspect-square bg-black" data-aos="fade-right" data-aos-delay="100">
                <img src="{{ asset('/images/ad3.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-3">
                    <span class="font-barlow text-[0.5rem] tracking-[0.2em] uppercase text-[#068FFF] font-bold mb-0.5">AI Video</span>
                    <h3 class="font-anton text-sm uppercase text-white">Launch Film</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden aspect-square bg-black" data-aos="fade-up" data-aos-delay="150">
                <img src="{{ asset('/images/ad4.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-3">
                    <span class="font-barlow text-[0.5rem] tracking-[0.2em] uppercase text-[#068FFF] font-bold mb-0.5">Brand</span>
                    <h3 class="font-anton text-sm uppercase text-white">Storytelling</h3>
                </div>
            </div>
        </div>
        {{-- Desktop: 12-col grid --}}
        <div class="hidden sm:grid grid-cols-12 grid-rows-2 gap-1 h-[80vh]">
            <div class="work-item relative overflow-hidden col-span-7 row-span-1 bg-black" data-aos="fade-right">
                <img src="{{ asset('/images/ad1.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-5">
                    <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-[#068FFF] font-bold mb-1">AI Campaign</span>
                    <h3 class="font-anton text-lg sm:text-2xl uppercase text-white">Brand Story — Cinematic AI</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden col-span-5 row-span-2 bg-black" data-aos="fade-left">
                <img src="{{ asset('/images/ad2.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-5">
                    <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-[#068FFF] font-bold mb-1">Motion Graphics</span>
                    <h3 class="font-anton text-lg sm:text-2xl uppercase text-white">Visual Identity Reel</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden col-span-4 row-span-1 bg-black" data-aos="fade-right" data-aos-delay="100">
                <img src="{{ asset('/images/ad3.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-5">
                    <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-[#068FFF] font-bold mb-1">AI Video</span>
                    <h3 class="font-anton text-lg sm:text-2xl uppercase text-white">Product Launch Film</h3>
                </div>
            </div>
            <div class="work-item relative overflow-hidden col-span-3 row-span-1 bg-black" data-aos="fade-up" data-aos-delay="150">
                <img src="{{ asset('/images/ad4.jpg') }}" class="w-full h-full object-cover grayscale brightness-75" alt="">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-5">
                    <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-[#068FFF] font-bold mb-1">Brand</span>
                    <h3 class="font-anton text-lg sm:text-2xl uppercase text-white">Storytelling</h3>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ 5 — PROCESS ═══════════════════════ --}}
<section class="bg-neutral-950 text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden" data-aos="fade-up">
    <div class="max-w-5xl mx-auto text-center">
        <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Process</span>
        <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white mb-6">
            Turn Concepts into <span class="text-[#068FFF]">Videos</span> in No Time
        </h2>
        <div class="relative h-px w-40 mx-auto my-8 bg-gradient-to-r from-transparent via-[#068FFF] to-transparent">
            <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_10px_#068FFF]"></span>
        </div>
        <p class="font-barlow font-light text-sm max-w-2xl mx-auto leading-relaxed tracking-wider uppercase text-white/50">
            From spec ad sales to broadcast-quality video production — we help you transform creativity into measurable business growth at unprecedented speed.
        </p>
    </div>
</section>

{{-- ═══════════════════════ 6 — WE CRAFT STORIES (CTA) ═══════════════════════ --}}
<section class="relative flex flex-col justify-center items-center text-white py-24 px-5 sm:px-20 overflow-hidden" data-aos="fade-up">
    <img src="{{ asset('images/bg1.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale contrast-110" alt="">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-black/70"></div>
    <div class="absolute inset-0 pointer-events-none"
         style="background:radial-gradient(ellipse 55% 60% at 15% 50%,rgba(6,143,255,.12),transparent 70%),radial-gradient(ellipse 55% 60% at 85% 50%,rgba(255,0,205,.09),transparent 70%)">
    </div>
    <div class="relative z-10 text-center max-w-4xl mx-auto">
        <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Our Craft</span>
        <h2 class="font-anton text-4xl sm:text-5xl md:text-7xl xl:text-8xl uppercase leading-none text-white mb-6">
            We Craft Stories<br><span class="text-[#068FFF]">That Move</span>
        </h2>
        <p class="font-barlow font-light text-sm tracking-[0.25em] uppercase text-white/50 max-w-lg mx-auto mb-10">
            Cinematic visuals for brands that want to be remembered.
        </p>
        <button class="font-barlow font-bold text-sm tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-12 py-4 cursor-pointer hover:bg-transparent hover:text-[#068FFF] hover:shadow-[0_0_28px_rgba(6,143,255,.35)] transition-all duration-300">
            Start a Project <i class="fa-solid fa-arrow-right text-xs ml-2"></i>
        </button>
    </div>
</section>

{{-- ═══════════════════════ 7 — GALLERY ═══════════════════════ --}}
<section class="bg-black border-t border-white/5 h-[70vh] sm:h-screen sm:max-h-screen flex flex-col overflow-hidden" data-aos="fade-up">
    <div class="px-5 sm:px-20 pt-6 sm:pt-10 pb-3 sm:pb-4 flex-shrink-0">
        <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20">Visual Gallery</span>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 flex-1 min-h-0">
        <div class="grid grid-rows-4 min-h-0 h-full">
            <div class="g-cell row-span-2 overflow-hidden border border-black min-h-0" data-aos="flip-left"><img src="{{ asset('images/g1.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
            <div class="g-cell row-span-1 overflow-hidden border border-black min-h-0" data-aos="flip-up"><img src="{{ asset('images/g2.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
            <div class="g-cell row-span-1 overflow-hidden border border-black min-h-0" data-aos="flip-right"><img src="{{ asset('images/g3.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
        </div>
        <div class="grid grid-rows-4 min-h-0 h-full">
            <div class="g-cell row-span-1 overflow-hidden border border-black min-h-0" data-aos="flip-up"><img src="{{ asset('images/g4.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
            <div class="g-cell row-span-2 overflow-hidden border border-black min-h-0" data-aos="zoom-in"><img src="{{ asset('images/g5.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
            <div class="g-cell row-span-1 overflow-hidden border border-black min-h-0" data-aos="flip-down"><img src="{{ asset('images/g6.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
        </div>
        <div class="hidden sm:grid grid-rows-4 min-h-0 h-full">
            <div class="g-cell row-span-2 overflow-hidden border border-black min-h-0" data-aos="flip-right"><img src="{{ asset('images/g7.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
            <div class="g-cell row-span-2 overflow-hidden border border-black min-h-0" data-aos="flip-left"><img src="{{ asset('images/g8.jpg') }}" class="w-full h-full object-cover grayscale brightness-80" alt=""></div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ 8 — AI STATEMENT ═══════════════════════ --}}
<section class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden" data-aos="fade-up">
    <div class="max-w-6xl mx-auto grid xl:grid-cols-2 gap-16 items-center">
        <div>
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Technology</span>
            <h2 class="font-anton text-4xl sm:text-5xl uppercase leading-none text-white">
                <span class="text-[#068FFF]">Generative AI</span><br>Video Production:<br>Next-Gen Storytelling<br><span class="text-[#FF00CD]">Without Limits</span>
            </h2>
        </div>
        <div>
            <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60 mb-6">
                Experience a new era of media creation with our Generative AI solutions. Designed for studios, filmmakers, and media teams — our technology streamlines production workflows, automates visual creation, and enhances storytelling precision.
            </p>
            <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">
                From seamless editing to intelligent content generation, our solutions empower your team to deliver high-quality, visually compelling media faster.
            </p>
            <div class="mt-10 flex gap-4 flex-wrap">
                <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-8 py-3 cursor-pointer hover:bg-transparent hover:text-[#068FFF] transition-all duration-300">Learn More</button>
                <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-transparent text-[#068FFF] border border-[#068FFF] rounded-full px-8 py-3 cursor-pointer hover:bg-[#068FFF] hover:text-white transition-all duration-300">View Services</button>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════ 9 — FAQ ═══════════════════════ --}}
<section class="bg-neutral-950 text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden" data-aos="fade-up">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Support</span>
            <h2 class="font-anton text-4xl sm:text-5xl uppercase leading-none text-white">
                Frequently Asked <span class="text-[#068FFF]">Questions</span>
            </h2>
            <p class="mt-4 font-barlow font-light text-xs tracking-[0.25em] uppercase text-white/40">
                Everything you need to know about our AI-powered media platform
            </p>
        </div>
        <div class="border-t border-white/[0.07]">
            @foreach([
                ['What is DIGITRELL\'s AI technology?','Our proprietary generative AI engine combines large language models with diffusion-based video synthesis to automate scene generation, editing, and post-production — delivering broadcast-quality output at a fraction of traditional timelines.'],
                ['How fast can you deliver a project?','Depending on scope, most projects are delivered within 24–72 hours. Our AI pipeline operates around the clock, eliminating the bottlenecks of traditional production.'],
                ['Do I need technical knowledge?','Not at all. Our interface is designed for creative directors and marketers — you bring the vision, we handle the technical execution entirely.'],
                ['What formats and platforms do you support?','We support all major formats: 16:9, 9:16, 1:1, 4:5, and custom dimensions. Output is optimized for broadcast, social media, OTT, and digital signage.'],
            ] as [$q,$a])
            <div class="faq-item border-b border-white/[0.07]">
                <button class="w-full flex justify-between items-center py-6 text-left cursor-pointer group" onclick="toggleFaq(this)">
                    <span class="font-barlow font-bold text-sm sm:text-base tracking-wider uppercase text-white group-hover:text-[#068FFF] transition-colors duration-300">{{ $q }}</span>
                    <span class="faq-icon flex-shrink-0 w-7 h-7 border border-[#068FFF] flex items-center justify-center text-[#068FFF] text-xs">
                        <i class="fa-solid fa-plus"></i>
                    </span>
                </button>
                <div class="faq-body font-barlow font-light text-sm text-white/60 leading-relaxed tracking-wider">
                    {{ $a }}
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-16 text-center">
            <p class="font-barlow text-xs tracking-[0.3em] uppercase text-white/30 mb-6">Still have questions?</p>
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase text-[#068FFF] border border-[#068FFF] rounded-full px-8 py-3 cursor-pointer hover:bg-[#068FFF] hover:text-white transition-all duration-300">
                Get in Touch <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
            </button>
        </div>
    </div>
</section>

<x-slot:scripts>
<script>
/* ── CUSTOM CURSOR ── */
const cur = document.getElementById('cursor');
const ring = document.getElementById('cursor-ring');
let mx = 0, my = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; cur.style.left = mx+'px'; cur.style.top = my+'px'; });
(function lerp() {
    rx += (mx - rx) * 0.12;
    ry += (my - ry) * 0.12;
    ring.style.left = rx+'px';
    ring.style.top  = ry+'px';
    requestAnimationFrame(lerp);
})();

/* ── FAQ ACCORDION ── */
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
}

/* ── SWIPER ── */
const swiperOptions = {
    direction: 'vertical', loop: true, slidesPerView: 'auto',
    spaceBetween: 16, speed: 10000, allowTouchMove: false,
    autoplay: { delay: 0, disableOnInteraction: false },
};

const dup = el => {
    const w = el.querySelector('.swiper-wrapper');
    const kids = Array.from(w.children);
    for (let i = 0; i < 6; i++) kids.forEach(c => w.appendChild(c.cloneNode(true)));
};

document.querySelectorAll('.swiper-up').forEach(el => { dup(el); new Swiper(el, swiperOptions); });
document.querySelectorAll('.swiper-down').forEach(el => {
    dup(el);
    new Swiper(el, { ...swiperOptions, autoplay: { delay:0, disableOnInteraction:false, reverseDirection:true } });
});
</script>
</x-slot:scripts>
</x-layout>