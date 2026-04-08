<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Réseaux sociaux</h2>

    <table class="form-table" role="presentation">
        @foreach ($socialNetworks as $network)
            <x-admin-text-input
                :id="'nutritiono_' . $network['key']"
                :name="$optionName . '[' . $network['key'] . ']'"
                :value="$options[$network['key']] ?? ''"
                :label="$network['label']"
                :description="$network['description']"
                :placeholder="$network['placeholder']"
            />
        @endforeach
    </table>

    @php submit_button(__('Enregistrer', 'nutritiono')); @endphp
</form>
