<x-layout :active="$active ?? ''" title="Service - {{ $service['title'] }} | DIGITRELL Studios">
    <div class="min-h-screen bg-black grid lg:grid-cols-2 text-white max-lg:pt-20">
        <div class="flex justify-center items-center flex-col md:p-10 p-5">
            <div class="w-full">
                <h2 class="md:text-[70px] text-4xl md:leading-17 bg-linear-to-br from-[#068FFF] to-[#FF00CD] bg-clip-text text-transparent text-start max-sm:mb-5">{{$service['title']}}</h2>
            </div>
            <p class="md:text-[19.2px] text-white/80">{{$service['introduction']}}</p>
        </div>
        <div class="flex justify-center items-center flex-col md:p-10 p-5">
            <img src="{{$service['image']}}" class="sm:w-150 sm:h-80 object-cover" alt="">
        </div>
    </div>
    <div class="min-h-screen grid lg:grid-cols-2">
        <div class="flex justify-center items-start  flex-col md:p-20 p-5 gap-3 bg-black text-white">
            <h2 class="md:text-4xl text-2xl font-bold">What we <span class="bg-linear-to-br from-[#068FFF] to-[#FF00CD] bg-clip-text text-transparent">Offer</span></h2>
            <p class="md:text-[19.2px] text-white/60">{{$service['offer']['line']}}</p>
            <ul class="">
                @foreach($service['offer']['details'] as $services)
                    <li class="list-disc text-white/60 ms-5 md:text-[19.2px]">{{$services}}</li>
                @endforeach
            </ul>
        </div>
        <div class="flex justify-center items-start flex-col md:p-20 p-5 gap-3">
            <h2 class="md:text-4xl text-2xl font-bold">Our Process :</h2>
            <ul class="">
                @foreach($service['process'] as $services)
                    <h5 class="md:text-[19.2px] font-bold">{{$services['title']}}</h5>
                    <p class="md:text-[19.2px] text-black/60">{{$services['details']}}</p>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="min-h-screen grid lg:grid-cols-2">
        <div class="flex justify-center items-start  flex-col md:p-20 max-md:p-5 gap-3 text-black">
            <div class="p-0.5 rounded-2xl bg-linear-to-br from-[#068FFF] to-[#FF00CD]">
                <div class="flex justify-center items-start gap-3 flex-col md:p-10 p-5 rounded-2xl bg-white">
                    <h2 class="md:text-4xl text-2xl font-bold text-black">Benefits</h2>
                    <ul>
                        @foreach($service['benefits'] as $benefit)
                            <li class="list-disc text-black/60 ms-5 md:text-[19.2px]">
                                {{$benefit}}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="flex justify-center items-start  flex-col md:p-20 p-5 gap-3 bg-white">
            <div class="flex justify-center items-start  flex-col gap-3">
                <h2 class="text-4xl font-bold">Future of <span class="bg-linear-to-br from-[#068FFF] to-[#FF00CD] bg-clip-text text-transparent">{{ $service['title'] }}</span></h2>
                <p class="md:text-[19.2px] text-black/60">{{$service['future']}}</p>
            </div>
            <div class="flex justify-center items-start  flex-col gap-3">
                <h2 class="text-4xl font-bold">Conclusion</h2>
                <p class="md:text-[19.2px] text-black/60">{{$service['conclusion']}}</p>
            </div>
        </div>
    </div>
</x-layout>