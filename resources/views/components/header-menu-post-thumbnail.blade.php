@props(['post', 'fallbackImageId' => 0])

<li class="group flex flex-col gap-1">
    @if (has_post_thumbnail($post['ID']))
        <a href="{{ get_permalink($post['ID']) }}" class="group">
            <div class="relative overflow-hidden rounded-lg">
                {!! get_the_post_thumbnail($post['ID'], 'thumbnail', [
                    'alt'   => $post['post_title'],
                    'class' => 'h-auto group-hover:scale-105 transition-transform duration-300',
                ]) !!}
                <div class="absolute top-0 left-0 w-full h-full bg-primary/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute flex flex-col items-center top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <x-heroicon-s-arrow-top-right-on-square class="text-white w-12 h-12" />
                        <span class="text-white uppercase text-center font-semibold mt-4">
                            {{ __("Voir l'article", 'nutritiono') }}
                        </span>
                    </div>
                </div>
            </div>
        </a>
    @elseif ($fallbackImageId)
        <a href="{{ get_permalink($post['ID']) }}" class="group">
            <div class="relative overflow-hidden rounded-lg">
                {!! wp_get_attachment_image($fallbackImageId, 'thumbnail', false, [
                    'alt'   => $post['post_title'],
                    'class' => 'h-auto group-hover:scale-105 transition-transform duration-300',
                ]) !!}
                <div class="absolute top-0 left-0 w-full h-full bg-primary/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute flex flex-col items-center top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <x-heroicon-s-arrow-top-right-on-square class="text-white w-12 h-12" />
                        <span class="text-white uppercase text-center font-semibold mt-4">
                            {{ __("Voir l'article", 'nutritiono') }}
                        </span>
                    </div>
                </div>
            </div>
        </a>
    @endif

    <div class="mt-2 flex items-center justify-between">
        <span class="text-sm text-black/60">{{ get_the_date('', $post['ID']) }}</span>
        @php $category = get_the_category($post['ID'])[0] ?? null; @endphp
        @if ($category)
            <a href="{{ get_category_link($category->term_id) }}"
                class="px-3 py-1 rounded-full bg-black/5 border border-black/20 text-xs text-black/60 font-semibold hover:underline">
                {{ $category->name }}
            </a>
        @endif
    </div>

    <a href="{{ get_permalink($post['ID']) }}"
        class="mt-2 text-md font-semibold text-black/80 group-hover:text-primary">
        {{ $post['post_title'] }}
    </a>
</li>
