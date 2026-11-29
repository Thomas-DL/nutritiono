<?php

namespace App\Blocks\Recipe;

/**
 * Registers the « Recette » block category and the recipe blocks.
 */
class RecipeBlocks
{
    public const CATEGORY = 'nutritiono-recipe';

    /** @var class-string<RecipeBlock>[] */
    private const BLOCKS = [
        Summary::class,
        Ingredients::class,
        Utensils::class,
        Times::class,
    ];

    public function __construct()
    {
        add_action('init', [$this, 'register']);
        add_filter('block_categories_all', [$this, 'registerCategory']);
    }

    public function register(): void
    {
        foreach (self::BLOCKS as $block) {
            (new $block())->register();
        }
    }

    /**
     * @param array<int, array<string, mixed>> $categories
     * @return array<int, array<string, mixed>>
     */
    public function registerCategory(array $categories): array
    {
        array_unshift($categories, [
            'slug' => self::CATEGORY,
            'title' => __('Recette', 'nutritiono'),
            'icon' => null,
        ]);

        return $categories;
    }
}
