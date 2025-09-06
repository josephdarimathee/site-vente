<?php
session_start();
include("php/config.php");

// Restriction d'accès : page réservée aux administrateurs
// Si la session admin existe, on laisse l'accès.
// Sinon : si un utilisateur normal est connecté, on le renvoie vers l'accueil;
// si personne n'est connecté, on redirige vers la page de connexion.
if (!isset($_SESSION['admin'])) {
    if (isset($_SESSION['valide'])) {
        // utilisateur connecté mais pas admin -> interdit
        header('Location: index.php');
        exit();
    } else {
        // non connecté -> invitation à se connecter
        header('Location: compte.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin en ligne</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/lib/aos-master/dist/aos.css">
    <script src="assets/lib/tailwindcss.min.js"></script>
</head>

<body>
    <?php include_once __DIR__ . '/includes/user_badge.php'; ?>

    <nav
        class="z-10 transition-all bg-black/0 text-white fixed top-0 left-0 w-full p-3 flex justify-between items-center shadow px-10">
        <div class=" flex gap-2 items-center ">
            <h1 class=" text-3xl font-black"> <sup class=" text-[#03CCFF]">.</sup> urban<span
                    class=" text-[#03CCFF]">Style.</span></h1>
        </div>
        <ul class=" flex gap-5 items-center">
            <li><a class=" hover:text-[#03CCFF] text-[#03CCFF] hover;text-bold transition-all" href="#">Accueil</a>
            </li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="produits.php">Produits</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="panier.php">Panier</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="commande.php">Commande</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="apropos.php">A propos</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="contact.php">Contact</a></li>
            <li><a class=" hover:text-[#03CCFF] hover;text-bold transition-all" href="compte.php"><button
                        class=" text-white bg-[#0033FF] p-2 rounded-full px-10">Connexion</button></a></li>
        </ul>
    </nav>


    <div class="right-links">

        <?php
        $id = $_SESSION['id'];
        $query = mysqli_query($con, "SELECT * from  users where id=$id");

        while ($result = mysqli_fetch_assoc($query)) {
            $res_username = $result['Nom'];
            $res_Email = $result['Email'];

            $res_id = $result['Id'];
        }

        echo "<a href='edit.php?id=$res_id'>change Profile</a>";

        ?>


    </div>

    <main>
        <div class="">

            <div>
                <a href="">Change Profile</a>
                <a href="php/logout.php"><button type="button" class="btn">Log out</button></a>
            </div>
            <div class="top">
                <div class="box">
                    <p>Hello <b><?php echo $res_username ?></b>.</p>
                </div>

                <div class="box">
                    <p>your email is <b><?php echo $res_Email ?></b>.</p>
                </div>
            </div>
            <div class="bottom">
                <div class="box">

                </div>
            </div>

        </div>
    </main>
</body>

</html>