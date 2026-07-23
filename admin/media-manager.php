<?php
// admin/media-manager.php
session_start();

// Sécurité : Rediriger si non connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Détection du type de média demandé
$type = isset($_GET['type']) ? $_GET['type'] : 'news';

// Titre dynamique selon le type
$titles = [
    'news' => 'Gestion des Actualités',
    'audios' => 'Gestion des Audios / Podcasts',
    'books' => 'Gestion de la Bibliothèque',
    'live' => 'Gestion du Direct (Live)'
];
$pageTitle = $titles[$type] ?? 'Gestion des Médias';

// Fonction pour formater la date en Français
function formatDateFR($dateString) {
    if (!$dateString) return "";
    $mois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    $timestamp = strtotime($dateString);
    $jour = date('d', $timestamp);
    $moisIndex = intval(date('n', $timestamp)) - 1;
    $annee = date('Y', $timestamp);
    return $jour . ' ' . $mois[$moisIndex] . ' ' . $annee;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - MEMFA Admin</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Quill Editor CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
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

    <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>
    <?php include 'includes/header.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative p-4">
        
        <?php
        $mobileTitles = [
            'news' => 'Actualités',
            'books' => 'Bibliothèque',
            'audios' => 'Audios',
            'live' => 'Direct Live',
        ];
        $pageHeaderTitle = $pageTitle;
        $pageHeaderSubtitle = 'Ajoutez, modifiez ou supprimez du contenu.';
        $pageHeaderMobileTitle = $mobileTitles[$type] ?? 'Médias';
        $pageHeaderActions = '<button onclick="openModal()" class="bg-memfa-purple hover:bg-purple-800 text-white px-4 sm:px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-purple-500/20 transition-all flex items-center gap-2 transform hover:scale-105 active:scale-95 shrink-0 text-sm sm:text-base"><i class="fas fa-plus"></i> <span class="hidden sm:inline">Nouveau</span></button>';
        include 'includes/page-header.php';
        ?>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto px-2 scroll-smooth">
            
            <!-- LISTE DES ÉLÉMENTS -->
            <div class="glass-panel rounded-3xl shadow-soft p-4 sm:p-8 fade-in-up">
                
                <?php if ($type === 'news'): ?>
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 sm:mb-8">
                        <h3 class="text-lg font-bold text-slate-900">Liste des Actualités</h3>
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" placeholder="Rechercher un article..." class="w-full pl-10 pr-4 py-2 bg-white/50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-memfa-purple/20">
                        </div>
                    </div>

                    <!-- GRILLE D'ARTICLES -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
                        <?php
                        require_once __DIR__ . '/../config/db.php';
                        try {
                            $database = new Database();
                            $db = $database->getConnection();
                            $query = "SELECT id, titre, image_url, date_evenement, is_published FROM actualites ORDER BY date_evenement DESC";
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            
                            if ($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    extract($row);
                                    $img_src = $image_url ? '../public/' . $image_url : 'https://via.placeholder.com/400x250?text=MEMFA+News';
                                    $date_fr = formatDateFR($date_evenement);
                                    
                                    echo '
                                    <div class="group bg-white rounded-[2rem] border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300 flex flex-col h-full fade-in-up">
                                        <div class="h-56 overflow-hidden relative bg-gray-100">
                                            <img src="' . htmlspecialchars($img_src) . '" alt="' . htmlspecialchars($titre) . '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            <div class="absolute top-4 right-4">
                                                <span class="bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-slate-700 shadow-sm border border-white/50">Article</span>
                                            </div>
                                        </div>
                                        <div class="p-6 flex-1 flex flex-col">
                                            <div class="flex items-center gap-2 text-xs font-semibold text-memfa-purple mb-3">
                                                <i class="far fa-calendar-alt"></i> ' . $date_fr . '
                                            </div>
                                            <h4 class="text-xl font-bold text-slate-900 leading-snug mb-4 line-clamp-2 group-hover:text-memfa-purple transition-colors">
                                                ' . htmlspecialchars($titre) . '
                                            </h4>
                                            <div class="mt-auto pt-5 border-t border-slate-50 flex items-center justify-between">
                                                <a href="view_actualite.php?id=' . $id . '" target="_blank" class="text-xs font-bold text-slate-500 hover:text-memfa-purple flex items-center gap-1 transition-colors">
                                                    <i class="fas fa-eye"></i> Voir l\'article
                                                </a>
                                                <div class="flex gap-2">
                                                    <button onclick="editActualite(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all border border-slate-100 hover:border-blue-200" title="Modifier">
                                                        <i class="fas fa-pen text-xs"></i>
                                                    </button>
                                                    <a href="delete_actualite.php?id=' . $id . '" onclick="return confirm(\'Supprimer cet article ?\')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all border border-slate-100 hover:border-red-200" title="Supprimer">
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    ';
                                }
                            } else {
                                echo '<div class="col-span-3 text-center py-12 text-slate-500 bg-white/50 rounded-2xl border border-dashed border-slate-200">Aucune actualité publiée pour le moment.</div>';
                            }
                        } catch (PDOException $e) {
                            echo '<div class="col-span-3 text-center py-4 text-red-500">Erreur: ' . $e->getMessage() . '</div>';
                        }
                        ?>
                    </div>

                <?php elseif ($type === 'books'): ?>
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 sm:mb-8">
                        <h3 class="text-lg font-bold text-slate-900">Liste des Livres</h3>
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" placeholder="Rechercher un livre..." class="w-full pl-10 pr-4 py-2 bg-white/50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-memfa-purple/20">
                        </div>
                    </div>

                    <!-- GRILLE DE LIVRES -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
                        <?php
                        require_once __DIR__ . '/../config/db.php';
                        try {
                            $database = new Database();
                            $db = $database->getConnection();
                            $query = "SELECT id, titre, auteur, cover_image, file_path, created_at FROM livres ORDER BY created_at DESC";
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            
                            if ($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    extract($row);
                                    $cover_src = $cover_image ? '../public/' . $cover_image : 'https://via.placeholder.com/400x250?text=Livre';
                                    $date_fr = formatDateFR($created_at);
                                    
                                    echo '
                                    <div class="group bg-white rounded-[2rem] border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300 flex flex-col h-full fade-in-up">
                                        <div class="h-64 overflow-hidden relative bg-gray-100 flex items-center justify-center">
                                            <img src="' . htmlspecialchars($cover_src) . '" alt="' . htmlspecialchars($titre) . '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                            <div class="absolute top-4 right-4">
                                                <span class="bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-slate-700 shadow-sm border border-white/50">PDF</span>
                                            </div>
                                        </div>
                                        <div class="p-6 flex-1 flex flex-col">
                                            <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                                                <i class="fas fa-user"></i> ' . htmlspecialchars($auteur) . '
                                            </div>
                                            <h4 class="text-xl font-bold text-slate-900 leading-snug mb-4 line-clamp-2 group-hover:text-memfa-purple transition-colors">
                                                ' . htmlspecialchars($titre) . '
                                            </h4>
                                            <div class="mt-auto pt-5 border-t border-slate-50 flex items-center justify-between">
                                                <a href="../public/' . htmlspecialchars($file_path) . '" target="_blank" class="text-xs font-bold text-memfa-purple hover:text-memfa-accent flex items-center gap-1 transition-colors">
                                                    <i class="fas fa-download"></i> Télécharger
                                                </a>
                                                <div class="flex gap-2">
                                                    <button onclick="editLivre(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all border border-slate-100 hover:border-blue-200" title="Modifier">
                                                        <i class="fas fa-pen text-xs"></i>
                                                    </button>
                                                    <button onclick="deleteLivre(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all border border-slate-100 hover:border-red-200" title="Supprimer">
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    ';
                                }
                            } else {
                                echo '<div class="col-span-3 text-center py-12 text-slate-500 bg-white/50 rounded-2xl border border-dashed border-slate-200">Aucun livre publié pour le moment.</div>';
                            }
                        } catch (PDOException $e) {
                            echo '<div class="col-span-3 text-center py-4 text-red-500">Erreur: ' . $e->getMessage() . '</div>';
                        }
                        ?>
                    </div>

                <?php elseif ($type === 'audios'): ?>
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 sm:mb-8">
                        <h3 class="text-lg font-bold text-slate-900">Liste des Audios / Podcasts</h3>
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" placeholder="Rechercher un audio..." class="w-full pl-10 pr-4 py-2 bg-white/50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-memfa-purple/20">
                        </div>
                    </div>

                    <!-- GRILLE D'AUDIOS -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8">
                        <?php
                        require_once __DIR__ . '/../config/db.php';
                        try {
                            $database = new Database();
                            $db = $database->getConnection();
                            $query = "SELECT id, titre, speaker, file_path, duration, created_at FROM audios ORDER BY created_at DESC";
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            
                            if ($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    extract($row);
                                    $date_fr = formatDateFR($created_at);
                                    $duration_display = $duration ? $duration : 'N/A';
                                    
                                    echo '
                                    <div class="group bg-white rounded-[2rem] border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300 flex flex-col h-full fade-in-up">
                                        <div class="h-48 bg-gradient-to-br from-purple-500 to-memfa-violet relative flex items-center justify-center">
                                            <i class="fas fa-music text-6xl text-white/30"></i>
                                            <div class="absolute top-4 right-4">
                                                <span class="bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-slate-700 shadow-sm">
                                                    Audio
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-6 flex-1 flex flex-col">
                                            <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                                                <i class="fas fa-user"></i> ' . htmlspecialchars($speaker) . '
                                            </div>
                                            <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                                                <i class="fas fa-clock"></i> ' . htmlspecialchars($duration_display) . '
                                            </div>
                                            <h4 class="text-xl font-bold text-slate-900 leading-snug mb-4 line-clamp-2 group-hover:text-memfa-purple transition-colors">
                                                ' . htmlspecialchars($titre) . '
                                            </h4>
                                            <div class="mt-auto pt-5 border-t border-slate-50 flex items-center justify-between">
                                                <a href="../public/' . htmlspecialchars($file_path) . '" target="_blank" class="text-xs font-bold text-memfa-purple hover:text-memfa-accent flex items-center gap-1 transition-colors">
                                                    <i class="fas fa-play"></i> Écouter
                                                </a>
                                                <div class="flex gap-2">
                                                    <button onclick="editAudio(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all border border-slate-100 hover:border-blue-200" title="Modifier">
                                                        <i class="fas fa-pen text-xs"></i>
                                                    </button>
                                                    <button onclick="deleteAudio(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all border border-slate-100 hover:border-red-200" title="Supprimer">
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    ';
                                }
                            } else {
                                echo '<div class="col-span-3 text-center py-12 text-slate-500 bg-white/50 rounded-2xl border border-dashed border-slate-200">Aucun audio publié pour le moment.</div>';
                            }
                        } catch (PDOException $e) {
                            echo '<div class="col-span-3 text-center py-4 text-red-500">Erreur: ' . $e->getMessage() . '</div>';
                        }
                        ?>
                    </div>

                <?php elseif ($type === 'live'): ?>
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 sm:mb-8">
                        <h3 class="text-lg font-bold text-slate-900">Gestion du Direct</h3>
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            <input type="text" placeholder="Rechercher un live..." class="w-full pl-10 pr-4 py-2 bg-white/50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-memfa-purple/20">
                        </div>
                    </div>

                    <!-- GRILLE DES LIVES -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-8">
                        <?php
                        require_once __DIR__ . '/../config/db.php';
                        try {
                            $database = new Database();
                            $db = $database->getConnection();
                            $query = "SELECT id, titre, video_url, is_active, scheduled_for, created_at FROM lives ORDER BY created_at DESC";
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            
                            if ($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    extract($row);
                                    $date_fr = formatDateFR($created_at);
                                    
                                    // Style du bouton toggle selon le statut
                                    $toggleClass = $is_active 
                                        ? 'bg-red-50 hover:bg-red-100 text-red-600 border-red-200' 
                                        : 'bg-green-50 hover:bg-green-100 text-green-600 border-green-200';
                                    
                                    $toggleIcon = $is_active ? 'fa-stop' : 'fa-play';
                                    $toggleText = $is_active ? 'Arrêter' : 'Lancer';
                                    
                                    $statusBadge = $is_active 
                                        ? '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-circle text-[8px] mr-1"></i> En ligne</span>'
                                        : '<span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">Hors ligne</span>';

                                    echo '
                                    <div class="group bg-white rounded-[2rem] border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300 fade-in-up relative">
                                        <div class="h-40 bg-gradient-to-r from-purple-600 to-indigo-600 relative flex items-center justify-center">
                                            <i class="fas fa-video text-5xl text-white/20"></i>
                                            <div class="absolute top-4 right-4">
                                                ' . $statusBadge . '
                                            </div>
                                        </div>
                                        
                                        <div class="p-6">
                                            <h4 class="text-xl font-bold text-slate-900 mb-2 line-clamp-1">
                                                ' . htmlspecialchars($titre) . '
                                            </h4>
                                            <p class="text-sm text-gray-500 mb-6 truncate" title="' . htmlspecialchars($video_url) . '">
                                                ' . htmlspecialchars($video_url) . '
                                            </p>
                                            
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 border-t border-slate-50">
                                                <span class="text-xs text-gray-400"><i class="far fa-calendar mr-1"></i> ' . $date_fr . '</span>
                                                
                                                <div class="flex flex-wrap gap-2 justify-start sm:justify-end">
                                                    <!-- BOUTON TOGGLE ACTIVER/DÉSACTIVER -->
                                                    <button onclick="toggleLiveStatus(' . $id . ')" 
                                                        class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border transition-all ' . $toggleClass . '" 
                                                        title="' . ($is_active ? "Désactiver ce live" : "Activer ce live") . '">
                                                        <i class="fas ' . $toggleIcon . '"></i> ' . $toggleText . '
                                                    </button>

                                                    <button onclick="editLive(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all border border-slate-100" title="Modifier">
                                                        <i class="fas fa-pen text-xs"></i>
                                                    </button>
                                                    <button onclick="deleteLive(' . $id . ')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all border border-slate-100" title="Supprimer">
                                                        <i class="fas fa-trash text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    ';
                                }
                            } else {
                                echo '<div class="col-span-2 text-center py-12 text-slate-500 bg-white/50 rounded-2xl border border-dashed border-slate-200">Aucun live configuré.</div>';
                            }
                        } catch (PDOException $e) {
                            echo '<div class="col-span-2 text-center py-4 text-red-500">Erreur: ' . $e->getMessage() . '</div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Script JS pour le Toggle Live -->
                    <script>
                        function toggleLiveStatus(id) {
                            let confirmMsg = "Êtes-vous sûr de vouloir changer le statut de ce live ?";
                            if(confirm(confirmMsg)) {
                                fetch('toggle_live.php?id=' + id)
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            location.reload(); 
                                        } else {
                                            alert("Erreur : " + data.message);
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        alert("Une erreur technique est survenue.");
                                    });
                            }
                        }
                    </script>

                <?php else: ?>
                    <div class="text-center py-20"><i class="fas fa-tools text-4xl text-slate-300 mb-4"></i><p class="text-slate-500">Le gestionnaire pour <strong><?php echo ucfirst($type); ?></strong> sera implémenté ici.</p></div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <!-- MODAL D'AJOUT DYNAMIQUE -->
    <div id="addModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl mx-4 overflow-hidden fade-in-up relative flex flex-col max-h-[90vh]">
            
            <!-- Header Modal -->
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-memfa-purple">
                        <i class="fas fa-newspaper" id="modalIcon"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900" id="modalTitle">Nouvelle Actualité</h3>
                        <p class="text-xs text-slate-500" id="modalSubtitle">Rédigez et illustrez votre article</p>
                    </div>
                </div>
                <button onclick="closeModal()" class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-slate-400 hover:text-red-500 hover:border-red-200 transition-all"><i class="fas fa-times"></i></button>
            </div>

            <!-- Body Modal (Scrollable) -->
            <div class="p-8 space-y-8 overflow-y-auto custom-scrollbar flex-1">
                
                <!-- Titre (Commun) -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 ml-1">Titre</label>
                    <div class="relative group">
                        <i class="fas fa-heading absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-memfa-purple transition-colors"></i>
                        <input type="text" id="itemTitle" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all text-lg font-medium" placeholder="Ex: Grande Convention Spirituelle 2026">
                    </div>
                </div>

                <!-- Champs Actualités -->
                <div id="newsFields" class="space-y-8">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Date de l'activité</label>
                        <div class="relative group">
                            <i class="fas fa-calendar-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-memfa-purple transition-colors"></i>
                            <input type="date" id="eventDate" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all text-lg font-medium text-slate-600">
                        </div>
                        <p class="text-xs text-gray-400 ml-1">Si vide, la date de publication sera utilisée par défaut.</p>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Contenu de l'article</label>
                        <div class="quill-wrapper bg-white rounded-xl border border-slate-200 overflow-hidden focus-within:border-memfa-purple focus-within:ring-4 focus-within:ring-purple-100 transition-all">
                            <div id="content-editor"></div>
                        </div>
                    </div>
                </div>

                <!-- Champs Livres/Audios -->
                <div id="bookFields" class="space-y-8 hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700 ml-1" id="authorLabel">Auteur</label>
                            <input type="text" id="bookAuthor" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all" placeholder="Nom de l'auteur">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700 ml-1" id="fileLabel">Fichier PDF (Obligatoire)</label>
                            <input type="file" id="bookPdf" accept=".pdf" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Description courte</label>
                        <textarea id="bookDesc" rows="3" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all" placeholder="Résumé..."></textarea>
                    </div>
                </div>

                <!-- Champs Lives -->
                <div id="liveFields" class="space-y-8 hidden">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">URL du Live (YouTube/Facebook)</label>
                        <div class="relative group">
                            <i class="fas fa-link absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-memfa-purple transition-colors"></i>
                            <input type="url" id="liveUrl" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all" placeholder="https://youtube.com/watch?v=...">
                        </div>
                        <p class="text-xs text-gray-400 ml-1">Collez l'URL complète de votre live YouTube ou Facebook</p>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1">Date de programmation (optionnel)</label>
                        <div class="relative group">
                            <i class="fas fa-calendar absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-memfa-purple transition-colors"></i>
                            <input type="datetime-local" id="liveScheduled" class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100 transition-all">
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-purple-50 rounded-xl">
                        <input type="checkbox" id="liveActive" class="w-5 h-5 text-memfa-purple rounded focus:ring-memfa-purple">
                        <label for="liveActive" class="text-sm font-bold text-slate-700 cursor-pointer">
                            Activer ce live immédiatement (désactivera les autres)
                        </label>
                    </div>
                </div>

                <!-- Image de couverture (Commun) -->
                <div class="space-y-3" id="coverSection">
                    <label class="block text-sm font-bold text-slate-700 ml-1" id="coverLabel">Image de couverture</label>
                    <div class="drop-zone rounded-2xl p-6 text-center cursor-pointer relative group border-2 border-dashed border-slate-300 hover:border-memfa-purple hover:bg-purple-50/30 transition-all" id="dropZone">
                        <input type="file" id="imageInput" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImages(this)">
                        <div id="uploadPlaceholder" class="transition-all duration-300 pointer-events-none">
                            <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center text-memfa-purple text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">
                                <i class="fas fa-images"></i>
                            </div>
                            <p class="text-slate-700 font-medium text-sm">Cliquez ou glissez une image ici</p>
                        </div>
                    </div>
                    <div id="imagePreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 hidden"></div>
                </div>

            </div>

            <!-- Footer Modal -->
            <div class="p-4 sm:p-6 border-t border-gray-100 bg-gray-50 flex flex-col-reverse sm:flex-row justify-end gap-3 shrink-0">
                <button onclick="closeModal()" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-600 font-bold hover:bg-white hover:border-slate-400 transition-all">Annuler</button>
                <button onclick="submitItem()" class="px-8 py-3 rounded-xl bg-gradient-to-r from-memfa-purple to-purple-800 text-white font-bold shadow-lg shadow-purple-500/30 hover:shadow-purple-500/50 hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Publier
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        var quill = null;
        function initializeEditor() {
            const editorContainer = document.getElementById('content-editor');
            if (typeof Quill !== 'undefined' && editorContainer) {
                quill = new Quill('#content-editor', {
                    theme: 'snow',
                    modules: {
                        toolbar: [[{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['clean']]
                    },
                    placeholder: 'Rédigez votre message inspirant ici...'
                });
            } else if (editorContainer) {
                const textarea = document.createElement('textarea');
                textarea.id = 'content-textarea';
                textarea.className = 'w-full min-h-[180px] p-4 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none focus:border-memfa-purple focus:ring-4 focus:ring-purple-100';
                textarea.placeholder = 'Rédigez votre message inspirant ici...';
                textarea.style.minHeight = '220px';
                editorContainer.parentNode.replaceChild(textarea, editorContainer);
            }
        }

        var currentPageType = new URLSearchParams(window.location.search).get('type') || 'news';
        let selectedFiles = [];
        let isEditMode = false;
        let currentEditId = null;
        let currentEditType = 'news';

        initializeEditor();

        function previewImages(input) {
            const grid = document.getElementById('imagePreviewGrid');
            const placeholder = document.getElementById('uploadPlaceholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    grid.innerHTML = `<div class="relative group aspect-square rounded-xl overflow-hidden shadow-md border border-gray-100"><img src="${e.target.result}" class="w-full h-full object-cover"></div>`;
                    grid.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openModal() {
            const modal = document.getElementById('addModal');
            const newsFields = document.getElementById('newsFields');
            const bookFields = document.getElementById('bookFields');
            const liveFields = document.getElementById('liveFields');
            const modalTitle = document.getElementById('modalTitle');
            const modalIcon = document.getElementById('modalIcon');
            const modalSubtitle = document.getElementById('modalSubtitle');
            const coverLabel = document.getElementById('coverLabel');
            const coverSection = document.getElementById('coverSection');
            const authorLabel = document.getElementById('authorLabel');
            const fileLabel = document.getElementById('fileLabel');

            modal.classList.remove('hidden');
            setTimeout(() => modal.classList.remove('opacity-0'), 10);

            if (currentPageType === 'books') {
                newsFields.classList.add('hidden');
                bookFields.classList.remove('hidden');
                if(liveFields) liveFields.classList.add('hidden');
                modalTitle.innerText = "Nouveau Livre";
                modalIcon.className = "fas fa-book";
                modalSubtitle.innerText = "Ajoutez un livre à la bibliothèque";
                coverLabel.innerText = "Couverture du livre (Optionnel)";
                authorLabel.innerText = "Auteur";
                fileLabel.innerText = "Fichier PDF (Obligatoire)";
                document.getElementById('bookPdf').accept = ".pdf";
                coverSection.style.display = 'block';
            } else if (currentPageType === 'audios') {
                newsFields.classList.add('hidden');
                bookFields.classList.remove('hidden');
                if(liveFields) liveFields.classList.add('hidden');
                modalTitle.innerText = "Nouvel Audio";
                modalIcon.className = "fas fa-music";
                modalSubtitle.innerText = "Ajoutez un podcast ou enseignement audio";
                authorLabel.innerText = "Intervenant";
                fileLabel.innerText = "Fichier Audio (Obligatoire)";
                document.getElementById('bookPdf').accept = "audio/*";
                coverSection.style.display = 'none';
            } else if (currentPageType === 'live') {
                newsFields.classList.add('hidden');
                bookFields.classList.add('hidden');
                if(liveFields) liveFields.classList.remove('hidden');
                modalTitle.innerText = "Nouveau Live";
                modalIcon.className = "fas fa-video";
                modalSubtitle.innerText = "Configurez un direct YouTube/Facebook";
                coverSection.style.display = 'none';
            } else {
                newsFields.classList.remove('hidden');
                bookFields.classList.add('hidden');
                if(liveFields) liveFields.classList.add('hidden');
                modalTitle.innerText = "Nouvelle Actualité";
                modalIcon.className = "fas fa-newspaper";
                modalSubtitle.innerText = "Rédigez et illustrez votre article";
                coverLabel.innerText = "Image de couverture";
                coverSection.style.display = 'block';
                document.getElementById('eventDate').valueAsDate = new Date();
            }
        }

        function closeModal() {
            const modal = document.getElementById('addModal');
            modal.classList.add('opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
            
            document.getElementById('itemTitle').value = '';
            document.getElementById('bookAuthor').value = '';
            document.getElementById('bookDesc').value = '';
            document.getElementById('bookPdf').value = '';
            document.getElementById('imageInput').value = '';
            document.getElementById('imagePreviewGrid').innerHTML = '';
            document.getElementById('imagePreviewGrid').classList.add('hidden');
            document.getElementById('uploadPlaceholder').classList.remove('hidden');
            if(quill) quill.setContents([]);
            
            isEditMode = false;
            currentEditId = null;
            currentEditType = 'news';
        }

        function submitItem() {
            const title = document.getElementById('itemTitle').value;
            const formData = new FormData();
            formData.append('titre', title);

            if (currentPageType === 'books') {
                if(!title) { alert("Le titre est obligatoire"); return; }
                
                formData.append('auteur', document.getElementById('bookAuthor').value);
                formData.append('description', document.getElementById('bookDesc').value);
                
                const pdfFile = document.getElementById('bookPdf').files[0];
                if (!pdfFile) { alert("Le fichier PDF est obligatoire pour un livre."); return; }
                formData.append('pdf_file', pdfFile);

                const coverFile = document.getElementById('imageInput').files[0];
                if (coverFile) formData.append('cover_image', coverFile);

                const url = isEditMode && currentEditId ? 'update_livre.php' : 'save_livre.php';
                if (isEditMode && currentEditId) formData.append('id', currentEditId);

                fetch(url, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert("Erreur : " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Une erreur technique est survenue.");
                });

            } else if (currentPageType === 'audios') {
                if(!title) { alert("Le titre est obligatoire"); return; }
                
                formData.append('speaker', document.getElementById('bookAuthor').value);
                formData.append('description', document.getElementById('bookDesc').value);
                
                const audioFile = document.getElementById('bookPdf').files[0];
                if (!audioFile) { alert("Le fichier audio est obligatoire."); return; }
                formData.append('audio_file', audioFile);
                
                const url = isEditMode && currentEditId ? 'update_audio.php' : 'save_audio.php';
                if (isEditMode && currentEditId) formData.append('id', currentEditId);
                
                fetch(url, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert("Erreur : " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Une erreur technique est survenue.");
                });

            } else if (currentPageType === 'live') {
                const videoUrl = document.getElementById('liveUrl').value;
                const isActive = document.getElementById('liveActive').checked ? 1 : 0;
                const scheduled = document.getElementById('liveScheduled').value;
                
                if(!title || !videoUrl) { 
                    alert("Le titre et l'URL vidéo sont obligatoires"); 
                    return; 
                }
                
                formData.append('video_url', videoUrl);
                formData.append('is_active', isActive);
                formData.append('scheduled_for', scheduled);
                
                const url = isEditMode && currentEditId ? 'update_live.php' : 'save_live.php';
                if (isEditMode && currentEditId) formData.append('id', currentEditId);
                
                fetch(url, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert("Erreur : " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Une erreur technique est survenue.");
                });

            } else {
                // Actualités
                const content = quill.root.innerHTML;
                const eventDate = document.getElementById('eventDate').value;
                
                if(!title || !content) { alert("Veuillez remplir le titre et le contenu !"); return; }
                
                formData.append('contenu', content);
                formData.append('date_evenement', eventDate);
                
                let url = 'save_actualite.php';
                if (isEditMode) {
                    url = 'update_actualite.php';
                    formData.append('id', currentEditId);
                }
                
                const coverFile = document.getElementById('imageInput').files[0];
                if (coverFile) formData.append('cover_image', coverFile);

                fetch(url, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert("Erreur : " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Une erreur technique est survenue.");
                });
            }
        }

        // --- FONCTIONS POUR LES ACTUALITÉS ---
        function editActualite(id) {
            currentEditType = 'news';
            isEditMode = true;
            currentEditId = id;
            document.querySelector('#addModal h3').innerText = "Modifier l'Actualité";
            document.querySelector('#addModal button[onclick="submitItem()"]').innerHTML = '<i class="fas fa-save"></i> Enregistrer';
            openModal();
            fetch(`get_actualite.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('itemTitle').value = data.data.titre;
                        if (quill) {
                            quill.setContents([]);
                            quill.clipboard.dangerouslyPasteHTML(data.data.contenu || '');
                        }
                        if(data.data.date_evenement) {
                            document.getElementById('eventDate').value = data.data.date_evenement.split(' ')[0];
                        }
                    } else {
                        alert("Erreur: " + data.message);
                        closeModal();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Impossible de charger l'article.");
                    closeModal();
                });
        }

        function deleteActualite(id) {
            if(confirm("Supprimer cette actualité ?")) {
                window.location.href = 'delete_actualite.php?id=' + id;
            }
        }

        // --- FONCTIONS POUR LES LIVRES ---
        function editLivre(id) {
            currentEditType = 'books';
            isEditMode = true;
            currentEditId = id;
            document.querySelector('#addModal h3').innerText = "Modifier le Livre";
            document.querySelector('#addModal button[onclick="submitItem()"]').innerHTML = '<i class="fas fa-save"></i> Enregistrer';
            openModal();
            fetch(`get_livre.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const livre = data.data;
                        document.getElementById('itemTitle').value = livre.titre;
                        document.getElementById('bookAuthor').value = livre.auteur || '';
                        document.getElementById('bookDesc').value = livre.description || '';
                        if (livre.cover_image) {
                            const grid = document.getElementById('imagePreviewGrid');
                            const placeholder = document.getElementById('uploadPlaceholder');
                            grid.innerHTML = `<div class="relative group aspect-square rounded-xl overflow-hidden shadow-md border border-gray-100"><img src="../public/${livre.cover_image}" class="w-full h-full object-cover"></div>`;
                            grid.classList.remove('hidden');
                            placeholder.classList.add('hidden');
                        }
                    } else {
                        alert("Erreur: " + data.message);
                        closeModal();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Impossible de charger le livre.");
                    closeModal();
                });
        }

        function deleteLivre(id) {
            if(confirm("Supprimer ce livre ? Cette action est irréversible.")) {
                fetch(`delete_livre.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert("Erreur: " + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Une erreur technique est survenue.");
                    });
            }
        }

        // --- FONCTIONS POUR LES AUDIOS ---
        function editAudio(id) {
            currentEditType = 'audios';
            isEditMode = true;
            currentEditId = id;
            document.querySelector('#addModal h3').innerText = "Modifier l'Audio";
            document.querySelector('#addModal button[onclick="submitItem()"]').innerHTML = '<i class="fas fa-save"></i> Enregistrer';
            openModal();
            fetch(`get_audio.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const audio = data.data;
                        document.getElementById('itemTitle').value = audio.titre;
                        document.getElementById('bookAuthor').value = audio.speaker || '';
                        document.getElementById('bookDesc').value = audio.description || '';
                    } else {
                        alert("Erreur: " + data.message);
                        closeModal();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Impossible de charger l'audio.");
                    closeModal();
                });
        }

        function deleteAudio(id) {
            if(confirm("Supprimer cet audio ? Cette action est irréversible.")) {
                fetch(`delete_audio.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert("Erreur: " + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Une erreur technique est survenue.");
                    });
            }
        }

        // --- FONCTIONS POUR LES LIVES ---
        function editLive(id) {
            currentEditType = 'live';
            isEditMode = true;
            currentEditId = id;
            document.querySelector('#addModal h3').innerText = "Modifier le Live";
            document.querySelector('#addModal button[onclick="submitItem()"]').innerHTML = '<i class="fas fa-save"></i> Enregistrer';
            openModal();
            fetch(`get_live.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const live = data.data;
                        document.getElementById('itemTitle').value = live.titre;
                        document.getElementById('liveUrl').value = live.video_url;
                        document.getElementById('liveScheduled').value = live.scheduled_for || '';
                        document.getElementById('liveActive').checked = live.is_active == 1;
                    } else {
                        alert("Erreur: " + data.message);
                        closeModal();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Impossible de charger le live.");
                    closeModal();
                });
        }

        function deleteLive(id) {
            if(confirm("Supprimer ce live ? Cette action est irréversible.")) {
                fetch(`delete_live.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert("Erreur: " + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Une erreur technique est survenue.");
                    });
            }
        }

        // --- DRAG & DROP ---
        const dropZone = document.getElementById('dropZone');
        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-memfa-purple', 'bg-purple-50'); });
        dropZone.addEventListener('dragleave', () => { dropZone.classList.remove('border-memfa-purple', 'bg-purple-50'); });
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-memfa-purple', 'bg-purple-50');
            document.getElementById('imageInput').files = e.dataTransfer.files;
            previewImages(document.getElementById('imageInput'));
        });
    </script>
</body>
</html>