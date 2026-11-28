@extends('layouts.app')

@section('content')
    @if (!have_posts())
        <x-alert type="warning">
            {!! __('Sorry, no results were found.', 'nutritiono') !!}
        </x-alert>

        {!! get_search_form(false) !!}
    @endif

    <div class="py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-4xl font-semibold tracking-tight text-balance text-black sm:text-5xl">
                    {!! wp_kses_post(get_the_archive_title()) ?: esc_html(get_bloginfo('name')) !!}
                </h2>
                @if ($description = get_the_archive_description())
                    <div class="mt-4 space-y-4 text-lg/8 text-black/70">{!! wp_kses_post($description) !!}</div>
                @endif
            </div>
            <div
                class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                @while (have_posts())
                    @php(the_post())
                    @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
                @endwhile
            </div>
        </div>
    </div>

    {!! get_the_posts_navigation() !!}
@endsection

@section('sidebar')
    @include('sections.sidebar')
@endsection
