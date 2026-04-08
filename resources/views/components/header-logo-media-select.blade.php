@props(['id', 'name', 'value' => '', 'alt' => ''])

<div class="media-select-field" x-data="{ hasLogo: {{ !empty($value) ? 'true' : 'false' }} }"
    @media-select-changed.window="if ($event.detail.id === '{{ $id }}') hasLogo = !!$event.detail.url">
    {{-- Hidden input (always present in DOM) --}}
    <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ esc_attr($value) }}" readonly
        class="hidden">

    {{-- Empty state: big dashed select button --}}
    <button type="button"
        class="js-media-select w-[400px] border-2 border-dashed border-gray-300 rounded-lg p-10 flex flex-col items-center gap-3 text-gray-400 hover:border-primary hover:text-primary transition-colors cursor-pointer bg-transparent"
        data-target="{{ $id }}" x-show="!hasLogo" x-cloak>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
        </svg>
        <span class="text-sm font-medium">Choisir le logo de l'entête</span>
    </button>

    {{-- Filled state: header preview + actions --}}
    <div x-show="hasLogo" x-cloak class="space-y-3">

        {{-- Header preview --}}
        <div class="relative w-full rounded border border-gray-300 overflow-hidden"
            style="height: 80px; max-width: 400px;">

            {{-- Overlay blanc semi-transparent pour rappeler le fond du vrai header --}}
            <div class="absolute inset-0 bg-white"></div>

            {{-- Simulation de l'entête --}}
            <div class="relative z-10 flex items-center justify-between h-full px-6">

                {{-- Heure digitale --}}
                <span class="text-xs font-medium tabular-nums text-black/70 select-none">14:30</span>

                {{-- Logo centré --}}
                <img id="{{ $id }}_logo_preview" src="{{ esc_url($value) }}" alt="{{ $alt }}"
                    class="h-7 w-auto max-w-36 object-contain">

                {{-- Icônes loupe + burger --}}
                <div class="flex gap-1.5">
                    <div class="w-7 h-7 rounded bg-black/5 flex items-center justify-center">
                        <x-heroicon-o-magnifying-glass class="w-4 h-4 text-black/75" />
                    </div>
                    <div class="w-7 h-7 rounded bg-black/5 flex items-center justify-center">
                        <x-heroicon-o-equals class="w-4 h-4 text-black/75" />
                    </div>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-2">
            <button type="button" class="wp-button-blue-style js-media-select"
                data-target="{{ $id }}">Modifier</button>
            <button type="button" class="wp-button-red-style js-media-clear"
                data-target="{{ $id }}">Supprimer</button>
        </div>

    </div>
</div>
