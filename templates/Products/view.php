
<?= $this->Html->css('search') ?>

    <?= $this->Html->css('admin-product') ?>

<div class="product-card">
    <div class="product-flex">

        <!-- LEFT SIDE IMAGE -->
        <div class="product-image">
            <?php if (!empty($product->image)): ?>
                <?= $this->Html->image('products/' . $product->image, [
                    'alt' => $product->product_name
                ]) ?>
            <?php else: ?>
                <?= $this->Html->image('no-image.png') ?>
            <?php endif; ?>
        </div>

        <!-- RIGHT SIDE CONTENT -->
        <div class="product-info">

            <h3><?= h($product->product_name) ?></h3>

            <table>
                <tr>
                    <th><?= __('Category') ?></th>
                    <td>
                        <?= $product->hasValue('category')
                            ? h($product->category->category_name)
                            : 'No Category' ?>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Unit') ?></th>
                    <td><?= h($product->unit) ?></td>
                </tr>
                <tr>
                    <th><?= __('Product ID') ?></th>
                    <td><?= $product->product_id ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td>RM <?= number_format($product->price, 2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Quantity') ?></th>
                    <td><?= $product->stock_quantity ?></td>
                </tr>
            </table>

            <div class="product-description">
                <strong><?= __('Description') ?></strong>
                <?= $this->Text->autoParagraph(h($product->description)); ?>
            </div>

        </div>

    </div>
    <?= $this->Html->link(
    '← Back to Dashboard',
    ['controller' => 'Admin', 'action' => 'dashboard'],
    ['class' => 'btn-back']
) ?>
</div>
