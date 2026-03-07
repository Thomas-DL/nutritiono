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
     * Retrieve the default post image URL.
     */
    public function defaultPostImage(): string
    {
        $options = get_option(Settings::OPTION_NAME, []);
        return is_array($options) && array_key_exists('default_post_image', $options)
            ? esc_url($options['default_post_image'])
            : '';
    }
}
