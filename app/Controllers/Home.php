<?php
namespace App\Controllers;

use App\Models\DishModel;
use App\Models\RestaurantModel;

class Home extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $model = new RestaurantModel();
        $model->where('is_open', 1);
        if ($q !== '') {
            $model->groupStart()->like('name', $q)->orLike('cuisine', $q)->groupEnd();
        }
        return view('home', ['restaurants' => $model->findAll(), 'q' => $q]);
    }

    public function restaurant($id)
    {
        $restaurant = (new RestaurantModel())->find($id);
        if (! $restaurant) { throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); }
        $dishes = (new DishModel())->where('restaurant_id', $id)->where('is_available', 1)->findAll();
        return view('restaurant', ['restaurant' => $restaurant, 'dishes' => $dishes]);
    }
}