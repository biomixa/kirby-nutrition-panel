<?php
/**
 * @var \Biomixa\NutritionPanel\Nutrition $nutrition
 * @var string|null $caption
 */
if ($nutrition->isEmpty()) {
    return;
}
$rows = $nutrition->rows();
$hasPercent = array_filter(array_column($rows, 'percent')) !== [];
?>
<table class="nutrition-panel">
  <caption><?= esc($caption ?? 'Nutrition per serving') ?><?php if ($nutrition->serving !== ''): ?> (<?= esc($nutrition->serving) ?>)<?php endif ?></caption>
  <thead>
    <tr>
      <th scope="col">Nutrient</th>
      <th scope="col">Amount</th>
      <?php if ($hasPercent): ?><th scope="col"><abbr title="Percent Daily Value">% DV</abbr>*</th><?php endif ?>

    </tr>
  </thead>
  <tbody>
    <?php if ($nutrition->calories !== null): ?>
    <tr>
      <th scope="row">Calories</th>
      <td><?= \Biomixa\NutritionPanel\Nutrition::format($nutrition->calories) ?></td>
      <?php if ($hasPercent): ?><td></td><?php endif ?>

    </tr>
    <?php endif ?>
    <?php foreach ($rows as $row): ?>
    <tr data-indent="<?= $row['indent'] ?>">
      <th scope="row"><?= esc($row['label']) ?></th>
      <td><?= esc($row['amount']) ?></td>
      <?php if ($hasPercent): ?><td><?= esc($row['percent'] ?? '') ?></td><?php endif ?>

    </tr>
    <?php endforeach ?>
  </tbody>
  <?php if ($hasPercent): ?>
  <tfoot>
    <tr><td colspan="3">* Percent Daily Values are based on a 2,000 calorie diet.</td></tr>
  </tfoot>
  <?php endif ?>
</table>
