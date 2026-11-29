<?php

namespace App\Blocks\Recipe;

/**
 * « Ingrédients » block: list of ingredients for N servings.
 * On the front-end, visitors can change the number of servings and numeric
 * quantities are recalculated (Alpine, see the view).
 */
class Ingredients extends RecipeBlock
{
    public function slug(): string
    {
        return 'ingredients';
    }

    protected function data(array $attributes): ?array
    {
        $items = [];

        foreach ((array) ($attributes['items'] ?? []) as $item) {
            $name = trim((string) ($item['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $quantity = trim((string) ($item['quantity'] ?? ''));

            $items[] = [
                'quantity' => $quantity,
                'amount' => self::parseQuantity($quantity),
                'unit' => trim((string) ($item['unit'] ?? '')),
                'name' => $name,
            ];
        }

        if (empty($items)) {
            return null;
        }

        return [
            'servings' => max(1, self::int($attributes, 'servings')),
            'servingsLabel' => trim((string) ($attributes['servingsLabel'] ?? '')) ?: __('personnes', 'nutritiono'),
            'items' => $items,
        ];
    }

    /**
     * Numeric value of a quantity so it can be scaled, or null when it is not
     * a number (« une pincée », « QS »…). Accepts 2 · 1,5 · 1.5 · 1/2 · 1 1/2.
     */
    public static function parseQuantity(string $quantity): ?float
    {
        $quantity = str_replace(',', '.', trim($quantity));

        if (preg_match('/^\d+(\.\d+)?$/', $quantity)) {
            return (float) $quantity;
        }

        if (preg_match('/^(?:(\d+)\s+)?(\d+)\/(\d+)$/', $quantity, $m) && (int) $m[3] > 0) {
            return (int) $m[1] + (int) $m[2] / (int) $m[3];
        }

        return null;
    }
}
