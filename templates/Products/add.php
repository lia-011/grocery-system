<?= $this->Html->css('add-products') ?>

<div class="admin-content">
    <h1>Add Product</h1>

    <div class="product-form-wrapper">
        <?= $this->Form->create($product, [
            'type' => 'file',
            'class' => 'add-product-form' 
        ]) ?>

        <!-- LEFT -->
        <div class="form-left">
            <?= $this->Form->control('product_name') ?>
            <?= $this->Form->control('price') ?>

           <div class="form-row">
            <?= $this->Form->control('stock_quantity', ['label' => 'Stock']) ?>
            <?= $this->Form->control('unit', ['label' => 'Unit']) ?>
            </div>

            <?= $this->Form->control('category_id', [
                'type' => 'select',
                'options' => $categories
            ]) ?>

            <?= $this->Form->control('description', ['type' => 'textarea']) ?>

            <?= $this->Form->button('Add Product', ['class' => 'btn-update']) ?>
        </div>

        <!-- RIGHT -->
        <div class="form-right">
            <div class="image-box">
                <?= $this->Html->image(
                    'products/default.png',
                    ['id' => 'imagePreview']
                ) ?>
            </div>

            <?= $this->Form->control('image', [
                'type' => 'file',
                'id' => 'imageInput',
                'label' => 'Upload Image'
            ]) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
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