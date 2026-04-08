@props(['id', 'name', 'value' => '', 'alt' => ''])

<div class="media-select-field" x-data="{ hasImage: {{ !empty($value) ? 'true' : 'false' }} }"
    @media-select-changed.window="if ($event.detail.id === '{{ $id }}') hasImage = !!$event.detail.url">
    {{-- Hidden input (always present in DOM) --}}
    <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ esc_attr($value) }}" readonly
        class="hidden">

    {{-- Empty state: big dashed select button --}}
    <button type="button"
        class="js-media-select w-[400px] border-2 border-dashed border-gray-300 rounded-lg p-10 flex flex-col items-center gap-3 text-gray-400 hover:border-primary hover:text-primary transition-colors cursor-pointer bg-transparent"
        data-target="{{ $id }}" x-show="!hasImage" x-cloak>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
        </svg>
        <span class="text-sm font-medium">Choisir l'image par défaut</span>
    </button>

    {{-- Filled state: grid preview + actions --}}
    <div x-show="hasImage" x-cloak class="space-y-3">

        {{-- Grid preview --}}
        <div class="relative w-[400px] rounded-lg overflow-hidden border border-gray-200 bg-gray-50"
            style="height: 185px;">

            {{-- Grid de cartes décalée vers le haut/gauche --}}
            <div class="absolute grid grid-cols-3 gap-3 -left-6 -top-5" style="width: 520px;">

                {{-- Carte 1 — placeholder --}}
                <div class="rounded-md bg-white shadow-sm overflow-hidden">
                    <div class="h-[90px] bg-gray-200"></div>
                    <div class="p-2 space-y-1.5">
                        <div class="h-1.5 rounded-full bg-gray-200 w-4/5"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-3/5"></div>
                    </div>
                </div>

                {{-- Carte 2 — image sélectionnée (mise en avant) --}}
                <div class="rounded-md overflow-hidden shadow-lg ring-2 ring-primary">
                    <div class="h-[90px] overflow-hidden">
                        {!! wp_get_attachment_image($defaultThumbnailID(), 'thumbnail', false, [
                            'alt' => $alt,
                            'id' => $id . '_preview',
                            'class' => 'w-full h-full object-cover',
                        ]) !!}
                    </div>
                    <div class="p-2 space-y-1.5 bg-white">
                        <div class="h-1.5 rounded-full bg-gray-200 w-4/5"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-3/5"></div>
                    </div>
                </div>

                {{-- Carte 3 — placeholder --}}
                <div class="rounded-md bg-white shadow-sm overflow-hidden">
                    <div class="h-[90px] bg-gray-200"></div>
                    <div class="p-2 space-y-1.5">
                        <div class="h-1.5 rounded-full bg-gray-200 w-3/4"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-1/2"></div>
                    </div>
                </div>

                {{-- Carte 4 — placeholder --}}
                <div class="rounded-md bg-white shadow-sm overflow-hidden">
                    <div class="h-[90px] bg-gray-200"></div>
                    <div class="p-2 space-y-1.5">
                        <div class="h-1.5 rounded-full bg-gray-200 w-3/5"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-2/5"></div>
                    </div>
                </div>

                {{-- Carte 5 — placeholder --}}
                <div class="rounded-md bg-white shadow-sm overflow-hidden">
                    <div class="h-[90px] bg-gray-200"></div>
                    <div class="p-2 space-y-1.5">
                        <div class="h-1.5 rounded-full bg-gray-200 w-4/5"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-3/5"></div>
                    </div>
                </div>

                {{-- Carte 6 — placeholder --}}
                <div class="rounded-md bg-white shadow-sm overflow-hidden">
                    <div class="h-[90px] bg-gray-200"></div>
                    <div class="p-2 space-y-1.5">
                        <div class="h-1.5 rounded-full bg-gray-200 w-1/2"></div>
                        <div class="h-1.5 rounded-full bg-gray-100 w-1/3"></div>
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
