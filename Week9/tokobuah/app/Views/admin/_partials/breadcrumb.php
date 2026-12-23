<?php $segments = service('uri')->getSegments() ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb mt-3">
    <?php foreach (array_slice($segments, 0, 3) as $i => $segment): ?>
        <li class="breadcrumb-item <?= $i === min(count($segments), 3) - 1 ? 'active' : '' ?>"><?= esc(ucfirst($segment)) ?></li>
    <?php endforeach ?>
</ol></nav>
