<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$idU = $_SESSION['user_id'];

// Récupérer les pétitions créées par l'utilisateur
$query = "SELECT p.*, 
          COUNT(DISTINCT s.idS) AS nombre_signatures
          FROM petition p
          LEFT JOIN signature s ON p.idP = s.idP
          WHERE p.idU = ?
          GROUP BY p.idP
          ORDER BY p.dateAjoutP DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$idU]);
$petitions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Pétitions</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-green-50 min-h-screen">
  <?php include '../includes/navbar.php'; ?>

  <section class="bg-gradient-to-r from-green-400 to-green-500 text-white py-16 px-6 text-center">
    <h1 class="text-4xl font-extrabold mb-4">Mes Pétitions Publiées</h1>
    <p class="text-lg">Gérez vos pétitions créées — modifiez, supprimez ou suivez leur progression.</p>
  </section>

  <section class="max-w-7xl mx-auto px-6 py-12">
    <?php if (empty($petitions)): ?>
      <div class="text-center py-12">
        <i class="fas fa-folder-open text-gray-400 text-6xl mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">Aucune pétition publiée</h2>
        <p class="text-gray-600 mb-6">Créez votre première pétition dès maintenant.</p>
        <a href="ajouterPetition.php" class="bg-green-400 text-white px-8 py-3 rounded-lg shadow hover:bg-green-500 transition">
          <i class="fas fa-plus-circle mr-2"></i>Créer une Pétition
        </a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($petitions as $petition): ?>
          <?php
            $date = new DateTime($petition['dateAjoutP']);
            $dateFormatee = $date->format('d/m/Y');
          ?>
          <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden flex flex-col">
            <div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-6 py-4">
              <h3 class="text-xl font-bold"><?= htmlspecialchars($petition['titreP']); ?></h3>
            </div>
            <div class="p-6 flex-grow">
              <p class="text-gray-700 text-sm mb-4"><?= htmlspecialchars($petition['descriptionP']); ?></p>
              <p class="text-sm text-gray-600 mb-2">Créée le <?= $dateFormatee; ?></p>
              <p class="text-sm text-green-600 font-semibold">
                <?= $petition['nombre_signatures']; ?> signature<?= $petition['nombre_signatures'] > 1 ? 's' : ''; ?>
              </p>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t flex justify-between gap-2">
              <a href="modifierPetition.php?id=<?= $petition['idP']; ?>" 
                 class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                <i class="fas fa-edit mr-1"></i>Modifier
              </a>
              <a href="supprimerPetition.php?id=<?= $petition['idP']; ?>" 
                 onclick="return confirm('Voulez-vous vraiment supprimer cette pétition ?');"
                 class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm">
                <i class="fas fa-trash-alt mr-1"></i>Supprimer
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
