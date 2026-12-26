<?php
session_start();

// Dossier de stockage des données JSON
define('DATA_DIR', __DIR__ . '/data/');
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

// Fonction pour lire une table JSON
function lireDonnees($table) {
    $fichier = DATA_DIR . $table . '.json';
    if (!file_exists($fichier)) {
        file_put_contents($fichier, json_encode(array()));
    }
    $contenu = json_decode(file_get_contents($fichier), true);
    return is_array($contenu) ? $contenu : array();
}

// Fonction pour sauvegarder une table JSON
function ecrireDonnees($table, $donnees) {
    $fichier = DATA_DIR . $table . '.json';
    file_put_contents($fichier, json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// 1. Initialisation du catalogue avec des offres complètes (Récoltes, Élevage, Intrants)
if (empty(lireDonnees('offres'))) {
    ecrireDonnees('offres', array(
        // --- RÉCOLTES ---
        array(
            'id' => 'OFF-101',
            'acteur_nom' => 'Ferme des Niayes - Malicounda',
            'acteur_tel' => '77 450 11 22',
            'role' => 'producteur',
            'categorie' => 'Récolte',
            'produit' => 'Oignon local Potimarron (Sac 25kg)',
            'prix' => 8500,
            'stock' => 60,
            'zone' => 'Malicounda / Mbour',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-102',
            'acteur_nom' => 'GIE Femmes Maraîchères de Saly',
            'acteur_tel' => '77 512 33 44',
            'role' => 'producteur',
            'categorie' => 'Récolte',
            'produit' => 'Tomate fraîche de table (Caisse 20kg)',
            'prix' => 6500,
            'stock' => 35,
            'zone' => 'Saly / Ngaparou',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-103',
            'acteur_nom' => 'Coopérative Agricole de Joal',
            'acteur_tel' => '76 320 88 99',
            'role' => 'producteur',
            'categorie' => 'Récolte',
            'produit' => 'Patate douce & Manioc frais (Sac 50kg)',
            'prix' => 11000,
            'stock' => 45,
            'zone' => 'Joal-Fadiouth',
            'verifie' => false
        ),

        // --- ÉLEVAGE & VOLAILLE ---
        array(
            'id' => 'OFF-201',
            'acteur_nom' => 'Ferme Avicole Keur Moussa',
            'acteur_tel' => '77 610 44 55',
            'role' => 'eleveur',
            'categorie' => 'Élevage',
            'produit' => 'Poulets de chair prêts à abattre (Lot de 10)',
            'prix' => 27500,
            'stock' => 25,
            'zone' => 'Mbour - Route de Thiès',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-202',
            'acteur_nom' => 'Bergerie Moderne Petite-Côte',
            'acteur_tel' => '78 140 77 88',
            'role' => 'eleveur',
            'categorie' => 'Élevage',
            'produit' => 'Mouton de race Bali-Bali / Touabire (Sur pied)',
            'prix' => 95000,
            'stock' => 12,
            'zone' => 'Nianing / Mbour',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-203',
            'acteur_nom' => 'Ferme Laitière de Popenguine',
            'acteur_tel' => '77 290 66 11',
            'role' => 'eleveur',
            'categorie' => 'Élevage',
            'produit' => 'Œufs frais de ferme (Carton de 12 alvéoles / 360 œufs)',
            'prix' => 24000,
            'stock' => 30,
            'zone' => 'Popenguine / Somone',
            'verifie' => false
        ),

        // --- INTRANTS & ALIMENT BÉTAIL ---
        array(
            'id' => 'OFF-301',
            'acteur_nom' => 'Agro-Intrants & Véto Mbour',
            'acteur_tel' => '77 800 12 34',
            'role' => 'fournisseur',
            'categorie' => 'Intrant',
            'produit' => 'Engrais minéral NPK 15-15-15 (Sac 50kg)',
            'prix' => 16500,
            'stock' => 120,
            'zone' => 'Mbour Centre',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-302',
            'acteur_nom' => 'Provenderie du Sénégal (Mbour)',
            'acteur_tel' => '77 910 55 66',
            'role' => 'fournisseur',
            'categorie' => 'Intrant',
            'produit' => 'Aliment Volaille Croissance & Finition (Sac 50kg)',
            'prix' => 15800,
            'stock' => 80,
            'zone' => 'Mbour - Zone Industrielle',
            'verifie' => true
        ),
        array(
            'id' => 'OFF-303',
            'acteur_nom' => 'Sahel Irrigation Tech',
            'acteur_tel' => '76 540 22 10',
            'role' => 'fournisseur',
            'categorie' => 'Intrant',
            'produit' => 'Kit Irrigation Goutte-à-Goutte (Pour 1 000 m²)',
            'prix' => 85000,
            'stock' => 15,
            'zone' => 'Saly / Mbour',
            'verifie' => true
        )
    ));
}

// 2. Initialisation de l'annuaire avec quelques acteurs pilotes
if (empty(lireDonnees('acteurs'))) {
    ecrireDonnees('acteurs', array(
        array(
            'id' => 'ACT-1001',
            'date_inscription' => date('d/m/Y'),
            'nom' => 'Mamadou Ndiaye',
            'structure' => 'Ferme Avicole Keur Moussa',
            'role' => 'Producteur / Éleveur',
            'telephone' => '77 610 44 55',
            'zone' => 'Mbour - Route de Thiès',
            'specialite' => 'Aviculture (Poulets de chair et œufs)',
            'verifie' => true
        ),
        array(
            'id' => 'ACT-1002',
            'date_inscription' => date('d/m/Y'),
            'nom' => 'Fatou Sarr',
            'structure' => 'Hôtel Les Filaos Saly (Approvisionnement)',
            'role' => 'Acheteur Pro',
            'telephone' => '77 330 99 00',
            'zone' => 'Saly Portudal',
            'specialite' => 'Achat hebdomadaire légumes frais, volaille et œufs',
            'verifie' => true
        ),
        array(
            'id' => 'ACT-1003',
            'date_inscription' => date('d/m/Y'),
            'nom' => 'Cheikh Tidiane Fall',
            'structure' => 'Transport Express Petite-Côte',
            'role' => 'Transporteur',
            'telephone' => '77 720 15 15',
            'zone' => 'Mbour / Saly / Joal',
            'specialite' => 'Pick-up 1.5 Tonne & Bétaillère',
            'verifie' => true
        )
    ));
}
?>
