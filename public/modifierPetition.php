<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$idU = $_SESSION['user_id'];

// Vérifier si l'ID de la pétition est présent dans l'URL
if (!isset($_GET['id'])) {
    header("Location: mesPetitions.php");
    exit;
}

$idP = $_GET['id'];

// Récupérer les informations de la pétition à modifier (appartenant à l'utilisateur)
$stmt = $pdo->prepare("SELECT * FROM petition WHERE idP = ? AND idU = ?");
$stmt->execute([$idP, $idU]);
$petition = $stmt->fetch(PDO::FETCH_ASSOC);

// Si la pétition n'existe pas ou ne lui appartient pas
if (!$petition) {
    $_SESSION['error'] = "Pétition introuvable ou non autorisée.";
    header("Location: mesPetitions.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titreP']);
    $description = trim($_POST['descriptionP']);
    $dateFin = !empty($_POST['dateFinP']) ? $_POST['dateFinP'] : null;

    if (empty($titre) || empty($description)) {
        $error = "Tous les champs obligatoires doivent être remplis.";
    } else {
        // Mise à jour
        $update = $pdo->prepare("UPDATE petition SET titreP = ?, descriptionP = ?, dateFinP = ? WHERE idP = ? AND idU = ?");
        $update->execute([$titre, $description, $dateFin, $idP, $idU]);

        $_SESSION['success'] = "Pétition mise à jour avec succès.";
        header("Location: mesPetitions.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Pétition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-green-50 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <!-- Section Header -->
    <section class="bg-gradient-to-r from-green-400 to-green-500 text-white py-16 px-6 text-center">
        <h1 class="text-4xl font-extrabold mb-4">Modifier ma Pétition</h1>
        <p class="text-lg">Apportez des changements à votre pétition publiée.</p>
    </section>

    <!-- Formulaire -->
    <section class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8 mt-10 mb-16">
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p><i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="titreP">
                    Titre de la pétition <span class="text-red-500">*</span>
                </label>
                <input type="text" name="titreP" id="titreP"
                       value="<?= htmlspecialchars($petition['titreP']); ?>"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="descriptionP">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea name="descriptionP" id="descriptionP" rows="6" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none"><?= htmlspecialchars($petition['descriptionP']); ?></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2" for="dateFinP">
                    Date de fin (optionnelle)
                </label>
                <input type="date" name="dateFinP" id="dateFinP"
                       value="<?= $petition['dateFinP'] ? htmlspecialchars(substr($petition['dateFinP'], 0, 10)) : ''; ?>"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div class="flex justify-between items-center mt-8">
                <a href="mesPetitions.php"
                   class="text-gray-600 hover:underline flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
                <button type="submit"
                        class="bg-green-500 text-white font-semibold px-6 py-3 rounded-lg shadow hover:bg-green-600 transition">
                    <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                </button>
            </div>
        </form>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
