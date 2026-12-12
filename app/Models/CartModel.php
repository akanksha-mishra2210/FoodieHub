<?php
namespace App\Models;
use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'cart_items';
    protected $allowedFields = ['user_id', 'dish_id', 'quantity'];

    public function items(int $userId): array
    {
        return $this->select('cart_items.id, cart_items.dish_id, cart_items.quantity, dishes.name, dishes.price, dishes.restaurant_id')
            ->join('dishes', 'dishes.id = cart_items.dish_id')
            ->where('cart_items.user_id', $userId)
            ->findAll();

    }
}