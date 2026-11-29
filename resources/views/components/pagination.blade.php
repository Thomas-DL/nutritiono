@props(['around' => 1])

@php($pagination = \App\Support\Pagination::fromQuery(null, (int) $around))

@if ($pagination['total'] > 1)
    <nav {{ $attributes->merge(['class' => 'flex items-center justify-center gap-2']) }}
        aria-label="{{ __('Pagination des articles', 'nutritiono') }}">

        {{-- Précédent --}}
        @if ($pagination['prev'])
            <a href="{{ esc_url($pagination['prev']) }}" rel="prev"
                class="inline-flex size-10 items-center justify-center rounded-full border border-black/10 text-black/60 transition-colors hover:border-primary hover:text-primary">
                <x-heroicon-m-chevron-left class="size-5" />
                <span class="sr-only">{{ __('Page précédente', 'nutritiono') }}</span>
            </a>
        @else
            <span aria-hidden="true"
                class="inline-flex size-10 items-center justify-center rounded-full border border-black/5 text-black/20">
                <x-heroicon-m-chevron-left class="size-5" />
            </span>
        @endif

        {{-- Numéros --}}
        <ol role="list" class="flex items-center gap-1">
            @foreach ($pagination['items'] as $item)
                <li>
                    @if ($item['type'] === 'dots')
                        <span class="inline-flex size-10 items-center justify-center text-sm text-black/40">…</span>
                    @elseif ($item['current'])
                        <span aria-current="page"
                            class="inline-flex size-10 items-center justify-center rounded-full bg-primary text-sm font-semibold text-white tabular-nums">
                            {{ $item['number'] }}
                        </span>
                    @else
                        <a href="{{ esc_url($item['url']) }}"
                            class="inline-flex size-10 items-center justify-center rounded-full text-sm font-medium text-black/70 tabular-nums transition-colors hover:bg-primary/10 hover:text-primary">
                            <span class="sr-only">{{ __('Page', 'nutritiono') }}</span>
                            {{ $item['number'] }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>

        {{-- Suivant --}}
        @if ($pagination['next'])
            <a href="{{ esc_url($pagination['next']) }}" rel="next"
                class="inline-flex size-10 items-center justify-center rounded-full border border-black/10 text-black/60 transition-colors hover:border-primary hover:text-primary">
                <span class="sr-only">{{ __('Page suivante', 'nutritiono') }}</span>
                <x-heroicon-m-chevron-right class="size-5" />
            </a>
        @else
            <span aria-hidden="true"
                class="inline-flex size-10 items-center justify-center rounded-full border border-black/5 text-black/20">
                <x-heroicon-m-chevron-right class="size-5" />
            </span>
        @endif
    </nav>
@endif
