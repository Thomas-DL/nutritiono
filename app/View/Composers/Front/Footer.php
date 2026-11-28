<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    use HasThemeOptions;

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
        $networks = [
            'social_facebook'  => ['icon' => 'facebook',   'label' => 'Facebook'],
            'social_instagram' => ['icon' => 'instagram',  'label' => 'Instagram'],
            'social_tiktok'    => ['icon' => 'tiktok',     'label' => 'TikTok'],
            'social_youtube'   => ['icon' => 'youtube',    'label' => 'YouTube'],
            'social_linkedin'  => ['icon' => 'linkedin',   'label' => 'LinkedIn'],
            'social_pinterest' => ['icon' => 'pinterest',  'label' => 'Pinterest'],
            'social_x'         => ['icon' => 'x-twitter',  'label' => 'X (Twitter)'],
        ];

        $links = [];

        foreach ($networks as $key => $meta) {
            $url = $this->option($key);
            if (! empty($url)) {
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
