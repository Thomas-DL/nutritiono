<form action="{{ esc_url(admin_url('options.php')) }}" method="post">
    @php settings_fields($optionGroup); @endphp

    <h2>Réseaux sociaux</h2>

    @php
        $socialNetworks = [
            ['key' => 'social_facebook',  'label' => 'Facebook',      'description' => 'Lien vers votre page Facebook',       'placeholder' => 'https://facebook.com/...'],
            ['key' => 'social_instagram', 'label' => 'Instagram',     'description' => 'Lien vers votre compte Instagram',     'placeholder' => 'https://instagram.com/...'],
            ['key' => 'social_tiktok',    'label' => 'TikTok',        'description' => 'Lien vers votre compte TikTok',        'placeholder' => 'https://www.tiktok.com/@...'],
            ['key' => 'social_youtube',   'label' => 'YouTube',       'description' => 'Lien vers votre chaîne YouTube',       'placeholder' => 'https://youtube.com/...'],
            ['key' => 'social_linkedin',  'label' => 'LinkedIn',      'description' => 'Lien vers votre profil LinkedIn',      'placeholder' => 'https://linkedin.com/in/...'],
            ['key' => 'social_pinterest', 'label' => 'Pinterest',     'description' => 'Lien vers votre compte Pinterest',     'placeholder' => 'https://pinterest.com/...'],
            ['key' => 'social_x',         'label' => 'X (Twitter)',   'description' => 'Lien vers votre compte X (Twitter)',   'placeholder' => 'https://x.com/...'],
            ['key' => 'social_discord',   'label' => 'Discord',       'description' => 'Lien d’invitation vers votre serveur Discord', 'placeholder' => 'https://discord.gg/...'],
        ];
    @endphp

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
