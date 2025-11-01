<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$errors = [];
$success = '';
$token = $_GET['token'] ?? '';
$validToken = false;
$user = null;

// Vérifier le token
if (empty($token)) {
    $errors[] = "Token de réinitialisation invalide.";
} else {
    try {
        $stmt = $pdo->prepare("
            SELECT idU, nom, prenom, email, date_creation 
            FROM utilisateur 
            WHERE token_verif = ?
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $errors[] = "Token de réinitialisation invalide ou expiré.";
        } else {
            // Vérifier si le token n'a pas expiré (1 heure)
            $dateCreation = new DateTime($user['date_creation']);
            $now = new DateTime();
            $diff = $now->diff($dateCreation);
            $hoursElapsed = ($diff->days * 24) + $diff->h;
            
            if ($hoursElapsed > 1) {
                $errors[] = "Ce lien de réinitialisation a expiré. Veuillez faire une nouvelle demande.";
            } else {
                $validToken = true;
            }
        }
    } catch (PDOException $e) {
        $errors[] = "Erreur : " . $e->getMessage();
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($password)) {
        $errors[] = "Le mot de passe est requis.";
    } elseif (!validatePassword($password)) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    
    // Mise à jour du mot de passe
    if (empty($errors)) {
        try {
            $hashed_password = hashPassword($password);
            
            $stmt = $pdo->prepare("
                UPDATE utilisateur 
                SET mot_de_passe = ?, token_verif = NULL 
                WHERE idU = ?
            ");
            $stmt->execute([$hashed_password, $user['idU']]);
            
            $success = "Votre mot de passe a été réinitialisé avec succès ! Vous pouvez maintenant vous connecter.";
            $validToken = false; // Empêcher une nouvelle soumission
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la réinitialisation : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Réinitialiser le mot de passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <?php if ($success): ?>
                    <!-- Message de succès -->
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Mot de passe réinitialisé !</h2>
                        <p class="text-gray-600 mb-6"><?php echo $success; ?></p>
                        <a href="login.php" 
                           class="inline-block bg-green-400 text-white font-semibold px-6 py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                            Se connecter maintenant
                        </a>
                    </div>
                <?php elseif ($validToken): ?>
                    <!-- Formulaire de réinitialisation -->
                    <div class="text-center mb-8">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900">Nouveau mot de passe</h2>
                        <p class="mt-2 text-sm text-gray-600">Choisissez un mot de passe sécurisé</p>
                    </div>

                    <!-- Messages d'erreur -->
                    <?php if (!empty($errors)): ?>
                        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <ul class="list-disc list-inside text-sm text-red-700">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo $error; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="POST" action="" class="space-y-6">
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                            <input type="password" id="password" name="password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent" 
                                   required>
                            <p class="mt-1 text-xs text-gray-500">Min. 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre</p>
                        </div>

                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent" 
                                   required>
                        </div>

                        <button type="submit" 
                                class="w-full bg-green-400 text-white font-semibold py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                            Réinitialiser le mot de passe
                        </button>
                    </form>
                <?php else: ?>
                    <!-- Token invalide ou expiré -->
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                            <svg class="h-10 w-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Lien invalide</h2>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="mb-6">
                                <?php foreach ($errors as $error): ?>
                                    <p class="text-gray-600 mb-2"><?php echo $error; ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-3">
                            <a href="forgot_password.php" 
                               class="block bg-green-400 text-white font-semibold px-6 py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                                Faire une nouvelle demande
                            </a>
                            <a href="login.php" 
                               class="block bg-gray-200 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-200">
                                Retour à la connexion
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/js/auth.js"></script>
</body>
</html>