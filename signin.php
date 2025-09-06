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
            <li><a class=" hover:text-[#03CCFF]  hover;text-bold transition-all" href="index.php">Accueil</a>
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

    <section id="hero" class=" h-screen">
        <div
            class=" text-white size-full bg-gradient-to-br from-black/60 via-black/60 to-[#03CCFF] flex justify-center items-center">

            <div class=" w-full  flex justify-between items-center">
                <?php
                include("php/config.php");

                if (isset($_POST['submit'])) {
                    $nom = $_POST['nom'];
                    $email = $_POST['email'];
                    $password = $_POST['password'];
                    $imageName = '';
                    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $targetDir = 'assets/img/users/';
                        if (!is_dir($targetDir)) {
                            mkdir($targetDir, 0777, true);
                        }
                        $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
                        $targetFile = $targetDir . $imageName;
                        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                    }

                    //verification de email unique
                    $verifi_base = mysqli_query($con, "SELECT Email from users where Email='$email'");

                    if (mysqli_num_rows($verifi_base) != 0) {
                        echo '<div style="color:red;text-align:center;">Adresse mail déjà utilisée.</div>';
                    } else {
                        mysqli_query($con, "INSERT into users(Nom,Email,Password,Image) value('$nom','$email','$password','$imageName')") or die("erreure d'aucurance");
                        echo '<div style="color:green;text-align:center;">Inscription réussie !</div>';
                    }
                } else {
                }

                ?>
                <div class=" px-20 mt-20  w-full text-start flex-col justif-center items">
                    <h1 class=" fadeUp text-6xl font-bold ">Inscription sur urban<span
                            class=" text-[#03CCFF]">Style</span>
                    </h1>
                    <form action="" class="pt-10" method="post">
                        <div class=" grid grid-cols-1 gap-2">
                            <input type="text"
                                class=" bg-transparent border p-2 px-5 rounded-full text-white placeholder:text-white"
                                placeholder="entrez votre nom " id="nom" name="nom" required>
                            <input type="email"
                                class=" bg-transparent border p-2 px-5 rounded-full text-white placeholder:text-white"
                                placeholder="entrez votre email " id="email" name="email" required>
                            <input type="password"
                                class=" bg-transparent border p-2 px-5 rounded-full text-white placeholder:text-white"
                                placeholder="entrez votre mot de passe " id="password" name="password" required>
                            <input type="file" name="image" accept="image/*" class=" bg-transparent border p-2 px-5 rounded-full text-white" style="color:white;">
                        </div>
                        <div class=" py-5 flex justify-start gap-5 fadeUp">
                            <a class="  hover:text-[#03CCFF] hover;text-bold transition-all">
                                <input class=" text-white bg-[#0033FF] p-2 rounded-full px-10" type="submit" id="submit" name="submit" class="btn" value="S'inscrire">
                            </a>
                        </div>
                        <p class=" text-center">
                            avez vous déja un compte ? <a href="compte.php" class=" text-[#3CCBFF]">se connecter</a>
                        </p>
                    </form>


                </div>

            </div>
            <div style="transform: translateY(-1000px); "
                class="right-box-hero w-full opacity-0 flex flex-col justify-center items-center bg-gradient-to-br from-black/60 via-black/60 to-[#03CCFF] backdrop-blur z-1 h-screen">
                <img style="transform: translateY(100px);" src="assets/img/produit/produit-9.png"
                    class=" opacity-0 size-96 object-cover" alt="">
                <div style="transform: translateY(100px);" class=" opacity-0 ">
                    
                </div>
            </div>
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
                <form class=" flex items-center" method="post">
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