<?php
// Inclure la connexion PDO
include '../config/database.php';

// Récupérer la pétition la plus signée avec PDO
$stmt = $pdo->query("
    SELECT p.idP, p.titreP, COUNT(s.idS) AS total_signatures
    FROM petition p
    LEFT JOIN signature s ON p.idP = s.idP
    GROUP BY p.idP
    ORDER BY total_signatures DESC
    LIMIT 1
");

$petition_top = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pétitions - Accueil</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    <!-- Section Hero -->
     <section class="bg-green-50 min-h-screen flex flex-col justify-center items-center text-center px-6">
      <div class="max-w-4xl">
        <div id="notification-container" class="fixed top-24 right-4 z-50 space-y-2 max-w-md"></div>
        <h1 class="text-4xl md:text-5xl font-extrabold text-green-500 mb-6">
          Ensemble, faisons entendre nos voix
        </h1>
        <p class="text-gray-700 text-lg md:text-xl mb-10">
          Bienvenue sur notre plateforme de pétitions en ligne.<br>
          Créez, signez et soutenez les causes qui vous tiennent à cœur pour construire un avenir meilleur, ensemble.
         </p>
         <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
          <a href="../public/listePetitions.php" 
             class="bg-green-400 text-white font-semibold px-8 py-3 rounded-lg shadow hover:bg-green-500 transition">
             Voir les Pétitions
          </a>
         </div>
      </div>
      </section>
      <!-- Section : Pétition la plus populaire -->
<section class="bg-white py-16 flex flex-col items-center text-center">
    <h2 class="text-3xl font-bold text-green-600 mb-6">
        🏆 Pétition la plus signée
    </h2>

    <?php if ($petition_top && !empty($petition_top['titreP'])): ?>
        <div class="bg-green-50 border border-green-200 rounded-xl shadow-lg p-6 w-full max-w-xl">
            <h3 class="text-2xl font-semibold text-gray-800 mb-3">
                <?= htmlspecialchars($petition_top['titreP']) ?>
            </h3>
            <p class="text-gray-600 mb-5">
                Nombre de signatures :
                <span class="font-bold text-green-500">
                    <?= $petition_top['total_signatures'] ?>
                </span>
            </p>
            <a href="Signature.php?id=<?= $petition_top['idP'] ?>"
               class="inline-block bg-green-400 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-500 transition">
               Signer
            </a>
        </div>
    <?php else: ?>
        <p class="text-gray-600 italic">
            Aucune pétition n’a encore été signée.
        </p>
    <?php endif; ?>
</section>
    <?php include '../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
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