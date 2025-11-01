<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Vous devez être connecté pour créer une pétition.";
    header('Location: ../auth/login.php');
    exit();
}

// Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ajouterPetition.php');
    exit();
}

// Récupérer et nettoyer les données
$titreP = isset($_POST['titreP']) ? trim($_POST['titreP']) : '';
$descriptionP = isset($_POST['descriptionP']) ? trim($_POST['descriptionP']) : '';
$dateFinP = isset($_POST['dateFinP']) && !empty($_POST['dateFinP']) ? $_POST['dateFinP'] : null;
$accepter_conditions = isset($_POST['accepter_conditions']);

// Sauvegarder les données du formulaire en cas d'erreur
$_SESSION['form_data'] = [
    'titreP' => $titreP,
    'descriptionP' => $descriptionP,
    'dateFinP' => $dateFinP
];

// Validation des champs obligatoires
if (empty($titreP)) {
    $_SESSION['error'] = "Le titre de la pétition est obligatoire.";
    header('Location: ajouterPetition.php');
    exit();
}

if (empty($descriptionP)) {
    $_SESSION['error'] = "La description de la pétition est obligatoire.";
    header('Location: ajouterPetition.php');
    exit();
}

if (!$accepter_conditions) {
    $_SESSION['error'] = "Vous devez accepter les conditions pour créer une pétition.";
    header('Location: ajouterPetition.php');
    exit();
}

// Validation de la longueur du titre
if (strlen($titreP) > 255) {
    $_SESSION['error'] = "Le titre ne doit pas dépasser 255 caractères.";
    header('Location: ajouterPetition.php');
    exit();
}

// Validation de la longueur de la description (minimum recommandé)
if (strlen($descriptionP) < 50) {
    $_SESSION['error'] = "La description doit contenir au moins 50 caractères pour être pertinente.";
    header('Location: ajouterPetition.php');
    exit();
}

// Validation de la date de fin
if ($dateFinP) {
    $dateActuelle = new DateTime();
    $dateFin = new DateTime($dateFinP);
    
    if ($dateFin <= $dateActuelle) {
        $_SESSION['error'] = "La date de fin doit être dans le futur.";
        header('Location: ajouterPetition.php');
        exit();
    }
    
    // Vérifier que la date n'est pas trop éloignée (par exemple, max 2 ans)
    $dateMax = clone $dateActuelle;
    $dateMax->modify('+2 years');
    
    if ($dateFin > $dateMax) {
        $_SESSION['error'] = "La date de fin ne peut pas dépasser 2 ans à partir d'aujourd'hui.";
        header('Location: ajouterPetition.php');
        exit();
    }
}

// Filtrage de contenu offensant (liste basique de mots interdits)
$motsInterdits = ['spam', 'scam', 'arnaque']; // Ajoutez plus de mots si nécessaire
$texteComplet = strtolower($titreP . ' ' . $descriptionP);

foreach ($motsInterdits as $mot) {
    if (strpos($texteComplet, $mot) !== false) {
        $_SESSION['error'] = "Votre pétition contient du contenu inapproprié. Veuillez modifier votre texte.";
        header('Location: ajouterPetition.php');
        exit();
    }
}

try {
    // Préparer la requête d'insertion
    if ($dateFinP) {
        $query = "INSERT INTO petition (titreP, descriptionP, dateFinP, idU, dateAjoutP) 
                  VALUES (?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$titreP, $descriptionP, $dateFinP, $_SESSION['user_id']]);
    } else {
        $query = "INSERT INTO petition (titreP, descriptionP, idU, dateAjoutP) 
                  VALUES (?, ?, ?, NOW())";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$titreP, $descriptionP, $_SESSION['user_id']]);
    }
    
    // Récupérer l'ID de la pétition créée
    $idPetition = $pdo->lastInsertId();
    
    // Nettoyer les données du formulaire
    unset($_SESSION['form_data']);
    
    // Message de succès
    $_SESSION['success'] = "Félicitations ! Votre pétition a été créée avec succès. Partagez-la pour obtenir des signatures !";
    
    // Rediriger vers la page de signature de la nouvelle pétition
    header("Location: signature.php?id=$idPetition");
    exit();
    
} catch (PDOException $e) {
    // Log l'erreur (en production, utilisez un système de log approprié)
    error_log("Erreur lors de la création de la pétition : " . $e->getMessage());
    
    $_SESSION['error'] = "Une erreur est survenue lors de la création de votre pétition. Veuillez réessayer.";
    header('Location: ajouterPetition.php');
    exit();
}
?>