<x-section>
    <div class="flex-col-xl">
        <x-header tag='h2' size='xl' color='brand' title="{{ $title ?? null }}"
            description="{{ $description ?? null }}" />

        @isset($items)
            <div class="row g-4">
                @foreach ($items as $item)
                    <div class="col-6 col-lg">
                        @component('components.' . $item['layout'], $item)
                        @endcomponent
                    </div>
                @endforeach
            </div>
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
</x-section>
