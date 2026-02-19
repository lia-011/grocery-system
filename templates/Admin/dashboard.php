<?= $this->Html->css('dashboard') ?>

<div class="admin-dashboard">

    <h1>Admin Dashboard</h1>
    <p class="subtitle">Welcome back, Admin</p>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<!-- Dashboard Search Bar -->
<div class="dashboard-search">
    <div class="search-wrapper">

        <form id="dashboardSearchForm" method="get" action="<?= $this->Url->build(['action'=>'dashboard']) ?>">
            <input type="text" name="q" id="searchInput" placeholder="Search..." value="<?= h($searchQuery ?? '') ?>">
            
            <select name="filter" id="searchFilter">
                <option value="all" <?= (isset($searchFilter) && $searchFilter=='all')?'selected':'' ?>>All</option>
                <option value="users" <?= (isset($searchFilter) && $searchFilter=='users')?'selected':'' ?>>Users</option>
                <option value="products" <?= (isset($searchFilter) && $searchFilter=='products')?'selected':'' ?>>Products</option>
                <option value="orders" <?= (isset($searchFilter) && $searchFilter=='orders')?'selected':'' ?>>Orders</option>
            </select>

            <button type="submit">
                <i class="fa fa-search"></i>
            </button>
        </form>

        <ul id="searchResults" class="search-results"></ul>

    </div>
</div>



<?php if ($searchQuery): ?>
<div class="search-results">
    <?php if (!empty($usersResults)): ?>
        <h4>Users</h4>
        <ul>
            <?php foreach ($usersResults as $user): ?>
                <li><?= h($user->username) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($productsResults)): ?>
        <h4>Products</h4>
        <ul>
            <?php foreach ($productsResults as $product): ?>
                <li><?= h($product->product_name) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($ordersResults)): ?>
        <h4>Orders</h4>
        <ul>
            <?php foreach ($ordersResults as $order): ?>
                <li>Order #<?= $order->order_id ?> - <?= h($order->user->username ?? 'Guest') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php endif; ?>


    <!-- Dashboard Stats Cards -->
   <div class="dashboard-cards">
    <div class="card">
        <div class="card-content">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-text">
                <h3>Total Users</h3>
                <p><?= $totalUsers ?></p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="card-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="card-text">
                <h3>Total Products</h3>
                <p><?= $totalProducts ?></p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="card-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="card-text">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?></p>
            </div>
        </div>
    </div>
</div>

    <!-- Charts Section -->
    <div class="charts">
       <div class="chart-card">
        <h3>Orders by Category</h3>
        <canvas id="ordersCategoryChart"></canvas>
    </div>

        <div class="chart-card">
            <h3>Orders Per Day (Last 7 Days)</h3>
            <canvas id="ordersPerDayChart"></canvas>
        
        <div class="chart-summary">
    <div class="summary-card">
        <h4>Today's Orders</h4>
        <p><?= $todaysOrders ?? 0 ?></p>
    </div>
        <div class="summary-card">
        <h4>Revenue Today</h4>
        <p>RM<?= number_format($revenueToday ?? 0, 2) ?></p>
    </div>
    <div class="summary-card">
        <h4>Total This Month</h4>
        <p><?= $totalOrdersThisMonth ?? 0 ?></p>
    </div>
</div>
</div>
        <div class="chart-card"> 
            <div style="height: 350px;">
            <h3>Top Selling Products</h3>
            <canvas id="topProductsChart"></canvas>
        </div>
         </div>
          </div>

    <!-- Recent Orders Table -->
    <div class="recent-orders">
        <h2>Recent Orders</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><?= $order->order_id ?></td>
                    <td><?= h($order->user->username ?? 'Guest') ?></td>
                    <td><?= date('d M Y', strtotime($order->order_date)) ?></td>
                    <td>RM<?= number_format($order->total_amount, 2) ?></td>
                    <td>
                        <span class="status-badge <?= strtolower($order->status) ?>">
                            <?= h($order->status) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?= $this->Html->link(
            'View All Orders',
            ['controller'=>'Orders','action'=>'index'],
            ['class'=>'btn btn-primary']
        ) ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Pie Chart
    new Chart(document.getElementById('ordersCategoryChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_keys($ordersByCategory)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($ordersByCategory)) ?>,
                backgroundColor: [ '#f1c40f',
                    '#3498db',
                    '#2ecc71', 
                    '#e74c3c', 
                    '#9b59b6', 
                    '#1abc9c',
                    '#e67e22', 
                    '#34495e'  ]
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 2500
            }
        }
    });

    // Line Chart
    new Chart(document.getElementById('ordersPerDayChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels7Days) ?>,
            datasets: [{
                label: 'Orders',
                data: <?= json_encode($ordersLast7Days) ?>,
                backgroundColor: 'rgba(38, 188, 30, 0.6)',
                borderColor: 'rgba(11, 88, 33, 0.87)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 2500,
                easing: 'easeInOutQuart'
            }
        }
    });

    // Bar Chart
    new Chart(document.getElementById('topProductsChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($topProductLabels) ?>,
            datasets: [{
                label: 'Total Sold',
                data: <?= json_encode($topProductData) ?>,
                backgroundColor: 'rgba(38, 188, 30, 0.6)',
                borderColor: 'rgba(11, 88, 33, 0.87)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>

<script>
$(function() {

  $('#dashboardSearchForm').on('submit', function(e) {
    e.preventDefault();
    var query = $('#searchInput').val();
    var filter = $('#searchFilter').val();

    $.ajax({
        url: "<?= $this->Url->build(['controller'=>'Admin','action'=>'searchDashboard']) ?>",
        type: 'GET',
        data: { q: query, filter: filter },
        success: function(response) {
            $('#searchResults').html(response).fadeIn();
        },
        error: function() {
            $('#searchResults').html('<li>No results found.</li>').fadeIn();
            }
        });

    });

});


$(document).click(function(e) {
    if (!$(e.target).closest('.dashboard-search').length) {
        $('#searchResults').fadeOut();
    }
});

</script>





