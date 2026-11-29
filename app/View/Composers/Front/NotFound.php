<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class NotFound extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['404'];

    /**
     * Non-empty categories, offered as shortcuts.
     *
     * @return \WP_Term[]
     */
    public function shortcutCategories(): array
    {
        return get_categories(['hide_empty' => true]);
    }

    /**
     * Latest published posts, suggested to the visitor.
     *
     * @return array<int, array<string, mixed>>
     */
    public function suggestedPosts(): array
    {
        return array_map(
            fn (\WP_Post $post) => $post->to_array(),
            get_posts([
                'numberposts' => 3,
                'post_type' => 'post',
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
            ])
        );
    }

    /**
     * Background image ID of the 404 hero (theme option), 0 when not set.
     */
    public function backgroundImageId(): int
    {
        $url = $this->option('not_found_background');

        return $url ? (int) attachment_url_to_postid($url) : 0;
    }

    /**
     * URL of the blog (posts page), falling back to the home page.
     */
    public function blogUrl(): string
    {
        $pageId = (int) get_option('page_for_posts');

        return $pageId ? get_permalink($pageId) : home_url('/');
    }
}
