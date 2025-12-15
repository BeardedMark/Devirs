<section class="pad-y-xxl {{ $class ?? '' }}">
    <div class="container">
        <article class="flex-col-xl">
            @isset ($top)
                <header class="layout-top">
                    {{ $top }}
                </header>
            @endisset

            <div class="row g-4">
                @isset ($side)
                    <aside class="col-auto">
                        {{ $side }}
                    </aside>
                @endisset

                <main class="col">
                    {{ $slot }}
                </main>
            </div>

            @isset ($bottom)
                <footer class="layout-bottom">
                    {{ $bottom }}
                </footer>
            @endisset
        </article>
    </div>
</section>
