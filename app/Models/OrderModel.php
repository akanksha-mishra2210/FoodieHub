<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $allowedFields = ['user_id', 'restaurant_id', 'address', 'subtotal', 'delivery_fee', 'total', 'payment_method', 'status', 'razorpay_order_id'];
}