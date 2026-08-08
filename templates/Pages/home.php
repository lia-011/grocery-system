<?= $this->Html->css('style') ?>
<?= $this->Html->script('script') ?>

<?php
$this->assign('title', 'Welcome');
?>
  <nav class="top-nav">
        <div class="top-nav-title">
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
        <?= $this->Html->link('Register', ['controller' => 'Users', 'action' => 'register'], ['class' => 'nav-link']) ?>
        </div>
         </nav>
<section class="hero-split">
    <div class="hero-left">
        <h1>WELCOME TO Farmé</h1>
        <p>
             Bringing fresh groceries, great deals, and smart store management together —
                all in one place.
        </p>

        <a href="<?= $this->Url->build('/users/login') ?>" class="btn-login">Log in</a>
    </div>

    <div class="hero-right">
        <img src="<?= $this->Url->image('grocery.png') ?>" alt="Grocery Market">
    </div>
</section>
