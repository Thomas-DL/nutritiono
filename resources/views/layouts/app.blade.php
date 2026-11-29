<!doctype html>
<html @php(language_attributes())>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body @php(body_class('bg-white'))>
    @php(wp_body_open())


    <div id="app">
        <a class="sr-only focus:not-sr-only" href="#main">
            {{ __('Skip to content', 'nutritiono') }}
        </a>

        {{-- Rendered with view() instead of @include so the page's variables
             (e.g. $recentPosts from the FrontPage composer) never override
             the data of the Header / Footer composers. --}}
        {!! view('layouts.navigation.header')->render() !!}

        <main id="main" class="main">
            <div class="mx-auto max-w-7xl px-6 pt-6 lg:px-8">
                <x-breadcrumbs />
            </div>
            @yield('content')
        </main>

        @hasSection('sidebar')
            <aside class="sidebar">
                @yield('sidebar')
            </aside>
        @endif

        {!! view('layouts.navigation.footer')->render() !!}
    </div>

    @php(do_action('get_footer'))
    @php(wp_footer())
</body>

</html>
