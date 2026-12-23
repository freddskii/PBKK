<?php

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('product_image')) {
    function product_image(?string $file): string
    {
        return base_url($file ? 'uploads/products/' . $file : 'assets/no-image.svg');
    }
}
