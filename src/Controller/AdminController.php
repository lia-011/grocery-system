<?php
declare(strict_types=1);

namespace App\Controller;

class AdminController extends AppController
{
    public function dashboard()
    {
        $this->viewBuilder()->setLayout('admin');

        // Admin-only protection
        if ($this->request->getSession()->read('Auth.role') !== 1) {
            $this->Flash->error('You are not authorized.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Fetch tables
        $usersTable = $this->fetchTable('Users');
        $productsTable = $this->fetchTable('Products');
        $ordersTable = $this->fetchTable('Orders');
        $orderItemsTable = $this->fetchTable('OrderItems');

        /*========================
           BASIC TOTALS
        ==========================*/
        $totalUsers = $usersTable->find()->count();
        $totalProducts = $productsTable->find()->count();
        $totalOrders = $ordersTable->find()->count();

        /*========================
           RECENT ORDERS
        ==========================*/
        $recentOrders = $ordersTable->find()
            ->contain(['Users'])
            ->order(['order_date' => 'DESC'])
            ->limit(5)
            ->all();

        /*========================
           ORDERS BY CATEGORY
        ==========================*/
        $ordersByCategoryQuery = $orderItemsTable->find()
            ->select([
                'category_name' => 'Categories.category_name',
                'total_orders' => $orderItemsTable->find()->func()->count('OrderItems.order_item_id')
            ])
            ->leftJoinWith('Products.Categories')
            ->group(['Categories.category_id', 'Categories.category_name'])
            ->enableAutoFields(false)
            ->all();

        $ordersByCategory = [];
        foreach ($ordersByCategoryQuery as $row) {
            $ordersByCategory[$row->category_name] = $row->total_orders;
        }

        /*========================
           ORDERS LAST 7 DAYS
        ==========================*/
        $labels7Days = [];
        $ordersLast7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $count = $ordersTable->find()
                ->where(['DATE(order_date)' => $date])
                ->count();

            $labels7Days[] = date('d M', strtotime($date));
            $ordersLast7Days[] = $count;
        }

        /*========================
           TOP SELLING PRODUCTS
        ==========================*/
        $topProductsQuery = $orderItemsTable->find()
            ->select([
                'product_name' => 'Products.product_name',
                'total_sold' => $orderItemsTable->find()->func()->sum('OrderItems.quantity')
            ])
            ->leftJoinWith('Products')
            ->group(['Products.product_id', 'Products.product_name'])
            ->order(['total_sold' => 'DESC'])
            ->limit(5)
            ->enableAutoFields(false)
            ->all();

        $topProductLabels = [];
        $topProductData = [];
        foreach ($topProductsQuery as $row) {
            $topProductLabels[] = $row->product_name ?? 'Unknown';
            $topProductData[] = (int)$row->total_sold;
        }

        /*========================
           TODAY & MONTH STATS
        ==========================*/
        $todaysOrders = $ordersTable->find()
            ->where(['DATE(order_date)' => date('Y-m-d')])
            ->count();

        $revenueToday = $ordersTable->find()
            ->where(['DATE(order_date)' => date('Y-m-d')])
            ->select(['total' => $ordersTable->find()->func()->sum('total_amount')])
            ->first()
            ->total ?? 0;

        $totalOrdersThisMonth = $ordersTable->find()
            ->where(['MONTH(order_date)' => date('m'), 'YEAR(order_date)' => date('Y')])
            ->count();

        /*========================
           PASS DATA TO VIEW
        ==========================*/
        $searchQuery = '';
    $searchFilter = 'all';
    $this->set(compact(
    'totalUsers',
    'totalProducts',
    'totalOrders',
    'recentOrders',
    'labels7Days',
    'ordersLast7Days',
    'topProductLabels',
    'topProductData',
    'ordersByCategory',
    'todaysOrders',
    'revenueToday',
    'totalOrdersThisMonth',
    'searchQuery',
    'searchFilter'  
));

    }

  public function searchDashboard()
{
    // Use AJAX layout if this is an AJAX search
    $this->viewBuilder()->setLayout('ajax');

    // Get search query and filter from URL
    $q = $this->request->getQuery('q') ?? '';
    $filter = $this->request->getQuery('filter') ?? 'all';

    $usersResults = $productsResults = $ordersResults = [];

    // USERS search
    if ($filter === 'users' || $filter === 'all') {
        $usersTable = $this->fetchTable('Users');
        $usersResults = $usersTable
            ->find()
            ->where(function ($exp) use ($q) {
                return $exp->like('username', '%' . $q . '%');
            })
            ->limit(10)
            ->all();
    }

    // PRODUCTS search
    if ($filter === 'products' || $filter === 'all') {
        $productsTable = $this->fetchTable('Products');
        $productsResults = $productsTable
            ->find()
            ->where(function ($exp) use ($q) {
                return $exp->like('product_name', '%' . $q . '%');
            })
            ->limit(10)
            ->all();
    }

    // ORDERS search
    if ($filter === 'orders' || $filter === 'all') {
        $ordersTable = $this->fetchTable('Orders');
        $ordersResults = $ordersTable
            ->find()
            ->contain(['Users']) // join Users table
            ->where(function ($exp) use ($q) {
                $conditions = ['Users.username LIKE' => "%$q%"];
                if (is_numeric($q)) {
                    $conditions['Orders.order_id'] = $q;
                }
                // Use 'OR' array format to combine multiple conditions
                return $exp->add(['OR' => $conditions]);
            })
            ->limit(10)
            ->all();
    }

    // Pass all results and the original query/filter back to the view
    $this->set(compact('usersResults', 'productsResults', 'ordersResults', 'q', 'filter'));
}
}