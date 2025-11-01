<?php
require_once '../config/database.php';

// Récupérer l'ID de la pétition
$idP = isset($_GET['idP']) ? (int)$_GET['idP'] : 0;

if ($idP <= 0) {
    echo '<div class="text-center text-red-500"><i class="fas fa-exclamation-circle"></i> ID de pétition invalide</div>';
    exit();
}

try {
    // Récupérer les 5 dernières signatures
    $query = "SELECT u.nom, u.prenom, u.pays, s.dateS, s.heureS
              FROM signature s
              INNER JOIN utilisateur u ON s.idU = u.idU
              WHERE s.idP = ?
              ORDER BY s.dateS DESC, s.heureS DESC
              LIMIT 5";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$idP]);
    $signatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($signatures)) {
        echo '<div class="text-center text-gray-400 py-8">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>Soyez le premier à signer cette pétition !</p>
              </div>';
    } else {
        foreach ($signatures as $signature) {
            // Formater la date et l'heure
            $dateObj = new DateTime($signature['dateS'] . ' ' . $signature['heureS']);
            $dateFormatee = $dateObj->format('d/m/Y à H:i');
            
            echo '<div class="bg-green-50 border-l-4 border-green-400 p-4 rounded shadow-sm hover:shadow-md transition">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex-grow">
                            <p class="font-semibold text-gray-800">
                                ' . htmlspecialchars($signature['prenom'] . ' ' . $signature['nom']) . '
                            </p>
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt mr-1"></i>' . htmlspecialchars($signature['pays']) . '
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-clock mr-1"></i>' . $dateFormatee . '
                            </p>
                        </div>
                    </div>
                  </div>';
        }
    }
    
} catch (PDOException $e) {
    echo '<div class="text-center text-red-500">
            <i class="fas fa-exclamation-circle"></i> Erreur lors du chargement des signatures
          </div>';
    error_log("Erreur getDernieresSignatures: " . $e->getMessage());
}
?>