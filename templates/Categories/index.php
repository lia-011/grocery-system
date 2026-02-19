<?= $this->Html->css('index-cate') ?>

    <div class="admin-header">
        <h1>Manage Categories</h1>

        <?= $this->Html->link(
            'Add Category',
            ['action' => 'add'],
            ['class' => 'admin-btn add-btn']
        ) ?>
    </div>

    <div class="product-list">
        <?php foreach ($categories as $category): ?>
        <div class="product-row">

            <div class="product-image">
                <?= $this->Html->image(
                    'categories/' . ($category->image ?? 'default.png')
                ) ?>
            </div>

            <div class="product-info">
                <h3><?= h($category->category_name) ?></h3>
                <p class="description"><?= h($category->description) ?></p>
            </div>

            <div class="product-actions">
                <?= $this->Html->link('Edit', ['action' => 'edit', $category->category_id], ['class' => 'admin-btn edit-btn']) ?>

                <?= $this->Form->postLink(
                    'Delete',
                    ['action' => 'delete', $category->category_id],
                    [
                        'confirm' => 'Are you sure?',
                        'class' => 'admin-btn delete-btn'
                    ]
                ) ?>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

</div>
