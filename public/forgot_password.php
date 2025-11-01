<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/send_email.php';

$errors = [];
$success = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    
    // Validation
    if (empty($email)) {
        $errors[] = "L'email est requis.";
    } elseif (!validateEmail($email)) {
        $errors[] = "L'email n'est pas valide.";
    }
    
    // Traitement
    if (empty($errors)) {
        try {
            // Vérifier si l'utilisateur existe
            $stmt = $pdo->prepare("
                SELECT idU, nom, prenom, email 
                FROM utilisateur 
                WHERE email = ? AND email_verifie = TRUE
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Générer un nouveau token
                $token = generateToken();
                
                // Mettre à jour le token dans la base de données
                $stmt = $pdo->prepare("
                    UPDATE utilisateur 
                    SET token_verif = ? 
                    WHERE idU = ?
                ");
                $stmt->execute([$token, $user['idU']]);
                
                // Envoyer l'email
                if (sendPasswordResetEmail($email, $user['nom'], $user['prenom'], $token)) {
                    $success = "Un email de réinitialisation a été envoyé à votre adresse. Vérifiez votre boîte de réception.";
                } else {
                    $errors[] = "Erreur lors de l'envoi de l'email.";
                }
            } else {
                
                $success = "Si cet email existe dans notre base de données, un lien de réinitialisation a été envoyé.";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Mot de passe oublié</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="text-center mb-8">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Mot de passe oublié ?</h2>
                    <p class="mt-2 text-sm text-gray-600">Entrez votre email pour recevoir un lien de réinitialisation</p>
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

                <!-- Message de succès -->
                <?php if ($success): ?>
                    <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700"><?php echo $success; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Formulaire -->
                <form method="POST" action="" class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent" 
                               placeholder="votre@email.com"
                               required>
                    </div>

                    <button type="submit" 
                            class="w-full bg-green-400 text-white font-semibold py-3 rounded-lg hover:bg-green-500 transition duration-200 shadow-md">
                        Envoyer le lien de réinitialisation
                    </button>
                </form>

                <div class="mt-6 text-center space-y-2">
                    <a href="login.php" class="block text-sm text-green-400 hover:text-green-500 font-medium">
                        ← Retour à la connexion
                    </a>
                    <p class="text-sm text-gray-600">
                        Pas encore de compte ? 
                        <a href="register.php" class="text-green-400 font-semibold hover:text-green-500">S'inscrire</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>