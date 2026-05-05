<?php
// admin/index.php
session_start();
date_default_timezone_set('Africa/Abidjan'); // Ajusté pour la Côte d'Ivoire

// 1. CHARGEMENT DE LA CONNEXION BDD (Logique adaptée à memfa-api/config/db.php)
require_once __DIR__ . '/../config/db.php';

// 2. REDIRECTION SI DÉJÀ CONNECTÉ
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// 3. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        try {
            // Utilisation de la classe Database créée précédemment
            $database = new Database();
            $db = $database->getConnection();

            // Requête préparée sécurisée (noms de colonnes adaptés au SQL fourni plus tôt)
            $stmt = $db->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérification du mot de passe hashé
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                // Redirection vers le dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Accès refusé. Vérifiez vos identifiants divins.";
            }
        } catch (Exception $e) {
            error_log("Erreur login : " . $e->getMessage());
            $error = "Erreur technique. Veuillez réessayer ou contacter le support.";
        }
    } else {
        $error = "Veuillez remplir tous les champs sacrés.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion Admin - MEMFA</title>
  
  <!-- Icônes et Polices -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    /* --- TON DESIGN ORIGINAL INTACT --- */
    body { font-family: 'Poppins', sans-serif; }
    
    .divine-gradient {
      background: linear-gradient(135deg, #6B46C1 0%, #9333EA 50%, #FCD34D 100%);
    }
    
    .divine-gradient-reverse {
      background: linear-gradient(135deg, #FCD34D 0%, #9333EA 50%, #6B46C1 100%);
    }
    
    .floating { animation: floating 3s ease-in-out infinite; }
    @keyframes floating {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    .glow {
      box-shadow: 0 0 20px rgba(252, 211, 77, 0.5),
                  0 0 40px rgba(147, 51, 234, 0.3),
                  0 0 60px rgba(107, 70, 193, 0.2);
    }
    
    .input-glow:focus {
      box-shadow: 0 0 0 3px rgba(252, 211, 77, 0.3);
      border-color: #FCD34D;
    }
    
    .particle {
      position: fixed;
      background: radial-gradient(circle, #FCD34D 0%, transparent 70%);
      border-radius: 50%;
      pointer-events: none;
      animation: particle-float 4s ease-in-out infinite;
      z-index: 1;
    }
    
    @keyframes particle-float {
      0%, 100% { 
        transform: translate(0, 0) scale(1);
        opacity: 0.6;
      }
      50% { 
        transform: translate(20px, -30px) scale(1.2);
        opacity: 0.3;
      }
    }
    
    .shine {
      position: relative; overflow: hidden;
    }
    .shine::before {
      content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transform: rotate(45deg); animation: shine 3s infinite;
    }
    @keyframes shine {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    .glass {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .pulse-gold {
      animation: pulse-gold 2s ease-in-out infinite;
    }
    @keyframes pulse-gold {
      0%, 100% { box-shadow: 0 0 20px rgba(252, 211, 77, 0.5); }
      50% { box-shadow: 0 0 40px rgba(252, 211, 77, 0.8); }
    }

    .bg-pattern {
      background-image: 
        radial-gradient(circle at 20% 80%, rgba(252, 211, 77, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(147, 51, 234, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(107, 70, 193, 0.1) 0%, transparent 50%);
    }

    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(107, 70, 193, 0.3);
    }
  </style>
</head>
<body class="min-h-screen divine-gradient bg-pattern">
  
  <!-- Particules décoratives -->
  <div class="particle" style="width: 100px; height: 100px; top: 10%; left: 10%; animation-delay: 0s;"></div>
  <div class="particle" style="width: 60px; height: 60px; top: 70%; left: 80%; animation-delay: 1s;"></div>
  <div class="particle" style="width: 80px; height: 80px; top: 30%; left: 85%; animation-delay: 2s;"></div>
  <div class="particle" style="width: 50px; height: 50px; top: 80%; left: 15%; animation-delay: 1.5s;"></div>

  <div class="min-h-screen flex items-center justify-center p-4 md:p-6 lg:p-8">
    <div class="w-full max-w-lg relative z-10">
      
      <div class="text-center mb-8 floating">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-2 shine">
          <span class="drop-shadow-lg">MEMFA ADMIN</span>
        </h1>
        <p class="text-yellow-300 font-medium tracking-wide text-sm sm:text-base">Système de Gestion Écclésial</p>
      </div>

      <div class="glass rounded-2xl sm:rounded-3xl shadow-2xl p-6 sm:p-8 relative card-hover">
        
        <div class="absolute top-0 right-0 w-24 h-24 sm:w-32 sm:h-32 divine-gradient-reverse opacity-20 rounded-bl-full"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 sm:w-32 sm:h-32 divine-gradient opacity-20 rounded-tr-full"></div>
        
        <form method="POST" class="space-y-6 relative z-10">
          
          <div class="text-center pb-4 border-b-2 border-purple-200">
            <p class="text-purple-900 font-semibold text-base sm:text-lg">
              <i class="fas fa-praying-hands text-yellow-600 mr-2"></i>
              Que la Grâce Divine vous guide
            </p>
          </div>

          <div class="relative">
            <label class="block text-sm font-semibold text-purple-900 mb-2">
              <i class="fas fa-user-shield text-yellow-600 mr-2"></i>
              Identifiant Sacré
            </label>
            <div class="relative">
              <input 
                type="text" 
                name="username"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                class="w-full px-4 py-3 sm:py-4 pl-12 border-2 border-purple-200 rounded-xl focus:outline-none input-glow transition-all duration-300 bg-white text-purple-900 font-medium text-sm sm:text-base"
                placeholder="pasteur"
                required
              >
              <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-user text-purple-500"></i>
              </div>
            </div>
          </div>

          <div class="relative">
            <label class="block text-sm font-semibold text-purple-900 mb-2">
              <i class="fas fa-key text-yellow-600 mr-2"></i>
              Clé Divine
            </label>
            <div class="relative">
              <input 
                type="password" 
                name="password"
                id="passwordInput"
                class="w-full px-4 py-3 sm:py-4 pl-12 pr-12 border-2 border-purple-200 rounded-xl focus:outline-none input-glow transition-all duration-300 bg-white text-purple-900 font-medium text-sm sm:text-base"
                placeholder="••••••••••••"
                required
              >
              <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                <i class="fas fa-lock text-purple-500"></i>
              </div>
              <button 
                type="button" 
                onclick="togglePassword()"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-purple-400 hover:text-yellow-600 transition-colors duration-200"
              >
                <i class="fas fa-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-0 text-sm">
            <span class="text-gray-500 italic">Mot de passe oublié ?</span>
          </div>

          <?php if ($error): ?>
          <div id="errorMessage" class="bg-red-50 border-2 border-red-300 text-red-800 px-4 py-3 rounded-xl">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span class="font-medium text-sm"><?= htmlspecialchars($error) ?></span>
          </div>
          <?php endif; ?>

          <button 
            type="submit" 
            class="w-full divine-gradient-reverse text-white py-3 sm:py-4 rounded-xl font-bold text-base sm:text-lg shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 shine relative overflow-hidden"
          >
            <span class="relative z-10 flex items-center justify-center">
              <i class="fas fa-door-open mr-3"></i>
              Se connecter
              <i class="fas fa-chevron-right ml-3"></i>
            </span>
          </button>
        </form>

        <div class="mt-6 p-4 sm:p-5 bg-gradient-to-br from-purple-50 to-yellow-50 rounded-xl border-2 border-purple-200">
          <h4 class="font-bold text-purple-900 mb-3 flex items-center text-sm sm:text-base">
            <i class="fas fa-shield-alt mr-2 text-yellow-600"></i>
            Sécurité Divine Renforcée
          </h4>
          <ul class="text-xs sm:text-sm text-purple-800 space-y-2">
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-600 mr-2 mt-0.5"></i>
              <span>Connexion sécurisée par SSL/TLS 256-bit</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-600 mr-2 mt-0.5"></i>
              <span>Session limitée à 30 minutes d'inactivité</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-600 mr-2 mt-0.5"></i>
              <span>Tentatives de connexion limitées à 3 essais</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-600 mr-2 mt-0.5"></i>
              <span>Journalisation complète des accès administratifs</span>
            </li>
          </ul>
        </div>

        <div class="mt-6 text-center p-4 sm:p-5 bg-gradient-to-r from-purple-50 via-white to-yellow-50 rounded-xl border-2 border-purple-200">
          <i class="fas fa-quote-left text-yellow-600 text-sm mr-1"></i>
          <p class="text-sm sm:text-base italic text-purple-900 font-semibold inline">
            La sagesse est le commencement de toute chose sacrée
          </p>
          <i class="fas fa-quote-right text-yellow-600 text-sm ml-1"></i>
        </div>
      </div>

      <div class="text-center mt-8 space-y-2">
        <p class="font-semibold text-white text-base sm:text-lg">
          © <?= date('Y') ?> MEMFA - Union Bénie et Réelle (UBR)
        </p>
        <p class="text-white text-xs flex items-center justify-center">
          <i class="fas fa-shield-halved mr-2"></i>
          Accès réservé aux administrateurs autorisés uniquement
        </p>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    function togglePassword() {
      const password = document.getElementById('passwordInput');
      const icon = document.getElementById('eyeIcon');
      if (password.getAttribute('type') === 'password') {
        password.setAttribute('type', 'text');
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        password.setAttribute('type', 'password');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    // Animation d'entrée
    window.addEventListener('load', function() {
      const container = document.querySelector('.max-w-lg');
      container.style.opacity = '0';
      container.style.transform = 'translateY(20px)';
      setTimeout(() => {
        container.style.transition = 'all 0.8s ease-out';
        container.style.opacity = '1';
        container.style.transform = 'translateY(0)';
      }, 100);
    });
  </script>
</body>
</html>