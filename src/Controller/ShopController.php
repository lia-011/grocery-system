<?php
declare(strict_types=1);

namespace App\Controller;

class ShopController extends AppController
{
  // src/Controller/ShopController.php
public function index()
{
    $this->viewBuilder()->setLayout('shop');
    $productsTable = $this->fetchTable('Products');
    $categoriesTable = $this->fetchTable('Categories');

    $query = $productsTable->find();

    // Get search values from navbar
    $q = $this->request->getQuery('q');
    $min = $this->request->getQuery('min_price');
    $max = $this->request->getQuery('max_price');

    // Filter by product name
    if (!empty($q)) {
        $query->where([
            'product_name LIKE' => '%' . $q . '%'
        ]);
    }

    // Filter by minimum price
    if (!empty($min)) {
        $query->where([
            'price >=' => $min
        ]);
    }

    // Filter by maximum price
    if (!empty($max)) {
        $query->where([
            'price <=' => $max
        ]);
    }

    $products = $query->all();
    $categories = $categoriesTable->find()->all();

    $this->set(compact('products', 'categories'));
}
public function search()
{
    $this->request->allowMethod(['get']);
    $this->viewBuilder()->disableAutoLayout();

    $query = $this->request->getQuery('q');

    $products = $this->fetchTable('Products')
        ->find()
        ->where([
            'product_name LIKE' => '%' . $query . '%'
        ])
        ->limit(5)
        ->all();

    $this->set(compact('products'));
}

public function category($id = null)
{
    $this->viewBuilder()->setLayout('shop');
    if (!$id) {
        return $this->redirect(['action' => 'index']);
    }

    // Use getTableLocator() to access the tables without setting controller properties
    $categoriesTable = $this->getTableLocator()->get('Categories');
    $productsTable   = $this->getTableLocator()->get('Products');

    // Fetch the selected category
    $category = $categoriesTable->get($id);

    // Fetch products in this category
    $products = $productsTable->find()
        ->where(['category_id' => $id])
        ->all();

    $this->set(compact('category', 'products'));
}

}

