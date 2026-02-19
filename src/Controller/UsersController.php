<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\Auth\DefaultPasswordHasher;


/**
 * Users Controller
 *
 * Handles user registration, login, logout, and admin CRUD
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
    }

public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);

    $action = $this->request->getParam('action');

    // Auth pages layout
    if (in_array($action, ['login', 'register'])) {
        $this->viewBuilder()->setLayout('auth');
    }

    // Admin pages layout
    if (in_array($action, ['index', 'view', 'edit', 'delete'])) {
        $this->viewBuilder()->setLayout('admin');

        // Optional: restrict to admin only
        $auth = $this->request->getSession()->read('Auth');

        if (!$auth || $auth['role'] != 1) {
    return $this->redirect([
        'prefix' => false,
        'controller' => 'Shop',
        'action' => 'index'
    ]);
}

    }
}


public function register()
{
    $this->viewBuilder()->setLayout('auth');
    $user = $this->Users->newEmptyEntity();

    if ($this->request->is('post')) {
        $data = $this->request->getData();
        $data['role'] = 0;
        $data['created_at'] = date('Y-m-d H:i:s');

        $user = $this->Users->patchEntity($user, $data);

if ($this->Users->save($user)) {
    $this->Flash->success('Registration successful. Please login.');
    $this->set('redirectAfter', true);
} else {
    $this->Flash->error('Registration failed. Please try again.');
}
    }
$this->set(compact('user'));
}

    /**
     * Login method for users
     */
public function login()
{
    $this->viewBuilder()->setLayout('auth');

    if ($this->request->is('post')) {

        $username = $this->request->getData('username');
        $password = $this->request->getData('password');

        $user = $this->Users->find()
            ->where(['username' => $username])
            ->first();

        // ❌ Username not found
        if (!$user) {
            $this->Flash->error('Username not found.');
            return;
        }

        // ❌ Wrong password
        if (!password_verify($password, $user->password)) {
            $this->Flash->error('Incorrect password.');
            return;
        }

        // ✅ Login success
        $this->request->getSession()->write('Auth', [
            'user_id' => $user->user_id,
            'username' => $user->username,
            'role' => $user->role
        ]);

        if ($user->role == 1) {
            return $this->redirect('/admin');
        }

        return $this->redirect('/shop');
    }
}

// src/Controller/UsersController.php

public function logout()
{
    // Destroy session completely
    $session = $this->getRequest()->getSession();
    $session->destroy();

    // Redirect to the home page
    return $this->redirect('/');
}

  public function index()
{
    $users = $this->Users->find()
        ->order(['Users.created_at' => 'DESC']);

    $this->set(compact('users'));
}

    /**
     * Admin: view single user
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id);
        $this->set(compact('user'));
    }

    /**
     * Admin: edit user
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been updated.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be updated. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Admin: delete user
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }
}
