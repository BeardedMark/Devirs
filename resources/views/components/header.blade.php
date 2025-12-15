<div class="flex-col-sm pad-x-md">
    @isset($title)
        <{{ $tag ?? 'p'}} class="font-{{ $size ?? 'lg'}} font-{{ $color ?? 'main'}}">
            {{ $title }}
        </{{ $tag ?? 'p'}}>
    @endisset

    @isset($description)
        <p class="font-md font-main">{{ $description }}</p>
    @endisset

    @isset($note)
        <p class="font-sm font-second">{{ $note }}</p>
    @endisset
</div>
