<?php

namespace App\View\Composers\Admin;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class Blog extends Composer
{
    use HasThemeOptions;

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
     * Retrieve all non-empty categories.
     *
     * @return \WP_Term[]
     */
    public function categories(): array
    {
        return get_categories(['hide_empty' => true]);
    }

    /**
     * Retrieve the currently saved global featured post IDs (max 2).
     *
     * @return int[]
     */
    public function featuredPostIds(): array
    {
        return array_values(array_filter([
            absint($this->option('featured_post_1', 0)),
            absint($this->option('featured_post_2', 0)),
        ]));
    }

    /**
     * Retrieve the blog page title.
     */
    public function blogPageTitle(): string
    {
        return $this->option('blog_page_title');
    }

    /**
     * Retrieve the blog page description.
     */
    public function blogPageDescription(): string
    {
        return $this->option('blog_page_description');
    }

    /**
     * Retrieve all per-category settings indexed by term_id.
     *
     * @return array<int, array{title: string, description: string, featured_1: int, featured_2: int}>
     */
    public function categorySettings(): array
    {
        $settings = [];

        foreach ($this->categories() as $cat) {
            $id = $cat->term_id;
            $settings[$id] = [
                'title'       => $this->option("category_{$id}_title"),
                'description' => $this->option("category_{$id}_description"),
                'featured_1'  => absint($this->option("category_{$id}_featured_post_1", 0)),
                'featured_2'  => absint($this->option("category_{$id}_featured_post_2", 0)),
            ];
        }

        return $settings;
    }
}
