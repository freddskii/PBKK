<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1 class="h3">Change Avatar</h1>
<img class="rounded-circle mb-3" width="128" height="128" style="object-fit:cover" src="<?= base_url($user['avatar'] ? 'upload/avatar/' . $user['avatar'] : 'assets/avatar.png') ?>" alt="Avatar saat ini">
<?= form_open_multipart('admin/setting/avatar', ['class' => 'col-lg-6']) ?>
    <label class="form-label" for="avatar">Pilih gambar (GIF/JPG/PNG, maks. 1 MB, 1080×1080)</label>
    <input class="form-control mb-2" id="avatar" type="file" name="avatar" accept=".gif,.jpg,.jpeg,.png" required>
    <button class="btn btn-success">Upload</button>
<?= form_close() ?>
<?php if ($user['avatar']): ?><?= form_open('admin/setting/avatar/remove', ['class' => 'mt-2']) ?><button class="btn btn-outline-danger">Hapus Avatar</button><?= form_close() ?><?php endif ?>
<?= $this->endSection() ?>
