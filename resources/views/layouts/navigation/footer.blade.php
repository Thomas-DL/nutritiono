<footer class="bg-white">
    <div class="mx-auto max-w-7xl px-6 pt-16 pb-8 sm:pt-24 lg:px-8 lg:pt-32">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
            <div class="space-y-8">
                {{-- Logo --}}
                <div class="max-w-52">
                    <a href="{{ home_url('/') }}">{!! $mainLogoSvg !!}</a>
                </div>
                {{-- Site description --}}
                <p class="text-sm/6 text-balance text-black/60 ">
                    {{ get_bloginfo('description') }}
                </p>
                {{-- Social links --}}
                @if (count($socialLinks()) > 0)
                    <div class="flex gap-x-6">
                        @foreach ($socialLinks() as $link)
                            <a href="{{ $link['url'] }}" class="text-black/60 hover:text-black/80" target="_blank"
                                rel="noopener noreferrer">
                                <span class="sr-only">{{ $link['label'] }}</span>
                                <x-dynamic-component :component="'fab-' . $link['icon']" class="h-6 w-6" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-sm/6 font-semibold text-gray-900 ">Catégories</h3>
                        @if (has_nav_menu('footer_navigation_column_1'))
                            <nav class="mt-6 text-sm/6" aria-label="Footer Navigation Column 1">
                                {!! wp_nav_menu([
                                    'theme_location' => 'footer_navigation_column_1',
                                    'menu_class' => 'space-y-4',
                                    'container' => false,
                                    'items_wrap' => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                                    'link_class' => 'text-gray-600 hover:text-gray-900 transition-colors aria-[current=page]:text-gray-900',
                                    'fallback_cb' => false,
                                    'echo' => false,
                                ]) !!}
                            </nav>
                        @endif
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm/6 font-semibold text-gray-900 ">Outils</h3>
                        @if (has_nav_menu('footer_navigation_column_2'))
                            <nav class="mt-6 text-sm/6" aria-label="Footer Navigation Column 2">
                                {!! wp_nav_menu([
                                    'theme_location' => 'footer_navigation_column_2',
                                    'menu_class' => 'space-y-4',
                                    'container' => false,
                                    'items_wrap' => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                                    'link_class' => 'text-gray-600 hover:text-gray-900 transition-colors aria-[current=page]:text-gray-900',
                                    'fallback_cb' => false,
                                    'echo' => false,
                                ]) !!}
                            </nav>
                        @endif
                    </div>
                </div>
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-sm/6 font-semibold text-gray-900 ">Pages</h3>
                        @if (has_nav_menu('footer_navigation_column_3'))
                            <nav class="mt-6 text-sm/6" aria-label="Footer Navigation Column 3">
                                {!! wp_nav_menu([
                                    'theme_location' => 'footer_navigation_column_3',
                                    'menu_class' => 'space-y-4',
                                    'container' => false,
                                    'items_wrap' => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                                    'link_class' => 'text-gray-600 hover:text-gray-900 transition-colors aria-[current=page]:text-gray-900',
                                    'fallback_cb' => false,
                                    'echo' => false,
                                ]) !!}
                            </nav>
                        @endif
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm/6 font-semibold text-gray-900 ">Legal</h3>
                        @if (has_nav_menu('footer_navigation_column_4'))
                            <nav class="mt-6 text-sm/6" aria-label="Footer Navigation Column 4">
                                {!! wp_nav_menu([
                                    'theme_location' => 'footer_navigation_column_4',
                                    'menu_class' => 'space-y-4',
                                    'container' => false,
                                    'items_wrap' => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                                    'link_class' => 'text-gray-600 hover:text-gray-900 transition-colors aria-[current=page]:text-gray-900',
                                    'fallback_cb' => false,
                                    'echo' => false,
                                ]) !!}
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-16 border-t border-gray-900/10 pt-8 sm:mt-20 lg:mt-24">
            <p class="text-sm/6 text-gray-600 ">
                &copy; @php echo date('Y'); @endphp Nutritiono, le blog de nutrition sans complication</p>
        </div>
    </div>
</footer>
