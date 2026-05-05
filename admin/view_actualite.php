<?php
// admin/view_actualite.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$actualite = null;

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("SELECT * FROM actualites WHERE id = ?");
    $stmt->execute([$id]);
    $actualite = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

if (!$actualite) {
    die("Article non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aperçu : <?php echo htmlspecialchars($actualite['titre']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F1F5F9; }
        .prose h1, .prose h2, .prose h3 { color: #1e293b; margin-top: 1.5em; margin-bottom: 0.5em; font-weight: 700; }
        .prose p { margin-bottom: 1.2em; line-height: 1.8; color: #475569; }
        .prose ul { list-style-type: disc; padding-left: 1.5em; margin-bottom: 1.2em; }
        .prose em { font-style: italic; color: #6B21A8; }
    </style>
</head>
<body class="py-12 px-4">

    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden">
        
        <!-- Header Image -->
        <?php if ($actualite['image_url']): ?>
            <div class="w-full h-80 bg-gray-200">
                <img src="../public/<?php echo htmlspecialchars($actualite['image_url']); ?>" alt="Cover" class="w-full h-full object-cover">
            </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="p-8 md:p-12">
            <div class="flex items-center justify-between mb-6">
                <span class="bg-purple-100 text-purple-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Actualité Officielle</span>
                <span class="text-slate-400 text-sm"><?php echo date("d F Y", strtotime($actualite['date_publication'])); ?></span>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-8 leading-tight">
                <?php echo htmlspecialchars($actualite['titre']); ?>
            </h1>

            <!-- Zone de contenu HTML (Prose) -->
            <div class="prose prose-lg max-w-none text-slate-600">
                <?php echo $actualite['contenu']; ?>
            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-between items-center">
                <a href="media-manager.php?type=news" class="text-slate-500 hover:text-memfa-purple font-medium flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
                <button onclick="window.print()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                    <i class="fas fa-print mr-2"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

</body>
</html>