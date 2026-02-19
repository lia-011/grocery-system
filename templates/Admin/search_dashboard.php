<?php if (!empty($usersResults)): ?>
    <li class="search-category">Users</li>
    <?php foreach ($usersResults as $user): ?>
        <li class="search-item">
            <?= $this->Html->link(h($user->username), ['controller'=>'Users','action'=>'view', $user->user_id]) ?>
        </li>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($productsResults)): ?>
    <li class="search-category">Products</li>
    <?php foreach ($productsResults as $product): ?>
        <li class="search-item">
            <?= $this->Html->link(h($product->product_name), ['controller'=>'Products','action'=>'view', $product->product_id]) ?>
        </li>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($ordersResults)): ?>
    <li class="search-category">Orders</li>
    <?php foreach ($ordersResults as $order): ?>
        <li class="search-item">
            <?= $this->Html->link("Order #{$order->order_id} - ".($order->user->username ?? 'Unknown'), ['controller'=>'Orders','action'=>'view', $order->order_id]) ?>
        </li>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (empty($usersResults) && empty($productsResults) && empty($ordersResults)): ?>
    <li class="search-item">No results found for "<?= h($q) ?>"</li>
<?php endif; ?>
