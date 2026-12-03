<?php

namespace ProcessWire;

/** @var ProcessWire\ProcessWire $wire */
/** @var Collection[] $allCollections */
/** @var string $collectionsUrl */

$t = static fn(string $text): string => __($text, __FILE__);

// Group by group field
$groups = [];
foreach ($allCollections as $col) {
    $groups[$col->group][] = $col;
}

// Sort groups: content first, then taxonomy, then custom, then any others
$groupOrder = ['content', 'taxonomy', 'custom'];
$sorted = [];
foreach ($groupOrder as $g) {
    if (isset($groups[$g])) $sorted[$g] = $groups[$g];
}
foreach ($groups as $g => $cols) {
    if (!isset($sorted[$g])) $sorted[$g] = $cols;
}
$groups = $sorted;
?>
<div class="collections-dashboard">

<?php if (empty($allCollections)): ?>
<div class="uk-alert uk-alert-warning">
    <p><?= $t('No collections configured yet.') ?>
       <a href="<?= $collectionsUrl ?>?configure=1"><?= $t('Configure your first collection') ?></a>.
    </p>
</div>
<?php else: ?>

<?php foreach ($groups as $groupName => $cols): ?>
<div class="dashboard-group">
    <div class="dashboard-group-label"><?= $wire->sanitizer->entities(mb_strtoupper((string) $groupName, 'UTF-8')) ?></div>
    <div class="dashboard-cards">
        <?php foreach ($cols as $col):
            $selector = $col->buildSelector();
            // Strip dynamic parts (search/filters) for count
            $countSel = 'template=' . $col->template . ', include=all, check_access=1';
            if ($col->selector) $countSel .= ', ' . $col->selector;
            $count = $wire->pages->count($countSel);
        ?>
        <a href="<?= $collectionsUrl ?>?col=<?= $col->key ?>" class="dashboard-card">
            <div class="dashboard-card-label"><?= $wire->sanitizer->entities(mb_strtoupper($col->label, 'UTF-8')) ?></div>
            <div class="dashboard-card-count"><?= number_format($count) ?></div>
            <div class="dashboard-card-sub"><?= $t('Total') ?></div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<?php if ($wire->user->hasPermission('collections-configure') || $wire->user->isSuperuser()): ?>
<div class="dashboard-footer">
    <a href="<?= $collectionsUrl ?>?configure=1" class="ui-button ui-state-default ui-priority-secondary">
        <span class="ui-button-text"><i class="fa fa-cog"></i> <?= $t('Configure Collections') ?></span>
    </a>
</div>
<?php endif; ?>
</div>
