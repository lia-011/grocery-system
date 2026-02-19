<?= $this->Html->css('view') ?>

<div class="admin-content">

    <h2>User Details</h2>

    <div class="user-card">

        <div class="user-info">
            <table class="admin-table">
                <tr>
                    <th>Username</th>
                    <td><?= h($user->username) ?></td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td><?= h($user->phone ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td><?= h($user->address ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td><?= $user->role == 1 ? 'Admin' : 'User' ?></td>
                </tr>

                <tr>
                    <th>Joined</th>
                    <td><?= date('d M Y', strtotime($user->created_at)) ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td><?= $user->active ? 'Active' : 'Inactive' ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div style="margin-top:20px;">
        <?= $this->Html->link(
            'Back to Users',
            ['action' => 'index'],
            ['class' => 'btn btn-secondary']
        ) ?>
    </div>

</div>

