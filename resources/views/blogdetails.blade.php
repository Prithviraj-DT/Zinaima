<x-layout :active="$active ?? ''" title="Blog - {{ $blog['title'] }} | DIGITRELL Studios">

{{-- ══════ 1 — HERO ══════ --}}
<div class="relative h-screen flex items-end overflow-hidden bg-black">
    <img src="{{ asset('/images/blogbg.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-30 grayscale contrast-110" alt="">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/30"></div>

    {{-- Orbs --}}
    <div class="absolute top-1/3 left-1/4 w-[40vw] max-w-[500px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-10 animate-orb pointer-events-none"></div>
    <div class="absolute bottom-1/3 right-1/4 w-[30vw] max-w-[380px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.06] animate-orb-delay pointer-events-none"></div>

    <div class="relative z-10 w-full px-5 sm:px-20 pb-16">
        <div class="flex items-center gap-3 mb-6">
            <span class="w-6 h-px bg-[#068FFF]"></span>
            <span class="font-barlow text-[0.6rem] tracking-[0.4em] uppercase text-[#068FFF] font-bold">Blog & Insights</span>
        </div>
        <h1 class="font-anton text-[clamp(2.5rem,7vw,6rem)] leading-none uppercase text-white max-w-4xl">
            {{ $blog['title'] }}
        </h1>
        <div class="flex items-center gap-4 mt-6">
            <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-white/30">Published</span>
            <span class="w-6 h-px bg-white/20"></span>
            <span class="font-barlow text-[0.6rem] tracking-[0.3em] uppercase text-white/50">{{ $blog['publishedOn'] }}</span>
        </div>
        <div class="mt-8">
            <a href="#blog" class="flex flex-col items-start gap-2">
                <span class="font-barlow text-[0.55rem] tracking-[0.45em] uppercase text-white/25">Scroll</span>
                <div class="w-px h-10 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
            </a>
        </div>
    </div>
</div>

{{-- ══════ 2 — ARTICLE BODY ══════ --}}
<div class="bg-black text-white" id="blog">
    <div class="max-w-4xl mx-auto px-5 sm:px-10 py-20">

        {{-- Hero image --}}
        <div class="relative mb-16" data-aos="fade-up">
            <div class="absolute top-0 right-0 h-2 w-[30%] bg-[#068FFF]"></div>
            <div class="absolute top-0 right-0 h-[30%] w-2 bg-[#068FFF]"></div>
            <div class="absolute bottom-0 left-0 h-2 w-[30%] bg-[#FF00CD]"></div>
            <div class="absolute bottom-0 left-0 h-[30%] w-2 bg-[#FF00CD]"></div>
            <img src="{{ asset($blog['image']) }}" class="w-full aspect-video object-cover" alt="{{ $blog['title'] }}">
        </div>

        {{-- Introduction --}}
        <div class="mb-16" data-aos="fade-up">
            <p class="font-barlow font-light text-base sm:text-lg leading-relaxed tracking-wide text-white/70">
                {{ $blog['introduction'] }}
            </p>
        </div>

        <div class="h-px bg-white/5 mb-16"></div>

        {{-- What is --}}
        <div class="mb-16" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Definition</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-6">
                What is <span class="text-[#068FFF]">{{ $blog['title'] }}</span>?
            </h2>
            <p class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wide text-white/70 mb-8">
                {{ $blog['detail'] }}
            </p>

            {{-- Examples --}}
            <div class="border border-white/5 p-6 sm:p-8">
                <p class="font-barlow font-bold text-xs tracking-[0.3em] uppercase text-[#068FFF] mb-5">Examples</p>
                <ul class="space-y-3">
                    @foreach($blog['detailEx'] as $ex)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full bg-[#068FFF] mt-2 shadow-[0_0_6px_#068FFF]"></span>
                        <span class="font-barlow font-light text-sm leading-relaxed tracking-wide text-white/60">{{ $ex }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="h-px bg-white/5 mb-16"></div>

        {{-- Benefits + Challenges side by side on lg --}}
        <div class="grid sm:grid-cols-2 gap-px bg-white/5 mb-16" data-aos="fade-up">
            {{-- Benefits --}}
            <div class="bg-black p-6 sm:p-8">
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Advantages</span>
                <h3 class="font-anton text-2xl sm:text-3xl uppercase leading-none text-[#068FFF] mb-6">Benefits</h3>
                <ul class="space-y-3">
                    @foreach($blog['benefits'] as $benefit)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full bg-[#068FFF] mt-2"></span>
                        <span class="font-barlow font-light text-sm leading-relaxed tracking-wide text-white/60">{{ $benefit }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Challenges --}}
            <div class="bg-black p-6 sm:p-8 border-t sm:border-t-0 sm:border-l border-white/5">
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Obstacles</span>
                <h3 class="font-anton text-2xl sm:text-3xl uppercase leading-none text-[#FF00CD] mb-6">Challenges</h3>
                <ul class="space-y-3">
                    @foreach($blog['challenges'] as $challenge)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full bg-[#FF00CD] mt-2"></span>
                        <span class="font-barlow font-light text-sm leading-relaxed tracking-wide text-white/60">{{ $challenge }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="h-px bg-white/5 mb-16"></div>

        {{-- Future --}}
        <div class="mb-16" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">What's Next</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-6">
                Future of <span class="text-[#068FFF]">{{ $blog['title'] }}</span>
            </h2>
            <p class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wide text-white/70">
                {{ $blog['future'] }}
            </p>
        </div>

        <div class="h-px bg-white/5 mb-16"></div>

        {{-- Conclusion --}}
        <div class="mb-16" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Summary</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-[#068FFF] mb-6">Conclusion</h2>
            <p class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wide text-white/70">
                {{ $blog['conclusion'] }}
            </p>
        </div>
    </div>
</div>

{{-- ══════ 3 — RELATED BLOGS ══════ --}}
@if(count($related) > 0)
<div class="bg-neutral-950 text-white py-20 px-5 sm:px-20 border-t border-white/5">
    <div class="max-w-6xl mx-auto">
        <div class="mb-12" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Keep Reading</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white">
                Related <span class="text-[#068FFF]">Blogs</span>
            </h2>
        </div>

        <div class="grid sm:grid-cols-2 gap-px bg-white/5">
            @foreach($related as $rel)
            <a href="{{ route('getAblog', $rel['id']) }}"
               class="group bg-neutral-950 flex flex-col overflow-hidden border border-white/5 hover:border-[#068FFF]/30 transition-colors duration-300">
                <div class="overflow-hidden">
                    <img src="{{ asset($rel['image']) }}"
                         class="w-full h-48 sm:h-56 object-cover grayscale brightness-75 group-hover:grayscale-0 group-hover:brightness-90 transition-all duration-700"
                         alt="{{ $rel['title'] }}">
                </div>
                <div class="p-6 flex flex-col gap-3 flex-1">
                    <p class="font-barlow font-bold text-xs tracking-[0.3em] uppercase text-[#068FFF]">Featured</p>
                    <h3 class="font-anton text-xl sm:text-2xl uppercase leading-none text-white group-hover:text-[#068FFF] transition-colors duration-300">
                        {{ $rel['title'] }}
                    </h3>
                    <div class="mt-auto flex items-center gap-2 font-barlow font-bold text-[0.7rem] tracking-[0.25em] uppercase text-[#068FFF] opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        Read More <i class="fa-solid fa-arrow-right text-xs"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

</x-layout>