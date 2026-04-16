<!-- Open Episode -->
<div id="open-episode-element" class="hidden justify-center">
    <div class="bg-[#13131E] rounded-t-2xl p-4 shadow-custom-top w-full fixed z-50 bottom-0">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="p-1 bg-light/[11%] backdrop-blur-sm rounded-full">
                    <img src="{{asset('assets/icons/lock.svg')}}" alt="lock"/>
                </div>
                <h2 class="font-semibold">Buka Episode {{$episode->episode_number}}</h2>
            </div>
            <button id="close-open-episode-element">
                <img src="{{asset('assets/icons/close.svg')}}" alt="close"/>
            </button>
        </div>

        <div class="mt-4">
            <div class="flex gap-6 text-sm">
                <div class="flex items-center gap-1">
                    <span>Harga Episode</span>
                    <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>
                    <span>{{$episode->unlock_cost}} Koin</span>
                </div>
                <div class="flex items-center gap-1">
                    <span>Koin Kamu</span>
                    <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>
                    <span>{{auth()->user()->wallet->coin_balance}} Koin</span>
                </div>
            </div>

            @if(auth()->user()->wallet->coin_balance < $episode->unlock_cost)
                <p class="text-sm text-white mt-4">
                    Koinmu Kurang, ini koin untuk TopUp
                </p>
                <div class="mt-3 grid grid-cols-3 gap-2">
                    @foreach($coinPackages as $cpk)
                        <a href="{{route('topup.index', ['coin_package' => $cpk->id, 'redicect_url' => route('series.play',
                        [ 'slug' => $series->slug, 'episodeId' => $episode->id
                        ])])}}"
                           class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">
                            <div class="flex items-center gap-1 text-xs">
                                <img src="{{asset('assets/icons/coin.svg')}}" alt="">
                                <span class="text-[#FBB105]">
                                    {{$cpk->coin_amount}} Koin
                                    @if($cpk->bonus_amount >0)
                                        + {{$cpk->bonus_amount}}
                                    @endif
                                </span>
                            </div>
                            <span>
                                Rp {{number_format($cpk->price, 0, ',', '.')}}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if(auth()->user()->wallet->coin_balance >= $episode->unlock_cost)
                <div class="py-4 flex gap-2">
                    <button class="flex gap-2 items-center h-fit py-3 px-16 rounded-full font-medium text-white"
                            id="cancel-open-episode">
                        Batal
                    </button>
                    <form
                        action="{{route('series.unlock', ['slug' => $series->slug, 'episodeId' => $episode->id])}}"
                        method="post">
                        @csrf
                        <button type="submit" id="confirm-open-episode"
                                class="flex gap-2 items-center bg-secondary h-fit py-3 px-16 rounded-full font-medium text-[#1F0E0B]">
                            Ya,
                            Buka
                        </button>
                    </form>
                </div>
            @endif

            {{--            <div class="mt-3 grid grid-cols-3 gap-2">--}}
            {{--                <a href="topup.html?coin_package=1"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=2"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=3"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=4"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=5"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('assets/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=6"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('publiassetsc/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">120 Koin</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=7"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('publiassetsc/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=8"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('publiassetsc/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--                <a href="topup.html?coin_package=9"--}}
            {{--                   class="bg-light/[9%] backdrop-blur-[48px] p-4 flex items-center justify-center rounded-[4px] flex-col gap-1">--}}
            {{--                    <div class="flex items-center gap-1 text-xs">--}}
            {{--                        <img src="{{asset('publiassetsc/icons/coin.svg')}}" alt="coin"/>--}}
            {{--                        <span class="text-[#FBB105]">50 Koin + 2</span>--}}
            {{--                    </div>--}}
            {{--                    <span class="font-semibold text-xs">Rp 5.000</span>--}}
            {{--                </a>--}}
            {{--            </div>--}}
        </div>
    </div>
</div>

{{--<div id="effect-list-episode-element"--}}
{{--     class="absolute bottom-0 w-full h-[607px] bg-[linear-gradient(0.81deg,_#25120F_2.07%,_rgba(38,18,15,0.92)_49.74%,_rgba(26,16,21,0.571899)_78.81%,_rgba(26,16,21,0)_95.01%)]">--}}
{{--</div>--}}
