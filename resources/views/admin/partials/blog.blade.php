<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    {{-- ===================== Page Blog ===================== --}}
    <h2>{{ __('Page Blog', 'nutritiono') }}</h2>
    <table class="form-table" role="presentation">
        <x-admin-text-input id="blog_page_title" :name="$optionName . '[blog_page_title]'" :value="$blogPageTitle()" :label="__('Titre', 'nutritiono')" :placeholder="__('Les derniers articles', 'nutritiono')"
            :description="__('Titre affiché en en-tête de la page blog.', 'nutritiono')" />
        <x-admin-textarea id="blog_page_description" :name="$optionName . '[blog_page_description]'" :value="$blogPageDescription()" :label="__('Description', 'nutritiono')"
            :placeholder="__('Retrouvez tous nos articles sur la nutrition et le bien-être…', 'nutritiono')" :description="__('Description affichée sous le titre de la page blog.', 'nutritiono')" />
    </table>

    {{-- ===================== Articles ===================== --}}
    <h2>{{ __('Articles', 'nutritiono') }}</h2>
    <table class="form-table" role="presentation">
        <tr class="form-field">
            <th scope="row">
                <label>{{ __('Articles à la une', 'nutritiono') }}</label>
                <p class="description">
                    {{ __('Sélectionnez jusqu\'à 2 articles à mettre en avant sur la page d\'accueil.', 'nutritiono') }}
                </p>
            </th>
            <td>
                <x-post-picker :posts="$availablePosts()" :selected="$featuredPostIds()" :name="$optionName" />
            </td>
        </tr>
        <tr class="form-field">
            <th scope="row">
                <label for="nutritiono_default_post_image">
                    {{ __('Image par défaut', 'nutritiono') }}
                </label>
                <p class="description">
                    {{ __('Affichée lorsqu\'aucune image de une n\'est spécifiée.', 'nutritiono') }}
                </p>
            </th>
            <td>
                <x-default-post-thumbnail-media-select id="nutritiono_default_post_image"
                    name="{{ $optionName }}[default_post_image]" value="{{ $defaultPostImageUrl }}"
                    alt="Aperçu de l'image par défaut" />
            </td>
        </tr>
    </table>

    {{-- ===================== Catégories ===================== --}}

    @php $allCatSettings = $categorySettings(); @endphp

    @forelse ($categories() as $category)
        @php $catSettings = $allCatSettings[$category->term_id] ?? []; @endphp

        <h3 class="title">{{ $category->name }}</h3>
        <table class="form-table" role="presentation">
            <x-admin-text-input :id="'category_' . $category->term_id . '_title'" :name="$optionName . '[category_' . $category->term_id . '_title]'" :value="$catSettings['title'] ?? ''" :label="__('Titre', 'nutritiono')"
                :placeholder="$category->name" :description="__('Titre affiché en en-tête de la page archive.', 'nutritiono')" />
            <x-admin-textarea :id="'category_' . $category->term_id . '_description'" :name="$optionName . '[category_' . $category->term_id . '_description]'" :value="$catSettings['description'] ?? ''" :label="__('Description', 'nutritiono')"
                :description="__('Description affichée sous le titre de la page archive.', 'nutritiono')" />
            <tr class="form-field">
                <th scope="row">
                    <label>{{ __('Articles à la une', 'nutritiono') }}</label>
                    <p class="description">
                        {{ __('Sélectionnez jusqu\'à 2 articles à mettre en avant dans cette catégorie.', 'nutritiono') }}
                    </p>
                </th>
                <td>
                    <x-post-picker :posts="$availablePosts()" :selected="array_values(
                        array_filter([$catSettings['featured_1'] ?? 0, $catSettings['featured_2'] ?? 0]),
                    )" :name="$optionName" :field-prefix="'category_' . $category->term_id . '_featured_post_'" />
                </td>
            </tr>
            <hr>
        </table>
    @empty
        <p class="description">{{ __('Aucune catégorie trouvée.', 'nutritiono') }}</p>
    @endforelse

    @php submit_button(__('Enregistrer', 'nutritiono')); @endphp
</form>
