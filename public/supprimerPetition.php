<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: mesPetitions.php");
    exit;
}

$idU = $_SESSION['user_id'];
$idP = $_GET['id'];

// Supprimer la pétition seulement si elle appartient à l'utilisateur
$stmt = $pdo->prepare("DELETE FROM petition WHERE idP = ? AND idU = ?");
$stmt->execute([$idP, $idU]);

$_SESSION['success'] = "Pétition supprimée avec succès.";
header("Location: mesPetitions.php");
exit;
