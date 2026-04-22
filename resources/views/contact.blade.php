<x-layout :active="$active" title="Contact Us | DIGITRELL Studios">
    <!-- 1 -->
    {{-- <div class="bg-black h-screen text-[#D1D5DC] flex items-center justify-center relative px-5">
            <div class="absolute lg:block hidden right-24/50 bottom-2/5 w-87.5 h-87.5 bg-[linear-gradient(to_bottom,#000000,#068FFF_40%,#068FFF_60%,#000000)]" style="border-radius:50%"></div>
            <div class="absolute lg:block hidden left-24/50 bottom-2/5 w-87.5 h-87.5 bg-[linear-gradient(to_bottom,#000000,#FF00CD_40%,#FF00CD_60%,#000000)]" style="border-radius:50%"></div>
        <div class="absolute inset-0 bg-black/70"></div>
        <div class ="z-50">
            <h1 class="lg:text-[89.4px] text-5xl lg:leading-24 text-center font-bold mb-5 text-white">READY TO ELEVATE <br>YOUR BUSINESS?</h1>
            <p class="mb-5 text-center lg:text-[19.2px]">Let's discuss how <span class="text-[#068FFF]">DIGITRELL Studios</span> can accelerate your digital transformation journey</p>
            <div class="flex justify-center items-center flex-col">
                <p class="text-center text-white/50">SCROLL</p>
                <i class="fa-solid fa-arrow-down mt-3"></i>
            </div>
        </div>
    </div> --}}

    <div class="cta-section min-h-screen flex flex-col items-center justify-center text-white py-24 px-5 sm:px-20">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">

            {{-- Category pill --}}
            <div class="clip-reveal flex items-center justify-center gap-3 mb-8">
                <span class="w-6 h-px bg-[#068FFF]"></span>
                <span class="font-barlow text-[0.6rem] tracking-[0.45em] uppercase text-[#068FFF] font-bold">Contact
                    Us</span>
                <span class="w-6 h-px bg-[#068FFF]"></span>
            </div>

            {{-- Main headline --}}
            <div class="clip-reveal delay-200 mb-2">
                <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-white">
                    READY TO ELEVATE
                </h1>
            </div>
            <div class="clip-reveal delay-400 mb-6">
                <h1 class="font-anton text-[clamp(2.8rem,8vw,7rem)] leading-none uppercase text-[#068FFF]">
                    YOUR BUSINESS?
                </h1>
            </div>

            {{-- Divider --}}
            <div class="clip-reveal delay-600 w-full flex items-center gap-4 justify-center mb-8">
                <div class="h-px flex-1 max-w-[80px] bg-gradient-to-r from-transparent to-white/20"></div>
                <span class="w-1.5 h-1.5 rounded-full bg-[#068FFF] shadow-[0_0_8px_#068FFF]"></span>
                <div class="h-px flex-1 max-w-[80px] bg-gradient-to-l from-transparent to-white/20"></div>
            </div>

            {{-- Sub copy --}}
            <div class="clip-reveal delay-600 w-full">
                <p
                    class="font-barlow font-light text-sm sm:text-base leading-relaxed tracking-wider uppercase text-white/50 w-full">
                    Let's discuss how <span class="text-[#068FFF]">Zinaima</span> can accelerate your digital transformation journey
                </p>
            </div>

            {{-- Scroll indicator --}}
            <div class="flex justify-center items-center flex-col text-white clip-reveal delay-400 mt-5 clip-reveal delay-600">
                <a href="#contact-form" class="flex flex-col justify-center items-center gap-2">
                    <span class="font-barlow text-[0.6rem] tracking-[0.45em] uppercase text-white/50">SCROLL</span>
                    <div class="w-px h-8 bg-gradient-to-b from-[#068FFF] to-transparent animate-scroll-pulse"></div>
               </a>
            </div>
        </div>
    </div>
    <!-- 2 -->
    <div id="contact-form" class="min-h-screen bg-neutral-950 flex flex-col gap-15 justify-center items-center py-5 lg:py-20">
        <h2 class="text-4xl text-[#068FFF] font-bold uppercase">Connect Us</h2>
        <form method="POST" action="{{ route('contactUs') }}" class="lg:w-[50%]  max-sm:w-full px-5 text-white font-barlow uppercase">
            @csrf
            @if(session('success'))
                <div id="flash" class="text-[#068FFF] text-center p-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            <div class="grid sm:grid-cols-2 gap-2 w-full">
                <div class="flex flex-col gap-2 w-full">
                    <label for="">
                        Name <span class="text-red-400">*</span>
                    </label>
                    <div class="bg-white/5 px-2 py-1">
                        <i class="fa-solid fa-user text-white/50"></i>
                        <input type="text" class="focus:outline-none uppercase text-sm" name="name" placeholder="Full Name">
                    </div>
                    @error('name')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="">
                        Contact Number <span class="text-red-400">*</span>
                    </label>
                    <div class="bg-white/5 px-2 py-1">
                        <i class="fa-solid fa-phone text-white/50"></i>
                        <input type="text" class="focus:outline-none uppercase text-sm" name="phone" placeholder="Phone">
                    </div>
                    @error('phone')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="">
                        Email ID <span class="text-red-400">*</span>
                    </label>
                    <div class="bg-white/5 px-2 py-1">
                        <i class="fa-solid fa-envelope text-white/50"></i>
                        <input type="text" class="focus:outline-none uppercase text-sm" name="email" placeholder="Your @email.com">
                    </div>
                    @error('email')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="">
                        Company Name <span class="text-red-400">*</span>
                    </label>
                    <div class="bg-white/5 px-2 py-1">
                        <i class="fa-regular fa-building text-white/50"></i>
                        <input type="text" class="focus:outline-none uppercase text-sm" name="company" placeholder="Your Company name">
                    </div>
                    @error('company')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="flex flex-col lg:gap-2 lg:mt-2">
                <div class="flex flex-col gap-2">
                    <label for="">
                        Our Services <span class="text-red-400">*</span>
                    </label>
                    <select name="service" class="bg-white/5 px-2 py-1 font-bold uppercase text-sm">
                        @foreach($services as $serv)
                        <option value="{{$serv['title']}}">{{$serv['title']}}</option>
                        @endforeach
                    </select>
                    @error('service')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="">
                        Additional Comments <span class="text-red-400">*</span>
                    </label>
                    <div class="bg-white/5 px-2 py-1">
                        <textarea rows=4 type="text" name="comments" class="focus:outline-none resize-none w-full uppercase text-sm" placeholder="Any specific requirements or notes?"></textarea>
                    </div>
                    @error('comments')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex justify-center items-center flex-col gap-5" x-data="{toggleSlot:false}">
                    <p @click="toggleSlot=!toggleSlot" class="hover:underline cursor-pointer">Book a Slot <span><i class="fa-solid fa-angle-down"></i></span> <span class="text-red-400">*</span></p>
                    <div x-show="toggleSlot" class="w-full flex flex-col gap-5">
                        <div>
                            <label for="">Appointment Type <span class="text-red-400">*</span></label>
                            <div class="grid sm:grid-cols-2 w-full gap-3 mt-3">
                                <label for="Virtual" class="bg-white/5 flex justify-between items-center w-full px-2 py-3">
                                    <div class="flex justify-center items-center">
                                        <input type="radio" name="mode" id="Virtual" value="Virtual Meeting">
                                        <div class="ms-3">
                                            <p class="text-base font-bold">Virtual Meeting</p>
                                            <p class="text-xs">Online video call</p>
                                        </div>
                                    </div>
                                    <i class="fa-solid fa-video text-[#068FFF]"></i>
                                </label>
                                <label for="Direct" class="bg-white/5 flex justify-between items-center w-full px-2 py-3">
                                    <div class="flex justify-center items-center">
                                        <input type="radio" name="mode" id="Direct" value="Direct Meeting">
                                        <div class="ms-3">
                                            <p class="text-base font-bold">Direct Meeting</p>
                                            <p class="text-xs">In-person</p>
                                        </div>
                                    </div>
                                    <i class="fa-solid fa-handshake text-[#068FFF]"></i>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label for="">Appointment Date <span class="text-red-400">*</span></label>
                            <div class="grid sm:grid-cols-2 w-full gap-3 mt-3">
                                <div class="bg-white/5 flex justify-between items-center w-full">
                                    <div class="w-full py-2 flex justify-center items-center gap-2 px-2">
                                        <i class="fa-solid fa-calendar text-white/60"></i>
                                        <input type="date" name="slotdate" class="w-full">
                                    </div>
                                </div>
                                <div class="bg-white/5 flex justify-between items-center w-full">
                                    <div class="w-full py-2 flex justify-center items-center gap-2 px-2">
                                        <i class="fa-solid fa-clock text-white/60"></i> 
                                        <input type="time" name="slottime" class="w-full">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('slot')
                        <p class="text-red-400">{{$message}}</p>
                    @enderror
                    <button type="submit" class="text-white px-4 py-2 cursor-pointer bg-linear-to-br from-[#068FFF] to-[#FF00CD]">Submit</button>
                </div>
            </div>
        </form>
    </div>
    <!-- 3 -->
<style>
    /* Resource card hover */
    .resource-card { transition: transform .4s cubic-bezier(.77,0,.175,1), box-shadow .4s; }
    .resource-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,.5); }
    .resource-card::before { content:''; position:absolute; top:0; left:0; right:0; height:1px;
        background:rgba(255,255,255,0.3); }

    /* Map filter */
    .map-frame { filter: grayscale(100%) invert(90%) contrast(0.85) brightness(0.9); transition: filter .5s; }
    .map-frame:hover { filter: grayscale(0%) invert(0%) contrast(1) brightness(1); }
</style>

<div class="bg-black text-white py-24 px-5 sm:px-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto">

        {{-- Section label --}}
        <div class="mb-16 text-center" data-aos="fade-up">
            <span class="block font-barlow text-[0.55rem] tracking-[0.4em] uppercase text-white/20 mb-4">Find Us</span>
            <h2 class="font-anton text-4xl sm:text-6xl uppercase leading-none text-white">
                Our <span class="text-[#068FFF]">Location</span>
            </h2>
        </div>

        {{-- Location + Map --}}
        <div class="grid lg:grid-cols-2 gap-px bg-white/5 mb-px" data-aos="fade-up">

            {{-- Contact details --}}
            <div class="bg-black p-10 sm:p-14 flex flex-col justify-center gap-10">

                {{-- Address --}}
                <div class="flex gap-5">
                    <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center border border-[#068FFF]/30 text-[#068FFF]">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="font-barlow font-bold text-xs tracking-[0.3em] uppercase text-white mb-2">Address</p>
                        <p class="font-barlow font-light text-sm leading-relaxed tracking-wider uppercase text-white/50">
                            DIGITRELL Studios<br>
                            Velocity Plaza, Athani,<br>
                            Kakkanad, Kochi,<br>
                            Kerala 682030
                        </p>
                    </div>
                </div>

                <div class="h-px bg-white/5"></div>

                {{-- Phone --}}
                <div class="flex gap-5">
                    <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center border border-[#068FFF]/30 text-[#068FFF]">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <p class="font-barlow font-bold text-xs tracking-[0.3em] uppercase text-white mb-2">Phone</p>
                        <a href="tel:+919249091830" class="block font-barlow font-light text-sm tracking-wider uppercase text-white/50 hover:text-[#068FFF] transition-colors">+91 92490 91830</a>
                        <a href="tel:+918590752961" class="block font-barlow font-light text-sm tracking-wider uppercase text-white/50 hover:text-[#068FFF] transition-colors mt-1">+91 85907 52961</a>
                    </div>
                </div>

                <div class="h-px bg-white/5"></div>

                {{-- Email --}}
                <div class="flex gap-5">
                    <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center border border-[#068FFF]/30 text-[#068FFF]">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <p class="font-barlow font-bold text-xs tracking-[0.3em] uppercase text-white mb-2">Email</p>
                        <a href="mailto:hello@digitrell.com" class="font-barlow font-light text-sm tracking-wider uppercase text-white/50 hover:text-[#068FFF] transition-colors">hello@digitrell.com</a>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="relative overflow-hidden min-h-[400px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3928.9773303505212!2d76.35011201021061!3d10.01872919004627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80aa1264062493b%3A0x3e1e52c5438fa901!2sDIGITRELL!5e0!3m2!1sen!2sin!4v1773400864218!5m2!1sen!2sin"
                    class="map-frame absolute inset-0 w-full h-full"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                {{-- Overlay corner accent --}}
                <div class="absolute top-4 left-4 pointer-events-none z-10">
                    <span class="block w-6 h-px bg-[#068FFF]"></span>
                    <span class="block w-px h-6 bg-[#068FFF]"></span>
                </div>
                <div class="absolute bottom-4 right-4 pointer-events-none z-10">
                    <span class="block w-px h-6 bg-[#068FFF] ml-auto"></span>
                    <span class="block w-6 h-px bg-[#068FFF] ml-auto"></span>
                </div>
            </div>
        </div>

        {{-- Resource cards --}}
        <div class="grid lg:grid-cols-3 gap-px bg-white/5" data-aos="fade-up">

            @foreach([
                ['fa-solid fa-file',         'Service Brochure', 'fa-solid fa-eye',      'View',     'from-[#068FFF]/80 to-[#9D4EDD]/80'],
                ['fa-solid fa-user-group',   'Company Profile',  'fa-solid fa-download', 'Download', 'from-[#7B68EE]/80 to-[#00CED1]/80'],
                ['fa-solid fa-address-card', 'Business Card',    'fa-solid fa-eye',      'View',     'from-[#FF1493]/80 to-[#068FFF]/80'],
            ] as [$icon, $label, $btnIcon, $btnLabel, $gradient])

            <div class="resource-card relative bg-neutral-950 p-10 flex flex-col items-center justify-center gap-6 overflow-hidden group cursor-pointer">
                {{-- Gradient bg on hover --}}
                <div class="absolute inset-0 bg-gradient-to-br {{ $gradient }} opacity-0 group-hover:opacity-10 transition-opacity duration-500"></div>

                {{-- Icon --}}
                <div class="relative z-10 w-14 h-14 flex items-center justify-center border border-white/10 group-hover:border-white/30 transition-colors duration-300">
                    <i class="{{ $icon }} text-[#068FFF] text-xl"></i>
                </div>

                {{-- Label --}}
                <p class="relative z-10 font-barlow font-bold text-xs tracking-[0.3em] uppercase text-white">{{ $label }}</p>

                {{-- Button --}}
                <button class="relative z-10 font-barlow font-bold text-[0.65rem] tracking-[0.3em] uppercase text-[#068FFF] border border-[#068FFF]/40 rounded-full px-6 py-2 hover:bg-[#068FFF] hover:text-white hover:border-[#068FFF] transition-all duration-300">
                    <i class="{{ $btnIcon }} mr-1"></i> {{ $btnLabel }}
                </button>
            </div>
            @endforeach
        </div>

    </div>
</div>
</x-layout>