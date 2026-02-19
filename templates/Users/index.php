<?= $this->Html->css('admin') ?>

<div class="admin-content">

    <div class="admin-header">
        <h2>Users Management</h2>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= h($user->user_id) ?></td>

                <td><?= h($user->username) ?></td>

                <td>
                    <?php if ($user->role == 1): ?>
                        <span class="badge admin-badge">Admin</span>
                    <?php else: ?>
                        <span class="badge user-badge">User</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?= $user->created_at ? date('d M Y', strtotime($user->created_at)) : '-' ?>
                </td>

                <td>
                    <?= $this->Html->link(
                        'View',
                        ['action' => 'view', $user->user_id],
                        ['class' => 'btn btn-sm btn-primary']
                    ) ?>

                    <?= $this->Form->postLink(
                        'Delete',
                        ['action' => 'delete', $user->user_id],
                        [
                            'confirm' => 'Are you sure?',
                            'class' => 'btn btn-sm btn-danger'
                        ]
                    ) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
