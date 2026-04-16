<x-app-layout title="TopUp">
    <div class="mx-[19px] pt-[39px]">
        <div class="flex items-center justify-between">
            <div class="flex-shrink-0">
                <a href="{{url()->previous()}}" class="block p-[7px] bg-light/[8%] rounded-full backdrop-blur-[48px]">
                    <img src="{{asset('assets/icons/back.svg')}}" alt="back-icon"/>
                </a>
            </div>
            <span
                class="font-semibold tracking-[-0.41px] absolute left-1/2 transform -translate-x-1/2">Top Up Koin</span>
        </div>

        <form class="mt-[42px] grid grid-cols-3 gap-2" action="{{route('topup.store')}}" method="post">
            @csrf
            @foreach($coinPackages as $cpk)
                <div>
                    <input type="radio" id="coin{{$cpk->id}}" name="coin_package" value="{{$cpk->id}}"
                           class="hidden peer"
                           required/>
                    <label for="coin{{$cpk->id}}"
                           class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">
                        <div class="flex items-center gap-1 text-xs">
                            <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>
                            <span class="text-[#FBB105]">
                                {{$cpk->coin_amount}} Koin
                                @if($cpk->bonus_amount >0)
                                    + {{$cpk->bonus_amount}}
                                @endif
                            </span>
                        </div>
                        <span class="font-semibold text-xs">
                            Rp {{number_format($cpk->price, 0, ',', '.')}}
                        </span>
                    </label>
                </div>
            @endforeach
            {{--            <div>--}}
            {{--                <input type="radio" id="coin2" name="coin_package" value="2" class="hidden peer"/>--}}
            {{--                <label for="coin2"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin3" name="coin_package" value="3" class="hidden peer"/>--}}
            {{--                <label for="coin3"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin4" name="coin_package" value="4" class="hidden peer"/>--}}
            {{--                <label for="coin4"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin5" name="coin_package" value="5" class="hidden peer"/>--}}
            {{--                <label for="coin5"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin6" name="coin_package" value="6" class="hidden peer"/>--}}
            {{--                <label for="coin6"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin7" name="coin_package" value="7" class="hidden peer"/>--}}
            {{--                <label for="coin7"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin8" name="coin_package" value="8" class="hidden peer"/>--}}
            {{--                <label for="coin8"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            {{--            <div>--}}
            {{--                <input type="radio" id="coin9" name="coin_package" value="9" class="hidden peer"/>--}}
            {{--                <label for="coin9"--}}
            {{--                       class="bg-light/[9%] backdrop-blur-[48px] py-4 px-2 flex items-center justify-center rounded-[4px] flex-col gap-1 cursor-pointer border-2 border-transparent peer-checked:border-[#FBB105] peer-checked:border-2">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </label>--}}
            {{--            </div>--}}
            <div class="flex justify-center col-span-3 mt-4">
                <button type="submit"
                        class="w-full flex justify-center bg-secondary py-3 rounded-full font-bold text-[#1F0E0B]">Top
                    Up
                </button>
            </div>
        </form>

        <!-- Background Section -->
        <div class="w-[139px] h-[139px] top-0 -right-[32px] rounded-full bg-[#30009B]/50 blur-3xl absolute"></div>

        <div
            class="w-[139px] h-[139px] bottom-[98px] -left-[37px] rounded-full bg-[#30009B]/50 blur-3xl absolute"></div>
    </div>
    @push('scripts')
        <script src="{{asset('assets/js/topup.js')}}"></script>
    @endpush
</x-app-layout>
