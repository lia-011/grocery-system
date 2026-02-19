<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <?= $this->Html->css('admin') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="admin-body">

<div class="admin-sidebar">
    <div class="sidebar-logo">
        <?= $this->Html->image('logo.png', ['alt' => 'Logo']) ?>
    </div>

    <nav class="sidebar-menu">
        <?= $this->Html->link('Dashboard', ['controller' => 'Admin', 'action' => 'dashboard']) ?>
        <?= $this->Html->link('Products', ['controller' => 'Products', 'action' => 'index']) ?>
        <?= $this->Html->link('Categories', ['controller' => 'Categories', 'action' => 'index']) ?>
        <?= $this->Html->link('Orders', ['controller' => 'Orders', 'action' => 'index']) ?>
        <?= $this->Html->link('Users', ['controller' => 'Users', 'action' => 'index']) ?>
    </nav>
</div>

<div class="sidebar-logout">
    <?= $this->Html->link(
        '<i class="fas fa-sign-out-alt"></i> Logout',
        ['controller' => 'Users', 'action' => 'logout'],
        ['escape' => false, 'class' => 'sidebar-link']
    ) ?>
</div>

<div class="admin-content">
    <?= $this->fetch('content') ?>
</div>

<?= $this->fetch('script') ?>
</body>
</html>
