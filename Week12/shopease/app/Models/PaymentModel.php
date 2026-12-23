<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $allowedFields = ['proof_file', 'payment_status', 'verified_by', 'verified_at'];
}
