<div class="flex-col-xs bord-other back-prime hov-back-other rad-md pad-xs hov-move-b-xxs tran-fast">

    @isset($link)
        <a href="{{ $link }}">
        @endisset

        @isset($image)
            <div class="rad-sm back-other over-hide" style="overflow: hidden">
                <img src="{{ $image }}" alt="">
            </div>
        @endisset

        @isset($icon)
            <div class="pad-sm" style="overflow: hidden">
                <img src="{{ $icon }}" alt="">
            </div>
        @endisset


        <div class="flex-col-xs pad-sm">
            @isset($title)
                <p class="font-md">{{ $title }}</p>
            @endisset

            @isset($description)
                <p class="font-sm font-main">{{ $description }}</p>
            @endisset

            @isset($note)
                <p class="font-sm font-second">{{ $note }}</p>
            @endisset
        </div>

        @isset($link)
        </a>
    @endisset
</div>
