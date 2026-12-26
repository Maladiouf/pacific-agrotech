<?php
require_once 'config.php';

$cmd_id = isset($_GET['cmd']) ? $_GET['cmd'] : '';
$commandes = lireDonnees('commandes');
$c = null;

foreach ($commandes as $item) {
    if ($item['id'] === $cmd_id) {
        $c = $item;
        break;
    }
}

if (!$c) {
    die("Reçu introuvable. <a href='index.php'>Retour au marché</a>");
}

// Calcul détaillé des montants et commissions
$frais_transport = ($c['besoin_transport'] === 'Oui') ? (isset($c['prix_transport']) ? (int)$c['prix_transport'] : 2500) : 0;
$montant_produit = $c['montant_total'] - $frais_transport;

// Commissions de la plateforme (prélevées sur la part vendeur et transporteur)
$com_vente = $montant_produit * 0.05;       // 5% sur le produit
$net_vendeur = $montant_produit - $com_vente;

$com_transport = $frais_transport * 0.10;   // 10% sur le transport
$net_chauffeur = $frais_transport - $com_transport;

$total_commissions = $com_vente + $com_transport;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de Paiement #<?php echo htmlspecialchars($c['id']); ?> - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; padding: 20px; color: #333; }
        .recu-container { max-width: 720px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 6px solid #1b5e20; }
        .header-recu { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .brand { font-size: 22px; font-weight: bold; color: #1b5e20; }
        .badge-statut { background: #e8f5e9; color: #1b5e20; padding: 6px 12px; border-radius: 5px; font-weight: bold; font-size: 13px; border: 1px solid #2e7d32; }
        .infos-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px; }
        th { background: #1b5e20; color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .total-row td { font-size: 18px; font-weight: bold; color: #1b5e20; background: #f1f8e9; }
        .explication-box { background: #fff8e1; border: 1px solid #ffe082; padding: 15px; border-radius: 8px; margin-top: 20px; font-size: 13px; line-height: 1.5; }
        .explication-box h4 { margin: 0 0 8px; color: #e65100; font-size: 15px; }
        .actions-bar { text-align: center; margin-top: 25px; display: flex; justify-content: center; gap: 15px; }
        .btn { padding: 12px 22px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; cursor: pointer; border: none; }
        .btn-print { background: #1b5e20; color: white; }
        .btn-back { background: #e0e0e0; color: #333; }
        @media print {
            body { background: white; padding: 0; }
            .recu-container { box-shadow: none; border: 1px solid #ccc; }
            .actions-bar { display: none; }
        }
    </style>
</head>
<body>

<div class="recu-container">
    <div class="header-recu">
        <div>
            <div class="brand">🌱 Pacific AgroTech Sénégal</div>
            <small style="color:#666;">Plateforme Agrobusiness — Mbour / Petite-Côte</small><br>
            <small style="color:#666;">Date d'émission : <?php echo htmlspecialchars($c['date']); ?></small>
        </div>
        <div style="text-align:right;">
            <strong style="font-size:18px;">REÇU N° <?php echo htmlspecialchars($c['id']); ?></strong><br><br>
            <span class="badge-statut">✔ <?php echo htmlspecialchars($c['statut']); ?></span>
        </div>
    </div>

    <div class="infos-grid">
        <div>
            <strong>👤 Client (Acheteur) :</strong><br>
            <?php echo htmlspecialchars($c['client_nom']); ?><br>
            Tél : <?php echo htmlspecialchars($c['client_tel']); ?><br>
            Destination : <?php echo htmlspecialchars($c['adresse_livraison']); ?>
        </div>
        <div>
            <strong>🌾 Fournisseur / Producteur :</strong><br>
            <?php echo htmlspecialchars($c['vendeur']); ?><br>
            Tél : <?php echo htmlspecialchars($c['vendeur_tel']); ?><br>
            Départ : <?php echo htmlspecialchars($c['zone_depart']); ?>
        </div>
    </div>

    <table>
        <tr>
            <th>Désignation</th>
            <th>Quantité</th>
            <th style="text-align:right;">Montant (FCFA)</th>
        </tr>
        <tr>
            <td><?php echo htmlspecialchars($c['produit']); ?></td>
            <td><?php echo (int)$c['quantite']; ?></td>
            <td style="text-align:right;"><?php echo number_format($montant_produit, 0, ',', ' '); ?> FCFA</td>
        </tr>
        <?php if ($frais_transport > 0): ?>
        <tr>
            <td>
                Transport & Logistique (<?php echo htmlspecialchars($c['zone_depart']); ?> ➔ <?php echo htmlspecialchars($c['adresse_livraison']); ?>)<br>
                <small style="color:#666;">Transporteur : <?php echo htmlspecialchars($c['transporteur']); ?></small>
            </td>
            <td>1 trajet</td>
            <td style="text-align:right;"><?php echo number_format($frais_transport, 0, ',', ' '); ?> FCFA</td>
        </tr>
        <?php endif; ?>
        <tr class="total-row">
            <td colspan="2">TOTAL PAYÉ (SÉQUESTRE SÉCURISÉ)</td>
            <td style="text-align:right;"><?php echo number_format($c['montant_total'], 0, ',', ' '); ?> FCFA</td>
        </tr>
    </table>

    <!-- EXPLICATION TRANSPARENTE DES COMMISSIONS DE LA PLATEFORME -->
    <div class="explication-box">
        <h4>💡 Comprendre la répartition et la commission Pacific AgroTech</h4>
        <p style="margin:0 0 8px;">
            Le client paie uniquement le montant affiché sans aucun surcoût caché. Pour assurer la sécurité des paiements (séquestre Wave / Orange Money), la vérification des acteurs et le suivi logistique, <strong>Pacific AgroTech</strong> prélève une commission de service directement sur les prestataires :
        </p>
        <ul style="margin:0; padding-left:20px;">
            <li><strong>Commission sur les produits (5 %) :</strong> <?php echo number_format($com_vente, 0, ',', ' '); ?> FCFA — Le producteur/fournisseur reçoit <strong><?php echo number_format($net_vendeur, 0, ',', ' '); ?> FCFA</strong> nets dès confirmation de livraison.</li>
            <?php if ($frais_transport > 0): ?>
            <li><strong>Commission logistique (10 %) :</strong> <?php echo number_format($com_transport, 0, ',', ' '); ?> FCFA — Le transporteur reçoit <strong><?php echo number_format($net_chauffeur, 0, ',', ' '); ?> FCFA</strong> nets pour la course effectuée.</li>
            <?php endif; ?>
            <li><strong>Frais de service total plateforme :</strong> <strong><?php echo number_format($total_commissions, 0, ',', ' '); ?> FCFA</strong>.</li>
        </ul>
    </div>

    <div class="actions-bar">
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimer / Enregistrer en PDF</button>
        <a href="index.php" class="btn btn-back">← Retour au Marché Direct</a>
    </div>
</div>

</body>
</html>
