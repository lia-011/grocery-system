<?= $this->Html->css('myorder') ?>

<div class="shop-container">

    <!-- Greeting -->
  <div class="greeting-card">
    <div>
        Hi, <?= h($auth['username']) ?> 👋
    </div>
    <div class="emoji">🌟</div>
</div>

    <h2 class="page-title">My Orders</h2>

    <div class="orders-grid">
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <h3>Order #<?= h($order->order_id) ?></h3>
                    <p>Date: <?= date('d/m/Y H:i', strtotime($order->order_date)) ?></p>
                    <p>Status: <span class="status <?= strtolower($order->status) ?>"><?= h($order->status) ?></span></p>

                    <h4>Items:</h4>
                    <ul class="order-items">
                        <?php foreach ($order->order_items as $item): ?>
                            <li>
                                <?= h($item->product->product_name) ?> × <?= h($item->quantity) ?> 
                                (RM<?= number_format($item->price,2) ?> each)
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php
                        $total = 0;
                        foreach ($order->order_items as $item) {
                            $total += $item->price * $item->quantity;
                        }
                    ?>
                    <p class="order-total">Total: RM<?= number_format($total,2) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You have no orders yet.</p>
        <?php endif; ?>
    </div>

</div>
