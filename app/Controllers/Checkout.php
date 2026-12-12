<?php
namespace App\Controllers;

use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use Razorpay\Api\Api;

class Checkout extends BaseController
{
    private array $rules = [
        'name'    => 'required|min_length[3]|max_length[100]',
        'phone'   => 'required|numeric|exact_length[10]',
        'address' => 'required|min_length[10]|max_length[300]',
    ];

    private function totals(array $items): array
    {
        $subtotal = 0;
        foreach ($items as $i) {
            $subtotal += $i['price'] * $i['quantity'];
        }
        $fee = $items ? Cart::deliveryFee($subtotal) : 0;
        return [$subtotal, $fee, $subtotal + $fee];

        
    }

    private function json(string $status, string $message = '', array $extra = [])
    {
        return $this->response->setJSON(array_merge(['status' => $status, 'message' => $message], $extra));
    }

    // creates the order and its items; totals come from database prices, never from the browser
    private function createOrder(int $uid, array $items, string $method, string $status): int
    {
        [$subtotal, $fee, $total] = $this->totals($items);

        $orderId = (new OrderModel())->insert([
            'user_id'        => $uid,
            'restaurant_id'  => $items[0]['restaurant_id'],
            'address'        => $this->request->getPost('name') . ' | ' . $this->request->getPost('phone')
                                . "\n" . $this->request->getPost('address'),
            'subtotal'       => $subtotal,
            'delivery_fee'   => $fee,
            'total'          => $total,
            'payment_method' => $method,
            'status'         => $status,
        ]);

        $orderItems = new OrderItemModel();
        foreach ($items as $i) {
            $orderItems->insert([
                'order_id'  => $orderId,
                'dish_id'   => $i['dish_id'],
                'dish_name' => $i['name'],   // copied, so old orders stay correct
                'price'     => $i['price'],
                'quantity'  => $i['quantity'],
            ]);
        }
        return (int) $orderId;
    }

    public function index()
    {
        $items = (new CartModel())->items(session('user_id'));
        if (! $items) {
            return redirect()->to('/cart');
        }
        [$subtotal, $fee, $total] = $this->totals($items);
        return view('checkout', compact('items', 'subtotal', 'fee', 'total'));
    }

    // Cash on Delivery: no payment popup, order is placed straight away
    public function cod()
    {
        if (! $this->validate($this->rules)) {
            return $this->json('error', implode(' ', $this->validator->getErrors()));
        }

        $uid   = session('user_id');
        $items = (new CartModel())->items($uid);
        if (! $items) {
            return $this->json('error', 'Your cart is empty.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $this->createOrder($uid, $items, 'cod', 'placed');
        (new CartModel())->where('user_id', $uid)->delete();
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->json('error', 'Could not place the order. Please try again.');
        }

        session()->setFlashdata('success', 'Order placed! Please pay in cash on delivery.');
        return $this->json('ok');
    }

    // Online payment, step 1: create our order and the Razorpay order
    public function create()
    {
        if (! $this->validate($this->rules)) {
            return $this->json('error', implode(' ', $this->validator->getErrors()));
        }

        $uid   = session('user_id');
        $items = (new CartModel())->items($uid);
        if (! $items) {
            return $this->json('error', 'Your cart is empty.');
        }

        $orders  = new OrderModel();
        $orderId = $this->createOrder($uid, $items, 'online', 'pending_payment');
        [, , $total] = $this->totals($items);

        try {
            $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
            $rzp = $api->order->create([
                'receipt'  => 'FH' . $orderId,
                'amount'   => (int) round($total * 100),   // paise
                'currency' => 'INR',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Razorpay order failed: ' . $e->getMessage());
            $orders->update($orderId, ['status' => 'failed']);
            return $this->json('error', 'Could not start the payment. Please try again.');
        }

        $orders->update($orderId, ['razorpay_order_id' => $rzp['id']]);

        return $this->json('ok', '', [
            'key'               => env('RAZORPAY_KEY_ID'),
            'razorpay_order_id' => $rzp['id'],
            'amount'            => $rzp['amount'],
            'order_id'          => $orderId,
        ]);
    }

    // Online payment, step 2: verify the signature on the server, then mark the order paid
    public function verify()
    {
        $uid    = session('user_id');
        $orders = new OrderModel();
        $order  = $orders->where([
            'id'      => (int) $this->request->getPost('order_id'),
            'user_id' => $uid,
        ])->first();

        if (! $order || $order['status'] !== 'pending_payment') {
            return $this->json('error', 'Invalid order.');
        }

        $paymentId = (string) $this->request->getPost('razorpay_payment_id');
        $signature = (string) $this->request->getPost('razorpay_signature');
        $payments  = new PaymentModel();

        try {
            $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $order['razorpay_order_id'],
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ]);
        } catch (\Throwable $e) {
            $orders->update($order['id'], ['status' => 'failed']);
            $payments->insert([
                'order_id' => $order['id'], 'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature, 'status' => 'failed',
            ]);
            return $this->json('error', 'Payment verification failed.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $orders->update($order['id'], ['status' => 'placed']);
        $payments->insert([
            'order_id' => $order['id'], 'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature, 'status' => 'success',
        ]);
        (new CartModel())->where('user_id', $uid)->delete();
        $db->transComplete();

        session()->setFlashdata('success', 'Payment successful! Your order has been placed.');
        return $this->json('ok');
    }
}