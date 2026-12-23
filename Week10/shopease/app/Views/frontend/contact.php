<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-5">
        <h1 class="h4">Kontak</h1>
        <p>Punya pertanyaan? Kirim pesan melalui formulir ini.</p>
        <ul class="list-unstyled">
            <li><strong>Email:</strong> halo@shopease.test</li>
            <li><strong>Telepon:</strong> 0800-0000-0000</li>
            <li><strong>Jam layanan:</strong> Senin–Jumat, 09.00–17.00</li>
        </ul>
        <p class="small text-muted">Data kontak di atas hanya contoh.</p>
    </div>
    <div class="col-md-7"><div class="card shadow-sm"><div class="card-body">
        <?= form_open('contact/send', ['novalidate' => true]) ?>
            <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="<?= esc(old('name') ?? '', 'attr') ?>"></div>
            <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="<?= esc(old('email') ?? '', 'attr') ?>"></div>
            <div class="mb-3"><label class="form-label" for="message">Pesan</label><textarea class="form-control" id="message" name="message" rows="4"><?= esc(old('message') ?? '') ?></textarea></div>
            <button class="btn btn-success">Kirim Pesan</button>
        <?= form_close() ?>
    </div></div></div>
</div>
<?= $this->endSection() ?>
