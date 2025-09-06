<?php
// Badge d'affichage du nom connecté avec bouton déconnexion
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Traitement de la déconnexion via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['badge_logout'])) {
    // Nettoyage de la session
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    // Redirection vers la page d'accueil après déconnexion
    header('Location: ' . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/Boutique/index.php'));
    exit();
}

// Determiner l'affichage si nom ou admin present
$isAdmin = isset($_SESSION['admin']);
$displayRaw = null;
if (isset($_SESSION['nom']) && trim($_SESSION['nom']) !== '') {
    $displayRaw = $_SESSION['nom'];
} elseif ($isAdmin) {
    $displayRaw = $_SESSION['admin']; // généralement email de l'admin
}

if ($displayRaw) {
    $safeName = htmlspecialchars($displayRaw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<div class="user-badge' . ($isAdmin ? ' user-badge-admin' : '') . '" id="user-badge">';
    echo '<i class="fa fa-user" aria-hidden="true"></i>';
    echo '<span class="user-name">' . $safeName . '</span>';
    echo '<div class="user-actions">';

    // Si admin connecté, afficher lien vers le panneau admin
    if ($isAdmin) {
        // bouton lien vers admin.php
        echo '<a href="' . dirname($_SERVER['SCRIPT_NAME']) . '/admin.php" style="margin-right:8px;">';
        echo '<button type="button">Panneau Admin</button>';
        echo '</a>';
    }

    echo '<form method="post" style="display:inline-block;">';
    echo '<button type="submit" name="badge_logout">Déconnexion</button>';
    echo '</form>';
    echo '</div>';
    echo '</div>';

    // Script pour éviter doublons: si le même nom texte existe déjà sur la page, cacher le badge
    echo "<script>(function(){
        try{
            var name = " . json_encode($safeName) . ";
            var matches = Array.from(document.querySelectorAll('body *')).filter(function(el){
                if (el.id === 'user-badge') return false;
                if (el.children.length > 0) return false;
                return el.textContent && el.textContent.trim() === name;
            });
            if (matches.length > 0){
                var b = document.getElementById('user-badge'); if(b) b.classList.add('hidden');
            }
        }catch(e){/* ignore */}
    })();</script>";
}
?>
