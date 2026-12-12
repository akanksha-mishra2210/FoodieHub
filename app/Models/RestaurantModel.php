<?php
namespace App\Models;
use CodeIgniter\Model;

class RestaurantModel extends Model
{
    protected $table = 'restaurants';
    protected $allowedFields = ['name', 'cuisine', 'description', 'image', 'is_open'];
}