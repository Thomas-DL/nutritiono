<?php

namespace App\Support;

/**
 * Filter of the « Recettes » category archive by sub-category (Salé, Sucré…).
 *
 * /category/recettes/?filtre=sale restricts the main query to the « Salé »
 * sub-category, while keeping the Recettes archive (header, pagination).
 * The available filters are the direct children of the Recettes category,
 * so a new sub-category shows up automatically.
 */
class RecipeFilter
{
    /** Slug of the category whose archive gets the filter. */
    public const PARENT_SLUG = 'recettes';

    /** Query string parameter holding the selected sub-category slug. */
    public const QUERY_VAR = 'filtre';

    public function __construct()
    {
        add_filter('query_vars', [$this, 'registerQueryVar']);
        add_action('pre_get_posts', [$this, 'filterMainQuery']);
    }

    /**
     * @param string[] $vars
     * @return string[]
     */
    public function registerQueryVar(array $vars): array
    {
        $vars[] = self::QUERY_VAR;

        return $vars;
    }

    /**
     * Restrict the Recettes archive main query to the selected sub-category.
     */
    public function filterMainQuery(\WP_Query $query): void
    {
        if (is_admin() || ! $query->is_main_query() || ! $query->is_category()) {
            return;
        }

        $term = $query->get_queried_object();

        if (! $term instanceof \WP_Term || $term->slug !== self::PARENT_SLUG) {
            return;
        }

        $active = self::findOption((string) $query->get(self::QUERY_VAR));

        if ($active) {
            $query->set('category__in', [$active->term_id]);
        }
    }

    /**
     * Whether the current request is the Recettes category archive.
     */
    public static function isActiveArchive(): bool
    {
        return is_category(self::PARENT_SLUG);
    }

    /**
     * The Recettes category, or null if it does not exist.
     */
    public static function parent(): ?\WP_Term
    {
        $term = get_term_by('slug', self::PARENT_SLUG, 'category');

        return $term instanceof \WP_Term ? $term : null;
    }

    /**
     * Sub-categories offered as filters (direct children of Recettes).
     *
     * @return \WP_Term[]
     */
    public static function options(): array
    {
        $parent = self::parent();

        if (! $parent) {
            return [];
        }

        $terms = get_categories([
            'parent' => $parent->term_id,
            'hide_empty' => false,
            'orderby' => 'name',
        ]);

        return is_array($terms) ? $terms : [];
    }

    /**
     * The sub-category selected in the URL, or null (« Toutes »).
     */
    public static function active(): ?\WP_Term
    {
        return self::findOption((string) get_query_var(self::QUERY_VAR));
    }

    /**
     * Find a filter option by slug (anything else in the URL is ignored).
     */
    private static function findOption(string $slug): ?\WP_Term
    {
        $slug = sanitize_title($slug);

        if ($slug === '') {
            return null;
        }

        foreach (self::options() as $term) {
            if ($term->slug === $slug) {
                return $term;
            }
        }

        return null;
    }
}
