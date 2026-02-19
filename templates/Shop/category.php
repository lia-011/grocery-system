<?= $this->Html->script('shop') ?>
<?= $this->Html->css('category') ?>


<div class="shop-container">

    <!-- Back Button -->
    <div class="back-button" style="margin:20px;">
        <?= $this->Html->link('← Back to Shop', ['controller' => 'Shop', 'action' => 'index'], ['class' => 'btn-back']) ?>
    </div>

    <!-- Category Title -->
    <h2 style="text-align:center; margin-bottom:30px;">
        Products in "<?= h($category->category_name) ?>"
    </h2>

    <!-- Products Section -->
    <div class="product-list">
        <div class="product-cards">
            <?php foreach ($products as $product): ?>
            <div class="product-card"
                 data-id="<?= h($product->product_id) ?>"
                 data-name="<?= h($product->product_name) ?>"
                 data-price="<?= h($product->price) ?>"
                 data-image="<?= h($product->image) ?>">
                
                <?= $this->Html->image('products/' . $product->image, ['alt' => $product->product_name]) ?>
                
                <h3><?= h($product->product_name) ?></h3>
                <p class="price">RM<?= h($product->price) ?></p>
                <button class="add-to-cart-btn">🛒 Add to Cart</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Floating Cart Panel -->
<div id="floatingCart" class="floating-cart hidden">
    <h3>Your Cart</h3>
    <div id="cartItems"></div>
    <div class="cart-total">
        Total: RM<span id="cartTotal">0.00</span>
    </div>
    <button id="checkoutBtn">Checkout</button>
</div>

<?= $this->Html->script('shop') ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Reuse the same cart logic as your main shop page
    const cartPanel = document.getElementById('floatingCart');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');

    // Make cart global if not already
    window.cart = window.cart || {};

    function updateCartPanel() {
        cartItems.innerHTML = '';
        let total = 0;

        Object.values(window.cart).forEach(item => {
            const itemRow = document.createElement('div');
            itemRow.classList.add('cart-item');

            itemRow.innerHTML = `
                <img src="/grocery-market-system/img/products/${item.image}" alt="${item.name}" class="cart-item-img">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>RM${item.price.toFixed(2)} × <span class="qty">${item.quantity}</span></p>
                    <div class="qty-controls">
                        <button class="minus">-</button>
                        <button class="plus">+</button>
                    </div>
                </div>
            `;
            cartItems.appendChild(itemRow);
            total += item.price * item.quantity;

            itemRow.querySelector('.minus').addEventListener('click', () => {
                if (item.quantity > 1) {
                    item.quantity--;
                } else {
                    delete window.cart[item.id];
                }
                updateCartPanel();
            });

            itemRow.querySelector('.plus').addEventListener('click', () => {
                item.quantity++;
                updateCartPanel();
            });
        });

        cartTotal.textContent = total.toFixed(2);
        cartPanel.classList.toggle('hidden', Object.keys(window.cart).length === 0);
    }

    // Attach Add to Cart buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            const card = e.target.closest('.product-card');
            const id = card.dataset.id;

            if (window.cart[id]) {
                window.cart[id].quantity++;
            } else {
                window.cart[id] = {
                    id: id,
                    name: card.dataset.name,
                    price: parseFloat(card.dataset.price),
                    image: card.dataset.image,
                    quantity: 1
                };
            }
            updateCartPanel();
        });
    });

    // Checkout button
    document.getElementById('checkoutBtn').addEventListener('click', () => {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= $this->Url->build(['controller'=>'Cart','action'=>'checkout']) ?>';

        const cartInput = document.createElement('input');
        cartInput.type = 'hidden';
        cartInput.name = 'cart';
        cartInput.value = JSON.stringify(window.cart);

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_csrfToken';
        csrfInput.value = '<?= $this->request->getAttribute("csrfToken") ?>';

        form.appendChild(cartInput);
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
    });

    // Initial render if cart has items
    updateCartPanel();
});
</script>

