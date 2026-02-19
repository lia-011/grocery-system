<?php
$siteTitle = 'Grocery Market System';
$user = $this->request->getAttribute('identity');
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?= $this->Html->css(['shop']) ?>
    <?= $this->Html->script(['shop', 'navbar']) ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>">
                <?= $this->Html->image('logo.png', ['alt' => 'Grocery Market', 'class' => 'logo-img']) ?>
            </a>
        </div>
        <div class="nav-right">
            <?= $this->Html->link('Shop', ['controller' => 'Shop', 'action' => 'index']) ?>
            <?= $this->Html->link('About Us', '/pages/about') ?>
           <?= $this->Html->link('My Orders', [
    'controller' => 'Orders',
    'action' => 'myOrders'
    ]) ?>
   <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout']) ?>


   
    
    <div class="nav-search-wrapper">
    <span class="nav-search-icon">🔍</span>
    <div id="searchResults" class="search-results"></div>

    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => ['controller' => 'Shop', 'action' => 'index']
    ]) ?>

    <input type="text"
           name="q"
           class="nav-search-input"
           placeholder="Search products..."
           autocomplete="off">

    <!-- Advanced filter panel -->
    <div id="nav-search-panel" class="nav-search-panel">
        <input type="number" name="min_price" placeholder="Min price">
        <input type="number" name="max_price" placeholder="Max price">
        <button type="submit">Search</button>
    </div>

    <?= $this->Form->end() ?>
</div>
</nav>


    <!-- Main content (shop page) -->
    <main class="main">
        <?= $this->fetch('content') ?>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <p>© 2025 Grocery Market System. All rights reserved.</p>
    </footer>
