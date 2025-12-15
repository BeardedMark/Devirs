@extends('layouts.page')
@section('title', 'О компании')

@section('page-content')
    <x-section class="pad-y-4xl">
        <x-header tag='h1' size='xxl' color='brand' title="О проекте" description="Творчество через программирование"
            note="Разработка веб-сайтов, заметки разработчика, it-проекты" />

        <div class="row">
            <div class="col">
                <x-banners.colored title="Develop" description="Разработка" color="#D7EAFF"
                    image="https://img.icons8.com/fluency-systems-regular/48/0285FF/developer.png" />
            </div>

            <div class="col">
                <x-banners.colored title="Introduction" description="Внедрение" color="#FFE9E9"
                    image="https://img.icons8.com/fluency-systems-regular/48/FF8E8E/internal.png" />
            </div>

            <div class="col">
                <x-banners.colored title="Rework" description="Доработка" color="#E6E7FD"
                    image="https://img.icons8.com/fluency-systems-regular/48/A5A2EC/work.png" />
            </div>

            <div class="col">
                <x-banners.colored title="Support" description="Поддержка" color="#FFF1BF"
                    image="https://img.icons8.com/fluency-systems-regular/48/FFCC00/safety-float-1.png" />
            </div>
        </div>
    </x-section>
@endsection
