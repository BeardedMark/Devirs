@extends('layouts.page')
@section('title', 'О компании')

@section('page-content')
    <div class="row">

        <div class="col">
            <div class="html pad-x-md">
                {!! $content !!}
            </div>
        </div>

        <div class="col-4">
            <div class="flex-col-md rad-md bord-other pad-xs">
                <details class="flex-col-xs">
                    <summary class="back-other rad-sm pad-x-sm pad-y-xxs">Папка</summary>
                    <ul class=" pad-s-sm">
                        <li>
                            <details class="flex-col-xs">
                                <summary class="back-other rad-sm pad-x-sm pad-y-xxs">Папка</summary>
                                <ul>
                                    <li></li>
                                </ul>
                            </details>
                        </li>

                        <li><a href="#"></a>Link next page</li>
                    </ul>
                </details>
            </div>
        </div>
    </div>
@endsection
