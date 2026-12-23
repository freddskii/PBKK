<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutTitle" aria-hidden="true"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="logoutTitle">Yakin ingin keluar?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
    <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><?= form_open('auth/logout') ?><button class="btn btn-primary">Logout</button><?= form_close() ?></div>
</div></div></div>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="deleteTitle">Hapus data ini?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
    <div class="modal-body">Data yang dihapus tidak dapat dikembalikan.</div>
    <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><?= form_open('', ['id' => 'deleteForm']) ?><button class="btn btn-danger">Hapus</button><?= form_close() ?></div>
</div></div></div>
