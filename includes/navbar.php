<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_authenticated = isset($_SESSION['user_id']);
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="h-20 bg-white shadow-md fixed w-full top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full">
    <div class="flex justify-between items-center h-full">
      
      <div class="flex items-center">
        <h3 class="text-xl font-bold text-green-400">Pétitions</h3>
      </div>

      <!-- ✅ MENU DESKTOP -->
      <div class="hidden md:flex items-center space-x-6">
        <a href="../public/home.php" 
           class="text-gray-800 font-medium hover:text-gray-700 transition <?php echo ($current_page === 'home.php') ? 'border-b-2 border-green-400 pb-1' : ''; ?>">
           Accueil
        </a>

        <a href="../public/listePetitions.php" 
           class="text-gray-800 font-medium hover:text-gray-700 transition <?php echo ($current_page === 'listePetitions.php') ? 'border-b-2 border-green-400 pb-1' : ''; ?>">
           Les Pétitions
        </a>

        <?php if ($is_authenticated): ?>
          <a href="../public/mesPetitions.php" 
             class="text-gray-800 font-medium hover:text-gray-700 transition <?php echo ($current_page === 'mesPetitions.php') ? 'border-b-2 border-green-400 pb-1' : ''; ?>">
             Mes Pétitions
          </a>

          <a href="../public/mesSignatures.php" 
             class="text-gray-800 font-medium hover:text-gray-700 transition <?php echo ($current_page === 'mesSignatures.php') ? 'border-b-2 border-green-400 pb-1' : ''; ?>">
             Mes Signatures
          </a>
        <?php endif; ?>

        <a href="../public/about.php" 
           class="text-gray-800 font-medium hover:text-gray-700 transition <?php echo ($current_page === 'about.php') ? 'border-b-2 border-green-400 pb-1' : ''; ?>">
           À propos de nous
        </a>
      </div>

      <!-- ✅ BOUTONS À DROITE -->
      <div class="hidden md:flex items-center space-x-3">
        <?php if ($is_authenticated): ?>
          <div class="flex items-center space-x-4">
            <a href="../public/logout.php" 
               class="bg-red-400 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-red-500 transition flex items-center space-x-2">
              <i class="fa-solid fa-right-from-bracket"></i>
              <span>Déconnexion</span>
            </a>

            <a href="profile.php" class="flex items-center space-x-2 bg-gray-100 px-4 py-2 rounded-lg hover:bg-green-100 transition">
              <i class="fa-solid fa-user w-5 h-5 text-green-400"></i>
              <span class="text-gray-700 font-medium">
                <?php echo htmlspecialchars($_SESSION['user_prenom']); ?>
              </span>
            </a>
          </div>
        <?php else: ?>
          <a href="../public/login.php" 
             class="bg-white text-green-400 font-semibold px-4 py-2 rounded-lg shadow-sm hover:bg-green-200 transition">
             Se Connecter
          </a>
          <a href="../public/register.php" 
             class="bg-green-400 text-white font-semibold px-4 py-2 rounded-lg shadow hover:bg-green-500 transition">
             S'inscrire
          </a>
        <?php endif; ?>
      </div>

      <!-- ✅ Bouton menu mobile -->
      <div class="md:hidden flex items-center">
        <button id="menu-btn" class="focus:outline-none p-2 hover:bg-gray-100 rounded-lg transition">
          <svg id="menu-icon-open" class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg id="menu-icon-close" class="w-6 h-6 text-gray-800 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- ✅ MENU MOBILE -->
  <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg border-t border-gray-200 overflow-y-auto max-h-screen">
    <div class="px-2 pt-2 pb-3 space-y-1">
      <a href="../public/home.php" 
         class="block px-4 py-3 text-gray-800 hover:bg-green-50 hover:text-green-600 rounded-lg transition font-medium <?php echo ($current_page === 'home.php') ? 'border-b-2 border-green-400' : ''; ?>">
         <i class="fa-solid fa-home mr-2"></i>Accueil
      </a>

      <a href="../public/listePetitions.php" 
         class="block px-4 py-3 text-gray-800 hover:bg-green-50 hover:text-green-600 rounded-lg transition font-medium <?php echo ($current_page === 'listePetitions.php') ? 'border-b-2 border-green-400' : ''; ?>">
         <i class="fa-solid fa-list mr-2"></i>Les Pétitions
      </a>
      
      <?php if ($is_authenticated): ?>
        <a href="../public/mesPetitions.php" 
           class="block px-4 py-3 text-gray-800 hover:bg-green-50 hover:text-green-600 rounded-lg transition font-medium <?php echo ($current_page === 'mesPetitions.php') ? 'border-b-2 border-green-400' : ''; ?>">
           <i class="fa-solid fa-file-signature mr-2"></i>Mes Pétitions
        </a>

        <a href="../public/mesSignatures.php" 
           class="block px-4 py-3 text-gray-800 hover:bg-green-50 hover:text-green-600 rounded-lg transition font-medium <?php echo ($current_page === 'mesSignatures.php') ? 'border-b-2 border-green-400' : ''; ?>">
           <i class="fa-solid fa-pen mr-2"></i>Mes Signatures
        </a>
      <?php endif; ?>

      <a href="../public/about.php" 
         class="block px-4 py-3 text-gray-800 hover:bg-green-50 hover:text-green-600 rounded-lg transition font-medium <?php echo ($current_page === 'about.php') ? 'border-b-2 border-green-400' : ''; ?>">
         <i class="fa-solid fa-info-circle mr-2"></i>À propos de nous
      </a>

      <?php if ($is_authenticated): ?>
        <div class="border-t border-gray-200 my-2"></div>
        <a href="../public/profile.php" class="block px-4 py-3 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
          <div class="flex items-center space-x-2">
            <i class="fa-solid fa-user text-green-400"></i>
            <span class="text-gray-700 font-medium">
              <?php echo htmlspecialchars($_SESSION['user_prenom']); ?>
            </span>
          </div>
        </a>
        <a href="../public/logout.php" class="block px-4 py-3 bg-red-400 text-white hover:bg-red-500 rounded-lg transition font-semibold text-center mt-2">
          <i class="fa-solid fa-right-from-bracket mr-2"></i>Déconnexion
        </a>
      <?php else: ?>
        <div class="border-t border-gray-200 my-2"></div>
        <a href="../public/login.php" 
           class="block px-4 py-3 bg-white text-green-400 border-2 border-green-400 hover:bg-green-50 rounded-lg transition font-semibold text-center">
           <i class="fa-solid fa-sign-in-alt mr-2"></i>Se Connecter
        </a>
        <a href="../public/register.php" 
           class="block px-4 py-3 bg-green-400 text-white hover:bg-green-500 rounded-lg transition font-semibold text-center mt-2">
           <i class="fa-solid fa-user-plus mr-2"></i>S'inscrire
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Espaceur pour compenser la navbar fixe -->
<div class="h-20"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const menuBtn = document.getElementById('menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('menu-icon-open');
  const iconClose = document.getElementById('menu-icon-close');
  
  menuBtn.addEventListener('click', function() {
    mobileMenu.classList.toggle('hidden');
    iconOpen.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');
    
    if (!mobileMenu.classList.contains('hidden')) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = 'auto';
    }
  });
  
  const mobileLinks = mobileMenu.querySelectorAll('a');
  mobileLinks.forEach(link => {
    link.addEventListener('click', function() {
      mobileMenu.classList.add('hidden');
      iconOpen.classList.remove('hidden');
      iconClose.classList.add('hidden');
      document.body.style.overflow = 'auto';
    });
  });
  
  document.addEventListener('click', function(event) {
    const isClickInsideMenu = mobileMenu.contains(event.target);
    const isClickOnButton = menuBtn.contains(event.target);
    
    if (!isClickInsideMenu && !isClickOnButton && !mobileMenu.classList.contains('hidden')) {
      mobileMenu.classList.add('hidden');
      iconOpen.classList.remove('hidden');
      iconClose.classList.add('hidden');
      document.body.style.overflow = 'auto';
    }
  });
});
</script>
