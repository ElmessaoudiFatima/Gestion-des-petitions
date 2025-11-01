<?php
session_start();
require_once '../config/database.php';

// Récupérer l'ID de la pétition
$idPetition = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idPetition <= 0) {
    header('Location: listePetitions.php');
    exit();
}

// Récupérer les informations de la pétition
$query = "SELECT p.*, u.nom, u.prenom, 
          COUNT(DISTINCT s.idS) as nombre_signatures
          FROM petition p
          LEFT JOIN utilisateur u ON p.idU = u.idU
          LEFT JOIN signature s ON p.idP = s.idP
          WHERE p.idP = ?
          GROUP BY p.idP";

$stmt = $pdo->prepare($query);
$stmt->execute([$idPetition]);
$petition = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$petition) {
    header('Location: listePetitions.php');
    exit();
}

// Vérifier si l'utilisateur a déjà signé (si connecté)
$dejaSigne = false;
if (isset($_SESSION['user_id'])) {
    $queryCheck = "SELECT idS FROM signature WHERE idP = ? AND idU = ?";
    $stmtCheck = $pdo->prepare($queryCheck);
    $stmtCheck->execute([$idPetition, $_SESSION['user_id']]);
    $dejaSigne = $stmtCheck->fetch() !== false;
}

// Calculer les jours restants
$joursRestants = null;
$petitionActive = true;
if ($petition['dateFinP']) {
    $dateActuelle = new DateTime();
    $dateFin = new DateTime($petition['dateFinP']);
    $diff = $dateActuelle->diff($dateFin);
    $joursRestants = $diff->invert ? 0 : $diff->days;
    $petitionActive = !$diff->invert;
}

// Préremplir les champs si l'utilisateur est connecté
$nomPrefill = '';
$prenomPrefill = '';
$emailPrefill = '';
$paysPrefill = '';

if (isset($_SESSION['user_id'])) {
    $queryUser = "SELECT nom, prenom, email, pays FROM utilisateur WHERE idU = ?";
    $stmtUser = $pdo->prepare($queryUser);
    $stmtUser->execute([$_SESSION['user_id']]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $nomPrefill = $user['nom'];
        $prenomPrefill = $user['prenom'];
        $emailPrefill = $user['email'];
        $paysPrefill = $user['pays'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signer la Pétition</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-green-50 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <section class="max-w-6xl mx-auto px-6 py-12">
        <!-- Retour à la liste -->
        <div class="text-center mb-6">
            <a href="listePetitions.php" class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>

        <!-- Carte de la pétition -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 mx-auto max-w-4xl">
            <div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-8 py-6 text-center">
                <h1 class="text-3xl font-extrabold mb-3">
                    <?php echo htmlspecialchars($petition['titreP']); ?>
                </h1>
                <div class="flex items-center text-sm opacity-90 justify-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>
                        Crée par <?php 
                        if ($petition['nom'] && $petition['prenom']) {
                            echo htmlspecialchars($petition['prenom'] . ' ' . $petition['nom']);
                        } else {
                            echo 'Utilisateur anonyme';
                        }
                        ?>
                    </span>
                </div>
            </div>

            <div class="px-8 py-6 text-center">
                <h2 class="text-xl font-bold text-gray-800 mb-3">Description</h2>
                <p class="text-gray-700 leading-relaxed mb-6 max-w-3xl mx-auto">
                    <?php echo nl2br(htmlspecialchars($petition['descriptionP'])); ?>
                </p>

                <!-- Statistiques -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-green-50 rounded-lg p-4 max-w-2xl mx-auto">
                    <div class="text-center">
                        <i class="fas fa-signature text-green-500 text-2xl mb-2"></i>
                        <p class="text-2xl font-bold text-green-600"><?php echo $petition['nombre_signatures']; ?></p>
                        <p class="text-sm text-gray-600">Signature<?php echo $petition['nombre_signatures'] > 1 ? 's' : ''; ?></p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-calendar-alt text-green-500 text-2xl mb-2"></i>
                        <p class="text-lg font-bold text-gray-800">
                            <?php 
                            $dateAjout = new DateTime($petition['dateAjoutP']);
                            echo $dateAjout->format('d/m/Y');
                            ?>
                        </p>
                        <p class="text-sm text-gray-600">Date de création</p>
                    </div>
                    <?php if ($joursRestants !== null): ?>
                    <div class="text-center">
                        <i class="fas fa-clock text-green-500 text-2xl mb-2"></i>
                        <p class="text-lg font-bold <?php echo $petitionActive ? 'text-gray-800' : 'text-red-500'; ?>">
                            <?php 
                            if ($petitionActive) {
                                echo "$joursRestants jour" . ($joursRestants > 1 ? 's' : '');
                            } else {
                                echo "Terminée";
                            }
                            ?>
                        </p>
                        <p class="text-sm text-gray-600">Restant<?php echo $joursRestants > 1 ? 's' : ''; ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Grille avec formulaire/message et dernières signatures -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
            <!-- Colonne gauche: Formulaire ou Messages -->
            <div class="max-w-2xl mx-auto lg:mx-0">
                <?php if ($dejaSigne): ?>
                    <!-- Message si déjà signé -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-check-circle text-blue-500 text-4xl mb-3"></i>
                            <div>
                                <h3 class="text-xl font-bold text-blue-800 mb-1">Vous avez déjà signé cette pétition</h3>
                                <p class="text-blue-700">Merci pour votre soutien !</p>
                            </div>
                        </div>
                    </div>
                <?php elseif (!$petitionActive): ?>
                    <!-- Message si pétition terminée -->
                    <div class="bg-red-50 border-l-4 border-red-400 p-6 rounded-lg text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-exclamation-circle text-red-500 text-4xl mb-3"></i>
                            <div>
                                <h3 class="text-xl font-bold text-red-800 mb-1">Cette pétition est terminée</h3>
                                <p class="text-red-700">Il n'est plus possible de la signer.</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Formulaire de signature -->
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center justify-center">
                            <i class="fas fa-pen-fancy text-green-500 mr-3"></i>
                            Signer cette pétition
                        </h2>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded text-center max-w-md mx-auto">
                                <p class="text-red-700"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
                            </div>
                        <?php endif; ?>

                        <form id="signatureForm" method="POST" class="space-y-6 max-w-md mx-auto">
                            <input type="hidden" name="idP" value="<?php echo $idPetition; ?>">

                            <!-- Titre de la pétition (lecture seule) -->
                            <div class="text-left">
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-file-signature text-green-500 mr-2"></i>Titre de la Pétition
                                </label>
                                <input type="text" 
                                       value="<?php echo htmlspecialchars($petition['titreP']); ?>" 
                                       readonly
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed text-center">
                            </div>

                            <!-- Nom -->
                            <div class="text-left">
                                <label for="nomS" class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-user text-green-500 mr-2"></i>Nom <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="nomS" 
                                       name="nomS" 
                                       value="<?php echo htmlspecialchars($nomPrefill); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition text-center">
                            </div>

                            <!-- Prénom -->
                            <div class="text-left">
                                <label for="prenomS" class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-user text-green-500 mr-2"></i>Prénom <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="prenomS" 
                                       name="prenomS" 
                                       value="<?php echo htmlspecialchars($prenomPrefill); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition text-center">
                            </div>

                            <!-- Email -->
                            <div class="text-left">
                                <label for="emailS" class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-envelope text-green-500 mr-2"></i>Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="emailS" 
                                       name="emailS" 
                                       value="<?php echo htmlspecialchars($emailPrefill); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition text-center">
                            </div>

                            <!-- Pays -->
                            <div class="text-left">
                                <label for="paysS" class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-globe text-green-500 mr-2"></i>Pays <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="paysS" 
                                       name="paysS" 
                                       value="<?php echo htmlspecialchars($paysPrefill); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:border-transparent transition text-center">
                            </div>

                            <!-- Boutons -->
                            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                                <button type="submit" 
                                        class="flex-1 bg-green-400 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:bg-green-500 transition">
                                    <i class="fas fa-check-circle mr-2"></i>Envoyer ma Signature
                                </button>
                                <a href="listePetitions.php" 
                                   class="flex-1 text-center bg-gray-200 text-gray-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-300 transition">
                                    <i class="fas fa-times mr-2"></i>Annuler
                                </a>
                            </div>
                        </form>

                        <div id="messageZone" class="mt-4"></div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Colonne droite: Dernières signatures -->
            <div class="max-w-2xl mx-auto lg:mx-0">
                <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center justify-center">
                        <i class="fas fa-users text-green-500 mr-3"></i>
                        Dernières signatures
                    </h2>

                    <div id="dernieresSignatures" class="space-y-4">
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-spinner fa-spin text-3xl mb-2"></i>
                            <p>Chargement...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Fonction pour charger les dernières signatures
        function chargerDernieresSignatures() {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'getDernieresSignatures.php?idP=<?php echo $idPetition; ?>', true);
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('dernieresSignatures').innerHTML = xhr.responseText;
                }
            };
            
            xhr.onerror = function() {
                document.getElementById('dernieresSignatures').innerHTML = 
                    '<div class="text-center text-red-500"><i class="fas fa-exclamation-circle"></i> Erreur de chargement</div>';
            };
            
            xhr.send();
        }

        // Charger les signatures au chargement de la page
        chargerDernieresSignatures();

        <?php if (!$dejaSigne && $petitionActive): ?>
        // Gérer la soumission du formulaire (uniquement si formulaire présent)
        document.getElementById('signatureForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();
            
            xhr.open('POST', 'ajouterSignature.php', true);
            
            xhr.onload = function() {
                const messageZone = document.getElementById('messageZone');
                
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        
                        if (response.success) {
                            messageZone.innerHTML = 
                                '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">' +
                                '<i class="fas fa-check-circle mr-2"></i>' + response.message +
                                '</div>';
                            
                            // Recharger les dernières signatures
                            chargerDernieresSignatures();
                            
                            // Réinitialiser le formulaire si l'utilisateur n'est pas connecté
                            <?php if (!isset($_SESSION['user_id'])): ?>
                            document.getElementById('signatureForm').reset();
                            <?php endif; ?>
                            
                            // Rediriger après 2 secondes
                            setTimeout(function() {
                                window.location.href = 'listePetitions.php';
                            }, 2000);
                        } else {
                            messageZone.innerHTML = 
                                '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">' +
                                '<i class="fas fa-exclamation-circle mr-2"></i>' + response.message +
                                '</div>';
                        }
                    } catch (e) {
                        messageZone.innerHTML = 
                            '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">' +
                            '<i class="fas fa-exclamation-circle mr-2"></i>Erreur lors du traitement de la réponse' +
                            '</div>';
                    }
                } else {
                    messageZone.innerHTML = 
                        '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">' +
                        '<i class="fas fa-exclamation-circle mr-2"></i>Erreur lors de l\'envoi de la signature' +
                        '</div>';
                }
            };
            
            xhr.onerror = function() {
                document.getElementById('messageZone').innerHTML = 
                    '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">' +
                    '<i class="fas fa-exclamation-circle mr-2"></i>Erreur de connexion au serveur' +
                    '</div>';
            };
            
            xhr.send(formData);
        });
        <?php endif; ?>

        // Actualiser les signatures toutes une seconde
        setInterval(chargerDernieresSignatures, 1000);
    </script>
</body>
</html>