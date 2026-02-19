<?= $this->Html->css('edit-products') ?>

<div class="admin-content">
    <h1>Edit Product</h1>

    <?= $this->Form->create($product, ['type' => 'file']) ?>
    <div class="product-form-wrapper">

        <!-- LEFT: FORM FIELDS -->
        <div class="form-left">
            <?= $this->Form->control('product_name', ['label' => 'Product Name']) ?>
            <?= $this->Form->control('price', ['label' => 'Price']) ?>

           <div class="form-row">
            <?= $this->Form->control('stock_quantity', ['label' => 'Stock']) ?>
            <?= $this->Form->control('unit', ['label' => 'Unit']) ?>
            </div>

            <?= $this->Form->control('category_id', [
                'type' => 'select',
                'options' => $categories,
                'empty' => 'Select Category'
            ]) ?>

            <?= $this->Form->control('description', ['type' => 'textarea']) ?>

            <div class="form-actions">
                <?= $this->Form->button('Update', ['class' => 'btn-update']) ?>
                <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'admin-btn delete-btn']) ?>
            </div>
        </div>

        <!-- RIGHT: IMAGE + UPLOAD -->
        <div class="form-right">
            <div class="image-box">
                <?= $this->Html->image(
                    'products/' . ($product->image ?? 'default.png'),
                    ['id' => 'imagePreview', 'alt' => 'Product Image']
                ) ?>
            </div>

            <?= $this->Form->control('image', [
                'type' => 'file',
                'label' => 'Upload Image',
                'id' => 'imageInput'
            ]) ?>
        </div>

    </div>

    <?= $this->Form->end() ?>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('imagePreview').src = e.target.result;
    }
    reader.readAsDataURL(file);
});
</script>
