<div
    x-data="{ progress: 0 }"
    x-on:scroll.window="progress = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100"
    class="fixed bottom-0 left-0 z-50 h-1 bg-primary transition-all duration-75 ease-out"
    :style="`width: ${progress}%`"
></div>

<article class="{{ implode(' ', get_post_class('h-entry')) }}">

    <div class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            @php
                if (has_post_thumbnail()) {
                    $thumbnailUrl = get_the_post_thumbnail_url(null, 'large');
                } else {
                    $thumbnailUrl = $defaultPostImageUrl();
                }
            @endphp
            @if ($thumbnailUrl)
                <div class="mt-8 aspect-video overflow-hidden rounded-2xl">
                    <img src="{{ esc_url($thumbnailUrl) }}" alt="{{ esc_attr(get_the_title()) }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <h1 class="mt-6 text-4xl font-semibold tracking-tight text-pretty text-black sm:text-5xl">
                {!! $title !!}
            </h1>
            @include('partials.entry-meta')

            <div class="prose max-w-none mt-10">
                @php(the_content())
            </div>

            @if ($pagination())
                <footer>
                    <nav class="page-nav" aria-label="Page">
                        {!! $pagination !!}
                    </nav>
                </footer>
            @endif

        </div>
    </div>

</article>
