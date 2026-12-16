<?php
/** @var \Kirby\Cms\Block $block */
use Biomixa\NutritionPanel\Nutrition;

$values = $block->content()->toArray();
$total  = $block->basis()->value() === 'recipe';

// Totals without a serving count cannot be divided, so nothing is printed.
if ($total && (Nutrition::number($block->servings()->value()) ?? 0) <= 0) {
    return;
}

snippet('nutrition-panel', ['nutrition' => new Nutrition($values, $total)]);
