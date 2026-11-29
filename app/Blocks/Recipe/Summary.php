<?php

namespace App\Blocks\Recipe;

use App\Support\Duration;

/**
 * « Résumé de la recette » block: total time, difficulty, budget.
 */
class Summary extends RecipeBlock
{
    /** Keys must match the enum of resources/blocks/recipe-summary/block.json. */
    public const DIFFICULTIES = [
        'tres-facile' => 'Très facile',
        'facile' => 'Facile',
        'moyen' => 'Niveau moyen',
        'difficile' => 'Difficile',
    ];

    public const BUDGETS = [
        'bon-marche' => 'Bon marché',
        'moyen' => 'Coût moyen',
        'assez-cher' => 'Assez cher',
    ];

    public function slug(): string
    {
        return 'summary';
    }

    protected function data(array $attributes): ?array
    {
        // 0 = « automatique » : somme des temps du bloc « Temps » de l'article.
        $total = self::int($attributes, 'totalTime') ?: Times::totalFromPost(get_post());

        $difficulty = $attributes['difficulty'] ?? 'facile';
        $difficulty = array_key_exists($difficulty, self::DIFFICULTIES) ? $difficulty : 'facile';

        $budget = $attributes['budget'] ?? 'bon-marche';
        $budget = array_key_exists($budget, self::BUDGETS) ? $budget : 'bon-marche';

        return [
            'total' => Duration::format($total),
            'difficulty' => [
                'label' => self::DIFFICULTIES[$difficulty],
                'level' => array_search($difficulty, array_keys(self::DIFFICULTIES), true) + 1,
                'max' => count(self::DIFFICULTIES),
            ],
            'budget' => [
                'label' => self::BUDGETS[$budget],
                'level' => array_search($budget, array_keys(self::BUDGETS), true) + 1,
                'max' => count(self::BUDGETS),
            ],
        ];
    }
}
