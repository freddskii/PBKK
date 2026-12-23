<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/sb-admin.js') ?>"></script>
<script>
    // deleteConfirm: arahkan form hapus di modal ke produk yang dipilih
    function deleteConfirm(url) {
        document.getElementById('deleteForm').action = url;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
