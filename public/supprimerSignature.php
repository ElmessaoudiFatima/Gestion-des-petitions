<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: mesSignatures.php");
    exit;
}

$idU = $_SESSION['user_id'];
$idS = $_GET['id'];

// Supprimer la signature appartenant à cet utilisateur
$stmt = $pdo->prepare("DELETE FROM signature WHERE idS = ? AND idU = ?");
$stmt->execute([$idS, $idU]);

$_SESSION['success'] = "Signature supprimée avec succès.";
header("Location: mesSignatures.php");
exit;
