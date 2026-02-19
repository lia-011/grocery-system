<?php
declare(strict_types=1);

namespace App\Controller;

class CategoriesController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');
    }

    public function index()
    {
        $categories = $this->paginate($this->Categories);
        $this->set(compact('categories'));
    }

    public function add()
    {
        $category = $this->Categories->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Image upload
            if (!empty($data['image']) && $data['image']->getError() === 0) {
                $filename = time() . '_' . $data['image']->getClientFilename();
                $data['image']->moveTo(WWW_ROOT . 'img/categories/' . $filename);
                $data['image'] = $filename;
            } else {
                unset($data['image']);
            }

            $category = $this->Categories->patchEntity($category, $data);

            if ($this->Categories->save($category)) {
                $this->Flash->success('Category added successfully.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Failed to add category.');
        }

        $this->set(compact('category'));
    }

    public function edit($id = null)
    {
        $category = $this->Categories->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Image upload
            if (!empty($data['image']) && $data['image']->getError() === 0) {
                $filename = time() . '_' . $data['image']->getClientFilename();
                $data['image']->moveTo(WWW_ROOT . 'img/categories/' . $filename);
                $data['image'] = $filename;
            } else {
                unset($data['image']);
            }

            $category = $this->Categories->patchEntity($category, $data);

            if ($this->Categories->save($category)) {
                $this->Flash->success('Category updated.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Category could not be updated.');
        }

        $this->set(compact('category'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $category = $this->Categories->get($id);

        if ($this->Categories->delete($category)) {
            $this->Flash->success('Category deleted.');
        } else {
            $this->Flash->error('Category could not be deleted.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
