@php
    $mainLogo = $options['main_logo'] ?? '';
    $mobileLogo = $options['mobile_logo'] ?? '';
    $defaultPostImage = $options['default_post_image'] ?? '';
    $primaryColor = $options['primary_color'] ?? '';
    $secondaryColor = $options['secondary_color'] ?? '';
@endphp

<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Identite</h2>

    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="nutritiono_main_logo">Logo principal</label>
            </th>
            <td>
                <input id="nutritiono_main_logo" class="regular-text" type="text" name="{{ $optionName }}[main_logo]"
                    value="{{ esc_attr($mainLogo) }}" readonly>
                <button type="button" class="button js-media-select" data-target="nutritiono_main_logo">Choisir</button>
                <button type="button" class="button-link-delete js-media-clear"
                    data-target="nutritiono_main_logo">Retirer</button>
                <div style="margin-top: 8px;">
                    <img id="nutritiono_main_logo_preview" src="{{ esc_url($mainLogo) }}" alt="" style="max-width: 120px;">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="nutritiono_mobile_logo">Logo mobile</label>
            </th>
            <td>
                <input id="nutritiono_mobile_logo" class="regular-text" type="text"
                    name="{{ $optionName }}[mobile_logo]" value="{{ esc_attr($mobileLogo) }}" readonly>
                <button type="button" class="button js-media-select"
                    data-target="nutritiono_mobile_logo">Choisir</button>
                <button type="button" class="button-link-delete js-media-clear"
                    data-target="nutritiono_mobile_logo">Retirer</button>
                <div style="margin-top: 8px;">
                    <img id="nutritiono_mobile_logo_preview" src="{{ esc_url($mobileLogo) }}" alt=""
                        style="max-width: 120px;">
                </div>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="nutritiono_primary_color">Couleur primaire du theme</label>
            </th>
            <td>
                <input id="nutritiono_primary_color" type="color" name="{{ $optionName }}[primary_color]"
                    value="{{ esc_attr($primaryColor ?: '#000000') }}">
                <p class="description">Valeur actuelle : {{ $primaryColor ?: '#000000' }}</p>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="nutritiono_secondary_color">Couleur secondaire</label>
            </th>
            <td>
                <input id="nutritiono_secondary_color" type="color" name="{{ $optionName }}[secondary_color]"
                    value="{{ esc_attr($secondaryColor ?: '#ffffff') }}">
                <p class="description">Valeur actuelle : {{ $secondaryColor ?: '#ffffff' }}</p>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="nutritiono_default_post_image">Image par defaut des articles</label>
            </th>
            <td>
                <input id="nutritiono_default_post_image" class="regular-text" type="text"
                    name="{{ $optionName }}[default_post_image]" value="{{ esc_attr($defaultPostImage) }}" readonly>
                <button type="button" class="button js-media-select"
                    data-target="nutritiono_default_post_image">Choisir</button>
                <button type="button" class="button-link-delete js-media-clear"
                    data-target="nutritiono_default_post_image">Retirer</button>
                <div style="margin-top: 8px;">
                    <img id="nutritiono_default_post_image_preview" src="{{ esc_url($defaultPostImage) }}" alt=""
                        style="max-width: 120px;">
                </div>
            </td>
        </tr>
    </table>

    @php submit_button(__('Enregistrer', 'sage')); @endphp
</form>

<script>
    (() => {
        const setMediaField = (targetId, url) => {
            const input = document.getElementById(targetId);
            const preview = document.getElementById(`${targetId}_preview`);

            if (!input || !preview) {
                return;
            }

            input.value = url || '';
            preview.src = url || '';
        };

        document.querySelectorAll('.js-media-select').forEach((button) => {
            button.addEventListener('click', () => {
                const targetId = button.dataset.target;
                const frame = wp.media({
                    title: 'Choisir une image',
                    button: {
                        text: 'Utiliser cette image',
                    },
                    library: {
                        type: 'image',
                    },
                    multiple: false,
                });

                frame.on('select', () => {
                    const attachment = frame.state().get('selection').first().toJSON();
                    setMediaField(targetId, attachment.url || '');
                });

                frame.open();
            });
        });

        document.querySelectorAll('.js-media-clear').forEach((button) => {
            button.addEventListener('click', () => {
                const targetId = button.dataset.target;
                setMediaField(targetId, '');
            });
        });
    })();
</script>
