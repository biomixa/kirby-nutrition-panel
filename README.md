# Nutrition Panel for Kirby

Nutrition facts for recipe sites. Editors type the numbers, and your visitors get
a real HTML table with percent Daily Values. The same numbers can feed the
`nutrition` part of your schema.org Recipe data.

- A **block** for the blocks field, with a switch: numbers for one serving or for
  the whole recipe (the plugin divides them)
- A **snippet** and a **field method** for templates
- No CSS or JavaScript is loaded; `style-example.css` is a small starting point

Works with Kirby 5 and 6, PHP 8.2 or later.

## Installation

Download the [latest release](https://github.com/biomixa/kirby-nutrition-panel/releases)
and unpack it to `/site/plugins/nutrition-panel`, or add it as a submodule:

```
git submodule add https://github.com/biomixa/kirby-nutrition-panel.git site/plugins/nutrition-panel
```

## The block

```yaml
fields:
  text:
    type: blocks
    fieldsets:
      - heading
      - text
      - nutrition-panel
```

A block with recipe totals but no number of servings prints nothing, because the
result would be wrong.

## In a template

Keep the numbers in an `object` field called `nutrition`, for example:

```
Nutrition:

serving: 1 bowl (250 g)
servings: 4
calories: 840
fat: 31.2
sodium: 2300
```

```php
<?php $nutrition = $page->nutrition()->toNutrition(total: true) ?>
<?php snippet('nutrition-panel', ['nutrition' => $nutrition, 'caption' => 'Per bowl']) ?>
```

`total: true` means the numbers are for the whole recipe. Leave it out if they are
already per serving.

For search engines, put the data inside your own Recipe object:

```php
<script type="application/ld+json">
<?= json_encode([
  '@context'  => 'https://schema.org',
  '@type'     => 'Recipe',
  'name'      => $page->title()->value(),
  'nutrition' => $nutrition->toSchema(),
]) ?>
</script>
```

## Field names

`serving`, `servings`, `calories`, `fat`, `saturatedfat`, `transfat`, `cholesterol`,
`sodium`, `carbohydrate`, `fiber`, `sugars`, `addedsugars`, `protein`, `vitamind`,
`calcium`, `iron`, `potassium`. Empty fields are left out of the table. Sodium,
cholesterol, calcium, iron and potassium are in mg, vitamin D in mcg, the rest in g.

## Good to know

- Daily Values are the US ones for adults and children 4 and older
  (21 CFR 101.9). Protein has no percent, because the rule bases it on an amount
  corrected for protein quality.
- This is for recipes and blog posts. It is not a package label and does not
  follow the FDA layout or rounding steps for labels.
- Labels in the table are in English. To translate them, copy
  `snippets/nutrition-panel.php` to `site/snippets/`.

Made by [BIOMIXA](https://biomixa.com/) with AI assistance. MIT license.
