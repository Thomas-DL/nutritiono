<?php

namespace App\Blocks\Recipe;

/**
 * « Ustensiles » block: list of kitchen tools needed.
 */
class Utensils extends RecipeBlock
{
    public function slug(): string
    {
        return 'utensils';
    }

    protected function data(array $attributes): ?array
    {
        $items = array_values(array_filter(array_map(
            fn ($item) => trim((string) ($item['name'] ?? '')),
            (array) ($attributes['items'] ?? [])
        )));

        return $items ? ['items' => $items] : null;
    }
}
