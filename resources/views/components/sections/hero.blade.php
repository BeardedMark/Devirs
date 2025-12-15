<x-section class="back-other">
    <div class="row g-4 ai-center">
        <div class="col col-12 col-lg-7 order-2 order-lg-1">
            <div class="flex-col-xl">
                <div class="flex-col-md pad-x-md">
                    <h1 class="font-xxl font-brand">{{ $title }}</h1>

                    @isset($description)
                        <p class="font-lg font-main">{{ $description }}</p>
                    @endisset

                    @isset($note)
                        <p class="font-md font-second">{{ $note }}</p>
                    @endisset
                </div>


                @if (isset($links) && count($links) > 0)
                    <div class="flex-row-xs pad-x-xs">
                        @foreach ($links as $link)
                            <a class="font-sm pad-md-xs rad-sm frame-{{ $link['style'] ?? 'brand' }} hov-frame-main tran-fast"
                                href="{{ $link['url'] }}">
                                {{ $link['title'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @isset($image)
            <div class="col-auto col-lg order-1 order-lg-2">
                <div class="flex-center over-hide h-100">
                    <img src="{{ $image }}" alt="{{ $image }}">
                </div>
            </div>
        @endisset
    </div>
</x-section>
