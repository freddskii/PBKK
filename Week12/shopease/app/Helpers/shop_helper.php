<?php

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        return [
            'pending_payment' => 'Menunggu Pembayaran', 'waiting_verification' => 'Menunggu Verifikasi',
            'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
            'unpaid' => 'Belum Dibayar', 'submitted' => 'Bukti Terkirim', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak',
            'delivered' => 'Diterima', 'active' => 'Aktif', 'inactive' => 'Nonaktif',
        ][$status] ?? $status;
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $color = [
            'pending_payment' => 'warning', 'waiting_verification' => 'info', 'processing' => 'primary', 'shipped' => 'primary',
            'completed' => 'success', 'cancelled' => 'secondary', 'unpaid' => 'warning', 'submitted' => 'info',
            'verified' => 'success', 'rejected' => 'danger', 'delivered' => 'success', 'active' => 'success', 'inactive' => 'secondary',
        ][$status] ?? 'secondary';

        return '<span class="badge text-bg-' . $color . '">' . esc(status_label($status)) . '</span>';
    }
}

if (! function_exists('product_image')) {
    function product_image(?string $file): string
    {
        return base_url($file ? 'uploads/products/' . $file : 'assets/no-image.svg');
    }
}
