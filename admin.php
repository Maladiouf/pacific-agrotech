<?php
require_once 'config.php';

define('ADMIN_PASS', 'agro2026');

if (isset($_POST['login'])) {
    if ($_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_logged'] = true;
    } else {
        $erreur = "Mot de passe incorrect.";
    }
}

if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged']);
    header("Location: admin.php");
    exit;
}

if (empty($_SESSION['admin_logged'])):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; background: #1b5e20; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; width: 320px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        input { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1b5e20; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 Administration</h2>
        <?php if (!empty($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Mot de passe admin" required>
            <button type="submit" name="login">Accéder au tableau de bord</button>
        </form>
		    <h2>🚚 Vérification des Dossiers Chauffeurs (Pièces & Véhicules)</h2>
    <table>
        <tr>
            <th>Chauffeur / Zone</th>
            <th>Type Véhicule & Matricule</th>
            <th>Pièces Justificatives (Cliquer pour agrandir)</th>
            <th>Statut</th>
        </tr>
        <?php 
        $acteurs_admin = lireDonnees('acteurs');
        foreach (array_reverse($acteurs_admin) as $act): 
            if ($act['role'] === 'Transporteur'):
                $docs = isset($act['docs_chauffeur']) ? $act['docs_chauffeur'] : array();
        ?>
        <tr>
            <td>
                <strong><?php echo htmlspecialchars($act['nom']); ?></strong><br>
                <small><?php echo htmlspecialchars($act['structure']); ?> (<?php echo htmlspecialchars($act['telephone']); ?>)</small><br>
                <small>📍 <?php echo htmlspecialchars($act['zone']); ?></small>
            </td>
            <td>
                <strong><?php echo isset($act['type_vehicule']) ? htmlspecialchars($act['type_vehicule']) : '-'; ?></strong><br>
                <small>Matricule : <?php echo isset($act['immatriculation']) ? htmlspecialchars($act['immatriculation']) : '-'; ?></small>
            </td>
            <td>
                <?php if (!empty($docs)): ?>
                    <a href="<?php echo htmlspecialchars($docs['photo_chauffeur']); ?>" target="_blank" class="btn btn-green">👤 Chauffeur</a>
                    <a href="<?php echo htmlspecialchars($docs['photo_avant']); ?>" target="_blank" class="btn btn-green">🚘 Avant</a>
                    <a href="<?php echo htmlspecialchars($docs['photo_arriere']); ?>" target="_blank" class="btn btn-green">🚘 Arrière</a>
                    <a href="<?php echo htmlspecialchars($docs['photo_permis']); ?>" target="_blank" class="btn btn-orange">🪪 Permis</a>
                    <a href="<?php echo htmlspecialchars($docs['photo_carte_grise']); ?>" target="_blank" class="btn btn-orange">📄 Carte Grise</a>
                <?php else: ?>
                    <span style="color:red;">Dossier incomplet</span>
                <?php endif; ?>
            </td>
            <td>
                <span style="color:#1b5e20; font-weight:bold;">✔ Dossier complet</span>
            </td>
        </tr>
        <?php endif; endforeach; ?>
    </table>

    </div>
</body>
</html>
<?php exit; endif;

$commandes = lireDonnees('commandes');
$offres = lireDonnees('offres');

if (isset($_GET['liberer_cmd'])) {
    foreach ($commandes as &$c) {
        if ($c['id'] === $_GET['liberer_cmd']) {
            $c['statut'] = 'Terminé (Fonds reversés)';
        }
    }
    ecrireDonnees('commandes', $commandes);
    header("Location: admin.php");
    exit;
}

if (isset($_GET['certifier_offre'])) {
    foreach ($offres as &$o) {
        if ($o['id'] === $_GET['certifier_offre']) {
            $est_verifie = isset($o['verifie']) ? $o['verifie'] : false;
            $o['verifie'] = !$est_verifie;
        }
    }
    ecrireDonnees('offres', $offres);
    header("Location: admin.php");
    exit;
}

if (isset($_GET['supprimer_offre'])) {
    $id_a_supprimer = $_GET['supprimer_offre'];
    $nouvelles_offres = array();
    foreach ($offres as $o) {
        if ($o['id'] !== $id_a_supprimer) {
            $nouvelles_offres[] = $o;
        }
    }
    ecrireDonnees('offres', $nouvelles_offres);
    header("Location: admin.php");
    exit;
}

// Calcul des indicateurs financiers et comptage des alertes de livraison
$volume_total = 0;
$commission_ventes = 0;
$commission_transport = 0;
$nb_alertes_livraison = 0;

foreach ($commandes as $c) {
    if (strpos($c['statut'], 'Livré par le transporteur') !== false) {
        $nb_alertes_livraison++;
    }
    if ($c['statut'] !== 'En attente de paiement') {
        $frais_livraison = 0;
        if ($c['besoin_transport'] === 'Oui') {
            $frais_livraison = isset($c['prix_transport']) ? (int)$c['prix_transport'] : 2500;
        }
        $montant_produit = $c['montant_total'] - $frais_livraison;

        $volume_total += $c['montant_total'];
        $commission_ventes += $montant_produit * 0.05;
        $commission_transport += $frais_livraison * 0.10;
    }
}
$revenu_net_plateforme = $commission_ventes + $commission_transport;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f4; color: #333; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
        .alerte-banner { background: #fff3e0; border: 2px solid #e65100; color: #bf360c; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .kpi { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.08); border-left: 5px solid #1b5e20; }
        .kpi h3 { margin: 0 0 10px; font-size: 14px; color: #666; text-transform: uppercase; }
        .kpi .val { font-size: 24px; font-weight: bold; color: #1b5e20; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.08); margin-bottom: 30px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #2e7d32; color: white; }
        tr.ligne-alerte { background: #fff8e1; border-left: 5px solid #ff6f00; }
        .badge-alerte { display: inline-block; background: #e65100; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.65; } 100% { opacity: 1; } }
        .btn { padding: 6px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; color: white; display: inline-block; }
        .btn-green { background: #1b5e20; }
        .btn-orange { background: #e65100; }
        .btn-red { background: #c62828; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <h2>📊 Tableau de Bord & Commissions</h2>
        <a href="?logout=1" class="btn btn-red">Déconnexion Admin</a>
    </div>

    <?php if ($nb_alertes_livraison > 0): ?>
        <div class="alerte-banner">
            <span style="font-size:22px;">🔔</span>
            <div>
                Action requise : <?php echo $nb_alertes_livraison; ?> livraison(s) marquée(s) comme effectuée(s) par le transporteur en attente de validation et reversement des fonds.
            </div>
        </div>
    <?php endif; ?>

    <div class="kpi-grid">
        <div class="kpi">
            <h3>Volume d'affaires (GMV)</h3>
            <div class="val"><?php echo number_format($volume_total, 0, ',', ' '); ?> FCFA</div>
        </div>
        <div class="kpi" style="border-left-color: #e65100;">
            <h3>Revenu Net Plateforme</h3>
            <div class="val" style="color:#e65100;"><?php echo number_format($revenu_net_plateforme, 0, ',', ' '); ?> FCFA</div>
        </div>
        <div class="kpi">
            <h3>Commissions Ventes (5%)</h3>
            <div class="val"><?php echo number_format($commission_ventes, 0, ',', ' '); ?> FCFA</div>
        </div>
        <div class="kpi">
            <h3>Commissions Transport (10%)</h3>
            <div class="val"><?php echo number_format($commission_transport, 0, ',', ' '); ?> FCFA</div>
        </div>
    </div>
    <h2>📦 Suivi des Commandes, Trajets & Séquestre</h2>
    <table>
        <tr>
            <th>ID / Date</th>
            <th>Produit & Qté</th>
            <th>Vendeur / Acheteur</th>
            <th>Trajet & Transporteur</th>
            <th>Montant (Commission)</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
        <?php foreach (array_reverse($commandes) as $c): 
            $liv = ($c['besoin_transport'] === 'Oui') ? (isset($c['prix_transport']) ? (int)$c['prix_transport'] : 2500) : 0;
            $com = (($c['montant_total'] - $liv) * 0.05) + ($liv * 0.10);
            $vehicule = isset($c['moyen_transport']) ? $c['moyen_transport'] : 'Standard';
            $est_alerte = (strpos($c['statut'], 'Livré par le transporteur') !== false);
        ?>
        <tr class="<?php echo $est_alerte ? 'ligne-alerte' : ''; ?>">
            <td><strong><?php echo $c['id']; ?></strong><br><small><?php echo $c['date']; ?></small></td>
            <td><?php echo $c['quantite']; ?>x <?php echo htmlspecialchars($c['produit']); ?></td>
            <td>
                <strong>V:</strong> <?php echo htmlspecialchars($c['vendeur']); ?> (<?php echo $c['vendeur_tel']; ?>)<br>
                <strong>A:</strong> <?php echo htmlspecialchars($c['client_nom']); ?> (<?php echo $c['client_tel']; ?>)
            </td>
            <td>
                <small>📍 <?php echo htmlspecialchars($c['zone_depart']); ?> → <?php echo htmlspecialchars($c['adresse_livraison']); ?></small><br>
                <strong><?php echo htmlspecialchars($c['transporteur']); ?></strong><br>
                <?php if ($c['besoin_transport'] === 'Oui'): ?>
                    <small style="color:#0277bd;">🚚 <?php echo htmlspecialchars($vehicule); ?> (<?php echo number_format($liv, 0, ',', ' '); ?> F)</small>
                <?php endif; ?>
            </td>
            <td>
                <strong><?php echo number_format($c['montant_total'], 0, ',', ' '); ?> F</strong><br>
                <small style="color:#e65100;">Gain: +<?php echo number_format($com, 0, ',', ' '); ?> F</small>
            </td>
            <td>
                <?php if ($est_alerte): ?>
                    <span class="badge-alerte">🔔 COLIS LIVRÉ — À PAYER</span><br>
                    <?php if (!empty($c['date_livraison'])): ?>
                        <small style="color:#bf360c;">Remis le <?php echo htmlspecialchars($c['date_livraison']); ?></small>
                    <?php endif; ?>
                <?php else: ?>
                    <strong><?php echo htmlspecialchars($c['statut']); ?></strong>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($c['statut'] !== 'Terminé (Fonds reversés)' && $c['statut'] !== 'En attente de paiement'): ?>
                    <a href="?liberer_cmd=<?php echo $c['id']; ?>" class="btn <?php echo $est_alerte ? 'btn-orange' : 'btn-green'; ?>">
                        <?php echo $est_alerte ? '✔ Confirmer & Libérer Fonds' : 'Valider livraison & Payer'; ?>
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>✅ Validation des Acteurs et Offres en ligne</h2>
    <table>
        <tr>
            <th>Acteur (Zone)</th>
            <th>Catégorie</th>
            <th>Produit</th>
            <th>Prix / Stock</th>
            <th>Statut Vérification</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($offres as $o): 
            $est_verifie = isset($o['verifie']) ? $o['verifie'] : false;
        ?>
        <tr>
            <td>
                <strong><?php echo htmlspecialchars($o['acteur_nom']); ?></strong> (<?php echo $o['acteur_tel']; ?>)<br>
                <small>📍 <?php echo htmlspecialchars($o['zone']); ?></small>
            </td>
            <td><?php echo $o['categorie']; ?></td>
            <td><?php echo htmlspecialchars($o['produit']); ?></td>
            <td><?php echo number_format($o['prix'], 0, ',', ' '); ?> F (Stock: <?php echo $o['stock']; ?>)</td>
            <td>
                <?php echo $est_verifie ? '<span style="color:green; font-weight:bold;">✔ Acteur Certifié</span>' : '<span style="color:orange;">⏳ Non vérifié</span>'; ?>
            </td>
            <td>
                <a href="?certifier_offre=<?php echo $o['id']; ?>" class="btn btn-orange"><?php echo $est_verifie ? 'Retirer badge' : 'Certifier'; ?></a>
                <a href="?supprimer_offre=<?php echo $o['id']; ?>" class="btn btn-red" onclick="return confirm('Supprimer cette offre ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
