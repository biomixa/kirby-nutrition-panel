<?php

use Biomixa\NutritionPanel\Nutrition;
use Kirby\Cms\App;

@include_once __DIR__ . '/vendor/autoload.php';

load(['Biomixa\\NutritionPanel\\Nutrition' => 'src/Nutrition.php'], __DIR__);

App::plugin('biomixa/nutrition-panel', [
    'blueprints' => [
        'blocks/nutrition-panel' => __DIR__ . '/blueprints/blocks/nutrition-panel.yml',
    ],
    'snippets' => [
        'nutrition-panel'        => __DIR__ . '/snippets/nutrition-panel.php',
        'blocks/nutrition-panel' => __DIR__ . '/snippets/blocks/nutrition-panel.php',
    ],
    'fieldMethods' => [
        // $page->nutrition()->toNutrition() for an object or structure-like YAML field
        'toNutrition' => fn ($field, bool $total = false) => new Nutrition($field->yaml(), $total),
    ],
]);
