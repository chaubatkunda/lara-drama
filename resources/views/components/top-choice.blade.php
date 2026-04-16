<section id="top-choices" class="mt-6">
    <div class="flex items-center mx-[19px] justify-between mb-4">
        <h2 class="font-medium">Pilihan Teratas</h2>
        <a href="#" class="text-xs text-secondary">Lihat lebih banyak</a>
    </div>

    <!-- Slider Top Choice -->
    <div id="slider-top-choices" class="flex px-[19px] overflow-x-auto snap-x snap-mandatory scroll-smooth">
        {{--    <div class="gird grid-cols-2 gap-2">--}}
        @forelse($topChoiceSeries as $tpc)
            <a href="{{route('series.show', $tpc->slug)}}" id="slide-top-choice-1" class="flex-shrink-0 p-2">
                <img src="{{asset('storage/'.$tpc->thumbnail)}}" alt="Drama 1"
                     class="object-cover w-[198px] h-[246px] object-center rounded-[18px]"/>
                <p class="max-w-[198px] mt-3">{{ str($tpc->title)->limit(20) }}</p>
            </a>
        @empty
            <div class="text-center h-[200px] w-full flex items-center justify-center">
                <p>Tidak ada data</p>
            </div>
        @endforelse
    </div>
</section>
