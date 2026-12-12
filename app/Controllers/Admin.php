<?php
namespace App\Controllers;

use App\Models\DishModel;
use App\Models\RestaurantModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

class Admin extends BaseController
{
    private function upload(string $field): ?string
    {
        $file = $this->request->getFile($field);
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $name);
            return $name;
        }
        return null;
    }

    public function restaurants()
    {
        return view('admin/restaurants', ['restaurants' => (new RestaurantModel())->findAll()]);
    }

    public function saveRestaurant()
    {
        $rules = [
            'name'    => 'required|min_length[2]',
            'cuisine' => 'required',
            'image'   => 'permit_empty|is_image[image]|max_size[image,2048]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name'        => $this->request->getPost('name'),
            'cuisine'     => $this->request->getPost('cuisine'),
            'description' => $this->request->getPost('description'),
        ];
        if ($img = $this->upload('image')) 
        { 
            $data['image'] = $img; 
        }
        (new RestaurantModel())->insert($data);
        return redirect()->back()->with('success', 'Restaurant added.');
    }

    public function deleteRestaurant($id)
    {
        (new RestaurantModel())->delete($id);
        return redirect()->back()->with('success', 'Restaurant deleted.');
    }

    public function dishes($restaurantId)
    {
        $restaurant = (new RestaurantModel())->find($restaurantId);
        if (! $restaurant) { throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); }
        return view('admin/dishes', [
            'restaurant' => $restaurant,
            'dishes'     => (new DishModel())->where('restaurant_id', $restaurantId)->findAll(),
        ]);
    }

    public function saveDish()
    {
        $rules = [
            'restaurant_id' => 'required|is_natural_no_zero',
            'name'          => 'required|min_length[2]',
            'price'         => 'required|decimal|greater_than[0]',
            'image'         => 'permit_empty|is_image[image]|max_size[image,2048]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'restaurant_id' => $this->request->getPost('restaurant_id'),
            'name'          => $this->request->getPost('name'),
            'price'         => $this->request->getPost('price'),
            'is_veg'        => $this->request->getPost('is_veg') ? 1 : 0,
        ];
        if ($img = $this->upload('image')) { $data['image'] = $img; }
        (new DishModel())->insert($data);
        return redirect()->back()->with('success', 'Dish added.');
    }

    public function deleteDish($id)
    {
        (new DishModel())->delete($id);
        return redirect()->back()->with('success', 'Dish deleted.');
    }


    public function orders()
    {
        $orders = (new OrderModel())
            ->select('orders.*, users.name AS customer, restaurants.name AS restaurant_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->join('restaurants', 'restaurants.id = orders.restaurant_id', 'left')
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
        return view('admin/orders', ['orders' => $orders, 'itemsByOrder' => $itemsByOrder]);
    }

    public function updateStatus()
    {
        $allowed = ['placed', 'preparing', 'out_for_delivery', 'delivered'];
        $id      = (int) $this->request->getPost('order_id');
        $status  = $this->request->getPost('status');
        $model   = new OrderModel();
        $order   = $model->find($id);

        if (! $order || ! in_array($status, $allowed, true) || ! in_array($order['status'], $allowed, true)) {
            return redirect()->back()->with('error', 'Invalid status update.');
        }
        $model->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Order #' . $id . ' updated.');
    }
}