@extends('layouts.' . $layout ?? 'page')

@section('title', $title ?? $sections[0]['title'])

@isset($description)
    @section('description', $description)
@endisset

@isset($keywords)
    @section('keywords', $keywords)
@endisset

@section('page-content')
    @foreach ($sections as $section)
        @component('components.' . $section['layout'], $section)
        @endcomponent
    @endforeach
@endsection
