<x-layout :active="$active" title="Blog | DIGITRELL Studios">
    <!-- 1 -->
    <style>
        /* Clip-path reveal — can't be done in Tailwind */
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

        .delay-600 {
            animation-delay: .6s;
        }

        /* Scroll line pulse */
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

        /* Floating orb */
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
    </style>
    
    <div class="relative min-h-screen bg-black flex items-center justify-center px-5 overflow-hidden">
        {{-- Ambient glow orbs --}}
        <div
            class="absolute top-1/4 left-1/4 w-[40vw] max-w-[500px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-[0.07] animate-orb pointer-events-none">
        </div>
        <div
            class="absolute bottom-1/4 right-1/4 w-[30vw] max-w-[380px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.05] pointer-events-none">
        </div>

        {{-- Subtle grid texture --}}
        <div class="absolute inset-0 pointer-events-none opacity-[0.03]"
            style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 60px 60px;">
        </div>

        {{-- Top-left corner accent --}}
        <div class="absolute top-8 left-8 pointer-events-none">
            <div class="flex gap-1">
                <span class="w-1.5 h-1.5 bg-[#068FFF] rounded-full"></span>
                <span class="w-1.5 h-1.5 bg-[#068FFF]/40 rounded-full"></span>
                <span class="w-1.5 h-1.5 bg-[#068FFF]/20 rounded-full"></span>
            </div>
        </div>

        {{-- Bottom-right corner accent --}}
        <div class="absolute bottom-8 right-8 pointer-events-none">
            <div class="flex gap-1">
                <span class="w-1.5 h-1.5 bg-[#FF00CD]/20 rounded-full"></span>
                <span class="w-1.5 h-1.5 bg-[#FF00CD]/40 rounded-full"></span>
                <span class="w-1.5 h-1.5 bg-[#FF00CD] rounded-full"></span>
            </div>
        </div>

        {{-- Center content --}}
        <div class="relative z-10 flex flex-col items-center text-center max-w-5xl mx-auto">

            {{-- Category pill --}}
            <div class="clip-reveal flex items-center gap-3 mb-8">
                <span class="w-6 h-px bg-[#068FFF]"></span>
                <span class="font-barlow text-[0.6rem] tracking-[0.45em] uppercase text-[#068FFF] font-bold">Blog &
                    Insights</span>
                <span class="w-6 h-px bg-[#068FFF]"></span>
            </div>

            {{-- Main headline --}}
            <div class="clip-reveal delay-200 mb-2">
                <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-white">
                    Ideas That
                </h1>
            </div>
            <div class="clip-reveal delay-400 mb-6">
                <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-[#068FFF]">
                    Shape Stories
                </h1>
            </div>

            {{-- Divider --}}
            <div class="clip-reveal delay-600 w-full flex items-center gap-4 justify-center mb-8">
                <div class="h-px flex-1 max-w-[80px] bg-gradient-to-r from-transparent to-white/20"></div>
                <span class="w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_8px_#068FFF]"></span>
                <div class="h-px flex-1 max-w-[80px] bg-gradient-to-l from-transparent to-white/20"></div>
            </div>

            {{-- Sub copy --}}
            <div class="clip-reveal delay-600">
                <p
                    class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wider uppercase text-white/50 max-w-2xl">
                    Deep dives into generative AI, design thinking, media production,
                    and the creative process behind impactful brands.
                </p>
            </div>

            {{-- Scroll indicator --}}
            <div class="flex flex-col items-center gap-3 mt-16 clip-reveal delay-600">
                <div class="w-px h-10 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
                <span class="font-barlow text-[0.55rem] tracking-[0.45em] uppercase text-white/25">Scroll</span>
            </div>
        </div>
    </div>
    <!-- 2 -->
    <div class="bg-neutral-950 sm:px-20 px-5 py-16 sm:py-24">

        {{-- Section header --}}
        <div class="flex items-end justify-between mb-0">
            <div>
                <p class="text-[#068FFF] text-[0.6rem] tracking-[0.4em] uppercase font-bold mb-3">Latest Articles</p>
                <h1 class="text-white lg:text-[56px] text-3xl font-anton uppercase leading-none">
                    Stories<br><span class="text-[#068FFF]">in Motion</span>
                </h1>
            </div>
            <span class="text-white/10 font-anton text-[80px] leading-none hidden sm:block select-none">
                {{ str_pad(count($blog), 2, '0', STR_PAD_LEFT) }}
        </span>
    </div>

    {{-- Divider --}}
    <div class="w-full h-px bg-white/10 mt-8 mb-0"></div>

    {{-- Mobile --}}
    <div class="md:hidden grid grid-cols-1 gap-5 mt-8">
        @foreach($blog as $blo)
        <div class="group">
            <div class="overflow-hidden aspect-video w-full">
                <img src="{{ $blo['image'] }}" class="object-cover w-full h-full scale-105 group-hover:scale-100 transition-transform duration-700" alt="">
            </div>
            <div class="mt-4">
                <p class="text-white/40 text-[0.6rem] tracking-[0.3em] uppercase mb-1">{{ $blo['publishedOn'] }}</p>
                <h3 class="text-[#068FFF] font-bold uppercase text-lg leading-tight">{{ $blo['title'] }}</h3>
                <p class="text-white/60 text-xs mt-2 leading-relaxed">{{ $blo['summary'] }}</p>
                <a href="{{ route('getAblog', $blo['id']) }}" class="inline-flex items-center gap-2 text-[#068FFF] text-xs mt-3 tracking-widest uppercase">
                    Read More <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    
    {{-- Desktop --}}
    <div class="hidden md:block">
        <div class="grid grid-cols-7">
            @foreach($blog as $blo)
            <div></div>
            <div class="blog-row group relative cursor-default col-span-5">

                {{-- Progress line --}}
                <div class="absolute bottom-0 left-0 w-full h-px bg-white/10 z-10">
                    <div class="blog-line h-full bg-[#068FFF] w-0 transition-all duration-700 ease-out"></div>
                </div>

                <div class="grid grid-cols-7">

                    {{-- Index --}}
                    <div class="col-span-1 flex items-center py-8 pr-4 pl-4">
                        <span class="font-anton text-[11px] tracking-[0.3em] text-white/20 group-hover:text-[#068FFF] transition-colors duration-500">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    {{-- Title + date --}}
                    <div class="col-span-3 flex flex-col justify-center py-8 pr-4">
                        <p class="text-white/30 text-[0.55rem] tracking-[0.35em] uppercase mb-2">{{ $blo['publishedOn'] }}</p>
                        <p class="text-white font-bold text-sm uppercase leading-snug tracking-wide group-hover:text-[#068FFF] transition-colors duration-300">
                            {{ $blo['title'] }}
                        </p>
                        <p class="text-white/50 text-xs leading-relaxed tracking-wide line-clamp-2 mt-1">{{ $blo['summary'] }}</p>
                        <a href="{{ route('getAblog', $blo['id']) }}"
                        class="inline-flex items-center gap-2 mt-4 text-[#068FFF] text-[0.6rem] tracking-[0.35em] uppercase
                                opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition-all duration-500">
                            Read Article
                            <span class="w-6 h-px bg-[#068FFF] inline-block"></span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </a>
                    </div>

                    {{-- Image reveal cell --}}
                    <div class="col-span-2 relative flex items-center justify-center py-6">
                        <div class="blog-thumb pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2
                                    w-[180px] h-[240px] z-[60] opacity-0 overflow-hidden
                                    shadow-[0_25px_60px_rgba(0,0,0,0.8)] border border-white/10"
                            style="transition: opacity 0.4s ease-out;">
                            <img src="{{ $blo['image'] }}"
                                alt="{{ $blo['title'] }}"
                                class="w-full h-full object-cover blog-thumb-img scale-110 group-hover:scale-100 duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        </div>
                    </div>

                    {{-- Right tag --}}
            <div class="col-span-1 flex items-center justify-end py-8">
                <span class="text-white/10 group-hover:text-[#068FFF]/30 transition-colors duration-500 text-[0.55rem] tracking-[0.3em] uppercase rotate-90 whitespace-nowrap">
                    Blog
                </span>
            </div>

                </div>
            </div>
            <div></div>
            @endforeach
        </div>
    </div>
</div>
</x-layout>

<script>
(function () {
    let activeThumb = null;

    document.querySelectorAll('.blog-row').forEach(row => {
        const thumb    = row.querySelector('.blog-thumb');
        const thumbImg = row.querySelector('.blog-thumb-img');
        if (!thumb || !thumbImg) return;

        row.addEventListener('mouseenter', () => {
            if (activeThumb && activeThumb !== thumb) {
                activeThumb.style.zIndex = '60';
            }
            thumb.style.zIndex  = '61';
            thumb.style.opacity = '1';
            activeThumb = thumb;
        });

        row.addEventListener('mouseleave', () => {
            thumb.style.opacity = '0';
            setTimeout(() => { thumb.style.zIndex = '60'; }, 400);
        });
    });
})();
</script>