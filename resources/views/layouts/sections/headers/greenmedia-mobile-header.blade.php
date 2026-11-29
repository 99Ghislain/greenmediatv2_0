{{-- En-tête mobile Green Media Africa : maquette 1 validée.
     Composant indépendant : aucun impact visuel sur la navigation ordinateur. --}}
<style>
    .gm-mobile-header { display: none !important; }

    @media (max-width: 767px) {
        /* L'ancien en-tête et la grande météo sont remplacés uniquement sur téléphone. */
        .gm-weather-horizontal { display: none !important; }
        header.primary { display: none !important; }

        header.gm-mobile-header {
            display: block !important;
            position: relative;
            z-index: 1005;
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            color: #14241d;
            font-family: 'Montserrat', 'Poppins', Arial, sans-serif;
            background: #fff;
            border-bottom: 1px solid #e5eee7;
            box-shadow: 0 7px 20px rgba(7, 49, 28, .07);
        }
        .gm-mobile-header *, .gm-mobile-header *::before, .gm-mobile-header *::after {
            box-sizing: border-box;
        }
        .gm-mobile-header button, .gm-mobile-header input {
            font: inherit;
        }
        .gm-mh-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 76px;
            padding: 10px 14px;
        }
        .gm-mh-brand {
            display: flex;
            align-items: center;
            flex: 1 1 auto;
            min-width: 0;
            max-width: 245px;
        }
        .gm-mh-brand img {
            display: block;
            width: 100%;
            max-width: 245px;
            max-height: 56px;
            object-fit: contain;
            object-position: left center;
        }
        .gm-mh-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex: 0 0 auto;
        }
        .gm-mh-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            padding: 0;
            border-radius: 13px;
            cursor: pointer;
            font-size: 21px;
            line-height: 1;
            transition: background .2s ease, color .2s ease;
        }
        .gm-mh-search-btn {
            border: 1px solid #dbe9dc;
            color: #095d1b;
            background: #f5f9f5;
        }
        .gm-mh-menu-btn {
            border: 1px solid #0d6e1c;
            color: #fff;
            background: #127319;
        }
        .gm-mh-menu-btn[aria-expanded="true"] {
            background: #075b16;
        }
        .gm-mobile-header a:focus-visible,
        .gm-mobile-header button:focus-visible,
        .gm-mobile-header input:focus-visible {
            outline: 3px solid #f59f00;
            outline-offset: 2px;
        }
        .gm-mh-search-form {
            display: flex;
            gap: 8px;
            padding: 0 14px 13px;
            background: #fff;
        }
        .gm-mh-search-form[hidden], .gm-mh-panel[hidden] { display: none !important; }
        .gm-mh-search-input {
            flex: 1 1 auto;
            min-width: 0;
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid #cbdacb;
            border-radius: 10px;
            color: #14241d;
            background: #fff;
            font-size: 14px;
        }
        .gm-mh-search-submit {
            flex: 0 0 auto;
            min-width: 42px;
            min-height: 42px;
            border: none;
            border-radius: 10px;
            color: #fff;
            background: #127319;
        }
        .gm-mh-panel {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1010;
            padding: 8px 13px 14px;
            max-height: calc(100vh - 88px);
            max-height: calc(100dvh - 88px);
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            background: #fff;
            border-top: 1px solid #e2ebe4;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 18px 30px rgba(7, 49, 28, .20);
        }
        .gm-mh-nav-title {
            padding: 12px 12px 7px;
            margin: 0;
            color: #64776b;
            font-size: 10px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: .11em;
            text-transform: uppercase;
        }
        .gm-mh-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 0;
            margin: 0;
            list-style: none;
        }
        .gm-mh-list li {
            padding: 0;
            margin: 0;
            list-style: none;
        }
        .gm-mh-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 52px;
            width: 100%;
            padding: 11px 12px;
            color: #18241b !important;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35;
            text-decoration: none !important;
            border-radius: 11px;
        }
        .gm-mh-link:hover { background: #f1f7f1; }
        .gm-mh-link-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 27px;
            width: 27px;
            color: #127319;
            font-size: 19px;
        }
        .gm-mh-link-label { flex: 1 1 auto; min-width: 0; }
        .gm-mh-link-chevron {
            flex: 0 0 auto;
            color: #127319;
            font-size: 12px;
        }
        .gm-mh-link.is-active {
            color: #fff !important;
            background: linear-gradient(110deg, #08601b, #127319);
            box-shadow: inset 0 -3px 0 #f59f00;
        }
        .gm-mh-link.is-active .gm-mh-link-icon,
        .gm-mh-link.is-active .gm-mh-link-chevron { color: #fff; }
        .gm-mh-divider {
            height: 1px;
            margin: 9px 10px;
            background: #e5ede6;
        }
        .gm-mh-link.gm-mh-articles-link .gm-mh-link-icon { color: #ec8b00; }
        .gm-mh-link.gm-mh-articles-link.is-active .gm-mh-link-icon { color: #fff; }
    }

    @media (max-width: 359px) {
        .gm-mh-toolbar { padding: 10px; gap: 6px; }
        .gm-mh-actions { gap: 6px; }
        .gm-mh-action { width: 41px; height: 41px; }
        .gm-mh-brand img { max-height: 49px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .gm-mh-action { transition: none; }
    }
</style>

@php
    // Liste alimentée par les rubriques réelles. Les sept rubriques prioritaires
    // de la maquette passent d'abord ; les autres restent accessibles en dessous.
    $gmMhPriority = [
        ['keyword' => 'agricultur', 'icon' => 'fa-seedling'],
        ['keyword' => 'environnement', 'icon' => 'fa-leaf'],
        ['keyword' => 'ressources', 'icon' => 'fa-fish'],
        ['keyword' => 'hydraulique', 'icon' => 'fa-droplet'],
        ['keyword' => 'energie', 'icon' => 'fa-bolt'],
        ['keyword' => 'securite-alimentaire', 'icon' => 'fa-wheat-awn'],
        ['keyword' => 'eaux-et-forets', 'icon' => 'fa-tree'],
    ];

    $gmMhRubriques = collect($hrbprins ?? [])
        ->filter(fn ($rub) => !empty($rub->slug_prinrub) && !empty($rub->desig_prinrub))
        ->map(function ($rub) use ($gmMhPriority) {
            $labelSlug = \Illuminate\Support\Str::slug($rub->desig_prinrub);
            $sortOrder = 100;
            $icon = 'fa-newspaper';

            foreach ($gmMhPriority as $position => $item) {
                if (str_contains($labelSlug, $item['keyword'])) {
                    $sortOrder = $position;
                    $icon = $item['icon'];
                    break;
                }
            }

            return [
                'label' => (string) $rub->desig_prinrub,
                'slug' => (string) $rub->slug_prinrub,
                'icon' => $icon,
                'sort' => $sortOrder,
            ];
        })
        ->unique('slug')
        ->sortBy([['sort', 'asc'], ['label', 'asc']])
        ->values();
@endphp

<header class="gm-mobile-header" id="gm-mobile-header" aria-label="En-tête Green Media Africa sur téléphone">
    <div class="gm-mh-toolbar">
        <a class="gm-mh-brand" href="{{ url('/') }}" aria-label="Green Media Africa, accueil">
            <img src="{{ url('hphx/img/greenmedia mise jour.png') }}" alt="Green Media Africa">
        </a>
        <div class="gm-mh-actions">
            <button type="button" class="gm-mh-action gm-mh-search-btn" id="gm-mh-search-toggle"
                    aria-label="Rechercher sur Green Media" aria-controls="gm-mh-search-form" aria-expanded="false">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <button type="button" class="gm-mh-action gm-mh-menu-btn" id="gm-mh-menu-toggle"
                    aria-label="Ouvrir le menu des rubriques" aria-controls="gm-mh-panel" aria-expanded="false">
                <i class="fa-solid fa-bars" id="gm-mh-menu-icon" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <form id="gm-mh-search-form" class="gm-mh-search-form"
          action="{{ route('visitors.search') }}" method="GET" role="search" hidden>
        <label for="gm-mh-search-input" class="sr-only">Rechercher un article</label>
        <input id="gm-mh-search-input" class="gm-mh-search-input" type="search"
               name="q" placeholder="Rechercher un article..." required maxlength="120">
        <button class="gm-mh-search-submit" type="submit" aria-label="Lancer la recherche">
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <nav id="gm-mh-panel" class="gm-mh-panel" aria-label="Navigation mobile Green Media" hidden>
        <ul class="gm-mh-list">
            <li>
                <a class="gm-mh-link {{ request()->is('home') ? 'is-active' : '' }}"
                   href="{{ url('/home') }}"
                   @if(request()->is('home')) aria-current="page" @endif>
                    <span class="gm-mh-link-icon"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
                    <span class="gm-mh-link-label">Accueil</span>
                    <i class="fa-solid fa-chevron-right gm-mh-link-chevron" aria-hidden="true"></i>
                </a>
            </li>
            <li>
                <a class="gm-mh-link {{ request()->is('/') ? 'is-active' : '' }}"
                   href="{{ url('/') }}"
                   @if(request()->is('/')) aria-current="page" @endif>
                    <span class="gm-mh-link-icon"><i class="fa-solid fa-newspaper" aria-hidden="true"></i></span>
                    <span class="gm-mh-link-label">La Une</span>
                    <i class="fa-solid fa-chevron-right gm-mh-link-chevron" aria-hidden="true"></i>
                </a>
            </li>
        </ul>
        <div class="gm-mh-divider" role="separator"></div>
        <p class="gm-mh-nav-title">Les rubriques</p>
        <ul class="gm-mh-list">
            @foreach($gmMhRubriques as $gmMhRub)
                @php
                    $gmMhActive = request()->route('rub') === $gmMhRub['slug'];
                @endphp
                <li>
                    <a class="gm-mh-link {{ $gmMhActive ? 'is-active' : '' }}"
                       href="{{ route('visitors.allactus', ['rub' => $gmMhRub['slug']]) }}"
                       @if($gmMhActive) aria-current="page" @endif>
                        <span class="gm-mh-link-icon">
                            <i class="fa-solid {{ $gmMhRub['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <span class="gm-mh-link-label">{{ $gmMhRub['label'] }}</span>
                        <i class="fa-solid fa-chevron-right gm-mh-link-chevron" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="gm-mh-divider" role="separator"></div>
        <ul class="gm-mh-list">
            <li>
                <a class="gm-mh-link gm-mh-articles-link {{ (request()->is('green-media-africa-tv') || request()->routeIs('visitors.showvideo')) ? 'is-active' : '' }}"
                   href="{{ route('visitors.allvideos') }}"
                   @if((request()->is('green-media-africa-tv') || request()->routeIs('visitors.showvideo'))) aria-current="page" @endif>
                    <span class="gm-mh-link-icon"><img src="{{ url('hphx/img/plume_2.png') }}" alt="" style="width:26px;height:26px;object-fit:contain;" aria-hidden="true"></span>
                    <span class="gm-mh-link-label">Articles</span>
                    <i class="fa-solid fa-chevron-right gm-mh-link-chevron" aria-hidden="true"></i>
                </a>
            </li>
        </ul>
    </nav>
</header>

<script>
(function () {
    function initGreenMediaMobileHeader() {
        const header = document.getElementById('gm-mobile-header');
        if (!header) return;

        const menuButton = document.getElementById('gm-mh-menu-toggle');
        const menuIcon = document.getElementById('gm-mh-menu-icon');
        const menuPanel = document.getElementById('gm-mh-panel');
        const searchButton = document.getElementById('gm-mh-search-toggle');
        const searchForm = document.getElementById('gm-mh-search-form');
        const searchInput = document.getElementById('gm-mh-search-input');

        function closeMenu() {
            menuPanel.hidden = true;
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Ouvrir le menu des rubriques');
            menuIcon.className = 'fa-solid fa-bars';
        }
        function closeSearch() {
            searchForm.hidden = true;
            searchButton.setAttribute('aria-expanded', 'false');
        }
        function toggleMenu() {
            const shouldOpen = menuPanel.hidden;
            closeSearch();
            if (!shouldOpen) {
                closeMenu();
                return;
            }
            menuPanel.hidden = false;
            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'Fermer le menu des rubriques');
            menuIcon.className = 'fa-solid fa-xmark';
        }
        menuButton.addEventListener('click', toggleMenu);
        searchButton.addEventListener('click', function () {
            const shouldOpen = searchForm.hidden;
            closeMenu();
            searchForm.hidden = !shouldOpen;
            searchButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            if (shouldOpen) searchInput.focus();
        });
        document.addEventListener('click', function (event) {
            if (!header.contains(event.target)) {
                closeMenu();
                closeSearch();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const wasMenuOpen = !menuPanel.hidden;
                const wasSearchOpen = !searchForm.hidden;
                closeMenu();
                closeSearch();
                if (wasMenuOpen) menuButton.focus();
                else if (wasSearchOpen) searchButton.focus();
            }
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 767) {
                closeMenu();
                closeSearch();
            }
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGreenMediaMobileHeader);
    } else {
        initGreenMediaMobileHeader();
    }
})();
</script>
