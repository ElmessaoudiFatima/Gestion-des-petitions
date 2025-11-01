<?php
session_start();
require_once '../config/database.php';

// Définir le type de contenu JSON pour les requêtes AJAX
header('Content-Type: application/json');

// Vérifier si la requête est POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée'
    ]);
    exit();
}

// Récupérer et valider les données du formulaire
$idP = isset($_POST['idP']) ? (int)$_POST['idP'] : 0;
$titreP = isset($_POST['titreP']) ? trim($_POST['titreP']) : '';
$nomS = isset($_POST['nomS']) ? trim($_POST['nomS']) : '';
$prenomS = isset($_POST['prenomS']) ? trim($_POST['prenomS']) : '';
$emailS = isset($_POST['emailS']) ? trim($_POST['emailS']) : '';
$paysS = isset($_POST['paysS']) ? trim($_POST['paysS']) : '';

// Validation des champs obligatoires
if (empty($nomS) || empty($prenomS) || empty($emailS) || empty($paysS) || $idP <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Tous les champs sont obligatoires'
    ]);
    exit();
}

// Validation de l'email
if (!filter_var($emailS, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Adresse email invalide'
    ]);
    exit();
}

try {
    // Vérifier si la pétition existe et est active
    $queryPetition = "SELECT idP, dateFinP FROM petition WHERE idP = ?";
    $stmtPetition = $pdo->prepare($queryPetition);
    $stmtPetition->execute([$idP]);
    $petition = $stmtPetition->fetch(PDO::FETCH_ASSOC);
    
    if (!$petition) {
        echo json_encode([
            'success' => false,
            'message' => 'Cette pétition n\'existe pas'
        ]);
        exit();
    }
    
    // Vérifier si la pétition est encore active
    if ($petition['dateFinP']) {
        $dateActuelle = new DateTime();
        $dateFin = new DateTime($petition['dateFinP']);
        
        if ($dateActuelle > $dateFin) {
            echo json_encode([
                'success' => false,
                'message' => 'Cette pétition est terminée'
            ]);
            exit();
        }
    }
    
    // Vérifier si l'utilisateur est connecté
    $idU = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    // Si l'utilisateur est connecté, vérifier s'il n'a pas déjà signé
    if ($idU) {
        $queryVerif = "SELECT idS FROM signature WHERE idP = ? AND idU = ?";
        $stmtVerif = $pdo->prepare($queryVerif);
        $stmtVerif->execute([$idP, $idU]);
        
        if ($stmtVerif->fetch()) {
            echo json_encode([
                'success' => false,
                'message' => 'Vous avez déjà signé cette pétition'
            ]);
            exit();
        }
    } else {
        // Si l'utilisateur n'est pas connecté, vérifier par email
        // D'abord, chercher si un utilisateur existe avec cet email
        $queryUser = "SELECT idU FROM utilisateur WHERE email = ?";
        $stmtUser = $pdo->prepare($queryUser);
        $stmtUser->execute([$emailS]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $idU = $user['idU'];
            
            // Vérifier si cet utilisateur a déjà signé
            $queryVerif = "SELECT idS FROM signature WHERE idP = ? AND idU = ?";
            $stmtVerif = $pdo->prepare($queryVerif);
            $stmtVerif->execute([$idP, $idU]);
            
            if ($stmtVerif->fetch()) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Un compte avec cet email a déjà signé cette pétition'
                ]);
                exit();
            }
        } else {
            // Créer un nouvel utilisateur temporaire (non vérifié)
            $queryInsertUser = "INSERT INTO utilisateur (nom, prenom, email, pays, mot_de_passe, email_verifie) 
                               VALUES (?, ?, ?, ?, ?, FALSE)";
            $stmtInsertUser = $pdo->prepare($queryInsertUser);
            // Mot de passe aléatoire pour les utilisateurs créés via signature
            $motDePasseTemp = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
            $stmtInsertUser->execute([$nomS, $prenomS, $emailS, $paysS, $motDePasseTemp]);
            $idU = $pdo->lastInsertId();
        }
    }
    
    // Insérer la signature
    $querySignature = "INSERT INTO signature (idP, idU, dateS, heureS) VALUES (?, ?, CURDATE(), CURTIME())";
    $stmtSignature = $pdo->prepare($querySignature);
    $stmtSignature->execute([$idP, $idU]);
    
    // Message de succès
    $_SESSION['success'] = 'Votre signature a été ajoutée avec succès !';
    
    echo json_encode([
        'success' => true,
        'message' => 'Merci ! Votre signature a été enregistrée avec succès.'
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de l\'enregistrement de votre signature'
    ]);
    
    // Log l'erreur (à adapter selon votre système de logs)
    error_log("Erreur signature: " . $e->getMessage());
}
?>