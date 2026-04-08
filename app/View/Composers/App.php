<?php

namespace App\View\Composers;

use App\Admin\Settings;
use Roots\Acorn\View\Composer;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Retrieve the site name.
     */
    public function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    /**
     * Retrieve the site desktop logo URL.
     */
    public function mainLogo(): string
    {
        $options = get_option(Settings::OPTION_NAME, []);
        return is_array($options) && array_key_exists('main_logo', $options)
            ? esc_url($options['main_logo'])
            : '';
    }

    /**
     * Retrieve the site mobile logo URL.
     */
    public function mobileLogo(): string
    {
        $options = get_option(Settings::OPTION_NAME, []);
        return is_array($options) && array_key_exists('mobile_logo', $options)
            ? esc_url($options['mobile_logo'])
            : '';
    }

    /**
     * Retrieve the default post thumbnail URL.
     */
    public function defaultPostImageUrl(): string
    {
        $options = get_option(Settings::OPTION_NAME, []);
        return is_array($options) && !empty($options['default_post_image'])
            ? esc_url($options['default_post_image'])
            : '';
    }

    /**
     * Retrieve the default post thumbnail ID.
     */
    public function defaultThumbnailID(): int
    {
        $options = get_option(Settings::OPTION_NAME, []);
        $attachment_id = attachment_url_to_postid($options['default_post_image'] ?? '');
        return intval($attachment_id ?: 0);
    }

    /**
     * Retrieve the main logo as an inline SVG string.
     */
    public function mainLogoSvg(): string
    {
        return $this->getSvgContent($this->mainLogo());
    }

    /**
     * Retrieve the mobile logo as an inline SVG string.
     */
    public function mobileLogoSvg(): string
    {
        return $this->getSvgContent($this->mobileLogo());
    }

    /**
     * Load and process an SVG file from a WordPress attachment URL.
     */
    private function getSvgContent(string $url): string
    {
        if (empty($url)) {
            return '';
        }

        $attachmentId = attachment_url_to_postid($url);
        if (! $attachmentId) {
            return '';
        }

        $filePath = get_attached_file($attachmentId);
        if (! $filePath || ! file_exists($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'svg') {
            return '';
        }

        $svg = file_get_contents($filePath);
        if ($svg === false) {
            return '';
        }

        return preg_replace('/<svg\b([^>]*)>/', '<svg$1 class="w-full h-auto">', $svg, 1) ?: '';
    }

}
