<?php
// admin/messages.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

$pageTitle = 'Gestion des Messages';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - MEMFA Admin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
<body class="font-sans text-slate-800 antialiased h-screen flex overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative p-4">
        <header class="h-20 glass-panel rounded-3xl border-b-0 flex items-center justify-between px-8 sticky top-0 z-10 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Gestion des Messages</h2>
                <p class="text-sm text-slate-500">Consultez et répondez aux messages reçus.</p>
            </div>
            <div class="flex items-center gap-4">
                <span id="unreadCount" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full hidden">0 nouveau</span>
                <button onclick="loadMessages()" class="text-slate-500 hover:text-memfa-purple transition-colors">
                    <i class="fas fa-sync-alt text-xl"></i>
                </button>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-2 scroll-smooth">
            <div class="glass-panel rounded-3xl shadow-soft p-8 fade-in-up">
                <div id="messagesList" class="space-y-4">
                    <div class="text-center py-12 text-slate-500">
                        <i class="fas fa-spinner fa-spin text-3xl mb-4"></i>
                        <p>Chargement des messages...</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal pour lire un message -->
    <div id="messageModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-3xl mx-4 overflow-hidden fade-in-up relative max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Détails du message</h3>
                    <p class="text-xs text-slate-500" id="modalDate"></p>
                </div>
                <button onclick="closeModal()" class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-slate-400 hover:text-red-500 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-8 overflow-y-auto flex-1">
                <div class="space-y-6">
                    <!-- Infos expéditeur -->
                    <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
                        <div class="w-12 h-12 bg-memfa-purple/10 rounded-full flex items-center justify-center text-memfa-purple text-xl font-bold" id="modalAvatar">?</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-lg" id="modalNom"></h4>
                            <p class="text-sm text-slate-500" id="modalEmail"></p>
                            <p class="text-sm text-slate-500" id="modalTel"></p>
                        </div>
                    </div>
                    
                    <!-- Message reçu -->
                    <div>
                        <h5 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-2">Message reçu</h5>
                        <p class="text-slate-600 leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-xl" id="modalMessage"></p>
                    </div>
                    
                    <!-- Réponse existante -->
                    <div id="existingResponse" class="hidden">
                        <h5 class="text-sm font-bold text-green-700 uppercase tracking-wider mb-2">
                            <i class="fas fa-check-circle mr-1"></i> Réponse envoyée
                        </h5>
                        <p class="text-slate-600 leading-relaxed whitespace-pre-wrap bg-green-50 p-4 rounded-xl border border-green-200" id="modalReponse"></p>
                        <p class="text-xs text-slate-400 mt-2" id="modalReponduLe"></p>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-between gap-3">
                <button onclick="replyViaMail()" id="btnReply" class="flex-1 bg-memfa-purple hover:bg-purple-800 text-white px-6 py-3 rounded-xl font-bold transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-reply"></i> Répondre par email
                </button>
                <button onclick="closeModal()" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-600 font-bold hover:bg-white transition-all">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        let messages = [];
        let currentMessageId = null;
        let currentMessageEmail = '';
        let currentMessageNom = '';

        function loadMessages() {
            fetch('get_messages.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        messages = data.data;
                        renderMessages();
                    } else {
                        document.getElementById('messagesList').innerHTML = `
                            <div class="text-center py-12 text-red-500">
                                <p>${data.message}</p>
                            </div>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('messagesList').innerHTML = `
                        <div class="text-center py-12 text-red-500">
                            <p>Erreur lors du chargement des messages.</p>
                        </div>`;
                });
        }

        function renderMessages() {
            const container = document.getElementById('messagesList');
            const unreadCount = messages.filter(m => m.is_read == 0).length;
            
            const countBadge = document.getElementById('unreadCount');
            if (unreadCount > 0) {
                countBadge.textContent = `${unreadCount} nouveau${unreadCount > 1 ? 'x' : ''}`;
                countBadge.classList.remove('hidden');
            } else {
                countBadge.classList.add('hidden');
            }

            if (messages.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12 text-slate-500">
                        <i class="fas fa-inbox text-4xl mb-4 text-slate-300"></i>
                        <p>Aucun message reçu pour le moment.</p>
                    </div>`;
                return;
            }

            container.innerHTML = messages.map(msg => `
                <div class="bg-white rounded-2xl p-6 border border-slate-100 hover:shadow-lg transition-all ${msg.is_read == 0 ? 'border-l-4 border-l-memfa-purple bg-purple-50/30' : ''} ${msg.reponse ? 'border-r-4 border-r-green-400' : ''}">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-memfa-purple/10 rounded-full flex items-center justify-center text-memfa-purple text-lg font-bold">
                                ${msg.nom.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 ${msg.is_read == 0 ? 'text-memfa-purple' : ''}">${msg.nom}</h4>
                                <p class="text-sm text-slate-500">${msg.email}</p>
                                ${msg.telephone ? `<p class="text-sm text-slate-500"><i class="fas fa-phone text-xs mr-1"></i>${msg.telephone}</p>` : ''}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-400 block mb-2">${formatDate(msg.created_at)}</span>
                            ${msg.is_read == 0 ? '<span class="inline-block w-2 h-2 bg-memfa-purple rounded-full"></span>' : ''}
                            ${msg.reponse ? '<span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-bold"><i class="fas fa-check mr-1"></i>Répondu</span>' : ''}
                        </div>
                    </div>
                    
                    <p class="text-slate-600 text-sm line-clamp-2 mb-4 pl-16">${msg.message}</p>
                    
                    <div class="flex items-center gap-3 pl-16">
                        <button onclick="viewMessage(${msg.id})" class="px-4 py-2 bg-memfa-purple text-white text-sm rounded-lg hover:bg-purple-800 transition-all flex items-center gap-2">
                            <i class="fas fa-eye"></i> ${msg.reponse ? 'Voir' : 'Lire'}
                        </button>
                        <button onclick="deleteMessage(${msg.id})" class="px-4 py-2 bg-red-50 text-red-600 text-sm rounded-lg hover:bg-red-100 transition-all flex items-center gap-2">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function viewMessage(id) {
            const msg = messages.find(m => m.id == id);
            if (!msg) return;

            currentMessageId = id;
            currentMessageEmail = msg.email;
            currentMessageNom = msg.nom;
            
            document.getElementById('modalNom').textContent = msg.nom;
            document.getElementById('modalEmail').textContent = msg.email;
            document.getElementById('modalTel').textContent = msg.telephone || 'Non renseigné';
            document.getElementById('modalMessage').textContent = msg.message;
            document.getElementById('modalDate').textContent = formatDate(msg.created_at);
            document.getElementById('modalAvatar').textContent = msg.nom.charAt(0).toUpperCase();
            
            // Gérer la réponse existante
            const existingResponseDiv = document.getElementById('existingResponse');
            const btnReply = document.getElementById('btnReply');
            
            if (msg.reponse) {
                document.getElementById('modalReponse').textContent = msg.reponse;
                document.getElementById('modalReponduLe').textContent = `Répondu le ${formatDate(msg.repondu_le)} par ${msg.repondu_par || 'Admin'}`;
                existingResponseDiv.classList.remove('hidden');
                btnReply.innerHTML = '<i class="fas fa-reply"></i> Répondre à nouveau';
            } else {
                existingResponseDiv.classList.add('hidden');
                btnReply.innerHTML = '<i class="fas fa-reply"></i> Répondre par email';
            }

            document.getElementById('messageModal').classList.remove('hidden');
            setTimeout(() => document.getElementById('messageModal').classList.remove('opacity-0'), 10);

            // Marquer comme lu
            if (msg.is_read == 0) {
                fetch('mark_as_read.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(() => {
                    msg.is_read = 1;
                    renderMessages();
                });
            }
        }

        function replyViaMail() {
            if (!currentMessageEmail) {
                alert('Email non disponible');
                return;
            }
            
            const subject = encodeURIComponent(`Réponse à votre message - MEMFA`);
            const body = encodeURIComponent(
                `Bonjour ${currentMessageNom},\n\n` +
                `Nous vous remercions pour votre message.\n\n` +
                `Cordialement,\n` +
                `L'équipe MEMFA\n` +
                `Mission Évangélique Maranatha Foi et Action`
            );
            
            // Ouvre le client mail par défaut
            window.location.href = `mailto:${currentMessageEmail}?subject=${subject}&body=${body}`;
            
            // Marquer comme répondu après un délai (quand l'admin ferme son client mail)
            setTimeout(() => {
                markAsReplied(currentMessageId);
            }, 3000);
        }

        function markAsReplied(id) {
            fetch('mark_as_replied.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            }).then(() => {
                loadMessages();
            });
        }

        function closeModal() {
            const modal = document.getElementById('messageModal');
            modal.classList.add('opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
            currentMessageId = null;
            currentMessageEmail = '';
            currentMessageNom = '';
        }

        function deleteMessage(id) {
            if (!confirm('Supprimer ce message définitivement ?')) return;
            
            fetch(`delete_message.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        messages = messages.filter(m => m.id != id);
                        renderMessages();
                    } else {
                        alert('Erreur : ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Une erreur est survenue.');
                });
        }

        function formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        loadMessages();
        setInterval(loadMessages, 30000);
    </script>
</body>
</html>