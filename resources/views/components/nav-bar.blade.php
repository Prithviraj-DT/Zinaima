@php
    $menus = [
        ['name' => 'Home', 'route' => route('home')],
        ['name' => 'About', 'route' => route('about')],
        ['name' => 'Services', 'route' => route('services')],
        ['name' => 'Blog', 'route' => route('blog')],
        ['name' => 'Contact Us', 'route' => route('contact')],
    ];
@endphp
@props(['active'=>false])
<div class="w-full h-18 py-4 sm:px-10 px-5 bg-linear-to-b from-[#000000] to-[#00000000] flex items-center justify-between backdrop-blur-xs fixed z-99">
    <div class="flex items-center justify-between w-full">
        <div class="flex items-center justify-between w-[50%]">
            <h1 class="sm:text-2xl font-bold text-[#068FFF]"><span class="bg-[linear-gradient(to_bottom_right,#07B8FF_20%,#FF00CD_95%)] text-transparent bg-clip-text font-mogra">Zinaima</span></h1>
            <ul class="xl:flex gap-8 text-white hidden font-barlow">
                @foreach ($menus as $menu)
                    <li><a href="{{ $menu['route'] }}" class="{{ $active== $menu['name'] ? 'text-[#068FFF]' :'text-white'}}">{{ $menu['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        <button class="bg-[#068FFF] text-white px-2 py-1 hover:bg-[#0083ef] rounded-md cursor-pointer xl:block hidden font-barlow">Login</button>
        <div x-data="{toggleMenu:false}" class="relative xl:hidden">
            <div class="text-white">
                <button @click="toggleMenu=true" x-show="!toggleMenu" x-cloak><i class="fa-solid fa-bars"></i></button>
                <button @click="toggleMenu=false" x-show="toggleMenu" x-cloak><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div x-show="toggleMenu" x-cloak class="absolute border-white rounded bg-black right-1 top-13 w-40 h-35 flex justify-center items-center z-99 font-barlow">
                <ul>
                    @foreach ($menus as $menu)
                        <li class="text-center"><a href="{{ $menu['route'] }}" class="{{ $active== $menu['name'] ? 'text-[#068FFF]' :'text-white'}}">{{ $menu['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>