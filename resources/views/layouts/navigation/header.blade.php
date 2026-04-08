<header x-data="{ open: false, searchOpen: false }" class="mx-8 my-6">
    <x-search-overlay :categories="$categories()" />

    <div class="flex items-center justify-between">
        {{-- Horloge en temps réel --}}
        <span x-data="{ now: '' }" x-init="const fmt = () => new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit' }).format(new Date());
        now = fmt();
        setInterval(() => now = fmt(), 1000);" x-text="now"
            class="text-sm font-medium tabular-nums"></span>

        {{-- Logo adaptatif selon le breakpoint --}}
        <span class="w-10 sm:hidden">
            @if ($mobileLogoSvg)
                <a href="{{ home_url('/') }}">{!! $mobileLogoSvg !!}</a>
            @endif
        </span>
        <span class="hidden w-56 sm:block">
            @if ($mainLogoSvg)
                <a href="{{ home_url('/') }}">{!! $mainLogoSvg !!}</a>
            @endif
        </span>

        {{-- Boutons recherche et mega menu --}}
        <div class="flex gap-4">
            <button @click="searchOpen = true" aria-label="{{ __('Ouvrir la recherche', 'nutritiono') }}"
                class="p-2 rounded bg-black/5 cursor-pointer hover:bg-black/10 transition-all">
                <x-heroicon-o-magnifying-glass class="h-6 w-6 text-black/75" />
            </button>
            <button @click="open = !open" :aria-expanded="open.toString()"
                aria-label="{{ __('Menu principal', 'nutritiono') }}"
                class="p-2 rounded bg-black/5 cursor-pointer hover:bg-black/10 transition-all">
                <x-heroicon-o-equals class="h-6 w-6 text-black/75" />
            </button>
        </div>
    </div>

    {{-- Menu principal --}}
    <div class="sm:flex hidden mt-4 items-center justify-center">
        <span class="text-md font-bold">{{ __('ARTICLES RÉCENTS', 'nutritiono') }}</span>
        <span class="ms-2 me-4 text-black/50">|</span>
        @if (has_nav_menu('primary_navigation'))
            <nav class="flex items-center" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
                {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'flex gap-4', 'echo' => false]) !!}
            </nav>
        @endif
    </div>

    {{-- Mega menu --}}
    <div x-show="open" x-transition class="mt-4 rounded bg-white shadow">
        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-5">

            {{-- Colonne 1 : catégories + menu secondaire --}}
            <div class="sm:col-span-1">
                <div class="flex sm:flex-col gap-4">
                    <div class="w-full">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-black/80">
                            {{ __('CATÉGORIES', 'nutritiono') }}
                        </h3>
                        <ul class="mt-2 text-sm text-black/60">
                            @foreach ($categories() as $category)
                                <li class="mt-1">
                                    <a href="{{ get_category_link($category->term_id) }}" class="hover:text-primary">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="w-full">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-black/80">
                            {{ __('NUTRITIONO', 'nutritiono') }}
                        </h3>
                        @if (has_nav_menu('secondary_navigation'))
                            <nav class="flex flex-col" aria-label="{{ wp_get_nav_menu_name('secondary_navigation') }}">
                                {!! wp_nav_menu([
                                    'theme_location' => 'secondary_navigation',
                                    'menu_class' => 'mt-2 text-sm text-black/60',
                                    'echo' => false,
                                ]) !!}
                            </nav>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Colonne 2 : articles à la une --}}
            <div class="sm:col-span-2">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-black/80">
                    {{ __('CONTENU POPULAIRE', 'nutritiono') }}
                </h3>
                <ul class="mt-2 flex flex-col lg:flex-row gap-8 text-sm text-black/60">
                    @foreach ($featuredPosts() as $post)
                        <x-header-menu-post-thumbnail :post="$post" :fallback-image-id="$defaultThumbnailID()" />
                    @endforeach
                </ul>
            </div>

            {{-- Colonne 3 : articles récents --}}
            <div class="sm:col-span-2">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-black/80">
                    {{ __('ARTICLES RÉCENTS', 'nutritiono') }}
                </h3>
                <ul class="mt-2 flex flex-col lg:flex-row gap-8 text-sm text-black/60">
                    @foreach ($recentPosts() as $post)
                        <x-header-menu-post-thumbnail :post="$post" :fallback-image-id="$defaultThumbnailID()" />
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</header>
