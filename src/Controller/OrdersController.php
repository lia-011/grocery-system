<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\ORM\TableRegistry;

class OrdersController extends AppController
{

public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);

    // Only admin pages use admin layout
    if (in_array($this->request->getParam('action'), [
        'index',
        'view',
        'delete',
        'updateStatus'
    ])) {
        $this->viewBuilder()->setLayout('admin');
    }
}


    public function index()
    {
        $orders = $this->Orders->find()
            ->contain([
                'Users',
                'OrderItems' => ['Products']
            ])
            ->order(['Orders.order_date' => 'DESC']);

        $this->set(compact('orders'));
    }


    public function myOrders() 
{
    $session = $this->request->getSession();
    $auth = $session->read('Auth');

    if (!$auth) {
        $this->Flash->error('Please login first.');
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    $Orders = $this->fetchTable('Orders');

    // Only fetch orders belonging to the logged-in user
    $orders = $Orders->find('all')
        ->where(['user_id' => $auth['user_id']])
        ->contain(['OrderItems' => ['Products']])
        ->order(['order_date' => 'DESC'])
        ->toArray();

     $this->set(compact('orders', 'auth'));
}


    public function view($id = null)
    {
        $order = $this->Orders->get($id, [
            'contain' => [
                'Users',
                'OrderItems' => ['Products']
            ]
        ]);

        $this->set(compact('order'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $order = $this->Orders->get($id);
        $this->Orders->delete($order);

        return $this->redirect(['action' => 'index']);
    }
public function checkout()
{
    // Only allow POST or GET (depends on how you redirect here)
    $this->request->allowMethod(['get', 'post']);

    // Get cart from session
    $cart = $this->request->getSession()->read('Cart');

    if (empty($cart)) {
        $this->Flash->error('Your cart is empty.');
        return $this->redirect(['controller' => 'Shop', 'action' => 'index']);
    }

    // Calculate total
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Send data to checkout view
    $this->set(compact('cart', 'total'));
}

public function place()
{
    $this->request->allowMethod(['post']);

    $session = $this->request->getSession();
    $auth = $session->read('Auth');

    if (!$auth) {
        $this->Flash->error('Please login first.');
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    $cart = json_decode($this->request->getData('cart'), true);

    if (empty($cart)) {
        $this->Flash->error('Your cart is empty.');
        return $this->redirect(['controller' => 'Shop', 'action' => 'index']);
    }

    // ✅ FETCH TABLES PROPERLY
    $Orders = $this->fetchTable('Orders');
    $OrderItems = $this->fetchTable('OrderItems');

    // 1️⃣ Save order
    $order = $Orders->newEmptyEntity();
    $order->user_id = $auth['user_id'];
    $order->order_date = date('Y-m-d H:i:s');
    $order->total_amount = $this->request->getData('total_amount');
    $order->payment_method = $this->request->getData('payment_method');
    $order->status = 'Pending';

    if (!$Orders->save($order)) {
        $this->Flash->error('Failed to place order.');
        return $this->redirect(['controller' => 'Shop', 'action' => 'index']);
    }

    // 2️⃣ Save order items
    foreach ($cart as $item) {
        $orderItem = $OrderItems->newEmptyEntity();
        $orderItem->order_id = $order->order_id;
        $orderItem->product_id = $item['id'];
        $orderItem->quantity = $item['quantity'];
        $orderItem->price = $item['price']; 
        $orderItem->subtotal = $item['price'] * $item['quantity'];


        $OrderItems->save($orderItem);
    }

    // 3️⃣ Clear cart
    $session->delete('Cart');

    // 4️⃣ Show success animation
    $this->set('order', $order);
    $this->render('success');

     return $this->redirect(['action' => 'success', $order->order_id]);
}

public function success($orderId) 
{
    $Orders = TableRegistry::getTableLocator()->get('Orders');

    $order = $Orders->get($orderId, [
        'contain' => ['Users', 'OrderItems' => ['Products']]
    ]);

    // Build cart array
    $cart = [];
    $total = 0;
    foreach ($order->order_items as $item) {
        $cart[] = [
            'name' => $item->product->product_name,
            'quantity' => $item->quantity,
            'unit_price' => $item->price,
            'subtotal' => $item->subtotal,
        ];
        $total += $item->price * $item->quantity;
    }

    $this->set(compact('order', 'cart', 'total'));
}

public function updateStatus($id)
{
    $this->request->allowMethod(['post']);

    $order = $this->Orders->get($id);

    $order->status = $this->request->getData('status');

    if ($this->Orders->save($order)) {
        $this->Flash->success('Order status updated.');
    } else {
        $this->Flash->error('Failed to update order status.');
    }

   return $this->redirect(['action' => 'index']);

}

}