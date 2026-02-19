<?= $this->Html->css('checkout') ?>

<div class="cart-container">
    <h1>Your Cart</h1>

    <?php if (empty($cart)): ?>
        <p class="empty-cart">Your cart is empty.</p>
        <?= $this->Html->link('Back to Shop', ['controller' => 'Shop', 'action' => 'index'], ['class' => 'btn']) ?>
    <?php else: ?>

    <div class="cart-list">
        <?php $total = 0; ?>

        <?php foreach ($cart as $item): ?>
            <?php $subtotal = $item['price'] * $item['quantity']; ?>
            <?php $total += $subtotal; ?>

            <div class="cart-item">
                <img src="/img/products/<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>">

                <div class="cart-info">
                    <h3><?= h($item['product_name']) ?></h3>
                    <p>RM<?= number_format($item['price'], 2) ?></p>
                    <p>Qty: <?= $item['quantity'] ?></p>
                </div>

                <div class="cart-subtotal">
                    RM<?= number_format($subtotal, 2) ?>
                </div>

                <?= $this->Html->link(
                    'Remove',
                    ['action' => 'remove', $item['product_id']],
                    ['class' => 'btn-remove']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-summary">
        <h2>Total: RM<?= number_format($total, 2) ?></h2>

        <?= $this->Html->link(
            'Proceed to Checkout',
            ['controller' => 'Orders', 'action' => 'checkout'],
            ['class' => 'btn-checkout']
        ) ?>
    </div>

    <?php endif; ?>
</div>


