<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CoffeeKu</title>

<style>
html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f5f5;
}

/* Navbar */
nav {
    position: fixed;
    width: 100%;
    top: 0;
    background: #3e2723;
    padding: 15px;
    text-align: center;
    z-index: 1000;
}

nav a {
    color: white;
    margin: 0 15px;
    text-decoration: none;
    font-weight: bold;
}

nav a:hover {
    color: #ffcc80;
}

/* Hero */
.hero {
    height: 100vh;
    background: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93') center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
}

.hero h1 {
    font-size: 50px;
}

/* Section */
section {
    padding: 80px 20px;
    text-align: center;
}

h2 {
    color: #3e2723;
}

/* Menu */
.menu {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    background: white;
    padding: 15px;
    border-radius: 15px;
    width: 220px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card img {
    width: 100%;
    border-radius: 10px;
}

/* Footer */
footer {
    background: #3e2723;
    color: white;
    padding: 20px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav>
    <a href="#home">Home</a>
    <a href="#menu">Menu</a>
    <a href="#kontak">Kontak</a>
</nav>

<!-- Hero -->
<div id="home" class="hero">
    <div>
        <h1>☕ CoffeeKu</h1>
        <p>Nikmati kopi terbaik setiap hari</p>
    </div>
</div>

<!-- Menu -->
<section id="menu">
    <h2>Menu Favorit</h2>

    <div class="menu">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348">
            <h3>Espresso</h3>
            <p>Rp15.000</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1498804103079-a6351b050096">
            <h3>Latte</h3>
            <p>Rp22.000</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735">
            <h3>Cappuccino</h3>
            <p>Rp20.000</p>
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="kontak">
    <h2>Kontak Kami</h2>
    <p>📍 Jl. Kopi No.123</p>
    <p>📞 0812-3456-7890</p>
    <p>📧 coffeeku@gmail.com</p>
</section>

<!-- Footer -->
<footer>
    <p>© 2026 CoffeeKu</p>
</footer>

</body>
</html>