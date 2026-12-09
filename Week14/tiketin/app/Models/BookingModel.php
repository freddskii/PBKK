<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $allowedFields = ['booking_code', 'user_id', 'event_id', 'booker_name', 'booker_email', 'booker_phone', 'attendee_names', 'booking_date', 'subtotal', 'admin_fee', 'discount', 'promo_code_id', 'total_amount', 'status', 'expired_at'];
}
