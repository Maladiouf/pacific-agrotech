<?php
require_once 'config.php';

// Vos liens et identifiants marchands officiels
define('WAVE_PAY_URL', 'https://wave.com');
define('OM_PAY_URL', 'https://orange.sn');
define('OM_CODE_MARCHAND', '555036');

$cmd_id = isset($_GET['cmd']) ? $_GET['cmd'] : '';
$commandes = lireDonnees('commandes');
$commande_actuelle = null;

foreach ($commandes as &$c) {
    if ($c['id'] === $cmd_id) {
        if (isset($_POST['confirmer_paiement'])) {
            $operateur = htmlspecialchars($_POST['operateur']);
            $ref_sms = htmlspecialchars(trim($_POST['ref_transaction']));
            $c['statut'] = "Payé via $operateur (Réf: $ref_sms)";
            ecrireDonnees('commandes', $commandes);
        }
        $commande_actuelle = $c;
        break;
    }
}

if (!$commande_actuelle) {
    die("Commande introuvable. <a href='index.php'>Retour</a>");
}

$lien_wave_direct = WAVE_PAY_URL . "?amount=" . (int)$commande_actuelle['montant_total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Séquestre - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f4; margin: 0; color: #333; }
        .card { max-width: 680px; margin: 25px auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
        .montant { font-size: 30px; font-weight: bold; color: #1b5e20; margin: 15px 0; background: #e8f5e9; padding: 12px; border-radius: 8px; }
        .pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin: 20px 0; }
        @media(max-width: 620px) { .pay-grid { grid-template-columns: 1fr; } }
        .wave-box { border: 2px solid #1dc4ff; padding: 15px; border-radius: 10px; background: #f0fbff; }
        .om-box { border: 2px solid #ff7900; padding: 15px; border-radius: 10px; background: #fff8f0; }
        .qr-img { width: 100%; max-width: 210px; height: auto; border-radius: 8px; margin: 10px auto; display: block; box-shadow: 0 2px 6px rgba(0,0,0,0.12); }
        .btn-wave-app { display: block; background: #1dc4ff; color: #00334e; text-decoration: none; padding: 11px; border-radius: 6px; font-weight: bold; font-size: 14px; margin-top: 8px; }
        .btn-om-app { display: block; background: #ff7900; color: white; text-decoration: none; padding: 11px; border-radius: 6px; font-weight: bold; font-size: 14px; margin-top: 8px; }
        .code-marchand { background: #222; color: #ff9800; padding: 6px 12px; border-radius: 5px; font-size: 16px; font-weight: bold; letter-spacing: 2px; display: inline-block; margin-top: 6px; }
        input, select { width: 100%; padding: 10px; margin: 6px 0 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-valider { background: #1b5e20; color: white; border: none; padding: 13px 20px; border-radius: 6px; font-size: 16px; font-weight: bold; width: 100%; cursor: pointer; }
        .btn-recu { display: inline-block; background: #e65100; color: white; padding: 13px 22px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 15px; margin: 15px 0 10px; }
        .info-commission { background: #f9fbe7; border: 1px solid #dce775; padding: 12px; border-radius: 6px; font-size: 13px; color: #555; margin-top: 15px; text-align: left; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="card">
    <h2>🔒 Paiement Séquestre #<?php echo htmlspecialchars($commande_actuelle['id']); ?></h2>
    <p style="font-size:14px; color:#555;">Vos fonds sont conservés en sécurité par <strong>Pacific AgroTech</strong> et reversés au vendeur et au transporteur après livraison.</p>
    <hr>
    <p style="margin:6px 0;"><strong>Produit :</strong> <?php echo (int)$commande_actuelle['quantite']; ?>x <?php echo htmlspecialchars($commande_actuelle['produit']); ?></p>
    <p style="margin:6px 0;"><strong>Trajet :</strong> <?php echo htmlspecialchars($commande_actuelle['zone_depart']); ?> ➔ <?php echo htmlspecialchars($commande_actuelle['adresse_livraison']); ?></p>
    
    <div class="montant">Total à payer : <?php echo number_format($commande_actuelle['montant_total'], 0, ',', ' '); ?> FCFA</div>

    <?php if ($commande_actuelle['statut'] === 'En attente de paiement'): ?>
        <div class="pay-grid">
            <!-- BLOC WAVE LOCAL -->
            <div class="wave-box">
                <strong style="color:#0077a3; font-size:17px;">🐧 Payer avec Wave</strong><br>
                <small style="color:#555;">Scannez cette carte avec Wave</small>
                <img src="images/qrcode_wave.png" alt="QR Code Wave" class="qr-img">
                <a href="<?php echo $lien_wave_direct; ?>" target="_blank" class="btn-wave-app">📲 Ouvrir l'appli Wave</a>
            </div>

            <!-- BLOC ORANGE MONEY LOCAL -->
            <div class="om-box">
                <strong style="color:#e65100; font-size:17px;">🟠 Orange Money</strong><br>
                <small style="color:#555;">Scannez via Max it / Orange Money</small>
                <img src="images/qrcodeom.jpeg" alt="QR Code Orange Money" class="qr-img">
                <a href="<?php echo OM_PAY_URL; ?>" target="_blank" class="btn-om-app">📲 Ouvrir Max it / OM</a>
                <div style="margin-top:8px; font-size:12px; color:#444;">
                    Ou code marchand :<br>
                    <span class="code-marchand"><?php echo OM_CODE_MARCHAND; ?></span>
                </div>
            </div>
        </div>

        <form method="POST" style="text-align:left; background:#fafafa; padding:15px; border-radius:8px; border:1px solid #ddd;">
            <label style="font-weight:bold;">1. Opérateur utilisé pour le paiement :</label>
            <select name="operateur" required>
                <option value="Wave">Wave</option>
                <option value="Orange Money">Orange Money (Code 555036)</option>
            </select>

            <label style="font-weight:bold;">2. ID / Référence de la transaction reçue :</label>
            <input type="text" name="ref_transaction" placeholder="Ex: PP261226.1405.A98765" required>

            <button type="submit" name="confirmer_paiement" class="btn-valider">✅ Confirmer mon paiement</button>
        </form>

        <div class="info-commission">
            <strong>💡 Transparence des frais :</strong> Aucun frais supplémentaire n'est facturé au client. Pacific AgroTech prélève une commission de service de <strong>5 %</strong> sur la vente et <strong>10 %</strong> sur la logistique pour garantir la sécurité du paiement séquestre.
        </div>

    <?php else: ?>
        <div style="background:#e8f5e9; color:#1b5e20; padding:18px; border-radius:8px; font-weight:bold; border:1px solid #2e7d32;">
            ✅ <?php echo htmlspecialchars($commande_actuelle['statut']); ?><br>
            <small style="font-weight:normal;">Votre commande est transmise au vendeur et affichée dans la bourse de fret pour les transporteurs.</small>
        </div>

        <a href="recu.php?cmd=<?php echo urlencode($commande_actuelle['id']); ?>" target="_blank" class="btn-recu">
            📄 Voir & Imprimer mon Reçu Officiel
        </a>
        <br>
        <a href="index.php" style="color:#1b5e20; font-weight:bold; font-size:14px;">← Retourner au Marché Direct</a>
    <?php endif; ?>
</div>

</body>
</html>
