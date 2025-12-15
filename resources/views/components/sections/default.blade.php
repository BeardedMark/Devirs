<x-section>
    <div class="row ai-center">

        @isset($content)
            <div class="col-5">
                @component('components.' . $content['layout'], $content)
                @endcomponent
            </div>
        @endisset
        <div class="col offset-lg-1">
            <div class="flex-col-xl">
                <x-header tag='h2' size='xl' color='brand' title="{{ $title }}"
                    description="{{ $description }}" />

                @isset($text)
                    <p class="pad-x-md font-main">{{ $text }}</p>
                @endisset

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
    </div>
</x-section>
