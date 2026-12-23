<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Shop extends BaseConfig
{
    /** Ongkos kirim tetap (PRD bagian 20). */
    public int $shippingCost = 15000;

    public string $paymentInstruction = 'Transfer ke Bank Contoh 000-111-2222 a.n. ShopEase (rekening fiktif untuk demo).';
}
