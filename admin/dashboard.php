<?php
// admin/dashboard.php
session_start();

// Sécurité : Rediriger si non connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Connexion à la base de données
require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. Nombre d'actualités publiées
    $query = "SELECT COUNT(*) as total FROM actualites WHERE is_published = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_actualites = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // 2. Nombre d'audios
    $query = "SELECT COUNT(*) as total FROM audios";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_audios = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // 3. Nombre de livres
    $query = "SELECT COUNT(*) as total FROM livres";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_livres = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // 4. Statut du live
    $query = "SELECT is_active, titre FROM lives WHERE is_active = 1 LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $live_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $live_actif = $live_data ? true : false;
    $live_titre = $live_data ? $live_data['titre'] : '';

    // 5. Messages non lus
    $query = "SELECT COUNT(*) as total FROM messages WHERE is_read = 0";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $messages_non_lus = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // 6. Dernières activités (requête combinée)
    $query = "
        (SELECT 'actualite' as type, titre, date_evenement as date, 'Nouvelle actualité publiée' as description 
         FROM actualites WHERE is_published = 1 
         ORDER BY date_evenement DESC LIMIT 5)
        UNION ALL
        (SELECT 'audio' as type, titre, created_at as date, 'Nouvel audio ajouté' as description 
         FROM audios ORDER BY created_at DESC LIMIT 5)
        ORDER BY date DESC LIMIT 5
    ";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $activites_recentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $error_message = "Erreur de connexion: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Premium - MEMFA</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans (Moderne & Géométrique comme le modèle) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        memfa: {
                            purple: '#6B21A8', 
                            dark: '#0F172A',
                            light: '#F8FAFC',
                            accent: '#F59E0B'
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 20px rgba(107, 33, 168, 0.15)',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body { 
            background: linear-gradient(135deg, #f5f5f7 0%, #ececf1 100%);
            background-attachment: fixed;
        }
        
        /* ═══════════════════════════════════════════════════════════════
           GLASSMORPHISM PREMIUM APPLE STYLE
        ═══════════════════════════════════════════════════════════════ */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08),
                        0 2px 8px rgba(0, 0, 0, 0.04);
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-panel:hover {
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.12),
                        0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .sidebar-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 8px 0 32px rgba(0, 0, 0, 0.08);
        }

        /* ═══════════════════════════════════════════════════════════════
           ANIMATIONS PREMIUM
        ═══════════════════════════════════════════════════════════════ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(107, 33, 168, 0.4),
                            inset 0 0 20px rgba(107, 33, 168, 0.1);
            }
            50% {
                box-shadow: 0 0 30px rgba(107, 33, 168, 0.6),
                            inset 0 0 30px rgba(107, 33, 168, 0.15);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes rotate-slow {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.7s ease-out forwards;
        }

        .fade-in-down {
            animation: fadeInDown 0.7s ease-out forwards;
        }

        .scale-in {
            animation: scaleIn 0.5s ease-out forwards;
        }

        .slide-in-right {
            animation: slideInRight 0.6s ease-out forwards;
        }

        .slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        /* Navigation Items */
        .nav-item {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            padding-left: 1.5rem;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            width: 3px;
            height: 0;
            background: linear-gradient(180deg, #6B21A8, #9333EA);
            border-radius: 3px;
            transition: height 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-item:hover {
            background: linear-gradient(90deg, rgba(243, 232, 255, 0.6) 0%, rgba(243, 232, 255, 0) 100%);
            color: #6B21A8;
            transform: translateX(8px);
        }

        .nav-item:hover::before {
            height: 100%;
        }
        
        .nav-item.active {
            background: linear-gradient(90deg, rgba(243, 232, 255, 0.8) 0%, rgba(243, 232, 255, 0) 100%);
            color: #6B21A8;
            font-weight: 600;
        }

        .nav-item.active::before {
            height: 100%;
        }

        /* Cards Animation */
        .stat-card {
            animation: fadeInUp 0.7s ease-out backwards;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.15s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .stat-card:nth-child(4) { animation-delay: 0.25s; }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(107, 33, 168, 0.15),
                        0 8px 20px rgba(0, 0, 0, 0.1);
        }

        /* Icon Animation */
        .icon-box {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .stat-card:hover .icon-box {
            transform: scale(1.1) rotate(5deg);
            filter: drop-shadow(0 8px 16px rgba(107, 33, 168, 0.2));
        }

        /* Section Animation */
        .section-content {
            animation: fadeInUp 0.7s ease-out 0.3s backwards;
        }

        .section-content:nth-of-type(2) {
            animation-delay: 0.4s;
        }

        /* Scrollbar Moderne */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(107, 33, 168, 0.3);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(107, 33, 168, 0.5);
            border-radius: 10px;
        }

        /* Button Animations */
        .btn-action {
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-action::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-action:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Notification Dropdown */
        #notificationDropdown {
            animation: slideInDown 0.4s ease-out;
        }

        .notification-item {
            transition: all 0.3s ease;
            animation: slideInLeft 0.4s ease-out backwards;
        }

        .notification-item:nth-child(1) { animation-delay: 0.05s; }
        .notification-item:nth-child(2) { animation-delay: 0.1s; }
        .notification-item:nth-child(3) { animation-delay: 0.15s; }

        .notification-item:hover {
            background: rgba(243, 232, 255, 0.5);
            transform: translateX(8px);
        }

        /* Badge Animation */
        #notificationBadge {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        /* Search Results */
        #searchResults {
            animation: fadeInUp 0.3s ease-out;
            max-height: 500px;
            overflow-y: auto;
        }

        .search-result-item {
            transition: all 0.3s ease;
        }

        .search-result-item:hover {
            background: linear-gradient(90deg, rgba(243, 232, 255, 0.4) 0%, transparent 100%);
            transform: translateX(6px);
            border-left: 3px solid #6B21A8;
            padding-left: calc(0.5rem - 3px);
        }

        /* Live Indicator */
        .live-indicator {
            animation: pulse-glow 1.5s ease-in-out infinite;
        }

        /* Form Input */
        input, textarea, select {
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        input:focus, textarea:focus, select:focus {
            transform: translateY(-2px);
            box-shadow: 0 0 0 3px rgba(107, 33, 168, 0.1),
                        0 0 0 1px rgba(107, 33, 168, 0.3);
            border-color: #6B21A8;
        }

        /* Action Card Hover */
        .quick-action {
            animation: fadeInUp 0.7s ease-out backwards;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .quick-action:nth-child(1) { animation-delay: 0.4s; }
        .quick-action:nth-child(2) { animation-delay: 0.45s; }
        .quick-action:nth-child(3) { animation-delay: 0.5s; }
        .quick-action:nth-child(4) { animation-delay: 0.55s; }

        .quick-action:hover {
            transform: translateY(-12px) scale(1.05);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .quick-action:hover .quick-action-icon {
            transform: scale(1.2) rotateZ(10deg);
            animation: float 0.6s ease-in-out infinite;
        }

        .quick-action-icon {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Activity Items */
        .activity-item {
            animation: slideInLeft 0.6s ease-out backwards;
            transition: all 0.3s ease;
        }

        .activity-item:nth-child(1) { animation-delay: 0.5s; }
        .activity-item:nth-child(2) { animation-delay: 0.55s; }
        .activity-item:nth-child(3) { animation-delay: 0.6s; }

        .activity-item:hover {
            background: rgba(107, 33, 168, 0.05);
            border-left: 3px solid #6B21A8;
            transform: translateX(4px);
        }

        /* Progress Bars */
        .progress-fill {
            animation: slideInRight 0.8s ease-out;
            transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #6B21A8 0%, #9333EA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Blob Background */
        .blob-1, .blob-2 {
            position: fixed;
            opacity: 0.1;
            z-index: 0;
            animation: rotate-slow 20s linear infinite;
        }

        .blob-1 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #6B21A8, #9333EA);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            top: -100px;
            left: -100px;
        }

        .blob-2 {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #F59E0B, #EC4899);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            bottom: -100px;
            right: -100px;
            animation: rotate-slow 25s linear infinite reverse;
        }

        /* Stagger Animation */
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }

        /* Smooth Transitions */
        body, main, header {
            transition: background 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Pulse Animation for Badge */
        @keyframes badge-pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.15);
            }
            100% {
                transform: scale(1);
            }
        }

        .badge-pulse {
            animation: badge-pulse 2s ease-in-out infinite;
        }

        /* Floating Effect */
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        /* Color Shift */
        @keyframes color-shift {
            0%, 100% { color: #6B21A8; }
            50% { color: #9333EA; }
        }

        .color-shift {
            animation: color-shift 3s ease-in-out infinite;
        }

        /* Context Menu */
        .context-menu {
            animation: scaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* SVG animations */
        .loading-spinner {
            animation: rotate-slow 2s linear infinite;
        }

        .wave {
            animation: wave 2s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .stat-card:hover {
                transform: translateY(-4px) scale(1.01);
            }

            .quick-action:hover {
                transform: translateY(-6px) scale(1.02);
            }
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased h-screen flex overflow-hidden selection:bg-memfa-purple selection:text-white">

    <!-- SIDEBAR FLOTTANTE (Séparée comme le modèle) -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative p-4">
        
        <!-- Top Header -->
        <header class="h-20 glass-panel rounded-3xl border-b-0 border-l-0 border-r-0 flex items-center justify-between px-8 sticky top-0 z-10 mb-6">
            <div class="flex items-center gap-4 md:hidden">
                <button class="text-slate-600"><i class="fas fa-bars text-xl"></i></button>
                <span class="font-bold text-lg text-slate-900">MEMFA Admin</span>
            </div>
            
            <div class="hidden md:block">
                <h2 class="text-2xl font-bold text-slate-900">Bonjour, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?> 👋</h2>
                <p class="text-sm text-slate-500">Voici ce qui se passe aujourd'hui.</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative hidden sm:block">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="globalSearch" placeholder="Rechercher..." class="pl-10 pr-4 py-2 bg-white/50 border border-slate-200 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-memfa-purple/20 w-64 transition-all">
                    <div id="searchResults" class="hidden absolute top-full mt-2 right-0 w-96 max-h-96 overflow-y-auto bg-white border border-slate-200 rounded-2xl shadow-lg z-50"></div>
                </div>
                <button id="notificationBtn" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-memfa-purple hover:border-memfa-purple transition-all shadow-sm relative">
                    <i class="fas fa-bell"></i>
                    <span id="notificationBadge" class="absolute top-2 right-2 w-5 h-5 bg-red-500 rounded-full border-2 border-white text-white text-xs flex items-center justify-center font-bold hidden">0</span>
                </button>
                <div id="notificationDropdown" class="hidden absolute top-20 right-4 w-80 max-h-96 bg-white border border-slate-200 rounded-2xl shadow-lg z-50">
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-900">Notifications</h3>
                        <button onclick="markAllAsRead()" class="text-xs text-memfa-purple hover:underline">Marquer tout comme lu</button>
                    </div>
                    <div id="notificationList" class="overflow-y-auto max-h-80"></div>
                </div>
            </div>
        </header>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto px-2 scroll-smooth">
            
            <?php if (isset($error_message)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                <?php echo $error_message; ?>
            </div>
            <?php endif; ?>

            <!-- Stats Grid (Style Crextio) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Card 1: Actualités -->
                <div class="stat-card glass-panel p-6 rounded-3xl shadow-soft hover:shadow-glow transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="icon-box w-12 h-12 rounded-2xl bg-purple-100 flex items-center justify-center text-memfa-purple text-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">+12%</span>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Actualités Publiées</h3>
                    <p class="text-3xl font-bold text-slate-900"><?php echo $total_actualites; ?></p>
                </div>

                <!-- Card 2: Audios -->
                <div class="stat-card glass-panel p-6 rounded-3xl shadow-soft hover:shadow-glow transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="icon-box w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center text-memfa-accent text-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-microphone-alt"></i>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Podcasts Audio</h3>
                    <p class="text-3xl font-bold text-slate-900"><?php echo $total_audios; ?></p>
                </div>

                <!-- Card 3: Live Status -->
                <div class="stat-card glass-panel p-6 rounded-3xl shadow-soft hover:shadow-glow transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="icon-box w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-xl <?php echo $live_actif ? 'live-indicator' : ''; ?>">
                            <i class="fas fa-video"></i>
                        </div>
                        <span class="<?php echo $live_actif ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600'; ?> text-xs font-bold px-2 py-1 rounded-full">
                            <?php echo $live_actif ? 'Actif' : 'Inactif'; ?>
                        </span>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Statut Direct</h3>
                    <p class="text-3xl font-bold text-slate-900">
                        <?php echo $live_actif ? 'En Ligne' : 'Hors Ligne'; ?>
                    </p>
                    <?php if ($live_actif && $live_titre): ?>
                    <p class="text-xs text-slate-500 mt-1 truncate"><?php echo htmlspecialchars($live_titre); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Card 4: Messages -->
                <div class="stat-card glass-panel p-6 rounded-3xl shadow-soft hover:shadow-glow transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="icon-box w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-500 text-xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <?php if ($messages_non_lus > 0): ?>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-full">Nouveaux</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Messages Non Lus</h3>
                    <p class="text-3xl font-bold text-slate-900"><?php echo $messages_non_lus; ?></p>
                </div>
            </div>

            <!-- Section Principale: Actions Rapides & Activités -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Colonne Gauche: Actions Rapides -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="section-content glass-panel p-8 rounded-3xl shadow-soft">
                        <h3 class="text-lg font-bold text-slate-900 mb-6">Actions Rapides</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            
                            <a href="media-manager.php?type=news" class="quick-action group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/50 hover:bg-white hover:shadow-lg transition-all duration-400 border border-transparent hover:border-slate-100">
                                <div class="quick-action-icon w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-memfa-purple text-2xl mb-3 group-hover:bg-memfa-purple group-hover:text-white transition-all duration-300">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-700">Nouvelle Actualité</span>
                            </a>

                            <a href="media-manager.php?type=audios" class="quick-action group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/50 hover:bg-white hover:shadow-lg transition-all duration-400 border border-transparent hover:border-slate-100">
                                <div class="quick-action-icon w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-memfa-accent text-2xl mb-3 group-hover:bg-memfa-accent group-hover:text-white transition-all duration-300">
                                    <i class="fas fa-microphone"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-700">Ajouter Audio</span>
                            </a>

                            <a href="media-manager.php?type=books" class="quick-action group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/50 hover:bg-white hover:shadow-lg transition-all duration-400 border border-transparent hover:border-slate-100">
                                <div class="quick-action-icon w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-blue-500 text-2xl mb-3 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300">
                                    <i class="fas fa-book"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-700">Ajouter Livre</span>
                            </a>

                            <a href="media-manager.php?type=live" class="quick-action group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/50 hover:bg-white hover:shadow-lg transition-all duration-400 border border-transparent hover:border-slate-100">
                                <div class="quick-action-icon w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-red-500 text-2xl mb-3 group-hover:bg-red-500 group-hover:text-white transition-all duration-300">
                                    <i class="fas fa-broadcast-tower"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-700">Lancer Direct</span>
                            </a>

                        </div>
                    </div>

                    <!-- Dernières Activités -->
                    <div class="section-content glass-panel p-8 rounded-3xl shadow-soft">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Activités Récentes</h3>
                            <a href="#" class="text-sm text-memfa-purple font-medium hover:underline transition-all duration-300">Voir tout</a>
                        </div>
                        
                        <div class="space-y-4">
                            <?php if (empty($activites_recentes)): ?>
                            <p class="text-slate-500 text-sm text-center py-4">Aucune activité récente</p>
                            <?php else: ?>
                                <?php foreach ($activites_recentes as $activite): ?>
                                <div class="activity-item flex items-center gap-4 p-4 rounded-2xl hover:bg-white/50 transition-all duration-300 cursor-pointer">
                                    <div class="w-10 h-10 rounded-full <?php echo $activite['type'] === 'actualite' ? 'bg-purple-100 text-memfa-purple' : 'bg-yellow-100 text-memfa-accent'; ?> flex items-center justify-center flex-shrink-0 transition-transform duration-300">
                                        <i class="fas <?php echo $activite['type'] === 'actualite' ? 'fa-newspaper' : 'fa-microphone-alt'; ?>"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($activite['description']); ?></p>
                                        <p class="text-xs text-slate-500"><?php echo htmlspecialchars($activite['titre']); ?></p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            <?php 
                                            $date = new DateTime($activite['date']);
                                            echo $date->format('d/m/Y à H:i');
                                            ?>
                                        </p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <!-- Colonne Droite: Infos Système & Parole -->
                <div class="space-y-8">
                    
                    <!-- État du Système -->
                    <div class="glass-panel p-6 rounded-3xl shadow-soft">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">État des Médias</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-xs font-medium text-slate-500 mb-1">
                                    <span>Total Livres</span>
                                    <span><?php echo $total_livres; ?></span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: <?php echo min(($total_livres / 100) * 100, 100); ?>%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium text-slate-500 mb-1">
                                    <span>Total Audios</span>
                                    <span><?php echo $total_audios; ?></span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div class="bg-yellow-500 h-2 rounded-full" style="width: <?php echo min(($total_audios / 100) * 100, 100); ?>%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium text-slate-500 mb-1">
                                    <span>Actualités</span>
                                    <span><?php echo $total_actualites; ?></span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div class="bg-memfa-purple h-2 rounded-full" style="width: <?php echo min(($total_actualites / 100) * 100, 100); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Versement du jour -->
                    <div class="bg-gradient-to-br from-memfa-purple to-indigo-900 p-6 rounded-3xl shadow-xl text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                        <div class="flex items-center gap-3 mb-4 relative z-10">
                            <i class="fas fa-quote-left text-memfa-accent text-2xl opacity-50"></i>
                            <span class="text-xs font-bold uppercase tracking-widest text-memfa-accent">Parole du Jour</span>
                        </div>
                        <p class="text-lg font-medium italic leading-relaxed mb-4 relative z-10">
                            "Car là où deux ou trois sont assemblés en mon nom, je suis au milieu d'eux."
                        </p>
                        <p class="text-sm text-white/60 font-bold relative z-10">- Matthieu 18:20</p>
                    </div>

                    <!-- Résumé rapide -->
                    <div class="glass-panel p-6 rounded-3xl shadow-soft">
                        <h3 class="text-sm font-bold text-slate-700 mb-3">Résumé du jour</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Total contenus</span>
                                <span class="font-bold text-slate-900"><?php echo $total_actualites + $total_audios + $total_livres; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Messages aujourd'hui</span>
                                <span class="font-bold text-slate-900"><?php echo $messages_non_lus; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Live actif</span>
                                <span class="font-bold <?php echo $live_actif ? 'text-green-600' : 'text-slate-400'; ?>">
                                    <?php echo $live_actif ? 'Oui' : 'Non'; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="mt-12 pt-8 border-t border-slate-200/50 text-center text-xs text-slate-400">
                <p>&copy; 2026 MEMFA Admin Panel (Service Communication). Designed for Excellence.</p>
            </footer>

        </div>
    </main>
<script>
// ═══════════════════════════════════════════════════════════════════
// APPLE UI PREMIUM - ANIMATIONS & INTERACTIONS
// ═══════════════════════════════════════════════════════════════════

// ──────────────────── RIPPLE EFFECT ────────────────────
function createRipple(event) {
    const button = event.currentTarget;
    const ripple = document.createElement('span');
    
    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');
    
    button.appendChild(ripple);
    setTimeout(() => ripple.remove(), 600);
}

// Ajouter ripple sur tous les boutons
document.querySelectorAll('.quick-action, .btn-action, a[href*="media-manager"]').forEach(element => {
    element.addEventListener('click', createRipple);
});

// ──────────────────── SCROLL ANIMATIONS ────────────────────
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observer les éléments à animer
document.querySelectorAll('.stat-card, .section-content, .quick-action, .activity-item').forEach(el => {
    observer.observe(el);
});

// ──────────────────── SMOOTH SCROLL ────────────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ──────────────────── NOTIFICATIONS SYSTEM ────────────────────
let notificationInterval;

function loadNotifications() {
    fetch('get_notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateNotificationUI(data.notifications, data.unread_count);
            }
        })
        .catch(error => console.error('Erreur notifications:', error));
}

function updateNotificationUI(notifications, unreadCount) {
    const badge = document.getElementById('notificationBadge');
    const list = document.getElementById('notificationList');
    
    // Mettre à jour le badge
    if (unreadCount > 0) {
        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
        badge.classList.remove('hidden');
        badge.classList.add('badge-pulse');
    } else {
        badge.classList.add('hidden');
    }
    
    // Mettre à jour la liste
    if (notifications.length === 0) {
        list.innerHTML = '<div class="p-4 text-center text-slate-500 text-sm">Aucune notification</div>';
        return;
    }
    
    list.innerHTML = notifications.map((notif, index) => {
        const typeColors = {
            'info': { bg: 'bg-blue-50', text: 'text-blue-700', icon: 'fa-info-circle' },
            'success': { bg: 'bg-green-50', text: 'text-green-700', icon: 'fa-check-circle' },
            'warning': { bg: 'bg-yellow-50', text: 'text-yellow-700', icon: 'fa-exclamation-triangle' },
            'error': { bg: 'bg-red-50', text: 'text-red-700', icon: 'fa-times-circle' }
        };
        
        const type = notif.type || 'info';
        const colors = typeColors[type] || typeColors.info;
        
        return `
            <div class="notification-item p-4 hover:bg-slate-50 transition-all duration-300 cursor-pointer border-b border-slate-100 last:border-b-0 ${notif.is_read == 0 ? 'bg-slate-50/50' : ''}" onclick="markAsRead(${notif.id})">
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full ${colors.bg} ${colors.text} flex items-center justify-center flex-shrink-0">
                        <i class="fas ${colors.icon} text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 truncate">${notif.titre || notif.title || 'Notification'}</p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">${notif.contenu || notif.message || ''}</p>
                        <p class="text-[10px] text-slate-400 mt-1">${formatDate(notif.created_at)}</p>
                    </div>
                    ${notif.is_read == 0 ? '<div class="w-2 h-2 bg-memfa-purple rounded-full flex-shrink-0 mt-1 animate-pulse"></div>' : ''}
                </div>
            </div>
        `;
    }).join('');
}

function markAsRead(id) {
    fetch('mark_notification_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications();
        }
    });
}

function markAllAsRead() {
    fetch('mark_notification_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ markAll: true })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications();
        }
    });
}

// Toggle dropdown notifications
if (document.getElementById('notificationBtn')) {
    document.getElementById('notificationBtn').addEventListener('click', function(e) {
        e.stopPropagation();
        const dropdown = document.getElementById('notificationDropdown');
        dropdown.classList.toggle('hidden');
        if (!dropdown.classList.contains('hidden')) {
            loadNotifications();
        }
    });
    
    // Empêcher la fermeture du dropdown quand on clique dessus
    document.getElementById('notificationDropdown').addEventListener('click', function(e) {
        e.stopPropagation();
    });
}

// Fermer les dropdowns quand on clique ailleurs
document.addEventListener('click', function() {
    const dropdown = document.getElementById('notificationDropdown');
    if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
    }
    const searchResults = document.getElementById('searchResults');
    if (searchResults && !searchResults.classList.contains('hidden')) {
        searchResults.classList.add('hidden');
    }
});

// ──────────────────── SYSTÈME DE RECHERCHE ────────────────────
let searchTimeout;
const searchInput = document.getElementById('globalSearch');
const searchResults = document.getElementById('searchResults');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();
        
        if (query.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }
        
        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 300);
    });
}

function performSearch(query) {
    fetch(`search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.total > 0) {
                displaySearchResults(data.results);
            } else {
                searchResults.innerHTML = '<div class="p-4 text-center text-slate-500 text-sm">Aucun résultat trouvé</div>';
                searchResults.classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Erreur recherche:', error);
            searchResults.innerHTML = '<div class="p-4 text-center text-red-500 text-sm">Erreur de recherche</div>';
            searchResults.classList.remove('hidden');
        });
}

function displaySearchResults(results) {
    let html = '';
    
    // Actualités
    if (results.actualites.length > 0) {
        html += '<div class="p-3 border-b border-slate-100"><h4 class="text-xs font-bold text-slate-400 uppercase mb-2">Actualités</h4>';
        html += results.actualites.map(item => `
            <a href="media-manager.php?type=news" class="search-result-item block p-2 hover:bg-slate-50 rounded-lg transition-all duration-300">
                <p class="text-sm font-medium text-slate-900">${highlightText(item.titre, searchInput.value)}</p>
                <p class="text-xs text-slate-500">${formatDate(item.date_evenement)}</p>
            </a>
        `).join('');
        html += '</div>';
    }
    
    // Livres
    if (results.livres.length > 0) {
        html += '<div class="p-3 border-b border-slate-100"><h4 class="text-xs font-bold text-slate-400 uppercase mb-2">Livres</h4>';
        html += results.livres.map(item => `
            <a href="media-manager.php?type=books" class="search-result-item block p-2 hover:bg-slate-50 rounded-lg transition-all duration-300">
                <p class="text-sm font-medium text-slate-900">${highlightText(item.titre, searchInput.value)}</p>
                <p class="text-xs text-slate-500">Par ${item.auteur}</p>
            </a>
        `).join('');
        html += '</div>';
    }
    
    // Audios
    if (results.audios.length > 0) {
        html += '<div class="p-3 border-b border-slate-100"><h4 class="text-xs font-bold text-slate-400 uppercase mb-2">Audios</h4>';
        html += results.audios.map(item => `
            <a href="media-manager.php?type=audios" class="search-result-item block p-2 hover:bg-slate-50 rounded-lg transition-all duration-300">
                <p class="text-sm font-medium text-slate-900">${highlightText(item.titre, searchInput.value)}</p>
                <p class="text-xs text-slate-500">Par ${item.speaker}</p>
            </a>
        `).join('');
        html += '</div>';
    }
    
    // Messages
    if (results.messages.length > 0) {
        html += '<div class="p-3"><h4 class="text-xs font-bold text-slate-400 uppercase mb-2">Messages</h4>';
        html += results.messages.map(item => `
            <a href="messages.php" class="search-result-item block p-2 hover:bg-slate-50 rounded-lg transition-all duration-300">
                <p class="text-sm font-medium text-slate-900">${highlightText(item.nom, searchInput.value)}</p>
                <p class="text-xs text-slate-500">${item.email}</p>
            </a>
        `).join('');
        html += '</div>';
    }
    
    searchResults.innerHTML = html;
    searchResults.classList.remove('hidden');
}

function highlightText(text, query) {
    const regex = new RegExp(`(${query})`, 'gi');
    return text.replace(regex, '<mark class="bg-yellow-200 text-slate-900 font-semibold">$1</mark>');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// ──────────────────── MOUSE TRACKING ────────────────────
// Effet de suivi de souris pour les cartes
document.querySelectorAll('.stat-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        
        const rotateX = (y - centerY) / 10;
        const rotateY = (centerX - x) / 10;
        
        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
    });
    
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
    });
});

// ──────────────────── PAGE LOAD ANIMATION ────────────────────
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
    
    // Ajouter une animation de fade in au body
    const elements = document.querySelectorAll('.fade-in-up, .stat-card, .quick-action, .section-content');
    elements.forEach((el, index) => {
        setTimeout(() => {
            el.classList.add('fade-in-up');
        }, index * 50);
    });
});

// Charger les notifications au chargement de la page
loadNotifications();

// Rafraîchir toutes les 30 secondes
notificationInterval = setInterval(loadNotifications, 30000);

// ──────────────────── KEYBOARD SHORTCUTS ────────────────────
document.addEventListener('keydown', (e) => {
    // Cmd/Ctrl + K pour ouvrir la recherche
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        searchInput.focus();
        searchInput.select();
    }
    
    // Escape pour fermer les popups
    if (e.key === 'Escape') {
        document.getElementById('notificationDropdown').classList.add('hidden');
        document.getElementById('searchResults').classList.add('hidden');
    }
});

// Cleanup
window.addEventListener('unload', () => {
    clearInterval(notificationInterval);
});
</script>
</body>
</html>