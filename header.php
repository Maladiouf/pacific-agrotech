<?php
$page_actuelle = basename($_SERVER['PHP_SELF']);
?>
<style>
    .navbar { background: #1b5e20; color: white; padding: 14px 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
    .navbar .brand { font-size: 20px; font-weight: bold; color: white; text-decoration: none; display: flex; align-items: center; gap: 8px; }
    .nav-links { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .nav-links a { color: white; text-decoration: none; font-size: 14px; font-weight: bold; padding: 8px 13px; border-radius: 5px; transition: background 0.2s; }
    .nav-links a:hover { background: #2e7d32; }
    .nav-links a.actif { background: #ffffff; color: #1b5e20; }
    .nav-links a.btn-inscrire { background: #e65100; color: white; }
    .nav-links a.btn-inscrire.actif { background: #bf360c; border: 1px solid white; }
    .nav-links a.btn-admin { background: #144517; border: 1px solid #4caf50; }
</style>

<header class="navbar">
    <a href="accueil.php" class="brand">🌱 Pacific AgroTech</a>
    <nav class="nav-links">
        <a href="accueil.php" class="<?php echo ($page_actuelle === 'accueil.php') ? 'actif' : ''; ?>">🏠 Accueil</a>
        <a href="index.php" class="<?php echo ($page_actuelle === 'index.php') ? 'actif' : ''; ?>">🛒 Marché Direct</a>
        <a href="espace-acteur.php" class="<?php echo ($page_actuelle === 'espace-acteur.php') ? 'actif' : ''; ?>">🚜 Publier / Logistique</a>
        <a href="inscription.php" class="btn-inscrire <?php echo ($page_actuelle === 'inscription.php') ? 'actif' : ''; ?>">🤝 Inscription Acteurs</a>
        <a href="test-whatsapp.php" class="<?php echo ($page_actuelle === 'test-whatsapp.php') ? 'actif' : ''; ?>">💬 Bot WhatsApp</a>
        <a href="admin.php" class="btn-admin <?php echo ($page_actuelle === 'admin.php') ? 'actif' : ''; ?>">🔐 Admin</a>
    </nav>
</header>
