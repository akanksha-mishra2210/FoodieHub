<?php
namespace App\Models;
use CodeIgniter\Model;

class DishModel extends Model
{
    protected $table = 'dishes';
    protected $allowedFields = ['restaurant_id', 'name', 'price', 'is_veg', 'is_available', 'image'];
}