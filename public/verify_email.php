<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$message = '';
$success = false;
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $message = "Token de vérification invalide.";
} else {
    try {
        // Rechercher l'utilisateur avec ce token
        $stmt = $pdo->prepare("
            SELECT idU, nom, prenom, email, email_verifie, date_creation 
            FROM utilisateur 
            WHERE token_verif = ?
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $message = "Token de vérification invalide ou expiré.";
        } elseif ($user['email_verifie']) {
            $message = "Votre email a déjà été vérifié. Vous pouvez vous connecter.";
            $success = true;
        } else {
            // Vérifier si le token n'a pas expiré (24 heures)
            $dateCreation = new DateTime($user['date_creation']);
            $now = new DateTime();
            $diff = $now->diff($dateCreation);
            $hoursElapsed = ($diff->days * 24) + $diff->h;
            
            if ($hoursElapsed > 24) {
                $message = "Ce lien de vérification a expiré. Veuillez vous réinscrire.";
            } else {
                // Vérifier l'email
                $stmt = $pdo->prepare("
                    UPDATE utilisateur 
                    SET email_verifie = TRUE, token_verif = NULL 
                    WHERE idU = ?
                ");
                $stmt->execute([$user['idU']]);
                
                $message = "Félicitations ! Votre email a été vérifié avec succès. Vous pouvez maintenant vous connecter.";
                $success = true;
            }
        }
    } catch (PDOException $e) {
        $message = "Erreur lors de la vérification : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Vérification d'email</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="text-center">
                    <?php if ($success): ?>
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Email vérifié !</h2>
                    <?php else: ?>
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                            <svg class="h-10 w-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Vérification échouée</h2>
                    <?php endif; ?>

                    <p class="text-gray-600 mb-6"><?php echo $message; ?></p>

                    <?php if ($success): ?>
                        <a href="login.php" 
                           class="inline-block bg-green-400 text-white font-semibold px-6 py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                            Se connecter maintenant
                        </a>
                    <?php else: ?>
                        <div class="space-y-3">
                            <a href="register.php" 
                               class="block bg-green-400 text-white font-semibold px-6 py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                                S'inscrire à nouveau
                            </a>
                            <a href="home.php" 
                               class="block bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-200">
                                Retour à l'accueil
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/auth.js"></script>
</body>
</html>