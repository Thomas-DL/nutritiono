<?php

namespace App\View\Composers\Front;

use App\Support\RecipeFilter;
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
     * Each post array also gets a `subcategories` key: the post's categories that are
     * descendants of the current archive category (e.g. « Salé » on « Recettes »).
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
            fn(\WP_Post $post) => $post->to_array() + [
                'subcategories' => $this->subcategoriesOf($post, $cat),
            ],
            get_posts([
                'post__in'    => $ids,
                'post_type'   => 'post',
                'post_status' => 'publish',
                'orderby'     => 'post__in',
            ])
        );
    }

    /**
     * Filter pills of the Recettes archive (« Toutes », « Salé », « Sucré »…).
     * Empty on any other archive, so the view shows nothing.
     *
     * @return array<int, array{label: string, url: string, count: int, current: bool}>
     */
    public function recipeFilters(): array
    {
        $parent = RecipeFilter::parent();

        if (! $parent || ! RecipeFilter::isActiveArchive()) {
            return [];
        }

        $options = RecipeFilter::options();

        if (empty($options)) {
            return [];
        }

        // Base URL = first page of the archive, so changing filter resets pagination.
        $base = get_category_link($parent);
        $active = RecipeFilter::active();

        $filters = [[
            'label' => __('Toutes', 'nutritiono'),
            'url' => $base,
            // Distinct posts of Recettes + sub-categories (a post can be in both).
            'count' => (int) (new \WP_Query([
                'cat' => $parent->term_id,
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => 1,
                'fields' => 'ids',
            ]))->found_posts,
            'current' => $active === null,
        ]];

        foreach ($options as $term) {
            $filters[] = [
                'label' => $term->name,
                'url' => add_query_arg(RecipeFilter::QUERY_VAR, $term->slug, $base),
                'count' => (int) $term->count,
                'current' => $active?->term_id === $term->term_id,
            ];
        }

        return $filters;
    }

    /**
     * Name of the selected recipe filter, or '' when none (« Toutes »).
     */
    public function activeRecipeFilter(): string
    {
        return RecipeFilter::isActiveArchive() ? (RecipeFilter::active()?->name ?? '') : '';
    }

    /**
     * Categories of a post that are descendants (any depth) of the given category.
     *
     * @return \WP_Term[]
     */
    private function subcategoriesOf(\WP_Post $post, \WP_Term $parent): array
    {
        return array_values(array_filter(
            get_the_category($post->ID),
            fn(\WP_Term $term) => cat_is_ancestor_of($parent, $term)
        ));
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
