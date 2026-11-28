@php
    $crumbs = [];

    if (is_front_page()) {
        // Page d'accueil — pas de fil d'Ariane

    } elseif (is_home()) {
        // Page "Blog" séparée de la page d'accueil
        $pageId = (int) get_option('page_for_posts');
        $crumbs[] = [
            'label' => $pageId ? get_the_title($pageId) : __('Blog', 'nutritiono'),
            'url'   => null,
        ];

    } elseif (is_single()) {
        $post = get_queried_object();
        $cats = get_the_category($post->ID);

        if ($cats) {
            // Parent categories first if nested
            foreach (array_reverse(get_ancestors($cats[0]->term_id, 'category')) as $ancestorId) {
                $ancestor = get_category($ancestorId);
                $crumbs[] = ['label' => $ancestor->name, 'url' => get_category_link($ancestorId)];
            }
            $crumbs[] = ['label' => $cats[0]->name, 'url' => get_category_link($cats[0]->term_id)];
        }

        $crumbs[] = ['label' => $post->post_title, 'url' => null];

    } elseif (is_page()) {
        $page = get_queried_object();

        foreach (array_reverse(get_post_ancestors($page->ID)) as $ancestorId) {
            $crumbs[] = ['label' => get_the_title($ancestorId), 'url' => get_permalink($ancestorId)];
        }

        $crumbs[] = ['label' => $page->post_title, 'url' => null];

    } elseif (is_category()) {
        $cat = get_queried_object();

        foreach (array_reverse(get_ancestors($cat->term_id, 'category')) as $ancestorId) {
            $ancestor = get_category($ancestorId);
            $crumbs[] = ['label' => $ancestor->name, 'url' => get_category_link($ancestorId)];
        }

        $crumbs[] = ['label' => $cat->name, 'url' => null];

    } elseif (is_tag()) {
        $crumbs[] = ['label' => single_tag_title('', false), 'url' => null];

    } elseif (is_author()) {
        $author = get_queried_object();
        $crumbs[] = ['label' => $author->display_name, 'url' => null];

    } elseif (is_search()) {
        $crumbs[] = [
            'label' => sprintf(__('Résultats : « %s »', 'nutritiono'), get_search_query()),
            'url'   => null,
        ];

    } elseif (is_404()) {
        $crumbs[] = ['label' => __('Page introuvable', 'nutritiono'), 'url' => null];

    } elseif (is_archive()) {
        // Fallback for date/custom taxonomy archives
        $crumbs[] = ['label' => wp_strip_all_tags(get_the_archive_title()), 'url' => null];
    }
@endphp

@if (count($crumbs) > 0)
    <nav aria-label="{{ __('Fil d\'Ariane', 'nutritiono') }}" class="flex">
        <ol role="list" class="flex items-center space-x-4">

            {{-- Accueil --}}
            <li>
                <a href="{{ home_url('/') }}"
                    class="text-black/40 hover:text-black/60 transition-colors">
                    <x-heroicon-m-home class="w-5 h-5" />
                    <span class="sr-only">{{ __('Accueil', 'nutritiono') }}</span>
                </a>
            </li>

            {{-- Fil dynamique --}}
            @foreach ($crumbs as $crumb)
                <li>
                    <div class="flex items-center">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
                            class="size-5 shrink-0 text-gray-300">
                            <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                        </svg>

                        @if ($crumb['url'])
                            <a href="{{ esc_url($crumb['url']) }}"
                                class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                                {{ $crumb['label'] }}
                            </a>
                        @else
                            <span aria-current="page"
                                class="ml-4 text-sm font-medium text-gray-500 truncate max-w-[240px]">
                                {{ $crumb['label'] }}
                            </span>
                        @endif
                    </div>
                </li>
            @endforeach

        </ol>
    </nav>
@endif
