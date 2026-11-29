<!doctype html>
<html class="h-full" @php(language_attributes())>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full" @php(body_class('bg-white'))>
    @php(wp_body_open())

    <main id="main" class="relative isolate min-h-full bg-black">
        {{-- Image de fond : réglage « Page 404 » de l'onglet Identité (Nutritiono) --}}
        @if ($backgroundImageId())
            {!! wp_get_attachment_image($backgroundImageId(), 'full', false, [
                'alt' => '',
                'sizes' => '100vw',
                'loading' => 'eager',
                'class' => 'absolute inset-0 -z-20 size-full object-cover object-top',
            ]) !!}
        @endif
        {{-- Voile sombre pour garder le texte blanc lisible (et fond si aucune image) --}}
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-black/50"></div>
        <div class="mx-auto max-w-7xl px-6 py-32 text-center sm:py-40 lg:px-8">
            <p class="text-base/8 font-semibold text-white">404</p>
            <h1 class="mt-4 text-5xl font-semibold tracking-tight text-balance text-white sm:text-7xl">
                {{ __('Page introuvable', 'nutritiono') }}
            </h1>
            <p class="mt-6 text-lg font-medium text-pretty text-white/70 sm:text-xl/8">
                {{ __('Désolé, nous n’avons pas trouvé la page que vous recherchez.', 'nutritiono') }}</p>
            <div class="mt-10 flex justify-center">
                <a href="{{ esc_url(home_url('/')) }}"
                    class="text-sm/7 font-semibold text-white hover:text-white/90"><span
                        aria-hidden="true">&larr;</span> {{ __('Retour à l’accueil', 'nutritiono') }}</a>
            </div>
        </div>
    </main>

</body>

</html>
