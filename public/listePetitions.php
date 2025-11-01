<?php
session_start();
require_once '../config/database.php';

// Récupérer toutes les pétitions avec le nombre de signatures, triées par date (plus récentes en premier)
$query = "SELECT p.*, u.nom, u.prenom, COUNT(DISTINCT s.idS) as nombre_signatures 
          FROM petition p 
          LEFT JOIN utilisateur u ON p.idU = u.idU 
          LEFT JOIN signature s ON p.idP = s.idP 
          GROUP BY p.idP 
          ORDER BY p.dateAjoutP DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$petitions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Les Pétitions</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }
        
        .notification-enter {
            animation: slideInDown 0.5s ease-out;
        }
        
        .notification-exit {
            animation: fadeOut 0.5s ease-out;
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
    </style>
</head>
<body class="bg-green-50 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <!-- Conteneur de notifications en temps réel -->
    <div id="notification-container" class="fixed top-24 right-4 z-50 space-y-2 max-w-md"></div>

    <!-- Section Header -->
    <section class="bg-gradient-to-r from-green-400 to-green-500 text-white py-16 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                VOTRE AVIS COMPTE VRAIMENT !
            </h1>
            <p class="text-lg md:text-xl mb-6">
                Ne restez pas spectateur - Devenez acteur du changement !
            </p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="ajouterPetition.php" class="inline-block bg-white text-green-500 font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-green-50 transition">
                    <i class="fas fa-plus-circle mr-2"></i>Créer une Pétition
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Messages de succès/erreur -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="max-w-7xl mx-auto px-6 mt-6">
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-lg" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-2xl mr-3"></i>
                    <p class="font-semibold"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Section Liste des Pétitions -->
    <section class="max-w-7xl mx-auto px-6 py-12">
        <?php if (empty($petitions)): ?>
            <!-- Message si aucune pétition -->
            <div class="text-center py-16">
                <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-700 mb-2">Aucune pétition pour le moment</h2>
                <p class="text-gray-600 mb-6">Soyez le premier à créer une pétition !</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="ajouterPetition.php" class="inline-block bg-green-400 text-white font-semibold px-8 py-3 rounded-lg shadow hover:bg-green-500 transition">
                        <i class="fas fa-plus-circle mr-2"></i>Créer une Pétition
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Grille de cartes -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="petitions-grid">
                <?php foreach ($petitions as $petition): ?>
                    <?php
                    // Calculer les jours restants
                    $joursRestants = null;
                    if ($petition['dateFinP']) {
                        $dateActuelle = new DateTime();
                        $dateFin = new DateTime($petition['dateFinP']);
                        $diff = $dateActuelle->diff($dateFin);
                        $joursRestants = $diff->invert ? 0 : $diff->days;
                    }
                    
                    // Formater la date d'ajout
                    $dateAjout = new DateTime($petition['dateAjoutP']);
                    $dateFormatee = $dateAjout->format('d/m/Y');
                    ?>
                    
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col" data-petition-id="<?php echo $petition['idP']; ?>">
                        <!-- En-tête de la carte -->
                        <div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-6 py-4">
                            <h3 class="text-xl font-bold line-clamp-2 mb-2">
                                <?php echo htmlspecialchars($petition['titreP']); ?>
                            </h3>
                            <div class="flex items-center text-sm opacity-90">
                                <i class="fas fa-user mr-2"></i>
                                <span>
                                    <?php if ($petition['nom'] && $petition['prenom']) {
                                        echo htmlspecialchars($petition['prenom'] . ' ' . $petition['nom']);
                                    } else {
                                        echo 'Utilisateur anonyme';
                                    } ?>
                                </span>
                            </div>
                        </div>

                        <!-- Corps de la carte -->
                        <div class="px-6 py-4 flex-grow">
                            <p class="text-gray-700 text-sm line-clamp-3 mb-4">
                                <?php echo htmlspecialchars($petition['descriptionP']); ?>
                            </p>

                            <!-- Informations -->
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-plus text-green-500 mr-2 w-5"></i>
                                    <span>Créée le <?php echo $dateFormatee; ?></span>
                                </div>
                                
                                <?php if ($joursRestants !== null): ?>
                                    <div class="flex items-center">
                                        <i class="fas fa-clock text-green-500 mr-2 w-5"></i>
                                        <span>
                                            <?php if ($joursRestants > 0) {
                                                echo "$joursRestants jour" . ($joursRestants > 1 ? 's' : '') . " restant" . ($joursRestants > 1 ? 's' : '');
                                            } else {
                                                echo '<span class="text-red-500 font-semibold">Terminée</span>';
                                            } ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="flex items-center">
                                    <i class="fas fa-signature text-green-500 mr-2 w-5"></i>
                                    <span class="font-semibold text-green-600">
                                        <?php echo $petition['nombre_signatures']; ?> signature<?php echo $petition['nombre_signatures'] > 1 ? 's' : ''; ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Pied de la carte avec bouton -->
                        <div class="px-6 py-4 bg-gray-50 border-t">
                            <a href="signature.php?id=<?php echo $petition['idP']; ?>" class="block w-full bg-green-400 text-white text-center font-semibold px-6 py-3 rounded-lg shadow hover:bg-green-500 transition">
                                <i class="fas fa-pen-fancy mr-2"></i>Signer cette pétition
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Système de notifications en temps réel
        let lastCheckTimestamp = Math.floor(Date.now() / 1000);

        // Fonction pour créer une notification
        function showNotification(petition) {
            const container = document.getElementById('notification-container');
            
            const notification = document.createElement('div');
            notification.className = 'notification-enter bg-white border-l-4 border-green-500 rounded-lg shadow-2xl p-4 max-w-md';
            notification.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-file-signature text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-bold text-gray-900 mb-1">
                            ✨ Nouvelle pétition publiée !
                        </p>
                        <p class="text-sm text-gray-800 font-semibold line-clamp-2 mb-2">
                            ${escapeHtml(petition.titreP)}
                        </p>
                    </div>
                </div>
            `;
            
            container.appendChild(notification);
            
            
            
            // Retirer automatiquement après 8 secondes
            setTimeout(() => {
                notification.classList.add('notification-exit');
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 500);
            }, 8000);
        }

        // Fonction pour échapper le HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Fonction pour vérifier les nouvelles pétitions
        async function checkNouvellesPetitions() {
            try {
                const response = await fetch(`check_nouvelles_petitions.php?last_check=${lastCheckTimestamp}`);
                const data = await response.json();
                
                if (data.success && data.nouvelles_petitions.length > 0) {
                    // Afficher les notifications
                    data.nouvelles_petitions.forEach(petition => {
                        showNotification(petition);
                    });
                    
                    // Recharger la liste des pétitions après 2 secondes
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                }
                
                // Mettre à jour le timestamp
                lastCheckTimestamp = data.timestamp;
                
            } catch (error) {
                console.error('Erreur lors de la vérification des nouvelles pétitions:', error);
            }
        }

        // Vérifier toutes les 3 secondes
        setInterval(checkNouvellesPetitions, 3000);

        // Première vérification après 3 secondes
        setTimeout(checkNouvellesPetitions, 3000);
    </script>
</body>
</html>


