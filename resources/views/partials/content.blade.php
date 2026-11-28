<article class="{{ implode(' ', get_post_class()) }}">
    <div
        class="group relative isolate h-full flex flex-col justify-end overflow-hidden rounded-2xl bg-black/80 px-8 pt-80 pb-8 sm:pt-48 lg:pt-80">
        {{-- Post thumbnail --}}
        @if (has_post_thumbnail())
            {!! get_the_post_thumbnail(null, 'large', [
                'class' => 'absolute inset-0 -z-10 size-full group-hover:scale-105 transition-transform object-cover',
                'alt' => the_title_attribute(['echo' => false]),
            ]) !!}
        @else
            {!! wp_get_attachment_image($defaultThumbnailID(), 'large', false, [
                'class' => 'absolute inset-0 -z-10 size-full group-hover:scale-105 transition-transform object-cover',
                'alt' => the_title_attribute(['echo' => false]),
            ]) !!}
        @endif
        <div
            class="absolute inset-0 -z-10 bg-linear-to-t from-black/80 via-black/40 group-hover:from-black/90 group-hover:via-black/50 transition-colors">

        </div>
        <div class="absolute inset-0 -z-10 rounded-2xl inset-ring inset-ring-black/10"></div>

        <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm/6 text-white">
            <time datetime="{{ get_post_time('c', true) }}" class="mr-8">{{ get_the_date() }}</time>
            <div class="-ml-4 flex items-center gap-x-4">
                <svg viewBox="0 0 2 2" class="-ml-0.5 size-0.5 flex-none fill-white">
                    <circle r="1" cx="1" cy="1" />
                </svg>
                <div class="flex gap-x-2.5">
                    @foreach (get_the_category() as $category)
                        <a href="{{ get_category_link($category->term_id) }}"
                            class="rounded-full bg-white/10 border border-white/30 px-3 py-1 text-xs font-medium text-white hover:bg-white/20 transition-colors">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <h3 class="mt-3 text-lg/6 font-semibold text-white">
            <a href="{{ get_permalink() }}">
                <span class="absolute inset-0"></span>
                {!! $title !!}
            </a>
        </h3>
    </div>
</article>
