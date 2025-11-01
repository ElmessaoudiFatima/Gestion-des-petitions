<?php
header('Content-Type: application/json');

// Récupérer le timestamp du dernier check
$lastCheck = isset($_GET['last_check']) ? intval($_GET['last_check']) : 0;

$notificationsFile = '../data/nouvelles_petitions.json';
$nouvelles = [];

if (file_exists($notificationsFile)) {
    $notifications = json_decode(file_get_contents($notificationsFile), true) ?: [];
    
    // Filtrer les nouvelles pétitions ajoutées après le dernier check
    foreach ($notifications as $notification) {
        if ($notification['timestamp'] > $lastCheck) {
            $nouvelles[] = $notification;
        }
    }
}

echo json_encode([
    'success' => true,
    'nouvelles_petitions' => $nouvelles,
    'timestamp' => time()
]);
?>