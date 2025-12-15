<li>
    @if ($item['type'] === 'dir')
                    <details>
                        <summary>📂 {{ $item['name'] }}</summary>
        <ul class="hidden">
            @foreach ($item['children'] as $child)
                @include('markdown.part', ['item' => $child])
            @endforeach
        </ul>
    @else
        <span>📄 {{ $item['name'] }}</span>
    @endif
</li>
