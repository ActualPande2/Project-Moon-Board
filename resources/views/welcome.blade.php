<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#030303">
        <meta name="description" content="Follow the golden branches into the worlds of Project Moon.">
        <title>The World Tree — Project Moon Archive</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="world-body" data-state="black">
        <x-navbar :show-discussions="true" />
        <x-auth-panel :initial-mode="$authMode" :initial-open="$authOpen" />
        <x-lobcorp-transition />

        <main class="world-page" data-world-page data-ready="false" aria-busy="true">
            <h1 class="visually-hidden">Project Moon: The World Tree</h1>
            <p class="visually-hidden world-status" data-world-status role="status" aria-live="polite">Waiting for the first light</p>
            <div class="world-backlight" aria-hidden="true"></div>

            <section class="world-stage" aria-label="Choose a Project Moon game">
                <div class="tree-scene" data-tree-scene aria-hidden="true">
                    <div
                        class="tree-layer tree-layer--roots"
                        data-tree-layer="roots"
                        data-source="{{ asset('images/tree/tier-1 roots.svg') }}"
                    ></div>
                    <div
                        class="tree-layer tree-layer--trunk"
                        data-tree-layer="trunk"
                        data-source="{{ asset('images/tree/tier-2 trunk.svg') }}"
                    ></div>
                    <div
                        class="tree-layer tree-layer--branches"
                        data-tree-layer="branches"
                        data-source="{{ asset('images/tree/tier-3 branch.svg') }}"
                    ></div>
                </div>

                <a
                    class="game-node"
                    data-game-node="limbus"
                    data-node-y="18%"
                    href="{{ $communities->has('Limbus Company') ? route('categories.show', $communities->get('Limbus Company')) : route('home') }}"
                    aria-label="Open Limbus Company discussions"
                    aria-disabled="true"
                    tabindex="-1"
                >
                    <span class="game-node__medallion">
                        <span class="game-node__ring game-node__ring--inner" aria-hidden="true"></span>
                        <span class="game-node__ring game-node__ring--outer" aria-hidden="true"></span>
                        <img src="{{ asset('images/icons/limbus-company.png') }}" alt="">
                    </span>
                </a>

                <a
                    class="game-node"
                    data-game-node="ruina"
                    data-node-y="48%"
                    href="{{ $communities->has('Library of Ruina') ? route('categories.show', $communities->get('Library of Ruina')) : route('home') }}"
                    aria-label="Open Library of Ruina discussions"
                    aria-disabled="true"
                    tabindex="-1"
                >
                    <span class="game-node__medallion">
                        <span class="game-node__ring game-node__ring--inner" aria-hidden="true"></span>
                        <span class="game-node__ring game-node__ring--outer" aria-hidden="true"></span>
                        <img src="{{ asset('images/icons/library-of-ruina.webp') }}" alt="">
                    </span>
                </a>

                <a
                    class="game-node game-node--roots"
                    data-game-node="lobotomy"
                    data-node-y="80%"
                    href="{{ $communities->has('Lobotomy Corporation') ? route('categories.show', $communities->get('Lobotomy Corporation')) : route('home') }}"
                    aria-label="Open Lobotomy Corporation discussions"
                    aria-disabled="true"
                    tabindex="-1"
                >
                    <span class="game-node__medallion">
                        <span class="game-node__ring game-node__ring--inner" aria-hidden="true"></span>
                        <span class="game-node__ring game-node__ring--outer" aria-hidden="true"></span>
                        <img src="{{ asset('images/icons/lobotomy-corporation.png') }}" alt="">
                    </span>
                </a>
            </section>

            <aside class="game-details" data-game-details="limbus" aria-hidden="true" aria-live="polite">
                <div class="game-details__copy">
                    <p class="game-details__eyebrow">PROJECT MOON <span>·</span> GAME ARCHIVE</p>
                    <h2 class="game-details__title">Limbus Company</h2>
                    <p class="game-details__description">Guide twelve Sinners on a bus-bound journey through the City in search of the Golden Boughs.</p>
                </div>

                <figure class="game-details__art">
                    <img data-detail-image="{{ asset('images/Limbus.png') }}" alt="" decoding="async">
                </figure>
            </aside>

            <aside class="game-details" data-game-details="ruina" aria-hidden="true" aria-live="polite">
                <div class="game-details__copy">
                    <p class="game-details__eyebrow">PROJECT MOON <span>·</span> GAME ARCHIVE</p>
                    <h2 class="game-details__title">Library of Ruina</h2>
                    <p class="game-details__description">Welcome guests to the Library, uncover their stories, and turn each encounter into a book.</p>
                </div>

                <figure class="game-details__art">
                    <img data-detail-image="{{ asset('images/Ruina.jpg') }}" alt="" decoding="async">
                </figure>
            </aside>

            <aside class="game-details" data-game-details="lobotomy" aria-hidden="true" aria-live="polite">
                <div class="game-details__copy">
                    <p class="game-details__eyebrow">PROJECT MOON <span>·</span> GAME ARCHIVE</p>
                    <h2 class="game-details__title">Lobotomy Corporation</h2>
                    <p class="game-details__description">Manage an underground facility and keep its Abnormalities contained through each day.</p>
                </div>

                <figure class="game-details__art">
                    <img data-detail-image="{{ asset('images/LobCorp.png') }}" alt="" decoding="async">
                </figure>
            </aside>

        </main>
    </body>
</html>
