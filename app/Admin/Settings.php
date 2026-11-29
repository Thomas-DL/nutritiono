<?php

namespace App\Admin;

use Illuminate\Support\Facades\Vite;

class Settings
{
    public const OPTION_GROUP = 'nutritiono_theme_settings_group';
    public const OPTION_NAME = 'nutritiono_theme_settings';
    public const PAGE_SLUG = 'nutritiono-settings';

    /**
     * Register admin hooks.
     *
     * @return void
     */
    public function __construct()
    {
        add_action('admin_menu', [$this, 'registerMenu']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('admin_bar_menu', [$this, 'registerAdminBarNode'], 75);
        add_action('wp_enqueue_scripts', [$this, 'enqueueAdminBarStyle']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminBarStyle']);
    }

    /**
     * Add a shortcut to the theme settings in the WordPress admin bar
     * (front-end and back-office), for users allowed to manage options.
     */
    public function registerAdminBarNode(\WP_Admin_Bar $adminBar): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $adminBar->add_node([
            'id' => self::PAGE_SLUG,
            'title' => '<span class="ab-icon" aria-hidden="true">' . self::iconSvg() . '</span>'
                . '<span class="ab-label">' . esc_html__('Options', 'options') . '</span>',
            'href' => admin_url('admin.php?page=' . self::PAGE_SLUG),
            'meta' => [
                'title' => esc_attr__('Options du thème Nutritiono', 'nutritiono'),
            ],
        ]);
    }

    /**
     * Size the inline SVG icon of the admin bar node (desktop + mobile admin bar).
     */
    public function enqueueAdminBarStyle(): void
    {
        if (! is_admin_bar_showing() || ! current_user_can('manage_options')) {
            return;
        }

        $node = '#wpadminbar #wp-admin-bar-' . self::PAGE_SLUG;

        wp_add_inline_style('admin-bar', "
            {$node} .ab-item { display: flex; align-items: center; }
            {$node} .ab-icon svg { display: block; width: 16px; height: 16px; }
            @media screen and (max-width: 782px) {
                {$node} { display: flex; }
                {$node} > .ab-item { width: 52px; text-align: center; }
                {$node} .ab-icon { width: 100%; margin: 0; padding: 0; }
                {$node} .ab-icon svg { width: 26px; height: 26px; margin: 10px auto; }
            }
        ");
    }

    /**
     * Theme icon (monochrome, uses currentColor).
     */
    private static function iconSvg(): string
    {
        return '<svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.609387 13.4375C0.410875 12.8952 0.260006 12.3375 0.158041 11.7708H5.32409C5.34218 11.8186 5.36102 11.8661 5.3806 11.9134C5.61442 12.4779 5.94955 12.9944 6.36908 13.4375H0.609387ZM0.957876 14.2708C1.23525 14.8581 1.56883 15.4162 1.9535 15.9375H10V15C9.34339 15 8.69321 14.8707 8.08658 14.6194C7.84855 14.5208 7.61906 14.4042 7.4 14.2708H0.957876ZM2.92893 17.0711C2.83077 16.9729 2.73475 16.8728 2.64093 16.7708H10L10 18.4375H4.63263C4.01801 18.0465 3.44648 17.5886 2.92893 17.0711ZM6.25144 19.2708C7.44227 19.7523 8.71498 20 10 20V19.2708H6.25144ZM5.08868 10.9375H0.0440415C0.0147476 10.6264 4.37114e-07 10.3136 0 10C-1.06506e-08 9.75634 0.00890449 9.51313 0.0266192 9.27083H5.05345C5.01795 9.51172 5 9.75541 5 10C5 10.3154 5.02983 10.6292 5.08868 10.9375ZM5.25041 8.4375C5.28935 8.31912 5.33277 8.20206 5.3806 8.08658C5.57866 7.60842 5.84943 7.1647 6.18261 6.77083H0.535726C0.350379 7.31406 0.212331 7.8717 0.122825 8.4375H5.25041ZM7.08519 5.9375H0.862381C1.12266 5.35207 1.43812 4.79407 1.80386 4.27083H7.6269L8.08658 5.3806C7.73172 5.52759 7.39582 5.71463 7.08519 5.9375ZM7.6269 4.27083H10V5C9.34339 5 8.69321 5.12933 8.08658 5.3806L7.6269 4.27083ZM10 3.4375V1.77083H4.31838C3.82238 2.11328 3.35717 2.50069 2.92893 2.92893C2.76473 3.09313 2.60653 3.26277 2.45456 3.4375H7.28172H10ZM10 0.937501H5.77258C5.90468 0.875879 6.03824 0.817095 6.17317 0.761205C7.38642 0.258657 8.68678 5.74025e-08 10 0V0.937501Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M10 2.39587V1.77087H15.6816C15.9628 1.96501 16.2341 2.17359 16.4944 2.39587H10ZM10 4.47921L10 5.00004C10.3419 5.00004 10.6821 5.03511 11.0153 5.10421H18.7196C18.6 4.8912 18.4727 4.68273 18.3379 4.47921H10ZM14.4961 7.81254C14.3905 7.5955 14.2694 7.38664 14.134 7.18754H19.5963C19.6569 7.39417 19.7107 7.60262 19.7578 7.81254H14.4961ZM14.9989 9.89587C14.9996 9.93057 15 9.9653 15 10C15 10.1743 14.9909 10.3482 14.9728 10.5209H19.9864C19.9955 10.3476 20 10.1739 20 10C20 9.96531 19.9998 9.93059 19.9995 9.89587H14.9989ZM13.8174 13.2292C13.9837 13.0326 14.1344 12.8237 14.2683 12.6042H19.655C19.5983 12.8144 19.5347 13.0228 19.4643 13.2292H13.8174ZM10 15.3125H12.2005H18.4722C18.3382 15.5261 18.1962 15.7346 18.0465 15.9375H10V15.3125ZM10 18.0209H15.9721C15.6685 18.247 15.3522 18.4556 15.0249 18.6459H10V18.0209Z" fill="currentColor"/></svg>';
    }

    /**
     * Register the custom admin menu entry.
     *
     * @return void
     */
    public function registerMenu()
    {
        add_menu_page(
            __('Nutritiono', 'nutritiono'),
            __('Nutritiono', 'nutritiono'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'renderPage'],
            'data:image/svg+xml;base64,' . base64_encode(self::iconSvg()),
            59
        );
    }

    /**
     * Register settings stored in wp_options.
     *
     * @return void
     */
    public function registerSettings()
    {
        register_setting(
            self::OPTION_GROUP,
            self::OPTION_NAME,
            [
                'type' => 'array',
                'default' => [],
                'sanitize_callback' => [$this, 'sanitizeOptions'],
            ]
        );
    }

    /**
     * Sanitize settings before saving them.
     *
     * @param mixed $options
     * @return array<string, string|int>
     */
    public function sanitizeOptions($options)
    {
        $options = is_array($options) ? $options : [];
        $current = get_option(self::OPTION_NAME, []);
        $current = is_array($current) ? $current : [];

        $sanitized = array_merge(
            $this->sanitizeStaticOptions($options, $current),
            $this->sanitizeCategoryOptions($options, $current)
        );

        return $sanitized;
    }

    /**
     * Sanitize all static (non-dynamic) option fields.
     *
     * @param array<string, mixed> $options
     * @param array<string, mixed> $current
     * @return array<string, string|int>
     */
    private function sanitizeStaticOptions(array $options, array $current): array
    {
        $urls = [
            'main_logo', 'mobile_logo', 'default_post_image', 'not_found_background',
            'social_facebook', 'social_instagram', 'social_tiktok',
            'social_youtube', 'social_linkedin', 'social_pinterest', 'social_x',
            'social_discord',
        ];

        $sanitized = [];

        foreach ($urls as $key) {
            $sanitized[$key] = array_key_exists($key, $options)
                ? esc_url_raw($options[$key])
                : ($current[$key] ?? '');
        }

        $sanitized['featured_post_1'] = array_key_exists('featured_post_1', $options)
            ? absint($options['featured_post_1'])
            : ($current['featured_post_1'] ?? 0);

        $sanitized['blog_page_title'] = array_key_exists('blog_page_title', $options)
            ? sanitize_text_field($options['blog_page_title'])
            : ($current['blog_page_title'] ?? '');

        $sanitized['blog_page_description'] = array_key_exists('blog_page_description', $options)
            ? sanitize_textarea_field($options['blog_page_description'])
            : ($current['blog_page_description'] ?? '');

        return $sanitized;
    }

    /**
     * Sanitize per-category option fields (dynamic keys based on existing categories).
     *
     * @param array<string, mixed> $options
     * @param array<string, mixed> $current
     * @return array<string, string|int>
     */
    private function sanitizeCategoryOptions(array $options, array $current): array
    {
        $sanitized = [];

        foreach (get_categories(['hide_empty' => false]) as $cat) {
            $id = $cat->term_id;

            $titleKey = "category_{$id}_title";
            $sanitized[$titleKey] = array_key_exists($titleKey, $options)
                ? sanitize_text_field($options[$titleKey])
                : ($current[$titleKey] ?? '');

            $descKey = "category_{$id}_description";
            $sanitized[$descKey] = array_key_exists($descKey, $options)
                ? sanitize_textarea_field($options[$descKey])
                : ($current[$descKey] ?? '');

            $fp1Key = "category_{$id}_featured_post_1";
            $sanitized[$fp1Key] = array_key_exists($fp1Key, $options)
                ? absint($options[$fp1Key])
                : ($current[$fp1Key] ?? 0);

            $fp2Key = "category_{$id}_featured_post_2";
            $sanitized[$fp2Key] = array_key_exists($fp2Key, $options)
                ? absint($options[$fp2Key])
                : ($current[$fp2Key] ?? 0);
        }

        return $sanitized;
    }

    /**
     * Enqueue assets needed by the settings page.
     *
     * @param string $hook
     * @return void
     */
    public function enqueueAssets($hook)
    {
        if ($hook !== 'toplevel_page_'.self::PAGE_SLUG) {
            return;
        }

        wp_enqueue_media();

        // Theme admin assets (Tailwind + Alpine) are scoped to this page only,
        // so they never interfere with the rest of wp-admin or other plugins.
        wp_enqueue_style('nutritiono-admin', Vite::asset('resources/css/admin.css'), [], null);

        echo Vite::withEntryPoints([
            'resources/js/admin.js',
        ])->toHtml();
    }

    /**
     * Render the menu page content.
     *
     * @return void
     */
    public function renderPage()
    {
        /**
         * Render en blade template for the settings page.
         */

        echo view('admin.settings', [
            'options' => get_option(self::OPTION_NAME, []),
            'optionName' => self::OPTION_NAME,
            'optionGroup' => self::OPTION_GROUP,
        ])->render();

    }
}
