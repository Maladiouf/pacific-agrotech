<?php
require_once 'config.php';

// Dossier de stockage des pièces chauffeurs
define('UPLOAD_DIR', __DIR__ . '/uploads/chauffeurs/');
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Fonction utilitaire pour uploader une image en toute sécurité
function uploaderFichierChauffeur($input_name, $prefixe) {
    if (!isset($_FILES[$input_name]) || $_FILES[$input_name]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    $ext = strtolower(pathinfo($_FILES[$input_name]['name'], PATHINFO_EXTENSION));
    $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp', 'pdf');
    if (!in_array($ext, $extensions_autorisees)) {
        return '';
    }
    $nom_fichier = $prefixe . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($_FILES[$input_name]['tmp_name'], UPLOAD_DIR . $nom_fichier)) {
        return 'uploads/chauffeurs/' . $nom_fichier;
    }
    return '';
}

$succes = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrire_acteur'])) {
    $role = htmlspecialchars($_POST['role']);
    $nouvel_acteur = array(
        'id' => 'ACT-' . rand(1000, 9999),
        'date_inscription' => date('d/m/Y H:i'),
        'nom' => htmlspecialchars(trim($_POST['nom'])),
        'structure' => htmlspecialchars(trim($_POST['structure'])),
        'role' => $role,
        'telephone' => htmlspecialchars(trim($_POST['telephone'])),
        'zone' => htmlspecialchars(trim($_POST['zone'])),
        'specialite' => htmlspecialchars(trim($_POST['specialite'])),
        'verifie' => false
    );

    // Si c'est un Transporteur, on vérifie et enregistre les 5 pièces + type véhicule
    if ($role === 'Transporteur') {
        $photo_chauffeur = uploaderFichierChauffeur('photo_chauffeur', 'chauffeur');
        $photo_avant = uploaderFichierChauffeur('photo_avant', 'voiture_avant');
        $photo_arriere = uploaderFichierChauffeur('photo_arriere', 'voiture_arriere');
        $photo_permis = uploaderFichierChauffeur('photo_permis', 'permis');
        $photo_carte_grise = uploaderFichierChauffeur('photo_carte_grise', 'cartegrise');

        if (empty($photo_chauffeur) || empty($photo_avant) || empty($photo_arriere) || empty($photo_permis) || empty($photo_carte_grise)) {
            $erreur = "Pour les transporteurs, les 5 photos/documents (Chauffeur, Voiture avant/arrière, Permis et Carte grise) sont obligatoires.";
        } else {
            $nouvel_acteur['type_vehicule'] = htmlspecialchars(trim($_POST['type_vehicule']));
            $nouvel_acteur['immatriculation'] = htmlspecialchars(trim($_POST['immatriculation']));
            $nouvel_acteur['docs_chauffeur'] = array(
                'photo_chauffeur' => $photo_chauffeur,
                'photo_avant' => $photo_avant,
                'photo_arriere' => $photo_arriere,
                'photo_permis' => $photo_permis,
                'photo_carte_grise' => $photo_carte_grise
            );
        }
    }

    if (empty($erreur)) {
        $acteurs = lireDonnees('acteurs');
        $acteurs[] = $nouvel_acteur;
        ecrireDonnees('acteurs', $acteurs);
        $succes = "Inscription enregistrée ! Votre dossier est en cours de vérification par l'administration.";
    }
}

$acteurs = lireDonnees('acteurs');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Acteurs & Chauffeurs - Pacific AgroTech</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f7f4; color: #333; }
        .container { max-width: 1150px; margin: 20px auto; padding: 0 15px; display: grid; grid-template-columns: 1.1fr 1fr; gap: 25px; }
        @media(max-width: 850px) { .container { grid-template-columns: 1fr; } }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input[type="text"], select { width: 100%; padding: 10px; margin: 5px 0 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="file"] { width: 100%; padding: 6px; margin: 4px 0 10px; background: white; border: 1px dashed #2e7d32; border-radius: 4px; box-sizing: border-box; font-size: 13px; }
        .dossier-chauffeur { background: #fff8e1; border: 1px solid #ffe082; padding: 15px; border-radius: 8px; margin: 10px 0 15px; display: none; }
        .dossier-chauffeur h4 { margin: 0 0 10px; color: #e65100; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        button { width: 100%; padding: 12px; background: #1b5e20; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .acteur-item { border-bottom: 1px solid #eee; padding: 12px 0; }
        .tag { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #e8f5e9; color: #1b5e20; }
        .mini-photos { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }
        .mini-photos img { width: 55px; height: 55px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; }
    </style>
    <script>
        function toggleDossierChauffeur() {
            var role = document.getElementById('select_role').value;
            var bloc = document.getElementById('bloc_chauffeur');
            var inputs = bloc.querySelectorAll('input, select');
            if (role === 'Transporteur') {
                bloc.style.display = 'block';
                for (var i = 0; i < inputs.length; i++) {
                    inputs[i].required = true;
                }
            } else {
                bloc.style.display = 'none';
                for (var i = 0; i < inputs.length; i++) {
                    inputs[i].required = false;
                }
            }
        }
    </script>
</head>
<body onload="toggleDossierChauffeur()">
<?php include 'header.php'; ?>

<div class="container">
    <div class="box">
        <h2>📝 Rejoindre la plateforme</h2>
        <?php if ($succes): ?><p style="background:#e8f5e9; color:#1b5e20; padding:10px; border-radius:5px; font-weight:bold;"><?php echo $succes; ?></p><?php endif; ?>
        <?php if ($erreur): ?><p style="background:#ffebee; color:#c62828; padding:10px; border-radius:5px; font-weight:bold;"><?php echo $erreur; ?></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Votre maillon dans la chaîne :</label>
            <select name="role" id="select_role" onchange="toggleDossierChauffeur()" required>
                <option value="Producteur / Éleveur">🌾 Producteur / Éleveur / GIE</option>
                <option value="Fournisseur d'intrants">🧪 Fournisseur d'intrants & Équipements</option>
                <option value="Acheteur Pro">🏨 Acheteur (Hôtel, Restaurant, Commerçant, Transformateur)</option>
                <option value="Transporteur">🚚 Transporteur / Logisticien (Dossier véhicule requis)</option>
            </select>

            <label>Nom complet du responsable / chauffeur :</label>
            <input type="text" name="nom" placeholder="Ex: Moussa Diop" required>

            <label>Nom de la ferme, GIE ou entreprise de transport :</label>
            <input type="text" name="structure" placeholder="Ex: Transport Express Mbour / Ferme Bio..." required>

            <label>Téléphone (WhatsApp / Wave) :</label>
            <input type="text" name="telephone" placeholder="Ex: 77 123 45 67" required>

            <label>Zone / Commune :</label>
            <input type="text" name="zone" placeholder="Ex: Mbour, Malicounda, Saly, Joal, Thiès..." required>

            <label>Spécialité ou capacité :</label>
            <input type="text" name="specialite" placeholder="Ex: Maraîchage, Élevage, Transport frais, Pick-up 1.5T..." required>

            <!-- DOSSIER OBLIGATOIRE TRANSPORTEUR -->
            <div id="bloc_chauffeur" class="dossier-chauffeur">
                <h4>🚚 Dossier Véhicule & Pièces du Chauffeur</h4>
                
                <div class="grid-2">
                    <div>
                        <label style="font-size:13px; font-weight:bold;">Type de véhicule :</label>
                        <select name="type_vehicule">
                            <option value="Moto Jakarta + Remorque">🏍️ Moto Jakarta + Remorque</option>
                            <option value="Pick-up (1 à 1.5 Tonne)">🛻 Pick-up (1 à 1.5 Tonne)</option>
                            <option value="Camionnette (3.5 Tonnes)">🚐 Camionnette (3.5 Tonnes)</option>
                            <option value="Camion / Bétaillère">🚛 Camion / Bétaillère</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:13px; font-weight:bold;">Matricule véhicule :</label>
                        <input type="text" name="immatriculation" placeholder="Ex: TH-1234-AB">
                    </div>
                </div>

                <label style="font-size:13px; font-weight:bold;">1. Photo du chauffeur (Portrait) :</label>
                <input type="file" name="photo_chauffeur" accept="image/*">

                <div class="grid-2">
                    <div>
                        <label style="font-size:13px; font-weight:bold;">2. Photo voiture (Devant) :</label>
                        <input type="file" name="photo_avant" accept="image/*">
                    </div>
                    <div>
                        <label style="font-size:13px; font-weight:bold;">3. Photo voiture (Derrière) :</label>
                        <input type="file" name="photo_arriere" accept="image/*">
                    </div>
                </div>

                <div class="grid-2">
                    <div>
                        <label style="font-size:13px; font-weight:bold;">4. Permis de conduire :</label>
                        <input type="file" name="photo_permis" accept="image/*,.pdf">
                    </div>
                    <div>
                        <label style="font-size:13px; font-weight:bold;">5. Carte grise :</label>
                        <input type="file" name="photo_carte_grise" accept="image/*,.pdf">
                    </div>
                </div>
            </div>

            <button type="submit" name="inscrire_acteur">Valider mon inscription</button>
        </form>
    </div>

    <div class="box">
        <h2>📋 Acteurs enregistrés (<?php echo count($acteurs); ?>)</h2>
        <?php foreach (array_reverse($acteurs) as $a): ?>
            <div class="acteur-item">
                <span class="tag"><?php echo htmlspecialchars($a['role']); ?></span>
                <span class="tag" style="background:#fff3e0; color:#e65100;">📍 <?php echo htmlspecialchars($a['zone']); ?></span>
                <?php if (!empty($a['verifie'])): ?>
                    <span class="tag" style="background:#e3f2fd; color:#0d47a1;">✔ Vérifié</span>
                <?php endif; ?>

                <h4 style="margin:6px 0 3px;"><?php echo htmlspecialchars($a['structure']); ?> (<?php echo htmlspecialchars($a['nom']); ?>)</h4>
                <p style="margin:0; font-size:14px; color:#555;">
                    <strong>Spécialité :</strong> <?php echo htmlspecialchars($a['specialite']); ?><br>
                    <strong>Contact :</strong> <?php echo htmlspecialchars($a['telephone']); ?>
                    <?php if ($a['role'] === 'Transporteur' && !empty($a['type_vehicule'])): ?>
                        <br><strong>Véhicule :</strong> <?php echo htmlspecialchars($a['type_vehicule']); ?> (Matricule : <?php echo htmlspecialchars($a['immatriculation']); ?>)
                    <?php endif; ?>
                </p>

                <?php if (!empty($a['docs_chauffeur'])): ?>
                    <div class="mini-photos">
                        <img src="<?php echo htmlspecialchars($a['docs_chauffeur']['photo_chauffeur']); ?>" title="Chauffeur">
                        <img src="<?php echo htmlspecialchars($a['docs_chauffeur']['photo_avant']); ?>" title="Véhicule Avant">
                        <img src="<?php echo htmlspecialchars($a['docs_chauffeur']['photo_arriere']); ?>" title="Véhicule Arrière">
                        <span style="font-size:11px; color:#1b5e20; align-self:center; font-weight:bold;">✔ Permis & Carte Grise déposés</span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
