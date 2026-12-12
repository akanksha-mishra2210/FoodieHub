<?php
namespace App\Models;
use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $allowedFields = ['order_id', 'razorpay_payment_id', 'razorpay_signature', 'status'];
}