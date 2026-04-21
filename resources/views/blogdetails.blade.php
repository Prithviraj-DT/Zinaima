<x-layout :active="$active ?? ''" title="Blog - {{$blog['title']}} | DIGITRELL Studios">
    <div class="min-h-screen bg-black text-white">
        <div class="h-screen flex justify-center items-center relative">
            <div class="absolute inset-0 w-full">
                    <img src="{{ asset('/images/blogbg.jpg') }}" class="w-full h-full object-cover" alt="">
                </div>
            <div class="inset-0 bg-black/80 h-screen text-[#D1D5DC] flex items-center justify-center absolute w-full">
                <div class ="z-50">
                    <h1 class="text-[96px] leading-30 text-center font-bold mb-5 text-white">BLOG</h1>
                    <div class="flex justify-center items-center flex-col">
                        <a href="#blog" class="text-center text-[#D1D5DC]/50 hover:text-[#068FFF]">SCROLL <i class="fa-solid fa-arrow-down mt-3"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="min-h-screen px-5" id="blog">
            <div class="flex flex-col gap-5 justify-center items-center py-20">
                <img src="{{ asset($blog['image']) }}" class="sm:h-100 sm:w-200 object-cover rounded-2xl" alt="">
                <h2 class="md:text-[70px] text-4xl text-center font-bold text-[#068FFF]">{{ $blog['title'] }}</h2>
                <div class="lg:w-200">
                    <p class="text-center text-white/60">Date : {{ $blog['publishedOn'] }}</p>
                    <p class="py-10 md:text-[19.2px] text-white/80">{{ $blog['introduction'] }}</p>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold">What is <span class="text-[#068FFF]">{{ $blog['title'] }}</span>?</h5>
                        <p class="py-5 md:text-[19.2px] text-white/80">{{ $blog['detail'] }}</p>
                        <h6 class="md:text-[19.2px] font-bold">Example :</h6>
                        <ul class="py-5">
                            @foreach($blog['detailEx'] as $ex)
                                <li class="list-disc ms-5 text-white/80 md:text-[19.2px]">{{ $ex }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold text-[#068FFF]">Benefits</h5>
                        <ul class="py-5">
                            @foreach($blog['benefits'] as $benefits)
                                <li class="list-disc ms-5 text-white/80 md:text-[19.2px]">{{ $benefits }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold text-[#068FFF]">Challenges</h5>
                        <ul class="py-5">
                            @foreach($blog['challenges'] as $challenges)
                                <li class="list-disc ms-5 text-white/80 md:text-[19.2px]">{{ $challenges }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold">Future of <span class="text-[#068FFF]">{{ $blog['title'] }}</span>?</h5>
                        <p class="py-5 md:text-[19.2px] text-white/80">{{ $blog['future'] }}</p>
                    </div>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold text-[#068FFF]">Conclusion</h5>
                        <p class="py-5 md:text-[19.2px] text-white/80">{{ $blog['conclusion'] }}</p>
                    </div>
                    <div class="w-full">
                        <h5 class="text-2xl font-bold text-[#068FFF]">Related Blogs :</h5>
                        <div class="grid sm:grid-cols-2">
                            @foreach($related as $rel)
                            <div class="m-5 bg-white/10">
                                <img src="{{ asset($rel['image']) }}" class="h-50 w-full object-cover" alt="">
                                <div class="flex max-md:flex-col justify-between items-start md:items-center p-3 ">
                                    <p class="truncate">{{ $rel['title'] }}</p>
                                    <a href="{{ route('getAblog', $rel['id']) }}" class="text-[#068FFF] cursor-pointer">Read More <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>