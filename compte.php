<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique en ligne</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/lib/aos-master/dist/aos.css">
    <script src="assets/lib/tailwindcss.min.js"></script>
</head>

<body class=" overflow-x-hidden">
    <?php include_once __DIR__ . '/includes/user_badge.php'; ?>
    <nav
        class="z-10 transition-all bg-black/0 text-white fixed top-0 left-0 w-full p-3 flex justify-between items-center shadow px-10">
        <div class=" flex gap-2 items-center ">

           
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

    <section id="hero" class=" h-screen">
        <div
            class=" text-white size-full  bg-gradient-to-br from-black/60 via-black/60 to-[#03CCFF] flex justify-center items-center">
            <div style="transform: translateY(-1000px);  "
                class="right-box-hero w-full opacity-0 flex flex-col justify-center items-center bg-gradient-to-br from-black/60 via-black/60 to-[#03CCFF] backdrop-blur z-1 h-screen">
                <img style="transform: translateY(100px);" src="assets/img/produit/produit-9.png"
                    class=" opacity-0 size-96 object-cover" alt="">
                <div style="transform: translateY(100px);" class=" opacity-0 ">
                   
                </div>
            </div>
            <div class=" w-full  flex justify-between items-center">
                <?php
                include("php/config.php");

                if (isset($_POST['submit'])) {

                    $Email = mysqli_real_escape_string($con, $_POST['email']);
                    $Passwords = mysqli_real_escape_string($con, $_POST['password']);

                    $result = mysqli_query($con, "SELECT * from users where Email='$Email' and Password='$Passwords'") or
                        die("erreur de selection");
                    $row = mysqli_fetch_assoc($result);

                    // Vérification administrateur unique
                    $adminResult = mysqli_query($con, "SELECT * FROM admin WHERE Email='$Email' AND Password='$Passwords'");
                    $adminRow = mysqli_fetch_assoc($adminResult);

                    if (is_array($adminRow) && !empty($adminRow)) {
                        // Si l'admin est reconnu, on crée la session et on redirige vers admin.php
                        $_SESSION['admin'] = $adminRow['Email'];
                        header("Location: admin.php");
                        exit();
                    }

                    if (is_array($row) && !empty($row)) {
                        $_SESSION['valide'] = $row['Email'];
                        $_SESSION['nom'] = $row['Nom'];
                        $_SESSION['id'] = $row['Id'];
                        $_SESSION['password'] = $row['Password'];
                    } else {

                ?>
                        <div id="errorModal" style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999;">
                            <div style="background:#fff;padding:30px 40px;border-radius:10px;box-shadow:0 0 20px #0003;text-align:center;max-width:90vw;">
                                <h2 style="color:#0033FF;margin-bottom:15px;">Erreur de connexion</h2>
                                <p style="color:#d32f2f;font-size:18px;">Adresse mail ou mot de passe incorrect.</p>
                                <button onclick="window.location.href='compte.php'" style="margin-top:20px;padding:10px 30px;background:#0033FF;color:#fff;border:none;border-radius:5px;cursor:pointer;">Revenir</button>
                            </div>
                        </div>
                        <script>
                            
                            document.body.style.overflow = 'hidden';
                        </script>
                    <?php
                        exit(); 
                    }

                    if (isset($_SESSION['valide'])) {
                        header("location:user.php");
                    }
                } else {

                    ?>

                    <div class=" px-20 mt-20  w-full text-start flex-col justif-center items">

                        <h1 class=" fadeUp text-6xl font-bold ">Connexion sur urban<span
                                class=" text-[#03CCFF]">Style</span>
                        </h1>
                        <form action="" class="pt-10" method="post">
                            <div class=" grid grid-cols-1 gap-2">

                                <input type="email"
                                    class=" bg-transparent border p-2 px-5 rounded-full text-white placeholder:text-white"
                                    placeholder="entrez votre email " id="email" name="email" required>

                                <input type="password"
                                    class=" bg-transparent border p-2 px-5 rounded-full text-white placeholder:text-white"
                                    placeholder="entrez votre mots de passe " id="password" name="password" required>
                            </div>
                            <div class=" py-5 flex justify-end gap-5 fadeUp">
                                <a class="  hover:text-[#03CCFF] hover;text-bold transition-all">
                                    <input type="submit"
                                        class=" text-white bg-[#0033FF] p-2 rounded-full px-10" id="submit" name="submit" placeholder="Se connecter"></a>
                            </div>
                        </form>
                        
                        <p class=" text-center">
                            n'avez vous pas de compte ? <a href="signin.php" class=" text-[#0033FF]">s'incrire</a>
                        </p>
                    </div>

            </div>
        <?php } ?>
        </div>
        </div>
    </section>


    <footer>
        <div class="bg-black p-20 grid grid-cols-4 gap-10 m-0 text-white">
            <div>
                <h1 class=" text-3xl font-black"> <sup class=" text-[#03CCFF]">.</sup> urban<span
                        class=" text-[#03CCFF]">Style.</span></h1>
                <ul class="p-2 text-sm space-y-3 mt-5">
                    <li> <strong>Adresse: </strong> 11 Rue Mfilou,Brazzaville</li>
                    <li> <strong>Téléphone: </strong>+242 06 471 63 83</li>
                    <li> <strong>Téléphone 2: </strong>+242 05 076 70 06</li>
                    <li> <strong>Email: </strong>chdrckmssmb@gmail.com</li>
                </ul>
                <div class=" p-2 mt-5 flex gap-3">
                    <div class=" size-10 flex items-center rounded-full justify-center border  ">
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                    </div>
                    <div class=" size-10 flex items-center rounded-full justify-center border  ">
                        <i class="fa fa-twitter" aria-hidden="true"></i>
                    </div>
                    <div class=" size-10 flex items-center rounded-full justify-center border  ">
                        <i class="fa fa-instagram" aria-hidden="true"></i>
                    </div>
                    <div class=" size-10 flex items-center rounded-full justify-center border  ">
                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div>
                <h1 class=" text-xl font-black p-2">Liens utilisés</h1>
                <ul class="p-2 text-sm space-y-3 mt-5">
                    <li> Accueil</li>
                    <li> Produits</li>
                    <li> Panier</li>
                    <li> Commande</li>
                    
                </ul>

            </div>
            <div>
                <h1 class=" text-xl font-black p-2">Autres services</h1>
                <ul class="p-2 text-sm space-y-3 mt-5">
                    <li> Marketing digital</li>
                    <li> création digital</li>
                    <li> hebergement web</li>
                    <li> data science</li>
                    
                </ul>

            </div>

            <div class="p-2">
                <h1 class=" text-xl font-black ">
                    Notre newsletter
                </h1>
                <p class=" mt-5 text-sm">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi praesentium dignissimos
                </p>
                <form class=" flex items-center">
                    <input type="email" name="" placeholder="votre email"
                        class=" p-2 w-full bg-transparent border rounded my-3" id="">
                    <button class=" bg-[#03CCFF] p-2 py-3 float-end text-xs">valider</button>
                </form>
            </div>

        </div>
    </footer>


    <script src="assets/lib/gsap/dist/gsap.min.js"></script>
    <script src="assets/lib/gsap/dist/ScrollTrigger.min.js"></script>
    <script src="assets/lib/jquery-3.4.1.min.js"></script>
    <script src="assets/lib/jquery.ripples-master/jquery.ripples-master/dist/jquery.ripples-min.js"></script>
    <script src="assets/lib/aos-master/dist/aos.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        window.onload = () => {


            AOS.init()


            gsap.registerPlugin(ScrollTrigger)

            const rightBox = document.querySelector(".right-box-hero")
            const rightBoxImg = document.querySelector(".right-box-hero img")
            const rightBoxText = document.querySelector(".right-box-hero div")

            const tl = gsap.timeline()

            gsap.to(".fadeUp", {
                opacity: 1,
                y: 0,
                stagger: 0.2
            })

            tl.to(rightBox, {
                    x: 0,
                    y: 0,
                    opacity: 1,
                    scale: 1
                })
                .to(rightBoxImg, {
                    y: 0,
                    opacity: 1
                })
                .to(rightBoxText, {
                    y: 0,
                    opacity: 1,
                    fontWeight: "bold"
                })

            $(document).ready(function() {
                $('#hero').ripples({
                    resolution: 512,
                    dropRadius: 20, 
                    perturbance: 0.04,

                });


            });


            document.addEventListener("scroll", (e) => {

                if (scrollY != 0) {
                    document.querySelector("nav").classList.replace("bg-black/0", "bg-black/60")
                } else {
                    document.querySelector("nav").classList.replace("bg-black/60", "bg-black/0")
                }
            })
        }
    </script>
</body>

</html>