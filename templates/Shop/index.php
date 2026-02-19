
<?= $this->Html->css('shop') ?>

<div class="shop-container">

<!-- Featured Slider --> 

<div class="featured-slider">
    <div class="slides">
        <?= $this->Html->image('/img/img1.png', ['alt' => 'Slider 1']) ?>
        <?= $this->Html->image('/img/img2.png', ['alt' => 'Slider 2']) ?>
        <?= $this->Html->image('/img/img3.png', ['alt' => 'Slider 3']) ?>
    </div>

    <!-- Optional: Previous / Next buttons -->
    <button class="prev-slide">&#10094;</button>
    <button class="next-slide">&#10095;</button>
</div>

<!-- Categories Section -->
<div class="categories">
    <h2>Shop by Category</h2>
    <div class="category-cards">
        <?php foreach ($categories as $category): ?>
        <div class="category-card">
            <?= $this->Html->image(
                'categories/' . $category->image,
                ['alt' => $category->category_name]
            ) ?>
            <h3><?= h($category->category_name) ?></h3>
            <p><?= h($category->description) ?></p>

            <?= $this->Html->link(
                'See All',
                ['controller' => 'Shop', 'action' => 'category', $category->category_id],
                ['class' => 'btn-see-all']
            ) ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="shop-container">

    <!-- Products Section -->
    <div class="product-list">
        <h2>
    <?= !empty($this->request->getQuery('q')) 
        ? 'Search Results for "' . h($this->request->getQuery('q')) . '"' 
        : 'All Products' ?>
</h2>

        <div class="product-cards">
            <?php foreach ($products as $product): ?>
            <div class="product-card"
                 data-id="<?= h($product->product_id) ?>"
                 data-name="<?= h($product->product_name) ?>"
                 data-price="<?= h($product->price) ?>"
                 data-image="<?= h($product->image) ?>">
                
                <?= $this->Html->image(
                    'products/' . $product->image,
                    ['alt' => $product->product_name]
                ) ?>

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
    // Make cart and updateCartPanel global
    const cart = {}; 
    const cartPanel = document.getElementById('floatingCart');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');

    function updateCartPanel() {
        cartItems.innerHTML = '';
        let total = 0;

        Object.values(cart).forEach(item => {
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
                    delete cart[item.id];
                }
                updateCartPanel();
            });

            itemRow.querySelector('.plus').addEventListener('click', () => {
                item.quantity++;
                updateCartPanel();
            });
        });

        cartTotal.textContent = total.toFixed(2);
        cartPanel.classList.toggle('hidden', Object.keys(cart).length === 0);
    }

    // Add to Cart for existing products
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            const card = e.target.closest('.product-card');
            const id = card.dataset.id;

            if (cart[id]) {
                cart[id].quantity++;
            } else {
                cart[id] = {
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
</script>
<script>
    document.getElementById('checkoutBtn').addEventListener('click', () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= $this->Url->build(['controller'=>'Cart','action'=>'checkout']) ?>';

    // CART DATA
    const cartInput = document.createElement('input');
    cartInput.type = 'hidden';
    cartInput.name = 'cart';
    cartInput.value = JSON.stringify(cart);

    // ✅ CSRF TOKEN (THIS FIXES THE ERROR)
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_csrfToken';
    csrfInput.value = '<?= $this->request->getAttribute("csrfToken") ?>';

    form.appendChild(cartInput);
    form.appendChild(csrfInput);

    document.body.appendChild(form);
    form.submit();
});
document.getElementById('placeOrderBtn').addEventListener('click', () => {
    // Show animation overlay
    document.getElementById('orderSuccessOverlay').classList.remove('hidden');

    // Optionally, auto-hide after 3 seconds
    setTimeout(() => {
        document.getElementById('orderSuccessOverlay').classList.add('hidden');
    }, 3000);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const slidesContainer = document.querySelector('.featured-slider .slides');
    const slides = document.querySelectorAll('.featured-slider .slides img');
    const prevBtn = document.querySelector('.prev-slide');
    const nextBtn = document.querySelector('.next-slide');
    let currentIndex = 0;

    function showSlide(index) {
        const width = slides[0].clientWidth;
        slidesContainer.style.transform = `translateX(-${width * index}px)`;
    }

    // Auto slide every 5 seconds
    setInterval(() => {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }, 5000);

    // Prev / Next buttons
    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    });
    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    });

    // Initial slide
    showSlide(currentIndex);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('.nav-search-input');
    const panel = document.getElementById('nav-search-panel');
    const resultsBox = document.getElementById('searchResults'); // container for dynamic results

    // Show panel when clicking input
    input.addEventListener('focus', () => {
        panel.classList.add('show');
    });

    // Hide panel when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-search-wrapper')) {
            panel.classList.remove('show');
            resultsBox.classList.remove('show');
        }
    });

    // Search on keyup
    input.addEventListener('keyup', function() {
        const query = this.value.trim();

        if (query.length < 2) {
            resultsBox.classList.remove('show');
            resultsBox.innerHTML = '';
            return;
        }

 fetch(`/grocery-market-system/shop/search?q=${query}`)
.then(response => response.text())
.then(data => {
    resultsBox.innerHTML = data;
    resultsBox.classList.add('show');

    // Only attach the same click listener as your product page
resultsBox.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', e => {
        const card = e.target.closest('.product-card');
        const id = card.dataset.id;

        if (cart[id]) {
            cart[id].quantity++;
        } else {
            cart[id] = {
                id: id,
                name: card.dataset.name,
                price: parseFloat(card.dataset.price),
                image: card.dataset.image,
                quantity: 1
            };
        }

        updateCartPanel(); // calls your existing floating cart logic
    });
});

});

    });
    });
</script>
<script>

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-search-wrapper')) {
            resultsBox.classList.remove('show');
        }
    });


</script>









