<?php

namespace App\View\Concerns;

/**
 * Social media links from the theme settings (« Réseaux sociaux » tab).
 * Shared by the Footer and About composers.
 */
trait HasSocialLinks
{
    use HasThemeOptions;

    /**
     * Setting key => Font Awesome Brands icon slug + label.
     *
     * @var array<string, array{icon: string, label: string}>
     */
    protected static array $socialNetworks = [
        'social_facebook'  => ['icon' => 'facebook',   'label' => 'Facebook'],
        'social_instagram' => ['icon' => 'instagram',  'label' => 'Instagram'],
        'social_tiktok'    => ['icon' => 'tiktok',     'label' => 'TikTok'],
        'social_youtube'   => ['icon' => 'youtube',    'label' => 'YouTube'],
        'social_linkedin'  => ['icon' => 'linkedin',   'label' => 'LinkedIn'],
        'social_pinterest' => ['icon' => 'pinterest',  'label' => 'Pinterest'],
        'social_x'         => ['icon' => 'x-twitter',  'label' => 'X (Twitter)'],
        'social_discord'   => ['icon' => 'discord',    'label' => 'Discord'],
    ];

    /**
     * Retrieve non-empty social media links from theme settings.
     *
     * @return array<int, array{icon: string, label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $links = [];

        foreach (static::$socialNetworks as $key => $meta) {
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
