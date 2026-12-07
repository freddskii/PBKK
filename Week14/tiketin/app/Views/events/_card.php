<?php $soldOut = (int) $e['available'] <= 0; ?>
<div class="col-md-6 col-lg-4">
    <div class="card h-100">
        <?php if ($e['poster']): ?><img class="poster card-img-top" src="<?= base_url('uploads/' . esc($e['poster'], 'url')) ?>" alt="">
        <?php else: ?><div class="poster card-img-top d-flex align-items-center justify-content-center text-white fs-1"><i class="bi bi-ticket-perforated"></i></div><?php endif ?>
        <div class="card-body">
            <span class="badge bg-primary mb-2"><?= esc($e['category_name']) ?></span>
            <h5 class="card-title"><?= esc($e['event_name']) ?></h5>
            <p class="small text-muted mb-1"><i class="bi bi-calendar-event"></i> <?= esc($e['event_date']) ?> &middot; <?= esc(substr($e['start_time'], 0, 5)) ?></p>
            <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></p>
            <?php if ($soldOut): ?><span class="badge bg-danger">Sold out</span>
            <?php else: ?><strong>From <?= rupiah($e['min_price']) ?></strong> <span class="small text-muted">&middot; <?= (int) $e['available'] ?> left</span><?php endif ?>
        </div>
        <div class="card-footer bg-white border-0"><a class="btn btn-primary btn-sm w-100" href="<?= site_url('events/' . $e['slug']) ?>">View details</a></div>
    </div>
</div>
