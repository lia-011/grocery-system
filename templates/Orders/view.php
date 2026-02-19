<?= $this->Html->css('vieworder') ?>

        <h1>Order Details</h1>

        <!-- Order Info -->
        <div class="card">
            <h3>Order Information</h3>

            <table class="info-table">
                <tr>
                    <th>Order ID</th>
                    <td>#<?= h($order->order_id) ?></td>
                </tr>
                <tr>
                    <th>Customer</th>
                    <td><?= h($order->user->username ?? 'Guest') ?></td>
                </tr>
                <tr>
                    <th>Order Date</th>
                    <td><?= h($order->order_date) ?></td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td><?= h($order->payment_method) ?></td>
                </tr>
               <tr>
    <th>Status</th>
    <td>

    <?= $this->Form->create(null, ['url' => ['action' => 'updateStatus', $order->order_id]]) ?>
        <?= $this->Form->select('status', [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'shipped' => 'Shipped',
            'completed' => 'Completed'
        ], ['value' => $order->status]) ?>
        <?= $this->Form->button('Update', ['class' => 'btn-primary']) ?>
    <?= $this->Form->end() ?>
</td>
</tr>
                <tr>
                    <th>Total Amount</th>
                    <td><strong>RM<?= number_format($order->total_amount, 2) ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- Order Items -->
        <div class="card">
            <h3>Ordered Items</h3>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (!empty($order->order_items)): ?>
                    <?php foreach ($order->order_items as $item): ?>
                        <tr>
                            <td><?= h($item->product->product_name ?? 'Deleted Product') ?></td>
                            <td>RM<?= number_format($item->product->price ?? 0, 2) ?></td>
                            <td><?= h($item->quantity) ?></td>
                            <td>RM<?= number_format($item->subtotal, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            No items found for this order.
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div style="margin-top:20px;">
            <?= $this->Html->link(
                '← Back to Orders',
                ['action' => 'index'],
                ['class' => 'btn-secondary']
            ) ?>
        </div>

    </div>
</div>
