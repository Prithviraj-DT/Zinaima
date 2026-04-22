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
    <div class="bg-black sm:p-20 p-5 py-10 sm:py-20">
        <div class="flex justify-center items-start flex-col mb-8 sm:mb-0">
            <h1 class="text-white lg:text-[50px] text-2xl sm:text-4xl font-bold text-start uppercase"><span
                    class="text-[#068FFF] font-bold">Stories</span> in Motion</h1>
            <i class="fa-solid fa-square mt-3 text-[#068FFF] text-xs"></i>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($blog as $blo)
                <div class="flex items-center justify-center gap-10 sm:mt-5">
                    <div class="w-full max-w-[783.75px] sm:h-112.25 text-white overflow-hidden">
                        <div class="h-70 w-full overflow-hidden ">
                            <img src="{{ $blo['image'] }}" class="object-cover w-full h-full" alt="">
                        </div>
                        <div class="sm:h-47.75 flex flex-col justify-center max-sm:mt-3">
                            <h3 class="font-bold lg:text-[30px] text-[#068FFF] uppercase font-bold">{{ $blo['title'] }}</h3>
                            <p class="text-sm">{{ $blo['summary'] }}</p>
                            <div class="sm:py-2">
                                <a href="{{ route('getAblog', $blo['id']) }}" class="text-[#068FFF] cursor-pointer">Read
                                    More <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>