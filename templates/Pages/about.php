<div class="about-container">

    <!-- Hero Section -->
    <div class="hero">
        <h1>About Our Project</h1>
        <p>This Grocery Market System is a university project designed to simulate a real-world e-commerce platform with features such as product search, cart management, and checkout. Our team focused on creating a functional and user-friendly interface while demonstrating good programming practices using CakePHP, JavaScript, and CSS.</p>
    </div>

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
   <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout']) ?>
</div>
</nav>
    <!-- Team Section -->
    <div class="team-section">
        <h2>Meet the Team</h2>
        <div class="team-cards">

            <div class="team-card">
                <img src="/grocery-market-system/img/SYAZWAN.png" alt="Member 1">
                <h3>SYAZWAN AQIM</h3>
                <p>System Developer</p>
            </div>

            <div class="team-card">
                <img src="/grocery-market-system/img/TASNIM.png" alt="Member 2">
                <h3>NURATIQAH TASNIM BINTI ESWADI</h3>
                <p>Project Coordinator</p>
            </div>

            <div class="team-card">
                <img src="/grocery-market-system/img/FATIN.png" alt="Member 3">
                <h3>NUR FATIN ALYAA BINTI MOHD ZAMRI</h3>
                <p>Database Developer</p>
            </div>

            <div class="team-card">
                <img src="/grocery-market-system/img/ANIS.png" alt="Member 4">
                <h3>NUR ANIS SABRINA BINTI MANHAIRI</h3>
                <p>Documentation & Testing</p>
            </div>

        </div>
    </div>

</div>

<style>

html, body {
    background: #f4f6f8;
}
.about-container {
    width: 1000px;
    margin: 50px auto;
    padding: 20px;
    font-family: 'Poppins';
}

.hero {
    text-align: center;
    margin-bottom: 10px;
}

.team-card img {
    width: 150px;        
    height: 150px;        
    object-fit: contain;  
    border-radius: 10%;   
    margin-bottom: 15px;
}
.hero h1 {
    font-size: 36px;
    font-weight: bold;
    color: #27ae60;
    margin-top: 80px;
}

.hero p {
    font-size: 16px;
    color: #555;
    margin-top: 30px;
}

.team-section {
    text-align: center;
    margin-top: 10px;
}

.team-section h2 {
    font-size: 28px;
    color: #333;
    margin-bottom: 30px;
}

.team-cards {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
}

.team-card {
    background: #fff;
    border-radius: 15px;
    border: 2px solid #42a46b8c;
    padding: 20px;
    width: 220px;
    box-shadow: 0 15px 30px rgba(73, 186, 58, 0.45);
    transition: transform 0.3s ease;
}

.team-card:hover {
    transform: translateY(-5px);
}

.team-card h3 {
    margin: 0;
    color: #27ae60;
    font-size: 16px;
    font-weight: bold;
}

.team-card p {
    margin-top: 5px;
    font-size: 14px;
    color: #555;
}

.project-info h2 {
    text-align: center;
    font-size: 28px;
    color: #333;
    margin-bottom: 20px;
}

.project-info ul {
    max-width: 600px;
    margin: 0 auto;
    list-style: disc inside;
    color: #555;
    font-size: 16px;
}
</style>
