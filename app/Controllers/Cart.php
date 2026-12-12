<?php
namespace App\Controllers;

use App\Models\CartModel;
use App\Models\DishModel;

class Cart extends BaseController
{
    const DELIVERY_FEE = 40;
    const FREE_DELIVERY_ABOVE = 100;

    
    // delivery is free when the food subtotal is above the limit
    public static function deliveryFee(float $subtotal): float
    {
        return $subtotal > self::FREE_DELIVERY_ABOVE ? 0 : self::DELIVERY_FEE;
    }


    public function index()
    {
        $items = (new CartModel())->items(session('user_id'));
        $subtotal = 0;
        foreach ($items as $i) 
        {
             $subtotal += $i['price'] * $i['quantity'];
        }

        return view('cart', [
            'items'     => $items,
            'subtotal'  => $subtotal,
            'fee'       => $items ? self::deliveryFee($subtotal) : 0,
            'freeAbove' => self::FREE_DELIVERY_ABOVE,
        ]);
    }

    public function add()
    {
        $uid    = session('user_id');
        $dishId = (int) $this->request->getPost('dish_id');
        $force  = (bool) $this->request->getPost('force');

        $dish = (new DishModel())->where('is_available', 1)->find($dishId);
        if (! $dish) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Dish not available']);
        }

        $cart  = new CartModel();
        $items = $cart->items($uid);

        // one restaurant at a time
        if ($items && $items[0]['restaurant_id'] != $dish['restaurant_id']) {
            if (! $force) {
                return $this->response->setJSON(['status' => 'conflict']);
            }
            $cart->where('user_id', $uid)->delete();
        }

        $row = $cart->where(['user_id' => $uid, 'dish_id' => $dishId])->first();
        if ($row) {
            $cart->update($row['id'], ['quantity' => $row['quantity'] + 1]);
        } else {
            $cart->insert(['user_id' => $uid, 'dish_id' => $dishId, 'quantity' => 1]);
        }

        return $this->response->setJSON(['status' => 'ok', 'count' => $this->count($uid)]);
    }

    public function update()
    {
        $uid = session('user_id');
        $id  = (int) $this->request->getPost('id');
        $qty = (int) $this->request->getPost('quantity');
        $cart = new CartModel();

        if ($qty < 1) {
            $cart->where(['id' => $id, 'user_id' => $uid])->delete();
        } else {
            $cart->where(['id' => $id, 'user_id' => $uid])->set(['quantity' => min($qty, 20)])->update();
        }
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function remove()
    {
        (new CartModel())->where(['id' => (int) $this->request->getPost('id'), 'user_id' => session('user_id')])->delete();
        return $this->response->setJSON(['status' => 'ok']);
    }

    private function count(int $uid): int
    {
        $r = (new CartModel())->selectSum('quantity', 'total')->where('user_id', $uid)->first();
        return (int) ($r['total'] ?? 0);
    }





    
}