<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class Archive extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['archive'];

    /**
     * Retrieve the archive page title as safe HTML (render with {!! !!}).
     * For category archives: checks theme options first, falls back to WordPress default.
     * For other archives: uses WordPress default (which contains markup since WP 5.5).
     */
    public function pageTitle(): string
    {
        if (is_category()) {
            $title = $this->categoryOption('title');
            if (! empty($title)) {
                return esc_html($title);
            }
        }

        return wp_kses_post(get_the_archive_title());
    }

    /**
     * Retrieve the archive page description as safe HTML (render with {!! !!}).
     * For category archives: checks theme options first, falls back to WordPress category description.
     * For other archives: uses WordPress default (already wrapped in <p>).
     */
    public function pageDescription(): string
    {
        if (is_category()) {
            $description = $this->categoryOption('description');
            if (! empty($description)) {
                return wpautop(esc_html($description));
            }
        }

        return wp_kses_post(get_the_archive_description());
    }

    /**
     * Retrieve the featured posts for the current category archive.
     * Reads category_{id}_featured_post_1 and category_{id}_featured_post_2 from theme options.
     *
     * @return array<int, array<string, mixed>>
     */
    public function categoryFeaturedPosts(): array
    {
        $cat = $this->queriedCategory();

        if (! $cat) {
            return [];
        }

        $ids = array_values(array_filter([
            absint($this->option("category_{$cat->term_id}_featured_post_1", 0)),
            absint($this->option("category_{$cat->term_id}_featured_post_2", 0)),
        ]));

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

    /**
     * Return the currently queried WP_Term, or null if not a category archive.
     */
    private function queriedCategory(): ?\WP_Term
    {
        if (! is_category()) {
            return null;
        }

        $obj = get_queried_object();

        return $obj instanceof \WP_Term ? $obj : null;
    }

    /**
     * Read a per-category option field for the currently queried category.
     */
    private function categoryOption(string $field): string
    {
        $cat = $this->queriedCategory();

        return $cat ? $this->option("category_{$cat->term_id}_{$field}") : '';
    }
}
