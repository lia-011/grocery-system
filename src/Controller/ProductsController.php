<?php
declare(strict_types=1);

namespace App\Controller;


class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
// src/Controller/ProductsController.php
public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);
    $this->viewBuilder()->setLayout('admin');
}
public function index()
{
    $this->viewBuilder()->setLayout('admin');

   $products = $this->paginate($this->Products->find('all')
   ->contain(['Categories']));

  
    $categoriesTable = $this->fetchTable('Categories');
    $categories = $categoriesTable->find('list', [
        'keyField' => 'category_id',
        'valueField' => 'category_name'
    ])->toArray();

    $this->set(compact('products', 'categories'));
}

  /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
 public function view($id = null)
{
    $this->viewBuilder()->setLayout('admin');
    $product = $this->Products->get($id, [
        'contain' => ['Categories']
    ]);

    $this->set(compact('product'));
}


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
public function add()
{
    $this->viewBuilder()->setLayout('admin');
    $product = $this->Products->newEmptyEntity();

    if ($this->request->is('post')) {
        $data = $this->request->getData();

        if (!empty($data['image']) && $data['image']->getError() === 0) {
            $filename = time() . '_' . $data['image']->getClientFilename();
            $data['image']->moveTo(WWW_ROOT . 'img/products/' . $filename);
            $data['image'] = $filename;
        } else {
            unset($data['image']);
        }

        $product = $this->Products->patchEntity($product, $data);

        if ($this->Products->save($product)) {
            $this->Flash->success('Product added successfully.');
            return $this->redirect(['action' => 'index']);
        }

        $this->Flash->error('Failed to add product.');
    }

    $categories = $this->fetchTable('Categories')
        ->find('list', [
            'keyField' => 'category_id',
            'valueField' => 'category_name'
        ])
        ->toArray();

    $this->set(compact('product', 'categories'));
}



    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
 public function edit($id = null)
{
    $product = $this->Products->get($id);

    if ($this->request->is(['patch', 'post', 'put'])) {
        $data = $this->request->getData();

        // Handle image upload
        if (!empty($data['image']->getClientFilename())) {
            $filename = time() . '_' . $data['image']->getClientFilename();
            $data['image']->moveTo(WWW_ROOT . 'img/products/' . $filename);
            $data['image'] = $filename; // Save filename in DB
        } else {
            // If no new image uploaded, keep old image
            unset($data['image']);
        }

        $product = $this->Products->patchEntity($product, $data);

        if ($this->Products->save($product)) {
            $this->Flash->success(__('Product updated successfully.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->Flash->error(__('Unable to update product.'));
    }

    // Fetch categories for the dropdown
    $categories = $this->fetchTable('Categories')
        ->find('list', ['keyField' => 'category_id', 'valueField' => 'category_name'])
        ->toArray();

    $this->set(compact('product', 'categories'));
}

    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
