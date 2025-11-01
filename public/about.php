<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pétitions - À propos</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- FontAwesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <?php include '../includes/navbar.php'; ?>
  <!-- Section Hero -->
  <section class="bg-green-50 min-h-screen flex flex-col justify-center items-center text-center px-6 py-12">
    <div class="max-w-4xl">
      <h1 class="text-4xl md:text-5xl font-extrabold text-green-500 mb-6">
        À propos de notre plateforme
      </h1>
      <p class="text-gray-700 text-lg md:text-xl mb-10 leading-relaxed">
        La plateforme <span class="font-semibold text-green-500">Pétitions</span> est un espace citoyen moderne 
        qui permet à chacun de créer, signer et partager des pétitions en ligne.  
        Notre objectif est de donner une voix à tous, pour encourager la participation citoyenne et soutenir les causes justes.
      </p>
    </div>
  </section>

  <!-- Section détails -->
  <section class="py-16 px-6 bg-white text-gray-800">
    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-12 items-center">
      
      <div>
        <h2 class="text-3xl font-bold text-green-500 mb-4">Notre mission</h2>
        <p class="text-gray-700 leading-relaxed mb-6">
          Nous croyons que chaque voix compte.  
          Grâce à cette application, nous facilitons la création de pétitions accessibles à tous et la collecte de signatures en ligne, 
          afin d’encourager l’engagement social et le dialogue entre citoyens.
        </p>

        <h3 class="text-2xl font-semibold text-green-500 mb-3">Fonctionnalités principales</h3>
        <ul class="list-disc list-inside text-gray-700 space-y-2">
          <li>Créer et publier une pétition en ligne facilement.</li>
          <li>Signer et soutenir les causes qui vous tiennent à cœur.</li>
          <li>Consulter les pétitions les plus récentes ou les plus signées.</li>
          <li>Suivre le nombre de signatures en temps réel.</li>
        </ul>
      </div>

      <div class="flex justify-center">
        <img src="assets/images/support.webp" alt="Illustration à propos" class="w-3/4 md:w-full">
      </div>
    </div>
  </section>

  <!-- Section équipe / contact -->
  <!-- <section class="bg-green-50 py-16 px-6 text-center">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-3xl font-bold text-green-500 mb-6">Qui sommes-nous ?</h2>
      <p class="text-gray-700 text-lg leading-relaxed mb-6">
        Ce projet a été réalisé dans le cadre d’un travail pratique à l’École Nationale des Sciences Appliquées de Tétouan.  
        Il a pour but de combiner la programmation web et la gestion de base de données MySQL pour créer un système complet et fonctionnel.
      </p>
      <p class="text-gray-600 italic">
        “Parce qu’ensemble, nos voix ont le pouvoir de changer les choses.”
      </p>
    </div>
  </section> -->

  <?php include '../includes/footer.php'; ?>
  <script src="assets/js/script.js"></script>
</body>
</html>
