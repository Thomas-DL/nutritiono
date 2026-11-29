{{--
  Generic image picker for the theme settings page (WordPress media library).
  Works with resources/js/admin.js: .js-media-select / .js-media-clear buttons,
  the hidden input #{id} and the preview <img id="{id}_preview">.

  <x-admin-image-select id="…" :name="$optionName . '[key]'" :value="$url"
      label="Choisir une image" alt="Aperçu" aspect="aspect-video" />
--}}
@props([
    'id',
    'name',
    'value' => '',
    'alt' => '',
    'label' => __('Choisir une image', 'nutritiono'),
    'aspect' => 'aspect-video',
])

<div class="media-select-field" x-data="{ hasImage: {{ ! empty($value) ? 'true' : 'false' }} }"
    @media-select-changed.window="if ($event.detail.id === '{{ $id }}') hasImage = !!$event.detail.url">
    {{-- Hidden input (always present in DOM) --}}
    <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ esc_attr($value) }}" readonly class="hidden">

    {{-- Empty state: big dashed select button --}}
    <button type="button"
        class="js-media-select flex w-[400px] cursor-pointer flex-col items-center gap-3 rounded-lg border-2 border-dashed border-gray-300 bg-transparent p-10 text-gray-400 transition-colors hover:border-primary hover:text-primary"
        data-target="{{ $id }}" x-show="!hasImage" x-cloak>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
        </svg>
        <span class="text-sm font-medium">{{ $label }}</span>
    </button>

    {{-- Filled state: preview + actions --}}
    <div x-show="hasImage" x-cloak class="space-y-3">
        <div class="{{ $aspect }} w-[400px] overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
            <img id="{{ $id }}_preview" src="{{ esc_url($value) }}" alt="{{ $alt }}"
                class="h-full w-full object-cover">
        </div>

        <div class="flex gap-2">
            <button type="button" class="wp-button-blue-style js-media-select" data-target="{{ $id }}">
                {{ __('Modifier', 'nutritiono') }}
            </button>
            <button type="button" class="wp-button-red-style js-media-clear" data-target="{{ $id }}">
                {{ __('Supprimer', 'nutritiono') }}
            </button>
        </div>
    </div>
</div>
