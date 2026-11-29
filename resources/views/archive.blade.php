@extends('layouts.app')

@section('content')
    <div class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- En-tête de l'archive --}}
            <div class="mx-auto max-w-7xl">
                <h2 class="text-4xl font-semibold tracking-tight text-balance text-black sm:text-5xl">
                    {!! $pageTitle !!}
                </h2>
                @if ($pageDescription)
                    <div class="mt-4 space-y-4 text-lg/8 text-black/70">{!! $pageDescription !!}</div>
                @endif
            </div>

            {{-- Filtre par sous-catégorie : uniquement sur l'archive « Recettes » (App\Support\RecipeFilter) --}}
            @php
                $filters = $recipeFilters();
                $activeFilter = $activeRecipeFilter();
            @endphp
            @if ($filters)
                <nav class="mt-10 flex flex-wrap items-center gap-2"
                    aria-label="{{ __('Filtrer les recettes', 'nutritiono') }}">
                    @foreach ($filters as $filter)
                        <a href="{{ esc_url($filter['url']) }}" @if ($filter['current']) aria-current="page" @endif
                            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition-colors {{ $filter['current'] ? 'border-primary bg-primary text-white' : 'border-black/10 text-black/70 hover:border-primary/30 hover:bg-primary/5 hover:text-primary' }}">
                            {{ $filter['label'] }}
                            <span
                                class="rounded-full px-2 py-0.5 text-xs tabular-nums {{ $filter['current'] ? 'bg-white/20 text-white' : 'bg-black/5 text-black/50' }}">
                                {{ $filter['count'] }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (!have_posts())
                <x-alert type="warning" class="mt-12">
                    @if ($activeFilter)
                        {{ sprintf(__('Aucune recette « %s » pour le moment.', 'nutritiono'), $activeFilter) }}
                    @else
                        {!! __('Aucun article trouvé dans cette catégorie.', 'nutritiono') !!}
                    @endif
                </x-alert>
            @else
                {{-- Les articles à la une sont masqués quand un filtre est actif, pour ne lister que la sélection --}}
                @php $featuredItems = $activeFilter ? [] : $categoryFeaturedPosts(); @endphp
                @if (count($featuredItems) > 0)
                    <div class="mt-16 space-y-20 lg:mt-20">
                        @foreach ($featuredItems as $post)
                            @php
                                $thumb = get_the_post_thumbnail_url($post['ID'], 'large');
                                $firstCat = get_the_category($post['ID'])[0] ?? null;
                                $excerpt = wp_trim_words(get_the_excerpt($post['ID']), 30);
                            @endphp
                            <article class="relative isolate flex flex-col gap-8 lg:flex-row">
                                {{-- Thumbnail --}}
                                <div class="relative aspect-video sm:aspect-2/1 lg:aspect-square lg:w-64 lg:shrink-0">
                                    @if ($thumb)
                                        <img src="{{ esc_url($thumb) }}" alt="{{ esc_attr($post['post_title']) }}"
                                            class="absolute inset-0 size-full rounded-2xl bg-gray-50 object-cover" />
                                    @elseif ($defaultThumbnailID())
                                        {!! wp_get_attachment_image($defaultThumbnailID(), 'large', false, [
                                            'class' => 'absolute inset-0 size-full rounded-2xl bg-gray-50 object-cover',
                                            'alt' => esc_attr($post['post_title']),
                                        ]) !!}
                                    @endif
                                    <div class="absolute inset-0 rounded-2xl inset-ring inset-ring-gray-900/10"></div>
                                </div>

                                {{-- Content --}}
                                <div class="flex flex-col justify-center">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs">
                                        <time datetime="{{ get_the_date('c', $post['ID']) }}" class="text-gray-500">
                                            {{ get_the_date('d M Y', $post['ID']) }}
                                        </time>
                                        @if ($firstCat)
                                            <a href="{{ get_category_link($firstCat->term_id) }}"
                                                class="relative z-10 rounded-full bg-primary/10 border border-primary/20 px-3 py-1.5 font-medium text-primary hover:bg-primary/20 hover:border-primary/30 transition-colors">
                                                {{ $firstCat->name }}
                                            </a>
                                        @endif
                                        {{-- Sous-catégories de la catégorie courante (calculées dans le composer Archive) --}}
                                        @foreach ($post['subcategories'] as $subcat)
                                            @continue($firstCat && $subcat->term_id === $firstCat->term_id)
                                            <a href="{{ esc_url(get_category_link($subcat->term_id)) }}"
                                                class="relative z-10 rounded-full border border-black/10 px-3 py-1.5 font-medium text-black/60 transition-colors hover:border-primary/30 hover:text-primary">
                                                {{ $subcat->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                    <div class="group relative max-w-xl">
                                        <h3 class="mt-3 text-lg/6 font-semibold text-gray-900 group-hover:text-gray-600">
                                            <a href="{{ get_permalink($post['ID']) }}">
                                                <span class="absolute inset-0"></span>
                                                {{ $post['post_title'] }}
                                            </a>
                                        </h3>
                                        @if ($excerpt)
                                            <p class="mt-5 text-sm/6 text-gray-600">{{ $excerpt }}</p>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
                <div
                    class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @while (have_posts())
                        @php(the_post())
                        @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
                    @endwhile
                </div>

                <x-pagination class="mt-16" />
            @endif

        </div>
    </div>
@endsection
