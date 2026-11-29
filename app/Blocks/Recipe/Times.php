<?php

namespace App\Blocks\Recipe;

use App\Support\Duration;

/**
 * « Temps » block: preparation, rest and cooking times (+ total).
 */
class Times extends RecipeBlock
{
    public const NAME = 'nutritiono/recipe-times';

    public function slug(): string
    {
        return 'times';
    }

    protected function data(array $attributes): ?array
    {
        $times = self::minutes($attributes);

        if (array_sum($times) === 0) {
            return null;
        }

        $steps = [
            ['label' => __('Préparation', 'nutritiono'), 'icon' => 'fas-utensils', 'minutes' => $times['prep']],
            ['label' => __('Repos', 'nutritiono'), 'icon' => 'fas-hourglass-half', 'minutes' => $times['rest']],
            ['label' => __('Cuisson', 'nutritiono'), 'icon' => 'fas-fire-burner', 'minutes' => $times['cook']],
        ];

        return [
            'steps' => array_map(fn ($step) => $step + ['formatted' => Duration::format($step['minutes'])], $steps),
            'total' => Duration::format(array_sum($times)),
        ];
    }

    /**
     * @param array<string, mixed> $attributes
     * @return array{prep: int, rest: int, cook: int}
     */
    public static function minutes(array $attributes): array
    {
        return [
            'prep' => self::int($attributes, 'prepTime'),
            'rest' => self::int($attributes, 'restTime'),
            'cook' => self::int($attributes, 'cookTime'),
        ];
    }

    /**
     * Total minutes of the first « Temps » block of a post (0 if none).
     */
    public static function totalFromPost(?\WP_Post $post): int
    {
        if (! $post || ! has_block(self::NAME, $post)) {
            return 0;
        }

        $block = self::find(parse_blocks($post->post_content));

        return $block ? array_sum(self::minutes($block['attrs'] ?? [])) : 0;
    }

    /**
     * Find the block recursively (it may sit inside a group / columns).
     *
     * @param array<int, array<string, mixed>> $blocks
     * @return array<string, mixed>|null
     */
    private static function find(array $blocks): ?array
    {
        foreach ($blocks as $block) {
            if (($block['blockName'] ?? null) === self::NAME) {
                return $block;
            }

            if ($found = self::find($block['innerBlocks'] ?? [])) {
                return $found;
            }
        }

        return null;
    }
}
