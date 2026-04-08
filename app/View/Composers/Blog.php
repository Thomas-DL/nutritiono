<?php

namespace App\View\Composers;

use App\Admin\Settings;
use Roots\Acorn\View\Composer;

class Blog extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'admin.partials.blog',
    ];

    /**
     * Retrieve the 20 most recent published posts for the picker.
     *
     * @return \WP_Post[]
     */
    public function availablePosts(): array
    {
        return get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 20,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
    }

    /**
     * Retrieve the currently saved featured post IDs (max 2).
     *
     * @return int[]
     */
    public function featuredPostIds(): array
    {
        $options = get_option(Settings::OPTION_NAME, []);

        return array_values(array_filter([
            absint($options['featured_post_1'] ?? 0),
            absint($options['featured_post_2'] ?? 0),
        ]));
    }
}
