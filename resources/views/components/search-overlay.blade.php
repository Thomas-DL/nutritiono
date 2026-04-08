@props(['categories' => []])

{{-- Overlay backdrop --}}
<div x-show="searchOpen" x-cloak x-init="$watch('searchOpen', v => v && $nextTick(() => $refs.searchInput?.focus()))" @keydown.escape.window="searchOpen = false"
    @click.self="searchOpen = false" x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-start justify-center pt-[18vh] px-4">
    {{-- Close button --}}
    <button type="button" @click="searchOpen = false"
        class="absolute top-6 right-6 p-2 rounded-full text-white/60 hover:text-white hover:bg-white/10 transition-colors"
        aria-label="{{ __('Fermer la recherche', 'nutritiono') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>

    {{-- Content card --}}
    <div x-show="searchOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3" class="w-full max-w-2xl">
        {{-- Search form --}}
        <form role="search" method="get" action="{{ esc_url(home_url('/')) }}">
            <div class="relative flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="absolute left-5 w-5 h-5 text-gray-400 pointer-events-none flex-shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 15.803a7.5 7.5 0 0 0 10.607 0Z" />
                </svg>

                <input x-ref="searchInput" type="search" name="s" value="{{ (string) get_search_query() }}"
                    placeholder="{{ __('Rechercher un article…', 'nutritiono') }}" autocomplete="off"
                    class="w-full rounded-2xl bg-white pl-14 pr-32 py-5 text-lg text-gray-800 placeholder:text-gray-400 shadow-2xl outline-none focus:ring-2 focus:ring-primary/50">

                <button type="submit"
                    class="absolute right-3 px-5 py-3 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary/90 transition-colors">
                    {{ __('Rechercher', 'nutritiono') }}
                </button>
            </div>
        </form>

        {{-- Category shortcuts --}}
        @if (count($categories) > 0)
            <div class="mt-6 flex flex-wrap items-center gap-2 justify-center">
                <span class="text-xs text-white/50 uppercase tracking-wider font-medium mr-1">
                    {{ __('Catégories', 'nutritiono') }}
                </span>
                @foreach ($categories as $category)
                    <a href="{{ get_category_link($category->term_id) }}" @click="searchOpen = false"
                        class="px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-white/80 text-sm font-medium hover:bg-white/20 hover:text-white transition-colors">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
