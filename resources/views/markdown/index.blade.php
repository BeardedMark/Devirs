@extends('layouts.page')
@section('title', 'О компании')

@section('page-content')
    <x-section>
        <div class="row">
            <div class="col-4">

                <div class="bord-other rad-md pad-md back-other">
                    @php
                        function renderTree($nodes, $current)
                        {
                            echo '<ul class="bord-l-other">';
                            foreach ($nodes as $node) {
                                if ($node['type'] === 'dir') {
                                    // Проверяем: есть ли внутри этой папки текущий файл
                                    $containsCurrent = hasCurrent($node, $current);

                                    echo '<li class="pad-x-sm">';
                                    echo '<details ' . ($containsCurrent ? 'open' : '') . '>';
                                    echo '<summary class="font-sm hov-font-brand tran-fast">📂 ' .
                                        e($node['name']) .
                                        '</summary>';
                                    renderTree($node['children'], $current);
                                    echo '</details>';
                                    echo '</li>';
                                } else {
                                    $active = $node['path'] === $current ? 'active' : '';
                                    $url = route('notes.index', ['path' => $node['path']]);
                                    echo "<li class='pad-x-sm font-sm hov-font-brand tran-fast'><a class='$active' href='$url'>📄 " .
                                        e($node['name']) .
                                        '</a></li>';
                                }
                            }
                            echo '</ul>';
                        }

                        function hasCurrent($node, $current)
                        {
                            if ($node['type'] === 'file') {
                                return $node['path'] === $current;
                            }
                            if ($node['type'] === 'dir') {
                                foreach ($node['children'] as $child) {
                                    if (hasCurrent($child, $current)) {
                                        return true;
                                    }
                                }
                            }
                            return false;
                        }

                        renderTree($tree, $current);
                    @endphp
                </div>
            </div>

            <div class="col">
                <div class="html">
                    @if ($content)
                        {!! $content !!}
                    @else
                        <x-header tag='h1' size='xxl' color='brand' title="Заметки программиста"
                            description="Полезная информация или интересные мысли и идеи" />
                    @endif
                </div>
            </div>
        </div>
    </x-section>
@endsection
