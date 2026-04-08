<?php

namespace App\View\Composers;

use App\Admin\Settings;
use Roots\Acorn\View\Composer;

class Header extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.navigation.header',
    ];

    /**
     * Retrieve all post categories.
     *
     * @return \WP_Term[]
     */
    public function categories(): array
    {
        return get_categories();
    }

    /**
     * Retrieve the most recent posts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recentPosts(): array
    {
        return array_map(
            fn(\WP_Post $post) => $post->to_array(),
            get_posts([
                'numberposts' => 2,
                'orderby'     => 'date',
                'order'       => 'DESC',
                'post_type'   => 'post',
                'post_status' => 'publish',
            ])
        );
    }

    /**
     * Retrieve featured posts from theme settings.
     *
     * @return array<int, array<string, mixed>>
     */
    public function featuredPosts(): array
    {
        $options = get_option(Settings::OPTION_NAME, []);
        $ids = [];

        if (is_array($options)) {
            if (!empty($options['featured_post_1'])) {
                $ids[] = absint($options['featured_post_1']);
            }
            if (!empty($options['featured_post_2'])) {
                $ids[] = absint($options['featured_post_2']);
            }
        }

        if (empty($ids)) {
            return [];
        }

        return array_map(
            fn(\WP_Post $post) => $post->to_array(),
            get_posts([
                'post__in'    => $ids,
                'post_type'   => 'post',
                'post_status' => 'publish',
                'orderby'     => 'post__in',
            ])
        );
    }
}
