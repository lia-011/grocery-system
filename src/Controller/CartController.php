<?php
namespace App\Controller;

class CartController extends AppController
{
    public function index()
    {
        $cart = $this->request->getSession()->read('Cart') ?? [];
        $this->set(compact('cart'));
    }

    public function add()
    {
        $this->request->allowMethod(['post']);

        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        $productId = $this->request->getData('product_id');
        $quantity  = $this->request->getData('quantity') ?? 1;

        $this->loadModel('Products');
        $product = $this->Products->get($productId);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $product->product_id,
                'name'       => $product->product_name,
                'price'      => $product->price,
                'image'      => $product->image,
                'quantity'   => $quantity
            ];
        }

        $session->write('Cart', $cart);

        return $this->redirect(['action' => 'index']);
    }

    public function remove($productId)
    {
        $session = $this->request->getSession();
        $cart = $session->read('Cart') ?? [];

        unset($cart[$productId]);
        $session->write('Cart', $cart);

        return $this->redirect(['action' => 'index']);
    }

    public function clear()
    {
        $this->request->getSession()->delete('Cart');
        return $this->redirect(['action' => 'index']);
    }

    public function checkout()
    {
        $this->request->allowMethod(['post']);

        $cartJson = $this->request->getData('cart');
        $cart = json_decode($cartJson, true);

        if (empty($cart)) {
            $this->Flash->error('Your cart is empty.');
            return $this->redirect(['controller' => 'Shop', 'action' => 'index']);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Show checkout page
        $this->set(compact('cart', 'total'));
    }
}
