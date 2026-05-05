<?php
// admin/includes/sidebar.php

// On s'assure que la session est démarrée (au cas où ce fichier est appelé directement par erreur)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détection de la page actuelle pour mettre en surbrillance le bon lien
$current_page = basename($_SERVER['PHP_SELF']);
$current_type = isset($_GET['type']) ? $_GET['type'] : '';

// Fonction helper pour vérifier si un lien doit être actif
function isActive($page, $type = null) {
    global $current_page, $current_type;
    
    // Si on vérifie une page simple (ex: dashboard.php)
    if ($type === null) {
        return ($current_page === $page) ? 'active' : '';
    }
    
    // Si on vérifie une page avec paramètre type (ex: media-manager.php?type=news)
    return ($current_page === $page && $current_type === $type) ? 'active' : '';
}
?>

<!-- SIDEBAR FLOTTANTE -->
<aside class="w-72 sidebar-glass flex flex-col justify-between hidden md:flex z-20 relative shadow-xl m-4 rounded-3xl">
    <div>
        <!-- Logo Area -->
        <div class="h-24 flex items-center px-8 border-b border-white/40">
            <img src="../assets/logo.png" alt="MEMFA Logo" class="h-14 w-auto object-contain mr-4">
            <div>
                <h1 class="font-bold text-xl tracking-tight text-slate-900">MEMFA</h1>
                <p class="text-[10px] text-slate-500 font-semibold uppercase tracking-widest">Admin Panel</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-8 px-4 space-y-1">
            <div class="px-4 mb-2 text-xs font-bold text-slate-400 uppercase tracking-wider">Principal</div>
            
            <a href="dashboard.php" class="nav-item <?php echo isActive('dashboard.php'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-home w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                Tableau de Bord
            </a>
            
            <div class="px-4 mt-6 mb-2 text-xs font-bold text-slate-400 uppercase tracking-wider">Gestion Contenu</div>
            
            <a href="media-manager.php?type=news" class="nav-item <?php echo isActive('media-manager.php', 'news'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-newspaper w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                Actualités
            </a>
            <a href="media-manager.php?type=books" class="nav-item <?php echo isActive('media-manager.php', 'books'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-book w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                Bibliothèque
            </a>
            <a href="media-manager.php?type=audios" class="nav-item <?php echo isActive('media-manager.php', 'audios'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-microphone-alt w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                Audios
            </a>
            <a href="media-manager.php?type=live" class="nav-item <?php echo isActive('media-manager.php', 'live'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-video w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                Direct Live
            </a>

            <div class="px-4 mt-6 mb-2 text-xs font-bold text-slate-400 uppercase tracking-wider">Communication</div>
            
            <a href="messages.php" class="nav-item <?php echo isActive('messages.php'); ?> flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-xl transition-all duration-200 group">
                <i class="fas fa-envelope w-6 text-center mr-3 text-slate-400 group-hover:text-memfa-purple transition-colors"></i>
                <span>Messages</span>
                <span id="sidebarBadge" class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full hidden">0</span>
            </a>
        </nav>
    </div>

    <!-- User Profile Bottom -->
    <div class="p-4 border-t border-white/40">
        <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/50 transition-colors cursor-pointer group">
            <img src="https://ui-avatars.com/api/?name=<?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'A'); ?>&background=6B21A8&color=fff" alt="User" class="w-10 h-10 rounded-full shadow-md">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-slate-900 truncate"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></p>
                <p class="text-xs text-slate-500 truncate">Agent Communication</p>
            </div>
            <a href="logout.php" class="text-slate-400 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>

<script>
function updateBadge() {
    fetch('get_messages.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const unread = data.data.filter(m => m.is_read == 0).length;
                const badge = document.getElementById('sidebarBadge');
                if (unread > 0) {
                    badge.textContent = unread;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
        })
        .catch(console.error);
}
updateBadge();
setInterval(updateBadge, 30000);
</script>