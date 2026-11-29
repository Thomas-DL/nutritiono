<?php

namespace App\Blocks\Recipe;

/**
 * Base class of the recipe blocks (dynamic blocks rendered with Blade).
 *
 * Each block lives in resources/blocks/recipe-{slug}/block.json and renders
 * resources/views/blocks/recipe/{slug}.blade.php with the data returned by data().
 */
abstract class RecipeBlock
{
    /** Short slug: summary, times, ingredients, utensils. */
    abstract public function slug(): string;

    /**
     * View data built from the block attributes.
     * Return null to render nothing (block not filled in yet).
     *
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>|null
     */
    abstract protected function data(array $attributes): ?array;

    public function register(): void
    {
        register_block_type(
            get_template_directory() . '/resources/blocks/recipe-' . $this->slug(),
            ['render_callback' => [$this, 'render']]
        );
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function render(array $attributes, string $content = '', ?\WP_Block $block = null): string
    {
        $data = $this->data($attributes);

        return $data === null ? '' : view('blocks.recipe.' . $this->slug(), $data)->render();
    }

    /**
     * Positive integer attribute (minutes, servings…).
     *
     * @param array<string, mixed> $attributes
     */
    protected static function int(array $attributes, string $key): int
    {
        return max(0, (int) ($attributes[$key] ?? 0));
    }
}
