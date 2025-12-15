<div class="flex-row-xs rad-md pad-xs h-100 ai-center tran-fast hov-move-b-xxs" style="background-color:{{ $color ?? '#FFF' }}">
    <div class="flex-col flex-grow pad-sm">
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
        <div class="pad-sm over-hide" style="overflow: hidden;">
            <img src="{{ $image }}" alt="">
        </div>
    @endisset
</div>
