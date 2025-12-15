<div class="flex-col-xs flex-center rad-md ai-center pos-rel over-hide h-100 tran-norm">
    <div class="flex-col flex-grow pad-md pos-abs">
        @isset($title)
            <p class="font-md">{{ $title }}</p>
        @endisset

        @isset($description)
            <p class="font-sm font-main">{{ $description }}</p>
        @endisset

        @isset($note)
            <p class="font-sm font-second">{{ $note }}</p>
        @endisset

        @isset($link)
            <a href="{{ $link }}" class="font-second font-xs">Подробнее »</a>
        @endisset
    </div>

    @isset($image)
        <div class="over-hide">
            <img src="{{ $image }}" alt="">
        </div>
    @endisset
</div>
