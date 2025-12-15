<x-section class="bord-b-other back-prime pad-y-md d-print-none">
    <div class="flex-row-lg pad-r-md ai-center">
        <a class="h-max hov-scale-inc-10 tran-fast" href="{{ route('pages.main') }}">
            <img width="32" src="{{ asset('storage/images/logos/devirs.png') }}" alt="">
        </a>

        <p class="flex-row-md flex-grow">
            <a class="font-sm hov-font-brand tran-fast hov-move-b-xxs" href="{{ route('projects.index') }}">Проекты</a>
            <a class="font-sm hov-font-brand tran-fast hov-move-b-xxs" href="{{ route('posts.index') }}">Статьи</a>
            <a class="font-sm hov-font-brand tran-fast hov-move-b-xxs" href="{{ route('notes.index') }}">Заметки</a>
            <a class="font-sm hov-font-brand tran-fast hov-move-b-xxs" href="{{ route('pages.contacts') }}">Сообщество</a>
        </p>

        <div class="flex-row-xs">
        </div>
    </div>
</x-section>
