<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$idU = $_SESSION['user_id'];

// Récupérer les pétitions signées par l'utilisateur
$query = "SELECT s.idS, p.idP, p.titreP, p.descriptionP, p.dateAjoutP, u.nom, u.prenom
          FROM signature s
          JOIN petition p ON s.idP = p.idP
          LEFT JOIN utilisateur u ON p.idU = u.idU
          WHERE s.idU = ?
          ORDER BY s.dateS DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$idU]);
$signatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Signatures</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-green-50 min-h-screen">
  <?php include '../includes/navbar.php'; ?>

  <section class="bg-gradient-to-r from-green-400 to-green-500 text-white py-16 px-6 text-center">
    <h1 class="text-4xl font-extrabold mb-4">Mes Signatures</h1>
    <p class="text-lg">Voici les pétitions que vous avez soutenues.</p>
  </section>

  <section class="max-w-7xl mx-auto px-6 py-12">
    <?php if (empty($signatures)): ?>
      <div class="text-center py-12">
        <i class="fas fa-handshake text-gray-400 text-6xl mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">Aucune signature trouvée</h2>
        <p class="text-gray-600 mb-6">Soutenez une cause dès maintenant.</p>
        <a href="listePetitions.php" class="bg-green-400 text-white px-8 py-3 rounded-lg shadow hover:bg-green-500 transition">
          <i class="fas fa-list mr-2"></i>Voir les Pétitions
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($signatures as $sign): ?>
          <?php
            $dateAjout = new DateTime($sign['dateAjoutP']);
            $dateFormatee = $dateAjout->format('d/m/Y');
          ?>
          <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden flex flex-col">
            <div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-6 py-4">
              <h3 class="text-xl font-bold"><?= htmlspecialchars($sign['titreP']); ?></h3>
            </div>
            <div class="p-6 flex-grow">
              <p class="text-gray-700 text-sm mb-4"><?= htmlspecialchars($sign['descriptionP']); ?></p>
              <p class="text-sm text-gray-600 mb-2">Créée le <?= $dateFormatee; ?></p>
              <p class="text-sm text-gray-600">
                Auteur : <?= htmlspecialchars($sign['prenom'] . ' ' . $sign['nom'] ?? 'Utilisateur anonyme'); ?>
              </p>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t">
              <a href="supprimerSignature.php?id=<?= $sign['idS']; ?>"
                 onclick="return confirm('Voulez-vous vraiment retirer votre signature ?');"
                 class="block w-full bg-red-500 text-white text-center font-semibold px-6 py-3 rounded-lg hover:bg-red-600 transition">
                <i class="fas fa-trash-alt mr-2"></i>Supprimer ma signature
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php include '../includes/footer.php'; ?>
</body>
</html>
