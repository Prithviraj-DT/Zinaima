<x-layout :active="$active ?? ''" title="Service - {{ $service['title'] }} | DIGITRELL Studios">

{{-- ══════ 1 — HERO ══════ --}}
<div class="relative min-h-[70vh] bg-black flex items-end overflow-hidden">

    {{-- BG image --}}
    <img src="{{ $service['image'] }}" class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale contrast-110" alt="">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/40"></div>

    {{-- Orbs --}}
    <div class="absolute top-1/3 left-1/4 w-[45vw] max-w-[500px] aspect-square bg-[#068FFF] rounded-full mix-blend-screen blur-[160px] opacity-10 animate-orb pointer-events-none"></div>
    <div class="absolute bottom-1/3 right-1/4 w-[30vw] max-w-[380px] aspect-square bg-[#FF00CD] rounded-full mix-blend-screen blur-[180px] opacity-[0.06] animate-orb-delay pointer-events-none"></div>

    <div class="relative z-10 w-full px-5 sm:px-20 pb-16 pt-32">
        {{-- Label --}}
        <div class="flex items-center gap-3 mb-6">
            <span class="w-6 h-px bg-[#068FFF]"></span>
            <span class="font-barlow text-[0.6rem] tracking-[0.4em] uppercase text-[#068FFF] font-bold">Service</span>
        </div>
        {{-- Title --}}
        <h1 class="font-anton text-[clamp(3rem,8vw,7rem)] leading-none uppercase text-white max-w-4xl">
            {{ $service['title'] }}
        </h1>
        {{-- Divider --}}
        <div class="relative h-px w-24 mt-8 bg-gradient-to-r from-[#068FFF] to-transparent">
            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_8px_#068FFF]"></span>
        </div>
    </div>
</div>

{{-- ══════ 2 — INTRODUCTION ══════ --}}
<div class="bg-black text-white py-20 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
        <div data-aos="fade-right">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Overview</span>
            <p class="font-barlow font-light text-base sm:text-lg leading-relaxed tracking-wide text-white/70">
                {{ $service['introduction'] }}
            </p>
        </div>
        <div class="relative" data-aos="fade-left">
            <div class="absolute top-0 right-0 h-2 w-[45%] bg-[#068FFF]"></div>
            <div class="absolute top-0 right-0 h-[45%] w-2 bg-[#068FFF]"></div>
            <div class="absolute bottom-0 left-0 h-2 w-[45%] bg-[#FF00CD]"></div>
            <div class="absolute bottom-0 left-0 h-[45%] w-2 bg-[#FF00CD]"></div>
            <img src="{{ $service['image'] }}" class="w-full aspect-video object-cover" alt="{{ $service['title'] }}">
        </div>
    </div>
</div>

{{-- ══════ 3 — WHAT WE OFFER + PROCESS ══════ --}}
<div class="bg-neutral-950 text-white py-20 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-px bg-white/5">

        {{-- What We Offer --}}
        <div class="bg-neutral-950 py-8 sm:p-12" data-aos="fade-right">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Deliverables</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-3">
                What We <span class="text-[#068FFF]">Offer</span>
            </h2>
            <p class="font-barlow font-light text-sm tracking-wider uppercase text-white/50 mb-8">
                {{ $service['offer']['line'] }}
            </p>
            <ul class="space-y-3">
                @foreach($service['offer']['details'] as $item)
                <li class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-5 h-5 flex items-center justify-center bg-[#068FFF]/10 text-[#068FFF] text-xs mt-0.5">
                        <i class="fa-solid fa-cube"></i>
                    </span>
                    <span class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">{{ $item }}</span>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Our Process --}}
        <div class="bg-neutral-950 py-8 sm:p-12 border-t lg:border-t-0 lg:border-l border-white/5" data-aos="fade-left">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Workflow</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-8">
                Our <span class="text-[#068FFF]">Process</span>
            </h2>
            <div class="space-y-6">
                @foreach($service['process'] as $i => $step)
                <div class="flex gap-4">
                    <div class="flex-shrink-0 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-[#068FFF] flex items-center justify-center font-barlow font-bold text-white text-xs">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        @if(!$loop->last)
                        <div class="w-px flex-1 bg-gradient-to-b from-[#068FFF]/40 to-transparent mt-1 min-h-[2rem]"></div>
                        @endif
                    </div>
                    <div class="pb-4">
                        <h5 class="font-barlow font-bold text-sm uppercase tracking-wider text-white mb-1">{{ $step['title'] }}</h5>
                        <p class="font-barlow font-light text-xs leading-relaxed tracking-wider uppercase text-white/50">{{ $step['details'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ══════ 4 — BENEFITS + FUTURE ══════ --}}
<div class="bg-black text-white py-20 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16">

        {{-- Benefits --}}
        <div data-aos="fade-right">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Advantages</span>
            <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-8">
                Key <span class="text-[#068FFF]">Benefits</span>
            </h2>
            <div class="grid sm:grid-cols-2 gap-px bg-white/5">
                @foreach($service['benefits'] as $benefit)
                <div class="bg-black p-5 sm:p-6 flex items-start gap-3 hover:bg-white/[0.02] transition-colors duration-300">
                    <span class="flex-shrink-0 w-1.5 h-1.5 rounded-full bg-[#068FFF] mt-2 shadow-[0_0_6px_#068FFF]"></span>
                    <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">{{ $benefit }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Future + Conclusion --}}
        <div class="flex flex-col gap-10" data-aos="fade-left">
            {{-- Future --}}
            <div>
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">What's Next</span>
                <h2 class="font-anton text-3xl sm:text-5xl uppercase leading-none text-white mb-4">
                    Future of <span class="text-[#068FFF]">{{ $service['title'] }}</span>
                </h2>
                <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">
                    {{ $service['future'] }}
                </p>
            </div>

            <div class="h-px bg-white/5"></div>

            {{-- Conclusion --}}
            <div>
                <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Summary</span>
                <h2 class="font-anton text-3xl sm:text-4xl uppercase leading-none text-white mb-4">
                    Conclusion
                </h2>
                <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/60">
                    {{ $service['conclusion'] }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ══════ 5 — CTA ══════ --}}
<div class="relative bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"
         style="background:radial-gradient(ellipse 55% 60% at 15% 50%,rgba(6,143,255,.1),transparent 70%),radial-gradient(ellipse 55% 60% at 85% 50%,rgba(255,0,205,.07),transparent 70%);">
    </div>
    <div class="relative z-10 max-w-3xl mx-auto text-center" data-aos="fade-up">
        <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Get Started</span>
        <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white mb-6">
            Ready to Start<br><span class="text-[#068FFF]">Your Project?</span>
        </h2>
        <p class="font-barlow font-light text-sm tracking-[0.25em] uppercase text-white/50 max-w-lg mx-auto mb-10">
            Let's bring your vision to life with the power of {{ $service['title'] }}.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-[#068FFF] text-white border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-transparent hover:text-[#068FFF] hover:shadow-[0_0_28px_rgba(6,143,255,.35)] transition-all duration-300">
                Start a Project <i class="fa-solid fa-arrow-right text-xs ml-2"></i>
            </button>
            <a href="{{ route('services') }}" class="font-barlow font-bold text-[0.75rem] tracking-[0.2em] uppercase bg-transparent text-[#068FFF] border border-[#068FFF] rounded-full px-10 py-3.5 cursor-pointer hover:bg-[#068FFF] hover:text-white transition-all duration-300 flex items-center justify-center">
                View All Services
            </a>
        </div>
    </div>
</div>

</x-layout>