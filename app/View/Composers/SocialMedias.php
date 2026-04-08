<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class SocialMedias extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'admin.partials.social-medias',
    ];

    /**
     * The ordered list of social network definitions.
     * Values are resolved in the view from the $options array already available
     * via the parent admin.settings view context.
     *
     * @return array<int, array<string, string>>
     */
    public function socialNetworks(): array
    {
        return [
            [
                'key'         => 'social_facebook',
                'label'       => 'Facebook',
                'description' => 'Lien vers votre page Facebook',
                'placeholder' => 'https://facebook.com/...',
            ],
            [
                'key'         => 'social_instagram',
                'label'       => 'Instagram',
                'description' => 'Lien vers votre compte Instagram',
                'placeholder' => 'https://instagram.com/...',
            ],
            [
                'key'         => 'social_tiktok',
                'label'       => 'TikTok',
                'description' => 'Lien vers votre compte TikTok',
                'placeholder' => 'https://www.tiktok.com/@...',
            ],
            [
                'key'         => 'social_youtube',
                'label'       => 'YouTube',
                'description' => 'Lien vers votre chaîne YouTube',
                'placeholder' => 'https://youtube.com/...',
            ],
            [
                'key'         => 'social_linkedin',
                'label'       => 'LinkedIn',
                'description' => 'Lien vers votre profil LinkedIn',
                'placeholder' => 'https://linkedin.com/in/...',
            ],
            [
                'key'         => 'social_pinterest',
                'label'       => 'Pinterest',
                'description' => 'Lien vers votre compte Pinterest',
                'placeholder' => 'https://pinterest.com/...',
            ],
            [
                'key'         => 'social_x',
                'label'       => 'X (Twitter)',
                'description' => 'Lien vers votre compte X (Twitter)',
                'placeholder' => 'https://x.com/...',
            ],
        ];
    }
}
