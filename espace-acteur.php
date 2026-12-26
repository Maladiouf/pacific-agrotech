<?php
require_once 'config.php';

$succes = '';

// 1. Ajout d'une offre (Producteur ou Fournisseur d'intrants)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['publier_offre'])) {
    $offres = lireDonnees('offres');
    $offres[] = array(
        'id' => 'OFF-' . rand(100, 999),
        'acteur_nom' => htmlspecialchars(trim($_POST['acteur_nom'])),
        'acteur_tel' => htmlspecialchars(trim($_POST['acteur_tel'])),
        'role' => $_POST['role'],
        'categorie' => ($_POST['role'] === 'producteur') ? 'Récolte' : 'Intrant',
        'produit' => htmlspecialchars(trim($_POST['produit'])),
        'prix' => (int)$_POST['prix'],
        'stock' => (int)$_POST['stock'],
        'zone' => htmlspecialchars(trim($_POST['zone'])),
        'verifie' => false
    );
    ecrireDonnees('offres', $offres);
    $succes = "Votre offre a bien été publiée sur le marché !";
}

// 2. Acceptation d'une livraison avec choix du moyen de transport et prix ajusté
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accepter_course'])) {
    $cmd_id = $_POST['cmd_id'];
    $chauffeur_nom = htmlspecialchars(trim($_POST['chauffeur_nom']));
    $chauffeur_tel = htmlspecialchars(trim($_POST['chauffeur_tel']));
    $moyen_transport = htmlspecialchars($_POST['moyen_transport']);
    $prix_transport = (int)$_POST['prix_transport'];

    $commandes = lireDonnees('commandes');
    foreach ($commandes as &$c) {
        if ($c['id'] === $cmd_id) {
            $ancien_transport = isset($c['prix_transport']) ? (int)$c['prix_transport'] : (($c['besoin_transport'] === 'Oui') ? 2500 : 0);
            $montant_produit = $c['montant_total'] - $ancien_transport;

            $c['transporteur'] = $chauffeur_nom . ' (' . $chauffeur_tel . ')';
            $c['moyen_transport'] = $moyen_transport;
            $c['prix_transport'] = $prix_transport;
            $c['montant_total'] = $montant_produit + $prix_transport;
            $c['statut'] = 'En cours de livraison';
        }
    }
    ecrireDonnees('commandes', $commandes);
    $succes = "Course acceptée ($moyen_transport) au tarif de " . number_format($prix_transport, 0, ',', ' ') . " FCFA !";
}

// 3. Modification du véhicule ou du prix du trajet sur une course en cours
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_trajet'])) {
    $cmd_id = $_POST['cmd_id'];
    $moyen_transport = htmlspecialchars($_POST['moyen_transport']);
    $nouveau_prix = (int)$_POST['prix_transport'];

    $commandes = lireDonnees('commandes');
    foreach ($commandes as &$c) {
        if ($c['id'] === $cmd_id) {
            $ancien_transport = isset($c['prix_transport']) ? (int)$c['prix_transport'] : 2500;
            $montant_produit = $c['montant_total'] - $ancien_transport;

            $c['moyen_transport'] = $moyen_transport;
            $c['prix_transport'] = $nouveau_prix;
            $c['montant_total'] = $montant_produit + $nouveau_prix;
        }
    }
    ecrireDonnees('commandes', $commandes);
    $succes = "Le véhicule et le prix du trajet ont été mis à jour pour la commande #$cmd_id.";
}

// 4. Confirmation de livraison par le transporteur (Notification Admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marquer_livree'])) {
    $cmd_id = $_POST['cmd_id'];
    $commandes = lireDonnees('commandes');
    foreach ($commandes as &$c) {
        if ($c['id'] === $cmd_id) {
            $c['statut'] = 'Livré par le transporteur (À valider par Admin)';
            $c['date_livraison'] = date('d/m/Y H:i');
        }
    }
    ecrireDonnees('commandes', $commandes);
    $succes = "Livraison confirmée pour #$cmd_id ! L'administrateur a été notifié pour libérer votre paiement.";
}

$commandes = lireDonnees('commandes');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Acteurs & Logistique - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f4; color: #333; }
        .container { max-width: 1150px; margin: 20px auto; padding: 0 15px; display: grid; grid-template-columns: 1fr 1.3fr; gap: 25px; }
        @media(max-width: 850px) { .container { grid-template-columns: 1fr; } }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 9px; margin: 5px 0 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 11px; background: #e65100; color: white; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; font-weight: bold; }
        .course { border: 1px solid #ddd; padding: 15px; border-radius: 8px; margin-bottom: 18px; background: #fafafa; border-left: 5px solid #1b5e20; }
        .trajet-box { background: #e8f5e9; padding: 10px 12px; border-radius: 6px; margin: 10px 0; font-size: 14px; border: 1px dashed #2e7d32; }
        .maps-link { display: inline-block; margin-top: 6px; color: #0d47a1; font-weight: bold; text-decoration: none; font-size: 13px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    </style>
    <script>
        function suggererTarif(selectElem, inputId) {
            var prixInput = document.getElementById(inputId);
            var val = selectElem.value;
            if (val === 'Moto Jakarta / Tricycle') prixInput.value = 1500;
            else if (val === 'Pick-up (1 à 1.5 Tonne)') prixInput.value = 3500;
            else if (val === 'Camionnette / Camion (3T+)') prixInput.value = 7000;
        }
    </script>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <div class="box">
        <h2>📢 Publier une Récolte ou un Intrant</h2>
        <?php if ($succes): ?><p style="background:#e8f5e9; color:#1b5e20; padding:10px; border-radius:5px; font-weight:bold;"><?php echo $succes; ?></p><?php endif; ?>
        
        <form method="POST">
            <label>Votre profil :</label>
            <select name="role" required>
                <option value="producteur">Producteur / Coopérative (Vendre une récolte)</option>
                <option value="fournisseur">Fournisseur d'intrants (Semences, Engrais, Matériel)</option>
            </select>

            <label>Nom ou GIE :</label>
            <input type="text" name="acteur_nom" placeholder="Ex: Ferme Bio Mbour" required>

            <label>Téléphone (WhatsApp) :</label>
            <input type="text" name="acteur_tel" placeholder="Ex: 77 123 45 67" required>

            <label>Produit et conditionnement :</label>
            <input type="text" name="produit" placeholder="Ex: Patate douce (Sac 50kg)" required>

            <label>Prix unitaire (en FCFA) :</label>
            <input type="number" name="prix" placeholder="Ex: 12000" required>

            <label>Quantité disponible en stock :</label>
            <input type="number" name="stock" placeholder="Ex: 30" required>

            <label>Zone de retrait (Départ) :</label>
            <input type="text" name="zone" placeholder="Ex: Mbour, Malicounda, Joal..." required>

            <button type="submit" name="publier_offre">Mettre en vente sur la plateforme</button>
        </form>
    </div>

    <div class="box">
        <h2>🚚 Bourse de Fret & Trajets des Courses</h2>
        <p style="font-size:14px; color:#666;">Acceptez une course, ajustez le prix selon le véhicule, puis validez la livraison une fois le colis remis.</p>

        <?php foreach (array_reverse($commandes) as $c): ?>
            <?php if ($c['besoin_transport'] === 'Oui'): 
                $prix_actuel = isset($c['prix_transport']) ? (int)$c['prix_transport'] : 2500;
                $gain_net = $prix_actuel * 0.90;
                $moyen_actuel = isset($c['moyen_transport']) ? $c['moyen_transport'] : 'Non défini';
                $maps_url = "https://google.com" . urlencode($c['zone_depart'] . ", Sénégal") . "/" . urlencode($c['adresse_livraison'] . ", Sénégal");
                $est_livree = (strpos($c['statut'], 'Livré') !== false || strpos($c['statut'], 'Terminé') !== false);
            ?>
                <div class="course">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <strong>Commande #<?php echo $c['id']; ?></strong>
                        <span style="background:#fff3e0; color:#e65100; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:bold;"><?php echo htmlspecialchars($c['statut']); ?></span>
                    </div>

                    <p style="margin:8px 0 4px;">
                        <strong>📦 Marchandise :</strong> <?php echo $c['quantite']; ?>x <?php echo htmlspecialchars($c['produit']); ?>
                    </p>

                    <div class="trajet-box">
                        <strong>📍 Itinéraire du trajet :</strong><br>
                        🟢 <strong>Départ :</strong> <?php echo htmlspecialchars($c['zone_depart']); ?> (Vendeur : <?php echo htmlspecialchars($c['vendeur_tel']); ?>)<br>
                        🏁 <strong>Arrivée :</strong> <?php echo htmlspecialchars($c['adresse_livraison']); ?> (Client : <?php echo htmlspecialchars($c['client_tel']); ?>)<br>
                        <a href="<?php echo $maps_url; ?>" target="_blank" class="maps-link">🗺️ Voir l'itinéraire sur Google Maps →</a>
                    </div>

                    <p style="margin:6px 0; font-size:14px;">
                        <strong>Tarif trajet actuel :</strong> <?php echo number_format($prix_actuel, 0, ',', ' '); ?> FCFA 
                        <span style="color:#1b5e20; font-weight:bold;">(Gain net chauffeur : <?php echo number_format($gain_net, 0, ',', ' '); ?> FCFA)</span>
                    </p>
                    <?php if ($c['transporteur'] === 'En attente'): ?>
                        <form method="POST" style="margin-top:10px; border-top:1px solid #ddd; padding-top:10px;">
                            <input type="hidden" name="cmd_id" value="<?php echo $c['id']; ?>">
                            <div class="grid-2">
                                <input type="text" name="chauffeur_nom" placeholder="Votre nom (Chauffeur)" required>
                                <input type="text" name="chauffeur_tel" placeholder="Votre téléphone" required>
                            </div>
                            <div class="grid-2">
                                <div>
                                    <label style="font-size:12px; font-weight:bold;">Moyen de transport :</label>
                                    <select name="moyen_transport" onchange="suggererTarif(this, 'prix_<?php echo $c['id']; ?>')" required>
                                        <option value="Moto Jakarta / Tricycle">🏍️ Moto Jakarta / Tricycle</option>
                                        <option value="Pick-up (1 à 1.5 Tonne)" selected>🛻 Pick-up (1 à 1.5 Tonne)</option>
                                        <option value="Camionnette / Camion (3T+)">🚛 Camionnette / Camion (3T+)</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size:12px; font-weight:bold;">Prix du trajet (FCFA) :</label>
                                    <input type="number" id="prix_<?php echo $c['id']; ?>" name="prix_transport" value="3500" min="500" required>
                                </div>
                            </div>
                            <button type="submit" name="accepter_course" style="background:#1b5e20;">Accepter la course & Valider le tarif</button>
                        </form>

                    <?php elseif (!$est_livree): ?>
                        <div style="background:#fff; padding:12px; border-radius:6px; border:1px solid #c8e6c9; margin-top:8px;">
                            <p style="color:#1b5e20; font-weight:bold; margin:0 0 8px;">
                                ✅ Course acceptée par : <?php echo htmlspecialchars($c['transporteur']); ?><br>
                                🚚 Véhicule : <span style="color:#e65100;"><?php echo htmlspecialchars($moyen_actuel); ?></span>
                            </p>

                            <form method="POST" style="border-top:1px dashed #ccc; padding-top:8px; margin-bottom:10px;">
                                <input type="hidden" name="cmd_id" value="<?php echo $c['id']; ?>">
                                <div class="grid-2">
                                    <div>
                                        <label style="font-size:12px;">Modifier le véhicule :</label>
                                        <select name="moyen_transport" onchange="suggererTarif(this, 'edit_prix_<?php echo $c['id']; ?>')">
                                            <option value="Moto Jakarta / Tricycle" <?php echo ($moyen_actuel === 'Moto Jakarta / Tricycle') ? 'selected' : ''; ?>>🏍️ Moto Jakarta / Tricycle</option>
                                            <option value="Pick-up (1 à 1.5 Tonne)" <?php echo ($moyen_actuel === 'Pick-up (1 à 1.5 Tonne)') ? 'selected' : ''; ?>>🛻 Pick-up (1 à 1.5 Tonne)</option>
                                            <option value="Camionnette / Camion (3T+)" <?php echo ($moyen_actuel === 'Camionnette / Camion (3T+)') ? 'selected' : ''; ?>>🚛 Camionnette / Camion (3T+)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="font-size:12px;">Ajuster prix trajet (FCFA) :</label>
                                        <input type="number" id="edit_prix_<?php echo $c['id']; ?>" name="prix_transport" value="<?php echo $prix_actuel; ?>" min="500" required>
                                    </div>
                                </div>
                                <button type="submit" name="modifier_trajet" style="background:#0277bd; padding:8px; font-size:13px;">Mettre à jour le moyen / prix du trajet</button>
                            </form>

                            <form method="POST" onsubmit="return confirm('Confirmez-vous que la marchandise a bien été remise au client ?');">
                                <input type="hidden" name="cmd_id" value="<?php echo $c['id']; ?>">
                                <button type="submit" name="marquer_livree" style="background:#2e7d32; padding:11px; font-size:14px;">📦 Marquer comme livrée (Notifier l'admin)</button>
                            </form>
                        </div>

                    <?php else: ?>
                        <div style="background:#e8f5e9; padding:12px; border-radius:6px; border:1px solid #2e7d32; margin-top:8px; color:#1b5e20;">
                            <strong>🎉 Colis livré avec succès !</strong><br>
                            <small>
                                Transporteur : <?php echo htmlspecialchars($c['transporteur']); ?> (<?php echo htmlspecialchars($moyen_actuel); ?>)<br>
                                <?php if (!empty($c['date_livraison'])): ?>Livré le : <?php echo htmlspecialchars($c['date_livraison']); ?> — <?php endif; ?>
                                En attente de validation finale par l'administrateur pour le reversement Mobile Money.
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
