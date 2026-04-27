<x-layout :active="$active" title="About Us | DIGITRELL Studios">

    <!-- 1 -->
    <style>
        /* Clip-path reveal */
        .clip-reveal {
            clip-path: inset(0 100% 0 0);
            animation: revealX 1s cubic-bezier(.77, 0, .175, 1) forwards;
        }

        @keyframes revealX {
            to {
                clip-path: inset(0 0% 0 0);
            }
        }

        .delay-200 {
            animation-delay: .2s;
        }

        .delay-400 {
            animation-delay: .4s;
        }

        /* Scroll pulse */
        @keyframes scroll-pulse {

            0%,
            100% {
                opacity: .3;
                transform: scaleY(1)
            }

            50% {
                opacity: 1;
                transform: scaleY(1.3)
            }
        }

        .animate-scroll-pulse {
            animation: scroll-pulse 1.8s ease-in-out infinite;
        }

        /* Orb float */
        @keyframes orb-float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(30px, -40px) scale(1.08);
            }
        }

        .animate-orb {
            animation: orb-float 12s ease-in-out infinite;
        }

        .animate-orb-delay {
            animation: orb-float 14s ease-in-out infinite;
            animation-delay: -6s;
        }
    </style>

<div class="relative overflow-hidden" id="hero">
    {{-- Top / bottom fade --}}
    <div class="pointer-events-none absolute top-0 left-0 w-full h-40 bg-gradient-to-b from-black via-black/80 to-transparent z-10"></div>
    <div class="pointer-events-none absolute bottom-0 left-0 w-full h-40 bg-gradient-to-t from-black via-black/80 to-transparent z-10"></div>

    {{-- BG image — parallax layer --}}
    <img
        src="{{ asset('images/bg1.jpg') }}"
        id="hero-bg"
        class="w-full object-cover h-screen scale-110 will-change-transform"
        style="transform-origin: center center;"
        alt=""
    >

    {{-- Dark overlay --}}
    <div class="inset-0 absolute bg-black/50 h-screen"></div>

    {{-- Ambient glow orbs — slow drift --}}
    {{-- Orb 1 — JS moves the wrapper, CSS floats the inner orb --}}
<div id="orb-1-wrap" class="absolute top-1/3 left-1/4 will-change-transform pointer-events-none z-10">
    <div class="w-[40vw] max-w-[500px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-[0.08] animate-orb"></div>
</div>

{{-- Orb 2 --}}
<div id="orb-2-wrap" class="absolute bottom-1/3 right-1/4 will-change-transform pointer-events-none z-10">
    <div class="w-[30vw] max-w-[380px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.05] animate-orb-delay"></div>
</div>

    {{-- Subtle grid texture --}}
    <div class="absolute inset-0 pointer-events-none opacity-[0.025] z-10"
        style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    {{-- Content — subtle upward counter-parallax --}}
    <div id="hero-content" class="inset-0 absolute h-screen flex items-center justify-center px-5 py-20 sm:p-20 z-20 will-change-transform">
        <div class="w-full">
            <div class="flex justify-start items-center text-white">
                <h1 class="text-xs font-bold mb-3 text-white max-md:mt-5 rotate-270 whitespace-nowrap tracking-[5px] hidden sm:block clip-reveal">
                    WHO <span class="text-[#068FFF]">WE</span> ARE
                </h1>
                <p class="mb-3 text-start text-2xl sm:text-[50px] uppercase font-anton clip-reveal delay-200">
                    Pioneering the future of digital storytelling through
                    <span class="text-[#068FFF]">Generative AI</span>
                    and creative Innovation<span class="text-[#068FFF]">.</span>
                </p>
            </div>

            <div class="flex justify-center items-center flex-col text-white clip-reveal delay-400">
                <a href="#origin" class="flex flex-col justify-center items-center gap-2">
                    <span class="font-barlow text-[0.6rem] tracking-[0.45em] uppercase text-white/50">SCROLL</span>
                    <div class="w-px h-8 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
                </a>
            </div>
        </div>
    </div>
</div>
    <!-- 2 -->
    <div id="origin" class="grid xl:grid-cols-2 lg:p-20 md:p-10 min-h-screen bg-black text-white max-sm:py-5">
        <div class="overflow-hidden xl:block hidden w-150 h-162.5">
            <img src="{{ asset('/images/about.png') }}" class="parallax-img scale-110" alt="">
        </div>
        <div class="flex flex-col gap-10 justify-center px-5 bg-neutral-900 py-10 relative">
            <div class="absolute top-5 right-5 h-2 w-2 bg-[#068FFF]"></div>
            <div class="absolute bottom-5 left-5 h-2 w-2 bg-[#068FFF]"></div>
            <div>
                <h1 class="sm:text-[30px] sm:leading-15 font-bold uppercase">The <span
                        class="text-[#068FFF]">Origin</span></h1>
                <p class="">It started with a simple question: What if technology didn't just assist
                    creativity, but amplified it exponentially? At DIGITRELL, we saw a gap between human imagination and
                    technical execution. We set out to bridge it.</p>
            </div>
            <div>
                <h1 class="sm:text-[30px] sm:leading-15 font-bold uppercase">The <span
                        class="text-[#FF00CD]">Evolution</span></h1>
                <p class="">From bespoke video edits to full-scale generative AI productions, our
                    platform has evolved. We're not just making tools; we're building a new ecosystem for digital
                    expression where speed meets soul..</p>
            </div>
            <div>
                <h1 class="sm:text-[30px] sm:leading-15 font-bold uppercase">The <span
                        class="text-[#068FFF]">Future</span></h1>
                <p class="">We envision a world where every story finds its audience instantly. Where
                    brand narratives are fluid, dynamic, and deeply personal. Welcome to the next generation of media.
                </p>
            </div>
        </div>
        <div class="overflow-hidden xl:hidden flex justify-center items-center py-5 px-5">
            <img src="{{ asset('/images/about.png') }}" class="sm:w-100 sm:h-100 object-cover" alt="">
        </div>
    </div>

    <!-- 3 -->
    <div class="bg-black text-white py-24 px-5 sm:px-20">
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-center" data-aos="fade-up">
                <p class="section-number">Core Values</p>
                <h2 class="text-4xl sm:text-6xl font-bold uppercase">
                    Our <span class="text-[var(--blue)]">Core Values</span>
                </h2>
                <p class="mt-4 text-xs tracking-[0.3em] text-[var(--gray)] uppercase">
                    The principles that drive everything we create and every relationship we build.
                </p>
            </div>

            <div class="grid lg:grid-cols-4 sm:grid-cols-2 gap-px bg-white/5">
                {{-- Card 1 --}}
                <div class="value-card p-8 sm:p-10 flex flex-col gap-5" style="--accent:var(--blue)" data-aos="fade-up">
                    <span class="text-3xl text-[var(--blue)]"><i class="fa-solid fa-bolt-lightning"></i></span>
                    <div>
                        <p class="font-bold uppercase tracking-wider text-sm mb-2">Service Brochure</p>
                        <p class="text-[var(--gray)] text-xs tracking-wider leading-relaxed uppercase">Pushing
                            boundaries with cutting-edge AI technology to redefine what's possible in digital
                            storytelling.</p>
                    </div>
                    <span class="mt-auto text-[var(--blue)] text-xs tracking-[0.3em] opacity-40">01</span>
                </div>
                {{-- Card 2 --}}
                <div class="value-card p-8 sm:p-10 flex flex-col gap-5" style="--accent:var(--pink)" data-aos="fade-up"
                    data-aos-delay="100">
                    <span class="text-3xl text-[var(--pink)]"><i class="fa-regular fa-circle-check"></i></span>
                    <div>
                        <p class="font-bold uppercase tracking-wider text-sm mb-2">Quality</p>
                        <p class="text-[var(--gray)] text-xs tracking-wider leading-relaxed uppercase">Every frame,
                            every transition, every detail crafted with precision and artistic excellence.</p>
                    </div>
                    <span class="mt-auto text-[var(--pink)] text-xs tracking-[0.3em] opacity-40">02</span>
                </div>
                {{-- Card 3 --}}
                <div class="value-card p-8 sm:p-10 flex flex-col gap-5" style="--accent:var(--blue)" data-aos="fade-up"
                    data-aos-delay="200">
                    <span class="text-3xl text-[var(--blue)]"><i class="fa-solid fa-circle-arrow-right"></i></span>
                    <div>
                        <p class="font-bold uppercase tracking-wider text-sm mb-2">Speed</p>
                        <p class="text-[var(--gray)] text-xs tracking-wider leading-relaxed uppercase">Delivering
                            exceptional results faster than ever, without compromising on creative vision.</p>
                    </div>
                    <span class="mt-auto text-[var(--blue)] text-xs tracking-[0.3em] opacity-40">03</span>
                </div>
                {{-- Card 4 --}}
                <div class="value-card p-8 sm:p-10 flex flex-col gap-5" style="--accent:var(--pink)" data-aos="fade-up"
                    data-aos-delay="300">
                    <span class="text-3xl text-[var(--pink)]"><i class="fa-solid fa-users"></i></span>
                    <div>
                        <p class="font-bold uppercase tracking-wider text-sm mb-2">Collaboration</p>
                        <p class="text-[var(--gray)] text-xs tracking-wider leading-relaxed uppercase">Working
                            hand-in-hand with clients to transform their vision into stunning reality.</p>
                    </div>
                    <span class="mt-auto text-[var(--pink)] text-xs tracking-[0.3em] opacity-40">04</span>
                </div>
            </div>
        </div>
    </div>
    <!-- 4 -->
    <div class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="grid xl:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <p class="section-number">By The Numbers</p>
                    <h2 class="text-4xl sm:text-5xl font-bold uppercase">
                        Our Track<br>
                        <span class="text-[var(--blue)]">Record</span>
                    </h2>
                    <p class="mt-5 text-xs tracking-[0.25em] text-[var(--gray)] uppercase leading-relaxed max-w-sm">
                        Our track record speaks for itself. Here's what we've achieved together with our clients.
                    </p>
                    <div class="mt-8 w-12 h-px bg-[var(--blue)]"></div>
                </div>

                <div class="grid grid-cols-2 gap-px bg-white/5" data-aos="fade-left">
                    <div class="bg-black p-8 sm:p-10 group hover:bg-[var(--blue)]/5 transition-colors duration-500">
                        <p class="stat-num text-[var(--blue)]" data-target="500" data-suffix="">0</p>
                        <p class="font-bold text-sm uppercase tracking-wider mt-2">Projects</p>
                        <p class="text-[var(--gray)] text-xs uppercase tracking-wider mt-1">Completed Successfully</p>
                    </div>
                    <div class="bg-black p-8 sm:p-10 group hover:bg-[var(--pink)]/5 transition-colors duration-500">
                        <p class="stat-num text-[var(--pink)]" data-target="150" data-suffix="">0</p>
                        <p class="font-bold text-sm uppercase tracking-wider mt-2">Happy Clients</p>
                        <p class="text-[var(--gray)] text-xs uppercase tracking-wider mt-1">Worldwide Partners</p>
                    </div>
                    <div class="bg-black p-8 sm:p-10 group hover:bg-[var(--blue)]/5 transition-colors duration-500">
                        <p class="stat-num text-[var(--blue)]" data-target="10000" data-suffix="K+">0</p>
                        <p class="font-bold text-sm uppercase tracking-wider mt-2">Hours Saved</p>
                        <p class="text-[var(--gray)] text-xs uppercase tracking-wider mt-1">Through AI Automation</p>
                    </div>
                    <div class="bg-black p-8 sm:p-10 group hover:bg-[var(--pink)]/5 transition-colors duration-500">
                        <p class="stat-num text-[var(--pink)]" data-target="99" data-suffix="%">0</p>
                        <p class="font-bold text-sm uppercase tracking-wider mt-2">Satisfaction</p>
                        <p class="text-[var(--gray)] text-xs uppercase tracking-wider mt-1">Client Retention Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- 5 -->
    <div class="bg-black text-white sm:px-20 px-5 py-10 sm:py-0">

    {{-- ── MOBILE: stacked cards ── --}}
    <div class="sm:hidden">
        <div class="mb-8">
            <h1 class="text-2xl font-bold uppercase">What We <span class="text-[#068FFF]">Create</span></h1>
            <p class="mt-3 uppercase font-thin tracking-wider text-xs text-white/60">From concept to completion, we leverage AI to deliver stunning visual content across all platforms.</p>
            <i class="fa-solid fa-square mt-3 text-[#068FFF] text-xs"></i>
        </div>
        <div class="grid grid-cols-1 gap-4">
            @foreach([
                ['AI Video Production',  'Transform your ideas into cinematic reality with our generative AI video production.'],
                ['Brand Storytelling',   'Craft compelling narratives that resonate with your audience using AI-driven insights.'],
                ['Motion Graphics',      'Dynamic animations and visual effects that captivate and engage your audience.'],
            ] as [$title, $desc])
            <div class="relative h-48 bg-neutral-900 overflow-hidden group">
                <div class="absolute right-0 w-[60%] h-full overflow-hidden" style="transform: perspective(600px) rotateY(-15deg) rotateX(18deg);">
                    <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, #000 20%, transparent 80%);"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                <div class="absolute bottom-4 left-4 z-10 max-w-[75%]">
                    <h2 class="text-sm font-bold uppercase">{{ $title }}</h2>
                    <p class="mt-1 uppercase text-[0.6rem] text-white/70 tracking-wider leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ── DESKTOP: 12-col grid ── --}}
    <div class="hidden sm:grid grid-cols-12 h-[640px]">

        {{-- Left: heading --}}
        <div class="flex justify-center items-start flex-col col-span-4">
            <h1 class="sm:text-[50px] text-4xl font-bold uppercase">What We <span class="text-[#068FFF]">Create</span></h1>
            <p class="mt-5 uppercase font-thin tracking-wider text-sm">From concept to completion, we leverage AI to deliver stunning visual content across all platforms.</p>
            <i class="fa-solid fa-square mt-5 text-[#068FFF]"></i>
        </div>

        {{-- Right: cards grid --}}
        <div class="grid grid-rows-2 col-span-8">

            {{-- Row 1 --}}
            <div class="grid grid-cols-2">

                {{-- Card: AI Video Production --}}
                <div class="relative w-full h-full bg-black overflow-hidden group hover-img-card" data-image="{{ asset('/images/bg1.jpg') }}">
                    <div class="absolute right-0 w-[70%] h-full shadow-2xl overflow-hidden" style="transform: perspective(600px) rotateY(-20deg) rotateX(24deg);">
                        <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, #000000 15%, transparent 75%);"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                    <div class="absolute top-4 right-4 text-blue-400 [clip-path:polygon(100%_0%,100%_0%,100%_0%,100%_0%)] group-hover:[clip-path:polygon(0%_0%,100%_0%,100%_100%,0%_100%)] transition-all duration-700 ease-in-out">
                        <i class="fa-solid fa-square"></i>
                    </div>
                    <div class="absolute bottom-5 left-5 z-10 max-w-[80%]">
                        <h2 class="text-lg font-bold uppercase">AI Video Production</h2>
                        <p class="mt-2 uppercase text-xs text-white/80 tracking-wider">Transform your ideas into cinematic reality with our generative AI video production.</p>
                        <div class="flex flex-col mt-2 text-white/60">
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Automated scene generation</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Intelligent editing</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Multi-format output</p>
                        </div>
                    </div>
                </div>

                {{-- Card: Brand Storytelling --}}
                <div class="relative w-full h-full bg-black overflow-hidden group hover-img-card" data-image="{{ asset('/images/bg1.jpg') }}">
                    <div class="absolute right-0 w-[70%] h-full shadow-2xl overflow-hidden" style="transform: perspective(600px) rotateY(-20deg) rotateX(24deg);">
                        <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, #000000 15%, transparent 75%);"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                    <div class="absolute top-4 right-4 text-blue-400 [clip-path:polygon(100%_0%,100%_0%,100%_0%,100%_0%)] group-hover:[clip-path:polygon(0%_0%,100%_0%,100%_100%,0%_100%)] transition-all duration-700 ease-in-out">
                        <i class="fa-solid fa-square"></i>
                    </div>
                    <div class="absolute bottom-5 left-5 z-10 max-w-[80%]">
                        <h2 class="text-lg font-bold uppercase">Brand Storytelling</h2>
                        <p class="mt-2 uppercase text-xs text-white/80 tracking-wider">Craft compelling narratives that resonate with your audience.</p>
                        <div class="flex flex-col mt-2 text-white/60">
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Data-driven narratives</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Audience analysis</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Cross-platform adaptation</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Row 2 --}}
            <div class="grid grid-cols-2">

                {{-- Logo cell --}}
                <div class="flex justify-center items-center group">
                    <img src="https://digitrell.com/img/icon_digitrell.png" class="grayscale group-hover:grayscale-0 transition-all duration-700 ease-in-out" alt="">
                </div>

                {{-- Card: Motion Graphics --}}
                <div class="relative w-full h-full bg-black overflow-hidden group hover-img-card" data-image="{{ asset('/images/bg1.jpg') }}">
                    <div class="absolute right-0 w-[70%] h-full shadow-2xl overflow-hidden" style="transform: perspective(600px) rotateY(-20deg) rotateX(24deg);">
                        <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to right, #000000 15%, transparent 75%);"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                    <div class="absolute top-4 right-4 text-blue-400 [clip-path:polygon(100%_0%,100%_0%,100%_0%,100%_0%)] group-hover:[clip-path:polygon(0%_0%,100%_0%,100%_100%,0%_100%)] transition-all duration-700 ease-in-out">
                        <i class="fa-solid fa-square"></i>
                    </div>
                    <div class="absolute bottom-5 left-5 z-10 max-w-[80%]">
                        <h2 class="text-lg font-bold uppercase">Motion Graphics</h2>
                        <p class="mt-2 uppercase text-xs text-white/80 tracking-wider">Dynamic animations and visual effects that captivate and engage.</p>
                        <div class="flex flex-col mt-2 text-white/60">
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> 2D/3D animation</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Logo animations</p>
                            <p class="text-xs"><span class="text-[#068FFF] font-bold"><i class="fa-solid fa-cube"></i></span> Data visualization</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
    <!-- 6 -->
    <div class="bg-black text-white flex flex-col items-center justify-center gap-5 sm:p-20 p-5 py-16 sm:py-20">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5">
            <div class="flex flex-col justify-center items-start sm:w-[50%] gap-3">
                <h1 class="sm:text-[50px] text-2xl font-bold uppercase">Our <span class="text-[#068FFF]">Work</span>
                    Speaks
                </h1>
                <p class="text-gray-400 text-xs sm:text-sm uppercase tracking-wider">
                    Explore a selection of projects that showcase our
                    expertise in AI-powered video production and digital storytelling.</p>
            </div>
            <div class="flex flex-col gap-3 sm:gap-5">
                <div class="flex justify-end items-center">
                    <div class="h-2 w-2 bg-[#068FFF]"></div>
                </div>
                <div class="flex gap-2 items-center">
                    <button class="bg-[#068FFF] text-white px-3 sm:px-5 py-1.5 sm:py-2">
                        <i class="fa-solid fa-angle-left"></i>
                    </button>
                    <div class="w-px bg-white h-7 sm:h-9"></div>
                    <div class="w-px bg-[#068FFF] h-8 sm:h-10"></div>
                    <div class="w-px bg-white h-7 sm:h-9"></div>
                    <button class="bg-[#068FFF] text-white px-3 sm:px-5 py-1.5 sm:py-2">
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="grid md:grid-cols-3 w-full text-[19.2px] gap-5 sm:gap-10">
            <div class="">
                <div class="flex flex-col gap-3">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.</p>
                </div>
                <div class="overflow-hidden relative mt-10">
                    <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="parallax-img w-full transition-transform duration-100 ease-out scale-110">
                </div>
            </div>
            <div class="">
                <div class="flex flex-col gap-3">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.</p>
                </div>
                <div class="overflow-hidden relative mt-10">
                    <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="parallax-img w-full transition-transform duration-100 ease-out scale-110">
                </div>
            </div>
            <div class="">
                <div class="flex flex-col gap-3">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-xl sm:text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.</p>
                </div>
                <div class="overflow-hidden relative mt-10">
                    <img src="{{ asset('/images/bg1.jpg') }}" alt="" class="parallax-img w-full transition-transform duration-100 ease-out scale-110">
                </div>
            </div>
            </div>
        </div>
    <!-- 6 -->
    {{-- <div 
    x-data="{ bg: '' }"
    :style="bg ? `background-image: url(${bg}); background-size: cover; background-position: center;` : ''"
    class="bg-black text-white flex flex-col items-center justify-center gap-5 sm:p-20 p-5 py-16 sm:py-20">
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5">
            <div class="flex flex-col justify-center items-start sm:w-[50%] gap-3">
                <h1 class="sm:text-[50px] text-2xl font-bold uppercase">Our 
                    <span class="text-[#068FFF]">Work</span>
                    Speaks
                </h1>
                <p class="text-gray-400 text-xs sm:text-sm uppercase tracking-wider">
                    Explore a selection of projects that showcase our
                    expertise in AI-powered video production and digital storytelling.
                </p>
            </div>
        </div>
        <div class="grid md:grid-cols-3 w-full text-[19.2px] gap-5 sm:gap-10">
            <div
                @mouseenter="bg = '{{ asset('/images/bg1.jpg') }}'"
            @mouseleave="bg = ''"
                class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
            <div class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
            <div class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
            <div class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
            <div class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
            <div class="min-h-40 group bg-neutral-900 p-2 relative">
                <div class="absolute bottom-0 left-0 h-[1px] bg-[#068FFF]/50 w-full"></div>
                <div class="flex flex-col gap-3 h-full">
                    <h4 class="text-xs uppercase text-[#068FFF]">AI Brand Story</h4>
                    <h3 class="text-3xl font-bold uppercase text-[#068FFF]">TITLE: AI Brand Story</h3>
                    <p class="text-xs hidden group-hover:block">AI-powered video production and digital storytelling. Lorem ipsum dolor sit, amet
                        consectetur adipisicing elit. Et deserunt temporibus, harum saepe maiores cum delectus facilis
                        enim, consectetur voluptas aspernatur. Delectus consequuntur reprehenderit eligendi nesciunt,
                        cumque et cupiditate nisi.
                    </p>
                </div> 
            </div>  
        </div> 
    </div>  --}}
        <!-- 7 -->
        <div class="cta-section min-h-screen flex flex-col items-center justify-center text-white py-24 px-5 sm:px-20">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <p class="section-number">Let's Work Together</p>
            <h2 class="text-3xl sm:text-5xl md:text-7xl xl:text-8xl font-bold uppercase leading-none mb-8">
            Ready to<br>
                <span class="text-[var(--blue)]">Transform</span><br>
            Your <span class="text-[var(--pink)]">Vision?</span>
            </h2>
   
    
                        <div class="scanline-divider my-10"></div>

            <p class="text-[var(--gray)] text-sm tracking-widest uppercase max-w-lg mx-auto leading-relaxed">
                Let's create something extraordinary together. Our team is ready to bring your ideas to life with cutting-edge AI technology.
           </p> 
   
         <div class="flex flex-col sm:flex-row justify-center items-center gap-5 mt-12">
                <button class="cta-btn-blue">Start Your Project</button>
                <button class="cta-btn-pink">Explore Services</button>
           </div>
    
            <div class="grid sm:grid-cols-3 gap-10 mt-20">
                    <div class="flex flex-col items-center gap-3" data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-bolt-lightning text-[var(--blue)] text-2xl"></i>
                    <h5 class="font-bold uppercase tracking-wider text-sm">Fast Turnaround</h5>
                    <p class="text-[var(--gray)] text-xs tracking-wider text-center uppercase">Projects delivered in days, not weeks</p>
            </div>
         
                    <div class="flex flex-col items-center gap-3" data-aos="fade-up" data-aos-delay="200">
                    <i class="fa-solid fa-crosshairs text-[var(--blue)] text-2xl"></i>
                    <h5 class="font-bold uppercase tracking-wider text-sm">Precision Quality</h5>
                    <p class="text-[var(--gray)] text-xs tracking-wider text-center uppercase">AI-powered perfection in every frame</p>
            </div>

                    <div class="flex flex-col items-center gap-3" data-aos="fade-up" data-aos-delay="300">
                    <i class="fa-solid fa-handshake text-[var(--blue)] text-2xl"></i>
                    <h5 class="font-bold uppercase tracking-wider text-sm">Dedicated Support</h5>
                    <p class="text-[var(--gray)] text-xs tracking-wider text-center uppercase">Your success is our priority</p>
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
});

(function () {
    const hero    = document.getElementById('hero');
    const bg      = document.getElementById('hero-bg');
    const content = document.getElementById('hero-content');
    const orb1    = document.getElementById('orb-1-wrap');
    const orb2    = document.getElementById('orb-2-wrap');

    const SPEED_BG      =  0.40;
    const SPEED_CONTENT = -0.08;
    const SPEED_ORB1    =  0.20;
    const SPEED_ORB2    =  0.28;

    let ticking = false;

    function applyParallax() {
        const heroTop = hero.getBoundingClientRect().top;
        const heroH   = hero.offsetHeight;

        // Fully below viewport — skip (section not reached yet)
        if (heroTop > window.innerHeight) {
            ticking = false;
            return;
        }

        // Fully above viewport — hard reset everything and bail
        if (heroTop + heroH < 0) {
            bg.style.transform      = `translateY(0px) scale(1.1)`;
            content.style.transform = `translateY(0px)`;
            orb1.style.transform    = `translateY(0px)`;
            orb2.style.transform    = `translateY(0px)`;
            ticking = false;
            return;
        }

        // In view — apply parallax
        const scrolled = Math.max(0, -heroTop);

        bg.style.transform      = `translateY(${scrolled * SPEED_BG}px) scale(1.1)`;
        content.style.transform = `translateY(${scrolled * SPEED_CONTENT}px)`;
        orb1.style.transform    = `translateY(${scrolled * SPEED_ORB1}px)`;
        orb2.style.transform    = `translateY(${scrolled * SPEED_ORB2}px)`;

        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(applyParallax);
            ticking = true;
        }
    }, { passive: true });

    applyParallax();
})();

  const imgs = document.querySelectorAll('.parallax-img');

  window.addEventListener('scroll', () => {
    imgs.forEach(img => {
      const rect = img.closest('div').getBoundingClientRect();
      const windowH = window.innerHeight;

      // How far the element is through the viewport (0 = just entered, 1 = just left)
      const progress = 1 - (rect.top + rect.height) / (windowH + rect.height);
      const clampedProgress = Math.min(Math.max(progress, 0), 1);

      // Scale from 1.1 (far) down to 1.0 (fully scrolled past)
      const scale = 1.1 - clampedProgress * 0.2;

      img.style.transform = `scale(${scale})`;
    });
  });

</script>

</x-layout>