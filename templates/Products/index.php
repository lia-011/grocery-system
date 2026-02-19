<div class="products-header">
    <h1>Products</h1>
    <?= $this->Html->link('+ Add Product', ['action' => 'add'], ['class' => 'admin-btn add-btn']) ?>
</div>

<div class="product-list">

    <?php foreach ($products as $product): ?>
        <div class="product-card">

            <!-- Image -->
            <div class="product-image">
                <?= $this->Html->image('products/' . $product->image, ['alt' => h($product->product_name)]) ?>
            </div>

            <!-- Info -->
            <div class="product-info">
                <h3><?= h($product->product_name) ?></h3>

                <span class="product-category">
                    <?= h($product->category->category_name ?? '-') ?>
                </span>

                <p class="price-stock">
                    RM<?= h($product->price) ?> · <?= h($product->stock_quantity) ?> <?= h($product->unit) ?>
                </p>

                <p class="description">
                    <?= h($product->description) ?>
                </p>
            </div>

            <!-- Actions -->
            <div class="product-actions">
                <?= $this->Html->link('Edit', ['action' => 'edit', $product->product_id], ['class' => 'admin-btn edit-btn']) ?>
                <?= $this->Form->postLink('Delete', ['action' => 'delete', $product->product_id], ['confirm' => 'Are you sure?', 'class' => 'admin-btn delete-btn']) ?>
            </div>

        </div>
    <?php endforeach; ?>

</div>

<style>
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.products-header h1 {
    font-size: 32px;
    color: #2c3e50;
}

.admin-btn.add-btn {
    background-color: #27ae60;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    transition: 0.3s;
}

.admin-btn.add-btn:hover {
    background-color: #2ecc71;
}

/* Product Card Layout */
.product-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
}

.product-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(81, 212, 64, 0.6);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.product-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.product-info {
    padding: 15px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-info h3 {
    margin-bottom: 8px;
    font-size: 20px;
    color: #34495e;
}

.product-category {
    display: inline-block;
    background: #3498db;
    color: #fff;
    padding: 3px 8px;
    font-size: 12px;
    border-radius: 20px;
    margin-bottom: 10px;
    text-transform: uppercase;
}

.price-stock {
    font-weight: bold;
    margin-bottom: 10px;
    color: #2c3e50;
}

.description {
    font-size: 14px;
    color: #7f8c8d;
    flex: 1;
}

/* Actions Buttons */
.product-actions {
    display: flex;
    justify-content: space-around;
    padding: 15px 20px;
    border-top: 1px solid #eee;
}

.admin-btn.edit-btn {
    background-color: #2980b9;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    transition: 0.3s;
}

.admin-btn.edit-btn:hover {
    background-color: #3498db;
}

.admin-btn.delete-btn {
    background-color: #e74c3c;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    transition: 0.3s;
}

.admin-btn.delete-btn:hover {
    background-color: #c0392b;
}
</style>