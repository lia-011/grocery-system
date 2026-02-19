
<?= $this->Html->css('checkout') ?>
<div class="checkout-container">

    <!-- Order Summary -->
    <div class="checkout-box">
        <h3>Order Summary</h3>

        <?php foreach ($cart as $item): ?>
            <div class="checkout-item">
                <img src="/grocery-market-system/img/products/<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>">
                <div>
                    <strong><?= h($item['name']) ?></strong><br>
                    Quantity: <?= h($item['quantity']) ?><br>
                    RM<?= number_format($item['price'], 2) ?>
                </div>
                <div class="item-subtotal">
                    RM<?= number_format($item['price'] * $item['quantity'], 2) ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="checkout-total">
            Total: <strong>RM<?= number_format($total, 2) ?></strong>
        </div>
    </div>

    <!-- Checkout Form -->
   <?= $this->Form->create(null, ['url' => ['controller' => 'Orders', 'action' => 'place']]) ?>


        <?= $this->Form->hidden('cart', ['value' => json_encode($cart)]) ?>
        <?= $this->Form->hidden('total_amount', ['value' => $total]) ?>

    <?= $this->Form->radio(
    'payment_method',
    [
        'E-Wallet' => 'E-Wallet',
        'Online Banking' => 'Online Banking',
        'Card' => 'Card',
    ],
    [
        'required' => true
    ]
) ?>
      <button type="submit" class="place-order-btn">
    Place Order
    </button>

        <?= $this->Form->end() ?>
        </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const placeBtn = document.querySelector('.place-order-btn');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');

    placeBtn.disabled = true;
    placeBtn.style.opacity = '0.6';
    placeBtn.style.cursor = 'not-allowed';

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            placeBtn.disabled = false;
            placeBtn.style.opacity = '1';
            placeBtn.style.cursor = 'pointer';
        });
    });
});
</script>

