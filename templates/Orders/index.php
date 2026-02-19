<?= $this->Html->css('order') ?>
    <div class="admin-header">
        <h2>Orders</h2>
    </div>
        <table class="admin-table">
            <thead>
                <tr>
                   <th>User</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= h($order->user->username ?? 'Guest') ?></td>
                    <td><?= date('d M Y', strtotime($order->order_date)) ?></td>
                    <td><strong>RM<?= number_format($order->total_amount, 2) ?></strong></td>
                    <td><?= h($order->payment_method) ?></td>
                    <td>
                        <span class="status-badge <?= strtolower($order->status) ?>">
                            <?= h($order->status) ?>
                        </span>
                    </td>
                    <td>
                        <?= $this->Html->link(
                            'View',
                            ['action' => 'view', $order->order_id],
                            ['class' => 'btn btn-sm btn-primary']
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
