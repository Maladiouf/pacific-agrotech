<?php
require_once 'config.php';

$offres = lireDonnees('offres');
$filtre_cat = isset($_GET['cat']) ? $_GET['cat'] : 'tout';

// Traitement d'une commande rapide
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commander'])) {
    $offre_id = $_POST['offre_id'];
    $quantite = (int)$_POST['quantite'];
    $client_nom = htmlspecialchars(trim($_POST['client_nom']));
    $client_tel = htmlspecialchars(trim($_POST['client_tel']));
    $adresse_livraison = htmlspecialchars(trim($_POST['adresse_livraison']));
    $besoin_transport = isset($_POST['besoin_transport']) ? 'Oui' : 'Non';

    foreach ($offres as &$offre) {
        if ($offre['id'] === $offre_id && $offre['stock'] >= $quantite && $quantite > 0) {
            $offre['stock'] -= $quantite;
            $total_produit = $offre['prix'] * $quantite;
            $frais_livraison = ($besoin_transport === 'Oui') ? 2500 : 0; // Tarif fixe zone pilote
            $montant_total = $total_produit + $frais_livraison;

            $commandes = lireDonnees('commandes');
            $cmd_id = 'CMD-' . rand(1000, 9999);
            $commandes[] = [
                'id' => $cmd_id,
                'date' => date('d/m/Y H:i'),
                'produit' => $offre['produit'],
                'vendeur' => $offre['acteur_nom'],
                'vendeur_tel' => $offre['acteur_tel'],
                'quantite' => $quantite,
                'montant_total' => $montant_total,
                'client_nom' => $client_nom,
                'client_tel' => $client_tel,
                'zone_depart' => $offre['zone'],
                'adresse_livraison' => $adresse_livraison,
                'besoin_transport' => $besoin_transport,
                'transporteur' => 'En attente',
                'statut' => 'En attente de paiement'
            ];
            ecrireDonnees('commandes', $commandes);
            ecrireDonnees('offres', $offres);

            header("Location: paiement.php?cmd=" . $cmd_id);
            exit;
        }
    }
    $message = "Stock insuffisant ou quantité invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroConnect Sénégal - Marketplace Agrobusiness</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f4; color: #333; }
        header { background: #1b5e20; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: white; text-decoration: none; font-weight: bold; background: #2e7d32; padding: 8px 15px; border-radius: 5px; margin-left: 10px; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 15px; }
        .filtres { margin-bottom: 20px; }
        .filtres a { display: inline-block; padding: 8px 16px; background: white; color: #1b5e20; border: 1px solid #1b5e20; border-radius: 20px; text-decoration: none; margin-right: 10px; font-weight: bold; }
        .filtres a.actif { background: #1b5e20; color: white; }
        .grille { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .carte { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-top: 4px solid #2e7d32; }
        .badge { display: inline-block; padding: 4px 8px; font-size: 12px; border-radius: 4px; font-weight: bold; background: #e8f5e9; color: #1b5e20; }
        .prix { font-size: 20px; font-weight: bold; color: #d84315; margin: 10px 0; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1b5e20; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; font-weight: bold; }
        button:hover { background: #144517; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>


<div class="container">
    <h2>Marché Direct : Récoltes & Intrants Agricoles</h2>
    <?php if ($message): ?><p style="color:red; font-weight:bold;"><?= $message ?></p><?php endif; ?>

    <div class="filtres">
        <a href="?cat=tout" class="<?= $filtre_cat === 'tout' ? 'actif' : '' ?>">Tout voir</a>
        <a href="?cat=Récolte" class="<?= $filtre_cat === 'Récolte' ? 'actif' : '' ?>">🌾 Récoltes (Producteurs)</a>
        <a href="?cat=Intrant" class="<?= $filtre_cat === 'Intrant' ? 'actif' : '' ?>">🧪 Intrants & Matériel</a>
    </div>

    <div class="grille">
        <?php foreach ($offres as $o): ?>
            <?php if ($filtre_cat !== 'tout' && $o['categorie'] !== $filtre_cat) continue; ?>
            <div class="carte">
                <span class="badge"><?= htmlspecialchars($o['categorie']) ?></span>
                <span class="badge" style="background:#fff3e0; color:#e65100;">📍 <?= htmlspecialchars($o['zone']) ?></span>
                <h3><?= htmlspecialchars($o['produit']) ?></h3>
                <p><strong>Vendeur :</strong> <?= htmlspecialchars($o['acteur_nom']) ?></p>
                <p><strong>Stock disponible :</strong> <?= $o['stock'] ?> unités</p>
                <div class="prix"><?= number_format($o['prix'], 0, ',', ' ') ?> FCFA / unité</div>

                <?php if ($o['stock'] > 0): ?>
                <form method="POST">
                    <input type="hidden" name="offre_id" value="<?= $o['id'] ?>">
                    <input type="number" name="quantite" min="1" max="<?= $o['stock'] ?>" placeholder="Quantité souhaitée" required>
                    <input type="text" name="client_nom" placeholder="Votre nom ou entreprise" required>
                    <input type="text" name="client_tel" placeholder="Téléphone (ex: 77...)" required>
                    <input type="text" name="adresse_livraison" placeholder="Lieu de livraison (ex: Saly, Dakar...)" required>
                    <label style="display:block; margin-bottom:10px; font-size:14px;">
                        <input type="checkbox" name="besoin_transport" checked> Demander un transporteur (+2 500 FCFA)
                    </label>
                    <button type="submit" name="commander">Commander maintenant</button>
                </form>
                <?php else: ?>
                    <p style="color:red; font-weight:bold;">Rupture de stock</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
