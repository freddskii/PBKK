<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/** TIKETIN business settings. Override in .env, e.g. tiketin.adminFee = 7500 */
class Tiketin extends BaseConfig
{
    public int $adminFee       = 5000;  // Rp, added to every booking
    public int $paymentMinutes = 15;    // payment deadline after a booking is created
    public string $webhookSecret = 'change-me-in-.env'; // shared secret used to sign payment callbacks (HMAC-SHA256)
}
