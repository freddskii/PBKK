<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-7">
        <?php if ($event['poster']): ?><img class="img-fluid rounded mb-3" src="<?= base_url('uploads/' . esc($event['poster'], 'url')) ?>" alt=""><?php endif ?>
        <span class="badge bg-primary"><?= esc($event['category_name']) ?></span>
        <h2 class="mt-2"><?= esc($event['event_name']) ?></h2>
        <p class="text-muted"><i class="bi bi-calendar-event"></i> <?= esc($event['event_date']) ?>, <?= esc(substr($event['start_time'], 0, 5)) ?> - <?= esc(substr($event['end_time'], 0, 5)) ?><br>
            <i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?>, <?= esc($event['address']) ?></p>
        <div><?= nl2br(esc($event['description'])) ?></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Tickets</h5>
            <?php $canBook = user_role() === 'customer'; ?>
            <form method="post" action="<?= site_url('customer/bookings') ?>" id="bookForm"><?= csrf_field() ?>
                <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                <table class="table align-middle">
                    <?php foreach ($tickets as $t):
                        $left = $t['quota'] - $t['reserved_qty'] - $t['sold_qty'];
                        $onSale = $now >= $t['sale_start'] && $now <= $t['sale_end'];
                        $max = min((int) $t['max_per_order'], $left); ?>
                        <tr>
                            <td><strong><?= esc($t['ticket_name']) ?></strong><br><span class="small text-muted"><?= rupiah($t['price']) ?> &middot; max <?= $t['max_per_order'] ?>/order</span></td>
                            <td class="text-end">
                                <?php if ($left <= 0): ?><span class="badge bg-danger">Sold out</span>
                                <?php elseif (! $onSale): ?><span class="badge bg-secondary"><?= $now < $t['sale_start'] ? 'Not yet on sale' : 'Sale ended' ?></span>
                                <?php else: ?><span class="small text-muted d-block"><?= $left ?> left</span>
                                    <?php if ($canBook): ?><input type="number" class="form-control form-control-sm d-inline-block qty" style="width:80px" name="qty[<?= $t['id'] ?>]" value="0" min="0" max="<?= $max ?>" data-price="<?= (int) $t['price'] ?>"><?php endif ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </table>
                <?php if ($canBook): ?>
                    <div class="mb-2"><label class="form-label small">Name</label><input class="form-control" name="name" required value="<?= esc(oldv('name', session('name'))) ?>"></div>
                    <div class="mb-2"><label class="form-label small">E-mail (tickets are sent here)</label><input type="email" class="form-control" name="email" required value="<?= esc(oldv('email')) ?>"></div>
                    <div class="mb-2"><label class="form-label small">Phone</label><input class="form-control" name="phone" value="<?= esc(oldv('phone')) ?>"></div>
                    <div class="mb-3"><label class="form-label small">Attendee names (optional, one per line, in ticket order)</label><textarea class="form-control" name="attendees" rows="2"><?= esc(oldv('attendees')) ?></textarea></div>
                    <?php $promoErr = ((array) session('errors'))['promo_code'] ?? null; ?>
                    <div class="mb-3"><label class="form-label small">Promo code (optional)</label>
                        <div class="input-group"><input class="form-control text-uppercase<?= $promoErr ? ' is-invalid' : '' ?>" name="promo_code" id="promo" maxlength="30" value="<?= esc(oldv('promo_code')) ?>">
                            <button type="button" class="btn btn-outline-secondary" id="applyPromo">Apply</button></div>
                        <div class="small mt-1<?= $promoErr ? ' text-danger' : '' ?>" id="promoMsg"><?= esc($promoErr) ?></div></div>
                    <table class="table table-sm small mb-1" id="summary">
                        <tr><td>Subtotal</td><td class="text-end" id="sub">Rp0</td></tr>
                        <tr><td>Discount</td><td class="text-end" id="disc">- Rp0</td></tr>
                        <tr><td>Admin fee</td><td class="text-end"><?= rupiah(config('Tiketin')->adminFee) ?></td></tr>
                        <tr class="fw-bold"><td>Total</td><td class="text-end" id="tot">Rp0</td></tr>
                    </table>
                    <p class="small text-muted mb-2">Estimate only: the final total and promo code are checked by the server.</p>
                    <button class="btn btn-primary w-100">Book now</button>
                <?php elseif (! user_role()): ?><a class="btn btn-primary w-100" href="<?= site_url('login') ?>">Log in to book</a>
                <?php else: ?><p class="small text-muted mb-0">Only customer accounts can book tickets.</p><?php endif ?>
            </form>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const qs = document.querySelectorAll('.qty'), sub = document.getElementById('sub');
const fee = <?= (int) config('Tiketin')->adminFee ?>, rp = n => 'Rp' + n.toLocaleString('id-ID');
const promo = document.getElementById('promo'), msg = document.getElementById('promoMsg');
let disc = 0;
function calc(){ let t=0; qs.forEach(q=>t+=(+q.value||0)*q.dataset.price); if(!sub) return; const d=Math.min(disc,t);
  sub.textContent=rp(t); document.getElementById('disc').textContent='- '+rp(d); document.getElementById('tot').textContent=rp(t+fee-d); }
function resetPromo(){ if(disc){ disc=0; if(msg){ msg.className='small mt-1 text-muted'; msg.textContent='Press Apply to re-check the promo code.'; } } calc(); }
qs.forEach(q=>q.addEventListener('input',resetPromo));
if (promo) {
  promo.addEventListener('input', resetPromo);
  document.getElementById('applyPromo').addEventListener('click', async () => {
    const p = new URLSearchParams({code: promo.value, event_id: document.querySelector('[name=event_id]').value});
    qs.forEach(q => { if (+q.value > 0) p.append(q.name, q.value); });
    try {
      const r = await (await fetch('<?= site_url('customer/promo-preview') ?>?' + p, {headers: {'X-Requested-With': 'XMLHttpRequest'}})).json();
      disc = r.ok ? r.discount : 0;
      msg.className = 'small mt-1 ' + (r.ok ? 'text-success' : 'text-danger');
      msg.textContent = r.ok ? r.code + ' applied: - ' + rp(r.discount) : r.error;
    } catch (e) { disc = 0; msg.className = 'small mt-1 text-danger'; msg.textContent = 'Could not check the promo code right now.'; }
    calc();
  });
}
calc();
</script>
<?= $this->endSection() ?>
