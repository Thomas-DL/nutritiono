<?php

namespace App\View\Composers;

use App\Admin\Settings;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.navigation.footer',
    ];

    /**
     * Retrieve non-empty social media links from theme settings.
     *
     * Maps each setting key to its Font Awesome Brands icon slug.
     *
     * @return array<int, array{icon: string, label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $options = get_option(Settings::OPTION_NAME, []);
        $options = is_array($options) ? $options : [];

        $networks = [
            'social_facebook'  => ['icon' => 'facebook',  'label' => 'Facebook'],
            'social_instagram' => ['icon' => 'instagram', 'label' => 'Instagram'],
            'social_tiktok'    => ['icon' => 'tiktok',    'label' => 'TikTok'],
            'social_youtube'   => ['icon' => 'youtube',   'label' => 'YouTube'],
            'social_linkedin'  => ['icon' => 'linkedin',  'label' => 'LinkedIn'],
            'social_pinterest' => ['icon' => 'pinterest', 'label' => 'Pinterest'],
            'social_x'         => ['icon' => 'x-twitter', 'label' => 'X (Twitter)'],
        ];

        $links = [];

        foreach ($networks as $key => $meta) {
            $url = $options[$key] ?? '';
            if (!empty($url)) {
                $links[] = [
                    'icon'  => $meta['icon'],
                    'label' => $meta['label'],
                    'url'   => esc_url($url),
                ];
            }
        }

        return $links;
    }
}
