<x-section class="back-prime pad-y-sm d-print-none">
    <div class="row ai-center">
        <div class="col">
            @if (isset($links) && count($links) > 0)
                <p class="flex-row-sm pad-x-md">
                    @for ($i = 0; $i < count($links); $i++)
                        @if ($i > 0)
                            <span class="font-second font-sm lock">{{ $separator ?? '/' }}</span>
                        @endif

                        @if ($i == count($links) - 1)
                            <span class="font-sm font-second">{{ $links[$i]['title'] }}</span>
                        @else
                            <a class="font-sm font-second hov-font-brand tran-fast" href="{{ $links[$i]['url'] }}">
                                {{ $links[$i]['title'] }}</a>
                        @endif
                    @endfor
                </div>
            @endif
        </div>
    </div>
</x-section>
