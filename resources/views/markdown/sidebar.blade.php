@extends('layouts.page')
@section('title', 'О компании')

@section('page-content')
    <div class="row">
        <div class="col">
            <ul class="tree">
                <li>
                    <details open>
                        <summary>Планеты гиганты</summary>
                        <ul>
                            <li>
                                <details>
                                    <summary>Газовые</summary>
                                    <ul>
                                        <li>Юпитер</li>
                                        <li>Сатурн</li>
                                    </ul>
                                </details>
                            </li>
                            <li>
                                <details>
                                    <summary>Ледяные</summary>
                                    <ul>
                                        <li>Уран</li>
                                        <li>Нептун</li>
                                    </ul>
                                </details>
                            </li>
                        </ul>
                    </details>
                </li>
            </ul>
            @foreach ($tree as $item)
            @include('markdown.part', ['item' => $item])
        @endforeach
        </div>

        <div class="col">
        </div>
    </div>
@endsection
