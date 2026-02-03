<?php
/**
 * Breadcrumbs Partial
 * 
 * Variables:
 * - $breadcrumbs: array of ['title' => '', 'url' => ''] items
 */
if (empty($breadcrumbs)) return;
?>
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
        <li class="breadcrumbs-item">
            <a href="/" class="breadcrumbs-link">Главная</a>
        </li>
        <?php foreach ($breadcrumbs as $i => $crumb): ?>
            <li class="breadcrumbs-item">
                <span class="breadcrumbs-separator">›</span>
                <?php if (isset($crumb['url']) && $i < count($breadcrumbs) - 1): ?>
                    <a href="<?= $crumb['url'] ?>" class="breadcrumbs-link"><?= e($crumb['title']) ?></a>
                <?php else: ?>
                    <span class="breadcrumbs-current"><?= e($crumb['title']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
