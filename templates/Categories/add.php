<?= $this->Html->css('add-cate') ?>


<div class="admin-content">
    <h1><?= $this->request->getParam('action') === 'add' ? 'Add Category' : 'Edit Category' ?></h1>

    <!-- FLEX WRAPPER: Form + Image -->
    <div class="form-wrapper">
        <!-- LEFT: Form Fields -->
        <div class="form-left">
            <?= $this->Form->create($category, ['type' => 'file']) ?>

            <?= $this->Form->control('category_name', ['label' => 'Category Name']) ?>
            <?= $this->Form->control('description', ['type' => 'textarea', 'label' => 'Description']) ?>

            <div class="form-actions">
                <?= $this->Form->button('Save Category', ['class' => 'btn-update']) ?>
                <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'btn-cancel']) ?>
            </div>
        </div>

        <!-- RIGHT: Image Preview + Upload -->
        <div class="form-right">
            <div class="image-box">
                <?= $this->Html->image(
                    'categories/' . ($category->image ?? 'default.png'),
                    ['id' => 'imagePreview', 'alt' => 'Category Image']
                ) ?>
            </div>

            <?= $this->Form->control('image', [
                'type' => 'file',
                'label' => 'Upload Image',
                'id' => 'imageInput'
            ]) ?>

            <?= $this->Form->end() ?>
        </div>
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
