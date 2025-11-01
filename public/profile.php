<?php
require_once("../config/database.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupérer les infos de l'utilisateur
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE idU = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("Utilisateur non trouvé.");
}

// Mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $pays = trim($_POST['pays']);
    $email = trim($_POST['email']);

    if (!empty($prenom) && !empty($nom) && !empty($pays) && !empty($email)) {
        $update = $pdo->prepare("UPDATE utilisateur SET prenom = ?, nom = ?, pays = ?, email = ? WHERE idU = ?");
        $update->execute([$prenom, $nom, $pays, $email, $user_id]);

        // Mettre à jour la session pour que la navbar affiche le bon prénom
        $_SESSION['user_prenom'] = $prenom;
        $_SESSION['user_nom'] = $nom;

        $message = "Profil mis à jour avec succès !";
    } else {
        $message = "Veuillez remplir tous les champs !";
    }

    // Recharger les données mises à jour
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Mon Profile</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 m-8">
  <!-- Retour à l'accueil -->
            <div class="text-center">
               <a href="home.php" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Retour à l'accueil
               </a>
            </div>
  <div class="max-w-2xl mx-auto bg-white mt-5 p-5 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold text-center text-green-500 mb-6">Mon Profil</h1>

    <?php if (isset($message)): ?>
      <p class="text-center mb-4 font-medium text-gray-700">
        <?php echo htmlspecialchars($message); ?>
      </p>
    <?php endif; ?>
  

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-1">Prénom :</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($user['prenom']); ?>" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Nom :</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Pays :</label>
        <input type="text" name="pays" value="<?php echo htmlspecialchars($user['pays']); ?>" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Email :</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <div class="text-center">
        <button type="submit" 
                class="bg-green-400 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-green-500 transition">
          Mettre à jour
        </button>
      </div>
    </form>
  </div>
</body>
</html>
