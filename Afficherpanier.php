<?php
session_start();
require_once 'php/config.php';

if (!isset($_SESSION['valide']) || !isset($_SESSION['nom'])) {
    header('Location: compte.php');
    exit();
}

$utilisateur = mysqli_real_escape_string($con, $_SESSION['nom']);
$produits = mysqli_query($con, "SELECT * FROM produit WHERE utilisateur='$utilisateur'");
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/lib/aos-master/dist/aos.css">
    <script src="assets/lib/tailwindcss.min.js"></script>
</head>


<body class="bg-gradient-to-br from-[#e0e7ff] via-[#f0fdfa] to-[#f0f9ff] min-h-screen">
    <?php include_once __DIR__ . '/includes/user_badge.php'; ?>
    <div class="py-10 flex flex-col items-center">
        <h1 class="text-4xl font-bold text-[#0033FF] mb-10" data-aos="fade-down">Mon Panier</h1>
        <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg p-8" data-aos="zoom-in">
            <table class="w-full text-center border-separate border-spacing-y-2">
                <thead>
                    <tr class="bg-[#03CCFF] text-white text-lg">
                        <th class="py-3 rounded-l-lg">Image</th>
                        <th>Nom</th>
                        <th class="rounded-r-lg">Prix</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $vide = true;
                    while ($row = mysqli_fetch_assoc($produits)): $vide = false; ?>
                        <tr class="bg-[#f0fdfa] hover:bg-[#e0e7ff] transition-all duration-300" data-aos="fade-up">
                            <td class="py-2">
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['nom']); ?>" class="w-20 h-20 object-contain rounded-lg mx-auto shadow">
                            </td>
                            <td class="font-semibold text-[#0033FF] text-lg"><?php echo htmlspecialchars($row['nom']); ?></td>
                            <td class="text-[#03CCFF] font-bold text-lg"><?php echo htmlspecialchars($row['prix']); ?> FCFA</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php if ($vide): ?>
                <p class="text-center text-zinc-500 mt-10 text-xl" data-aos="fade-up">Votre panier est vide.</p>
            <?php endif; ?>
        </div>
    </div>
    <script src="assets/lib/aos-master/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>

</html>