@php
    $facebook = $options['social_facebook'] ?? '';
    $instagram = $options['social_instagram'] ?? '';
    $tiktok = $options['social_tiktok'] ?? '';
    $youtube = $options['social_youtube'] ?? '';
    $linkedin = $options['social_linkedin'] ?? '';
    $pinterest = $options['social_pinterest'] ?? '';
    $x = $options['social_x'] ?? '';
@endphp

<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Reseaux sociaux</h2>

    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><label for="nutritiono_social_facebook">Facebook</label></th>
            <td>
                <input id="nutritiono_social_facebook" class="regular-text" type="text"
                    name="{{ $optionName }}[social_facebook]" value="{{ esc_attr($facebook) }}"
                    placeholder="https://facebook.com/...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_instagram">Instagram</label></th>
            <td>
                <input id="nutritiono_social_instagram" class="regular-text" type="text"
                    name="{{ $optionName }}[social_instagram]" value="{{ esc_attr($instagram) }}"
                    placeholder="https://instagram.com/...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_tiktok">TikTok</label></th>
            <td>
                <input id="nutritiono_social_tiktok" class="regular-text" type="text"
                    name="{{ $optionName }}[social_tiktok]" value="{{ esc_attr($tiktok) }}"
                    placeholder="https://www.tiktok.com/@...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_youtube">YouTube</label></th>
            <td>
                <input id="nutritiono_social_youtube" class="regular-text" type="text"
                    name="{{ $optionName }}[social_youtube]" value="{{ esc_attr($youtube) }}"
                    placeholder="https://youtube.com/...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_linkedin">LinkedIn</label></th>
            <td>
                <input id="nutritiono_social_linkedin" class="regular-text" type="text"
                    name="{{ $optionName }}[social_linkedin]" value="{{ esc_attr($linkedin) }}"
                    placeholder="https://linkedin.com/in/...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_pinterest">Pinterest</label></th>
            <td>
                <input id="nutritiono_social_pinterest" class="regular-text" type="text"
                    name="{{ $optionName }}[social_pinterest]" value="{{ esc_attr($pinterest) }}"
                    placeholder="https://pinterest.com/...">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="nutritiono_social_x">X (Twitter)</label></th>
            <td>
                <input id="nutritiono_social_x" class="regular-text" type="text" name="{{ $optionName }}[social_x]"
                    value="{{ esc_attr($x) }}" placeholder="https://x.com/...">
            </td>
        </tr>
    </table>

    @php submit_button(__('Enregistrer', 'sage')); @endphp
</form>
