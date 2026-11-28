@extends('layouts.app')

@section('content')
    <div class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- En-tête de la page blog --}}
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-4xl font-semibold tracking-tight text-balance text-black sm:text-5xl">
                    {{ $pageTitle }}
                </h2>
                @if ($pageDescription)
                    <p class="mt-4 text-lg/8 text-black/70">{{ $pageDescription }}</p>
                @endif
            </div>

            @if (!have_posts())
                <x-alert type="warning" class="mt-12">
                    {!! __('Aucun article trouvé.', 'nutritiono') !!}
                </x-alert>
            @else
                <div class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @while (have_posts())
                        @php(the_post())
                        @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
                    @endwhile
                </div>

                <div class="mt-12">
                    {!! get_the_posts_navigation() !!}
                </div>
            @endif

        </div>
    </div>
@endsection
