@extends('layouts.app')

@section('app-content')
    <header>
        @include('partials.header')
    </header>

    <main>
        @yield('page-content')
    </main>

    <footer>
        @include('partials.footer')
    </footer>
@endsection
