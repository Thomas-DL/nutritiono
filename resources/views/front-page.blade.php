@extends('layouts.app')

@section('content')

    @php
        $featured = $featuredPost();
        $recents = $recentPosts();
        $heroImage = $featured
            ? (get_the_post_thumbnail_url($featured['ID'], 'large') ?:
            $defaultPostImageUrl())
            : $defaultPostImageUrl();
    @endphp

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- HERO — split asymétrique 60/40                         --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-5">

            {{-- Colonne texte (3/5) --}}
            <div class="lg:col-span-3 flex flex-col justify-center">
                <span
                    class="mb-6 inline-flex w-fit items-center rounded-full border border-primary/30 bg-primary/5 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-primary">
                    Nutrition · Bien-être · Science
                </span>

                <h1 class="font-display text-5xl font-bold leading-none tracking-tight text-black sm:text-6xl lg:text-7xl">
                    La nutrition<br>
                    sans <span class="text-primary">complication.</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-relaxed text-black/60">
                    Des informations claires, basées sur la science, pour t'aider à mieux comprendre ce que tu manges — sans
                    dogme ni régime miracle.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ esc_url($latestPostUrl()) }}"
                        class="inline-flex items-center rounded-full bg-black px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary">
                        Lire le dernier article
                    </a>
                    <a href="#articles"
                        class="inline-flex items-center rounded-full border border-black/20 px-6 py-3 text-sm font-semibold text-black transition hover:border-primary hover:text-primary">
                        Explorer les articles
                    </a>
                </div>
            </div>

            {{-- Colonne image (2/5) --}}
            <div class="lg:col-span-2">
                @if ($heroImage)
                    <div class="aspect-[4/5] overflow-hidden rounded-2xl">
                        <img src="{{ esc_url($heroImage) }}"
                            alt="{{ esc_attr($featured['post_title'] ?? get_bloginfo('name')) }}"
                            class="h-full w-full object-cover">
                    </div>
                @endif
            </div>

        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- MAIN GRID — article phare + liste récents              --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <section id="articles" class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-3">

            {{-- Article phare (2/3) --}}
            @if (!empty($featured))
                @php
                    $featuredCats = get_the_category($featured['ID']);
                    $featuredCat = $featuredCats[0] ?? null;
                    $featuredThumb = get_the_post_thumbnail_url($featured['ID'], 'large') ?: $defaultPostImageUrl();
                    $featuredExcerpt = get_the_excerpt($featured['ID']);
                    $featuredDate = get_the_date('j F Y', $featured['ID']);
                    $featuredTime = \App\Support\ReadingTime::minutes($featured['post_content']);
                @endphp
                <div class="lg:col-span-2">
                    <p class="mb-4 font-display text-2xl font-bold text-primary">À la une</p>

                    @if ($featuredThumb)
                        <a href="{{ esc_url(get_permalink($featured['ID'])) }}" class="block overflow-hidden rounded-2xl">
                            <img src="{{ esc_url($featuredThumb) }}" alt="{{ esc_attr($featured['post_title']) }}"
                                class="aspect-video w-full object-cover transition duration-300 hover:scale-105">
                        </a>
                    @endif

                    <div class="mt-6">
                        @if ($featuredCat)
                            <span
                                class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                                {{ $featuredCat->name }}
                            </span>
                        @endif

                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-black lg:text-4xl">
                            <a href="{{ esc_url(get_permalink($featured['ID'])) }}"
                                class="hover:text-primary transition-colors">
                                {{ $featured['post_title'] }}
                            </a>
                        </h2>

                        @if ($featuredExcerpt)
                            <p class="mt-3 text-base leading-relaxed text-black/60">
                                {{ wp_trim_words($featuredExcerpt, 25) }}
                            </p>
                        @endif

                        <div class="mt-4 flex items-center gap-3 text-sm text-black/40">
                            <span>{{ $featuredTime }} min</span>
                            <span>·</span>
                            <span>{{ $featuredDate }}</span>
                            <span>·</span>
                            <a href="{{ esc_url(get_permalink($featured['ID'])) }}"
                                class="font-semibold text-black/70 hover:text-primary transition-colors">
                                Lire →
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Liste articles récents (1/3) --}}
            <div class="lg:col-span-1">
                <div class="mb-6 border-b-2 border-black pb-3 font-display text-lg font-bold text-black">
                    Récents
                </div>

                <div class="flex flex-col divide-y divide-black/10">
                    @foreach ($recents as $i => $post)
                        @php
                            $cats = get_the_category($post['ID']);
                            $cat = $cats[0] ?? null;
                        @endphp
                        <div class="flex gap-4 py-5">
                            <span class="font-display text-2xl font-bold text-primary leading-none">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                @if ($cat)
                                    <span class="text-xs font-semibold uppercase tracking-wide text-black/40">
                                        {{ $cat->name }}
                                    </span>
                                @endif
                                <h3 class="mt-1 text-base font-semibold leading-snug text-black">
                                    <a href="{{ esc_url(get_permalink($post['ID'])) }}"
                                        class="hover:text-primary transition-colors">
                                        {{ $post['post_title'] }}
                                    </a>
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    <a href="{{ esc_url(get_permalink(get_option('page_for_posts'))) }}"
                        class="inline-flex items-center text-sm font-semibold text-black/50 hover:text-primary transition-colors">
                        Voir tous les articles →
                    </a>
                </div>
            </div>

        </div>
    </section>

@endsection
