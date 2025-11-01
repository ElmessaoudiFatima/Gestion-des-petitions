<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titreP = trim($_POST['titreP']);
    $descriptionP = trim($_POST['descriptionP']);
    $dateFinP = !empty($_POST['dateFinP']) ? $_POST['dateFinP'] : null;
    $idU = $_SESSION['user_id'];
    
    // Validation
    $errors = [];
    
    if (empty($titreP)) {
        $errors[] = "Le titre est obligatoire.";
    } elseif (strlen($titreP) < 10) {
        $errors[] = "Le titre doit contenir au moins 10 caractères.";
    } elseif (strlen($titreP) > 255) {
        $errors[] = "Le titre ne doit pas dépasser 255 caractères.";
    }
    
    if (empty($descriptionP)) {
        $errors[] = "La description est obligatoire.";
    } elseif (strlen($descriptionP) < 50) {
        $errors[] = "La description doit contenir au moins 50 caractères.";
    }
    
    if (!empty($dateFinP)) {
        $dateFin = new DateTime($dateFinP);
        $dateActuelle = new DateTime();
        if ($dateFin <= $dateActuelle) {
            $errors[] = "La date de fin doit être dans le futur.";
        }
    }
    
    // Insertion de la pétition
    if (empty($errors)) {
        try {
            $query = "INSERT INTO petition (titreP, descriptionP, dateFinP, idU, dateAjoutP) 
                      VALUES (:titreP, :descriptionP, :dateFinP, :idU, NOW())";
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':titreP' => $titreP,
                ':descriptionP' => $descriptionP,
                ':dateFinP' => $dateFinP,
                ':idU' => $idU
            ]);
            
            // Récupérer l'ID de la nouvelle pétition
            $nouveauIdP = $pdo->lastInsertId();
            
            // Enregistrer dans le fichier de notifications
            $notificationData = [
                'idP' => $nouveauIdP,
                'titreP' => $titreP,
                'timestamp' => time()
            ];
            
            $notificationsFile = '../data/nouvelles_petitions.json';
            $notifications = [];
            
            if (file_exists($notificationsFile)) {
                $notifications = json_decode(file_get_contents($notificationsFile), true) ?: [];
            }
            
            $notifications[] = $notificationData;
            
            // Garder seulement les 10 dernières notifications
            if (count($notifications) > 10) {
                $notifications = array_slice($notifications, -10);
            }
            
            // Créer le dossier data s'il n'existe pas
            if (!is_dir('../data')) {
                mkdir('../data', 0755, true);
            }
            
            file_put_contents($notificationsFile, json_encode($notifications));
            
            $_SESSION['success'] = "Votre pétition a été créée avec succès !";
            header('Location: listePetitions.php');
            exit();
            
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la création de la pétition : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une Pétition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .char-counter {
            transition: color 0.3s ease;
        }
        .char-counter.warning {
            color: #f59e0b;
        }
        .char-counter.danger {
            color: #ef4444;
        }
    </style>
</head>
<body class="bg-green-50 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-green-400 to-green-500 text-white py-12 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                <i class="fas fa-plus-circle mr-3"></i>Créer une Nouvelle Pétition
            </h1>
            <p class="text-lg md:text-xl">
                Votre voix peut faire la différence. Lancez votre pétition maintenant !
            </p>
        </div>
    </section>

    <!-- Formulaire -->
    <section class="max-w-4xl mx-auto px-6 py-12">
        <!-- Retour à la liste -->
        <div class="text-center mb-6">
            <a href="listePetitions.php" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-lg">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-2xl mr-3 mt-1"></i>
                    <div>
                        <p class="font-bold mb-2">Erreurs détectées :</p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-xl p-8">
            <form method="POST" action="" class="space-y-6" id="petitionForm">
                
                <!-- Titre -->
                <div>
                    <label for="titreP" class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-heading text-green-500 mr-2"></i>Titre de la pétition *
                    </label>
                    <input 
                        type="text" 
                        id="titreP" 
                        name="titreP" 
                        value="<?php echo isset($_POST['titreP']) ? htmlspecialchars($_POST['titreP']) : ''; ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition"
                        placeholder="Ex: Sauvons le parc municipal de la destruction"
                        required
                        maxlength="255"
                    >
                    <p class="text-sm text-gray-500 mt-1 flex justify-between">
                        <span><i class="fas fa-info-circle mr-1"></i>Minimum 10 caractères</span>
                        <span class="char-counter" id="titreCounter">0/255</span>
                    </p>
                </div>

                <!-- Description -->
                <div>
                    <label for="descriptionP" class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-align-left text-green-500 mr-2"></i>Description *
                    </label>
                    <textarea 
                        id="descriptionP" 
                        name="descriptionP" 
                        rows="8"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition resize-none"
                        placeholder="Décrivez en détail votre pétition : le problème, vos objectifs, pourquoi les gens devraient signer..."
                        required
                    ><?php echo isset($_POST['descriptionP']) ? htmlspecialchars($_POST['descriptionP']) : ''; ?></textarea>
                    <p class="text-sm text-gray-500 mt-1 flex justify-between">
                        <span><i class="fas fa-info-circle mr-1"></i>Minimum 50 caractères</span>
                        <span class="char-counter" id="descCounter">0 caractères</span>
                    </p>
                </div>

                <!-- Date de fin -->
                <div>
                    <label for="dateFinP" class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-calendar-alt text-green-500 mr-2"></i>Date de fin (optionnel)
                    </label>
                    <input 
                        type="date" 
                        id="dateFinP" 
                        name="dateFinP" 
                        value="<?php echo isset($_POST['dateFinP']) ? htmlspecialchars($_POST['dateFinP']) : ''; ?>"
                        min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition"
                    >
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>Si laissé vide, la pétition restera ouverte indéfiniment
                    </p>
                </div>

                <!-- Conseils -->
                <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded">
                    <h3 class="font-bold text-green-800 mb-2">
                        <i class="fas fa-lightbulb mr-2"></i>Conseils pour une pétition réussie :
                    </h3>
                    <ul class="text-sm text-green-700 space-y-1">
                        <li><i class="fas fa-check mr-2"></i>Utilisez un titre accrocheur et clair</li>
                        <li><i class="fas fa-check mr-2"></i>Expliquez concrètement le problème et la solution</li>
                        <li><i class="fas fa-check mr-2"></i>Ajoutez des faits et des chiffres si possible</li>
                        <li><i class="fas fa-check mr-2"></i>Montrez pourquoi c'est important</li>
                    </ul>
                </div>

                <!-- Boutons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-green-400 text-white font-semibold px-8 py-4 rounded-lg shadow-lg hover:bg-green-500 transition transform hover:scale-105"
                        id="submitBtn"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>Publier ma pétition
                    </button>
                    <a 
                        href="listePetitions.php" 
                        class="flex-1 bg-gray-300 text-gray-700 font-semibold px-8 py-4 rounded-lg shadow hover:bg-gray-400 transition text-center"
                    >
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                </div>

                <p class="text-center text-sm text-gray-500 pt-2">
                    * Champs obligatoires
                </p>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Compteur de caractères pour le titre
        const titreInput = document.getElementById('titreP');
        const titreCounter = document.getElementById('titreCounter');
        
        titreInput.addEventListener('input', function() {
            const length = this.value.length;
            titreCounter.textContent = `${length}/255`;
            
            if (length > 240) {
                titreCounter.classList.add('danger');
                titreCounter.classList.remove('warning');
            } else if (length > 200) {
                titreCounter.classList.add('warning');
                titreCounter.classList.remove('danger');
            } else {
                titreCounter.classList.remove('warning', 'danger');
            }
        });
        
        // Compteur de caractères pour la description
        const descInput = document.getElementById('descriptionP');
        const descCounter = document.getElementById('descCounter');
        
        descInput.addEventListener('input', function() {
            const length = this.value.length;
            descCounter.textContent = `${length} caractères`;
            
            if (length < 50) {
                descCounter.classList.add('danger');
            } else {
                descCounter.classList.remove('danger');
            }
        });
        
        // Validation avant soumission
        document.getElementById('petitionForm').addEventListener('submit', function(e) {
            const titre = titreInput.value.trim();
            const description = descInput.value.trim();
            
            if (titre.length < 10) {
                e.preventDefault();
                alert('Le titre doit contenir au moins 10 caractères.');
                titreInput.focus();
                return false;
            }
            
            if (description.length < 50) {
                e.preventDefault();
                alert('La description doit contenir au moins 50 caractères.');
                descInput.focus();
                return false;
            }
            
            // Désactiver le bouton pour éviter les doubles soumissions
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Publication en cours...';
        });
        
        // Initialiser les compteurs
        if (titreInput.value) {
            titreInput.dispatchEvent(new Event('input'));
        }
        if (descInput.value) {
            descInput.dispatchEvent(new Event('input'));
        }
    </script>
</body>
</html>