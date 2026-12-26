<?php
require_once 'config.php';

// Récupération des statistiques en temps réel
$offres = lireDonnees('offres');
$acteurs = lireDonnees('acteurs');
$commandes = lireDonnees('commandes');

$nb_offres = count($offres);
$nb_acteurs = count($acteurs) + 3; // Inclut les acteurs pilotes initiaux
$nb_commandes = count($commandes);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacific AgroTech - Connecter toute la chaîne de valeur agricole au Sénégal</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f4; color: #333; line-height: 1.6; }
        header { background: #1b5e20; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { font-size: 22px; font-weight: bold; }
        nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; font-size: 14px; padding: 8px 14px; border-radius: 5px; }
        nav a.btn-nav { background: #e65100; }
        
        .hero { background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%); color: white; padding: 60px 20px; text-align: center; }
        .hero h1 { font-size: 36px; margin-bottom: 15px; max-width: 800px; margin-left: auto; margin-right: auto; }
        .hero p { font-size: 18px; max-width: 700px; margin: 0 auto 30px; color: #e8f5e9; }
        .hero-btns a { display: inline-block; padding: 14px 28px; margin: 8px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 16px; }
        .btn-primary { background: #ff9800; color: #1b5e20; }
        .btn-secondary { background: white; color: #1b5e20; }

        .stats-bar { background: white; max-width: 1000px; margin: -30px auto 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: grid; grid-template-columns: repeat(3, 1fr); text-align: center; padding: 20px; }
        .stat-item h3 { margin: 0; font-size: 28px; color: #1b5e20; }
        .stat-item p { margin: 5px 0 0; font-size: 14px; color: #666; font-weight: bold; }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .section-title { text-align: center; color: #1b5e20; font-size: 28px; margin-bottom: 30px; }
        .acteurs-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .acteur-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #1b5e20; }
        .acteur-card .icon { font-size: 40px; margin-bottom: 10px; }
        .acteur-card h3 { color: #1b5e20; margin: 10px 0; }
        .acteur-card a { display: inline-block; margin-top: 15px; color: #e65100; font-weight: bold; text-decoration: none; }

        .avantages { background: #e8f5e9; padding: 40px 20px; margin-top: 50px; }
        .avantages-grid { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .av-box { background: white; padding: 20px; border-radius: 8px; }

        footer { background: #144517; color: #c8e6c9; text-align: center; padding: 25px 15px; margin-top: 40px; font-size: 14px; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>


<section class="hero">
    <h1>La plateforme digitale qui unit tout l'agrobusiness au Sénégal</h1>
    <p>Du champ à l'assiette : nous connectons producteurs, fournisseurs d'intrants, transporteurs et acheteurs professionnels sur la Petite-Côte et partout au Sénégal.</p>
    <div class="hero-btns">
        <a href="index.php" class="btn-primary">🛒 Accéder au Marché Direct</a>
        <a href="inscription.php" class="btn-secondary">🤝 Inscrire mon activité</a>
    </div>
</section>

<div class="stats-bar">
    <div class="stat-item">
        <h3><?php echo $nb_acteurs; ?>+</h3>
        <p>Acteurs référencés</p>
    </div>
    <div class="stat-item">
        <h3><?php echo $nb_offres; ?></h3>
        <p>Offres en ligne (Récoltes & Intrants)</p>
    </div>
    <div class="stat-item">
        <h3>100%</h3>
        <p>Paiement Séquestre Wave / OM</p>
    </div>
</div>

<div class="container">
    <h2 class="section-title">Une solution pensée pour chaque maillon de la chaîne</h2>
    <div class="acteurs-grid">
        <div class="acteur-card">
            <div class="icon">🌾</div>
            <h3>Producteurs & GIE</h3>
            <p>Vendez vos récoltes directement aux professionnels sans intermédiaires abusifs, même via un simple message ou vocal WhatsApp.</p>
            <a href="espace-acteur.php">Publier une récolte →</a>
        </div>

        <div class="acteur-card">
            <div class="icon">🧪</div>
            <h3>Fournisseurs d'Intrants</h3>
            <p>Distribuez vos semences certifiées, engrais et systèmes d'irrigation directement auprès des exploitations rurales.</p>
            <a href="espace-acteur.php">Proposer mes produits →</a>
        </div>

        <div class="acteur-card">
            <div class="icon">🏨</div>
            <h3>Acheteurs Pros</h3>
            <p>Hôtels, restaurants de Saly/Mbour, commerçants et transformateurs : sécurisez vos approvisionnements en produits frais.</p>
            <a href="index.php">Commander en gros →</a>
        </div>

        <div class="acteur-card">
            <div class="icon">🚚</div>
            <h3>Transporteurs</h3>
            <p>Rentabilisez vos trajets (pick-up, camionnette, Jakarta) en acceptant les livraisons locales depuis notre bourse de fret.</p>
            <a href="espace-acteur.php">Voir les courses →</a>
        </div>
    </div>
</div>

<section class="avantages">
    <h2 class="section-title">Pourquoi choisir Pacific AgroTech ?</h2>
    <div class="avantages-grid">
        <div class="av-box">
            <h4>🔒 Séquestre Mobile Money</h4>
            <p>L'acheteur paie via Wave ou Orange Money. Les fonds sont bloqués en sécurité et reversés au producteur dès que la livraison est confirmée.</p>
        </div>
        <div class="av-box">
            <h4>💬 Accessible via WhatsApp</h4>
            <p>Pas besoin d'être un expert informatique : un simple message texte ou vocal permet aux agriculteurs de mettre leurs stocks en vente.</p>
        </div>
        <div class="av-box">
            <h4>📉 Réduction des pertes</h4>
            <p>La coordination immédiate entre la récolte, l'acheteur et le transporteur réduit les pertes post-récolte sur la zone Mbour / Niayes.</p>
        </div>
    </div>
</section>

<footer>
    <strong>Pacific AgroTech Sénégal</strong> — Zone Pilote : Mbour / Petite-Côte / Niayes<br>
    <small><a href="admin.php" style="color:#a5d6a7; text-decoration:none;">Accès Administration</a> | <a href="test-whatsapp.php" style="color:#a5d6a7; text-decoration:none;">Simulateur WhatsApp</a></small>
</footer>

</body>
</html>
