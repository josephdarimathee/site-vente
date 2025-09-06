<?php
session_start();
include("php/config.php");

// Suppression d'un utilisateur
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM users WHERE Id=$id");
    header("Location: admin.php");
    exit();
}

// Récupération des utilisateurs
$result = mysqli_query($con, "SELECT * FROM users");

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration - Liste des utilisateurs</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/lib/aos-master/dist/aos.css">
    <script src="assets/lib/tailwindcss.min.js"></script>
    
</head>

<body class="admin-page" style="background: #f4f8fb;">
    <?php include_once __DIR__ . '/includes/user_badge.php'; ?>
    <?php
    include("php/config.php");
    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($con, $_POST['login_email']);
        $password = mysqli_real_escape_string($con, $_POST['login_password']);
        $result = mysqli_query($con, "SELECT * FROM admin WHERE Email='$email' AND Password='$password'");
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            session_start();
            $_SESSION['valide'] = $row['Email'];
            $_SESSION['nom'] = $row['Nom'];
            $_SESSION['id'] = $row['Id'];
            $_SESSION['password'] = $row['Password'];
            header('Location: panier.php');
            exit();
        } else {
            $login_error = "Adresse mail ou mot de passe incorrect.";
        }
    }

    if (isset($_POST['register'])) {
        $nom = mysqli_real_escape_string($con, $_POST['register_nom']);
        $email = mysqli_real_escape_string($con, $_POST['register_email']);
        $password = mysqli_real_escape_string($con, $_POST['register_password']);
        $check = mysqli_query($con, "SELECT * FROM admin WHERE Email='$email'");
        if (mysqli_fetch_assoc($check)) {
            $register_error = "Adresse mail déjà utilisée.";
        }
    }
    ?>
    <?php
    if (isset($_POST['logout'])) {
        session_start();
        session_unset();
        session_destroy();
        header('Location: compte.php');
        exit();
    }
    ?>
    <nav
        class="z-10 transition-all bg-black/0 text-white fixed top-0 left-0 w-full p-3 flex justify-between items-center shadow px-10">
        <div class=" flex gap-2 items-center ">

            <!-- <i class="fa fa-shopping-basket text-4xl" aria-hidden="true"></i> -->
            <h1 class=" text-3xl font-black"> <sup class=" text-[#03CCFF]">.</sup> urban<span
                    class=" text-[#03CCFF]">Style.</span></h1>
        </div>
        <ul class=" flex gap-5 items-center">
            <li><a class=" hover:text-[#03CCFF]  hover;text-bold transition-all" href="index.php">Accueil</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="produits.php">Produits</a></li>
            <li><a class=" hover:text-[#03CCFF] text-[#03CCFF] hover;text-bold transition-all" href="panier.php">Panier</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="commande.php">Commande</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="apropos.php">A propos</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="contact.php">Contact</a></li>
            <?php
            
            if (isset($_SESSION['valide']) && isset($_SESSION['nom'])) {
            ?>
                <li class="relative group flex items-center gap-2">
                    <button style="display:flex;align-items:center;gap:8px;background:transparent;border:none;cursor:pointer;" class="user-menu-btn">
                        <i class="fa fa-user-circle text-2xl text-[#03CCFF]"></i>
                        <span class="font-bold text-white"><?php echo htmlspecialchars($_SESSION['nom']); ?></span>
                        <i class="fa fa-caret-down text-white"></i>
                    </button>
                    <div class="user-menu absolute right-0 mt-2 min-w-[220px] bg-white rounded-lg shadow-lg border border-[#03CCFF] z-50 hidden group-hover:block" style="padding:18px 20px;">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fa fa-user text-[#03CCFF]"></i>
                            <span class="font-bold text-black"><?php echo htmlspecialchars($_SESSION['nom']); ?></span>
                        </div>
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fa fa-envelope text-[#03CCFF]"></i>
                            <span class="text-black text-sm"><?php echo htmlspecialchars($_SESSION['valide']); ?></span>
                        </div>
                        <form method="post" action="">
                            <button type="submit" name="logout" class="w-full mt-3 p-2 rounded bg-[#d32f2f] text-white font-bold hover:bg-[#a00]">Se déconnecter</button>
                        </form>
                    </div>
                </li>
            <?php
            } else {
            ?>
                <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="compte.php"><button class=" text-white bg-[#0033FF]  p-2 rounded-full px-10">Connexion</button></a></li>
            <?php
            }
            ?>
        </ul>
    </nav>
    <!-- badge déjà inclus plus haut, suppression du doublon -->
    <?php
    // Affichage du nom de l'administrateur connecté
    if (isset($_SESSION['admin'])) {
        echo '<header class="admin-header" style="background:#0033FF;color:#fff;padding:30px 0 20px 0;text-align:center;box-shadow:0 2px 12px #0033FF22;margin-bottom:30px;">';
        echo '<h2 style="font-size:2.2rem;font-weight:800;letter-spacing:1px;margin-bottom:10px;">Bienvenue Administrateur</h2>';
        echo '<div style="font-size:1.2rem;font-weight:500;">' . htmlspecialchars($_SESSION['admin']) . '</div>';
        echo '</header>';
    }
    ?>
    <h1 class="admin-section-title">Liste des utilisateurs</h1>
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['Id']; ?></td>
                <td><?php echo htmlspecialchars($row['Nom']); ?></td>
                <td><?php echo htmlspecialchars($row['Email']); ?></td>
                <td>
                    <a href="edit_user.php?id=<?php echo $row['Id']; ?>" class="btn btn-edit">Modifier</a>
                    <a href="admin.php?delete=<?php echo $row['Id']; ?>" class="btn btn-delete" onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h2 class="admin-section-title" style="margin-top:50px;">Commentaires reçus via le formulaire de contact</h2>
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <?php
        // Affichage des commentaires
        $resCom = mysqli_query($con, "SELECT * FROM commentaire");
        while ($com = mysqli_fetch_assoc($resCom)) {
            echo '<tr>';
            echo '<td>' . $com['Id'] . '</td>';
            echo '<td>' . htmlspecialchars($com['Nom']) . '</td>';
            echo '<td>' . htmlspecialchars($com['Email']) . '</td>';
            echo '<td>' . nl2br(htmlspecialchars($com['Message_text'])) . '</td>';
           
            echo '</tr>';
        }
        ?>
    </table>
</body>

</html>