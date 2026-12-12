<?php
namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;

class Orders extends BaseController
{
    public function index()
    {
        $orders = (new OrderModel())
            ->select('orders.*, restaurants.name AS restaurant_name')
            ->join('restaurants', 'restaurants.id = orders.restaurant_id', 'left')
            ->where('orders.user_id', session('user_id'))
            ->where('orders.status !=', 'pending_payment')
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        $itemsByOrder = [];
        if ($orders) {
            $rows = (new OrderItemModel())->whereIn('order_id', array_column($orders, 'id'))->findAll();
            foreach ($rows as $it) {
                $itemsByOrder[$it['order_id']][] = $it;
            }
        }
        return view('orders', ['orders' => $orders, 'itemsByOrder' => $itemsByOrder]);
    }

    // polled by the page every 10 seconds for live status
    public function status()
    {
        $rows = (new OrderModel())->select('id, status')
            ->where('user_id', session('user_id'))
            ->where('status !=', 'pending_payment')
            ->findAll();
        return $this->response->setJSON($rows);
    }
}