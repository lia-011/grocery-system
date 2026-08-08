<?php foreach ($products as $product): ?>
<div class="product-card"
     data-id="<?= $product->product_id ?>"
     data-name="<?= h($product->product_name) ?>"
     data-price="<?= h($product->price) ?>"
     data-image="<?= h($product->image) ?>">

    <?= $this->Html->image('products/' . $product->image) ?>

    <h4><?= h($product->product_name) ?></h4>
    <p>RM<?= h($product->price) ?></p> 

    <button class="add-to-cart-btn">
        Add to Cart
    </button>
</div>
<?php endforeach; ?>
