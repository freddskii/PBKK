<?php $pager->setSurroundCount(2) ?>
<nav aria-label="Navigasi halaman"><ul class="pagination flex-wrap">
    <?php if ($pager->hasPrevious()): ?><li class="page-item"><a class="page-link" href="<?= $pager->getFirst() ?>">&laquo;</a></li><?php endif ?>
    <?php foreach ($pager->links() as $link): ?>
        <li class="page-item <?= $link['active'] ? 'active' : '' ?>"><a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a></li>
    <?php endforeach ?>
    <?php if ($pager->hasNext()): ?><li class="page-item"><a class="page-link" href="<?= $pager->getLast() ?>">&raquo;</a></li><?php endif ?>
</ul></nav>
