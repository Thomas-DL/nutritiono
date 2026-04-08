<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Blog</h2>

    <table class="form-table" role="presentation">
        <tr class="form-field">
            <th scope="row">
                <label>Articles mis en avant</label>
            </th>
            <td>
                <x-post-picker :posts="$availablePosts()" :selected="$featuredPostIds()" :name="$optionName" />
                <p class="description">Sélectionnez jusqu'à 2 articles à mettre en avant sur la page d'accueil.</p>
            </td>
        </tr>

        <tr class="form-field">
            <th scope="row">
                <label for="nutritiono_default_post_image">Image par défaut des articles</label>
            </th>
            <td>
                <x-default-post-thumbnail-media-select id="nutritiono_default_post_image"
                    name="{{ $optionName }}[default_post_image]" value="{{ $defaultPostImageUrl }}"
                    alt="Aperçu de l'image par défaut" />
                <p class="description">Image affichée lorsqu'aucune image de une n'est spécifiée.</p>
            </td>
        </tr>
    </table>

    @php submit_button(__('Enregistrer', 'nutritiono')); @endphp
</form>
