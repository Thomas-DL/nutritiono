<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Identité</h2>

    <table class="form-table" role="presentation">
        <tr class="form-field">
            <th scope="row">
                <label for="nutritiono_main_logo">Logo desktop</label>
            </th>
            <td>
                <x-header-logo-media-select id="nutritiono_main_logo" name="{{ $optionName }}[main_logo]"
                    value="{{ $mainLogo }}" alt="Aperçu du logo principal" />
                <p class="description">Image affichée sur les appareils desktop.</p>
            </td>
        </tr>
        <tr class="form-field">
            <th scope="row">
                <label for="nutritiono_mobile_logo">Logo mobile</label>
            </th>
            <td>
                <x-header-logo-media-select id="nutritiono_mobile_logo" name="{{ $optionName }}[mobile_logo]"
                    value="{{ $mobileLogo }}" alt="Aperçu du logo mobile" />
                <p class="description">Image affichée sur les appareils mobiles.</p>
            </td>
        </tr>
    </table>

    @php submit_button(__('Enregistrer', 'nutritiono')); @endphp
</form>
