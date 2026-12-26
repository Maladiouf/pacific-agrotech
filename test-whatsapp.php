<?php
require_once 'config.php';

$resultat_simulation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simuler'])) {
    $tel = htmlspecialchars(trim($_POST['tel']));
    $nom = htmlspecialchars(trim($_POST['nom']));
    $message_wa = trim($_POST['message_wa']);

    // Même logique exacte que whatsapp-webhook.php
    $parties = array_map('trim', explode('|', $message_wa));

    if (count($parties) >= 5 && strtoupper($parties[0]) === 'VENTE') {
        $produit = htmlspecialchars($parties[1]);
        $prix = (int)preg_replace('/[^0-9]/', '', $parties[2]);
        $stock = (int)preg_replace('/[^0-9]/', '', $parties[3]);
        $zone = htmlspecialchars($parties[4]);

        if ($prix > 0 && $stock > 0) {
            $offres = lireDonnees('offres');
            $offres[] = array(
                'id' => 'WA-' . rand(100, 999),
                'acteur_nom' => $nom . ' (WhatsApp)',
                'acteur_tel' => $tel,
                'role' => 'producteur',
                'categorie' => 'Récolte',
                'produit' => $produit,
                'prix' => $prix,
                'stock' => $stock,
                'zone' => $zone,
                'verifie' => false
            );
            ecrireDonnees('offres', $offres);

            $resultat_simulation = "✅ <strong>Réponse envoyée au producteur sur WhatsApp :</strong><br>"
                                 . "Offre publiée avec succès sur Pacific AgroTech ! ($produit - " . number_format($prix, 0, ',', ' ') . " FCFA, Stock: $stock à $zone).";
        } else {
            $resultat_simulation = "❌ Erreur : Le prix ou la quantité doit être supérieur à 0.";
        }
    } else {
        $resultat_simulation = "⚠️ <strong>Réponse automatique d'aide envoyée sur WhatsApp :</strong><br>"
                             . "Format non reconnu. Envoyez : <code>VENTE | Produit | Prix | Quantité | Zone</code>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Simulateur WhatsApp - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e5ddd5; padding: 20px; }
        .phone { max-width: 450px; margin: 20px auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .wa-header { background: #075e54; color: white; padding: 15px; font-weight: bold; }
        .wa-body { padding: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 6px 0 14px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background: #25d366; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .bulle { background: #dcf8c6; padding: 12px; border-radius: 8px; margin-top: 15px; font-size: 14px; border: 1px solid #c5e1a5; }
    </style>
</head>
<body>

<div class="phone">
    <div class="wa-header">💬 Simulateur Bot WhatsApp - Pacific AgroTech</div>
    <div class="wa-body">
        <p style="font-size:13px; color:#555;">Testez ici l'envoi d'un message tel qu'un producteur l'enverrait depuis son téléphone.</p>

        <form method="POST">
            <label>Nom du producteur :</label>
            <input type="text" name="nom" value="Ibrahima Fall" required>

            <label>Numéro WhatsApp :</label>
            <input type="text" name="tel" value="77 450 12 34" required>

            <label>Message envoyé au bot :</label>
            <textarea name="message_wa" rows="3" required>VENTE | Poulet de chair (Lot de 10) | 28000 | 15 | Mbour - Saly</textarea>

            <button type="submit" name="simuler">Envoyer le message WhatsApp</button>
        </form>

        <?php if ($resultat_simulation): ?>
            <div class="bulle"><?php echo $resultat_simulation; ?></div>
            <p style="text-align:center; margin-top:15px;">
                <a href="index.php" style="color:#075e54; font-weight:bold;">→ Voir l'offre publiée sur le Catalogue</a>
            </p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
