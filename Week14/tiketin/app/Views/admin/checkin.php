<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Check-in / QR validation</h3>
<div class="row g-4">
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <label class="form-label">Event</label>
        <select class="form-select mb-3" id="event"><?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>"><?= esc($e['event_name']) ?> (<?= esc($e['event_date']) ?>)</option><?php endforeach ?></select>
        <div id="reader" class="mb-2"></div>
        <button class="btn btn-outline-primary btn-sm mb-3" id="camBtn"><i class="bi bi-camera"></i> Start camera</button>
        <div class="input-group"><input class="form-control" id="token" placeholder="...or paste / type the QR token"><button class="btn btn-primary" id="go">Validate</button></div>
        <div id="result" class="mt-3"></div>
    </div></div></div>
    <div class="col-lg-6">
        <div class="card mb-3"><div class="card-body"><h5>Attendance recap</h5><table class="table table-sm mb-0">
            <?php foreach ($recap as $r): ?><tr><td><?= esc($r['event_name']) ?></td><td class="text-end"><?= (int) $r['used'] ?> / <?= (int) $r['issued'] ?> (<?= $r['issued'] ? round($r['used'] / $r['issued'] * 100) : 0 ?>%)</td></tr><?php endforeach ?></table></div></div>
        <div class="card"><div class="card-body"><h5>Latest check-ins</h5><table class="table table-sm mb-0" id="hist">
            <?php foreach ($history as $h): ?><tr><td><?= esc(substr($h['checkin_time'], 11)) ?></td><td><?= esc($h['ticket_code']) ?></td><td><?= esc($h['attendee_name']) ?></td><td class="text-muted"><?= esc($h['officer']) ?></td></tr><?php endforeach ?></table></div></div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let csrf = {name: '<?= csrf_token() ?>', hash: '<?= csrf_hash() ?>'}, busy = false;
async function validate(token) {
  token = (token || '').trim(); if (!token || busy) return; busy = true;
  const body = new URLSearchParams({token, event_id: document.getElementById('event').value, [csrf.name]: csrf.hash});
  try {
    const r = await (await fetch('<?= site_url('admin/checkin/scan') ?>', {method: 'POST', body, headers: {'X-Requested-With': 'XMLHttpRequest'}})).json();
    csrf.hash = r.csrf;
    const t = r.ticket ? `<div class="small">${r.ticket.code} &middot; ${r.ticket.attendee} &middot; ${r.ticket.category}<br>${r.ticket.event}</div>` : '';
    document.getElementById('result').innerHTML = `<div class="alert alert-${r.ok ? 'success' : 'danger'} mb-0"><strong>${r.message}</strong>${t}</div>`;
    if (r.ok) document.getElementById('hist').insertAdjacentHTML('afterbegin', `<tr><td>${r.ticket.time}</td><td>${r.ticket.code}</td><td>${r.ticket.attendee}</td><td>you</td></tr>`);
  } catch (e) { document.getElementById('result').innerHTML = '<div class="alert alert-warning">Network error, try again.</div>'; }
  setTimeout(() => busy = false, 1500);
}
document.getElementById('go').onclick = () => { validate(document.getElementById('token').value); document.getElementById('token').value = ''; };
document.getElementById('camBtn').onclick = () => { const s = new Html5Qrcode('reader'); s.start({facingMode: 'environment'}, {fps: 8, qrbox: 220}, validate); document.getElementById('camBtn').disabled = true; };
</script>
<?= $this->endSection() ?>
