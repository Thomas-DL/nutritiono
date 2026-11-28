<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class FrontPage extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['front-page'];

    /**
     * Retrieve the featured post from theme options, with fallback to latest post.
     *
     * @return array<string, mixed>
     */
    public function featuredPost(): array
    {
        $id = absint($this->option('featured_post_1', 0));

        if ($id) {
            $post = get_post($id);
            if ($post instanceof \WP_Post && $post->post_status === 'publish') {
                return $post->to_array();
            }
        }

        $posts = get_posts(['numberposts' => 1, 'post_status' => 'publish']);

        return $posts ? $posts[0]->to_array() : [];
    }

    /**
     * Retrieve 4 recent posts, excluding the featured post.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recentPosts(): array
    {
        $featuredId = absint($this->option('featured_post_1', 0));

        return array_map(
            fn(\WP_Post $post) => $post->to_array(),
            get_posts([
                'numberposts'  => 4,
                'post_status'  => 'publish',
                'orderby'      => 'date',
                'order'        => 'DESC',
                'post__not_in' => array_filter([$featuredId]),
            ])
        );
    }

    /**
     * Retrieve the URL of the latest post for the hero CTA.
     */
    public function latestPostUrl(): string
    {
        $posts = get_posts(['numberposts' => 1, 'post_status' => 'publish']);

        return $posts ? get_permalink($posts[0]->ID) : home_url('/blog');
    }
}
