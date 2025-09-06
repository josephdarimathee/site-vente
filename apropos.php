<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Botuique en ligne</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/lib/aos-master/dist/aos.css">
    <script src="assets/lib/tailwindcss.min.js"></script>

</head>

<body class=" overflow-x-hidden">
    <?php include_once __DIR__ . '/includes/user_badge.php'; ?>
    
    <?php
    include("php/config.php");
    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($con, $_POST['login_email']);
        $password = mysqli_real_escape_string($con, $_POST['login_password']);
        $result = mysqli_query($con, "SELECT * FROM users WHERE Email='$email' AND Password='$password'");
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
        $check = mysqli_query($con, "SELECT * FROM users WHERE Email='$email'");
        if (mysqli_fetch_assoc($check)) {
            $register_error = "Adresse mail déjà utilisée.";
        } else {
            mysqli_query($con, "INSERT INTO users (Nom, Email, Password) VALUES ('$nom', '$email', '$password')");
            $row = ['Nom' => $nom, 'Email' => $email, 'Password' => $password];
            session_start();
            $_SESSION['valide'] = $email;
            $_SESSION['nom'] = $nom;
            $_SESSION['password'] = $password;
            header('Location: panier.php');
            exit();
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

    <section id="hero-about" class="h-screen">
        <div
            class=" text-white size-full bg-gradient-to-br from-black/60 via-black/60 to-[#03CCFF] flex justify-center items-center">
            <div class=" w-full  flex justify-center items-center">
                <div class=" px-10 mt-20  w-full text-center flex-col justif-center items-center">
                    <h1 class=" fadeUp text-6xl font-bold ">A propos de nous
                    </h1>
                    <p class=" fadeUp pt-3 md:px-30">
                        Découvrez l’univers de la mode urbaine avec <strong>UrbanStyle</strong>, votre boutique en ligne
                        dédiée aux vêtements tendances et stylés.
                        Que vous soyez à la recherche d’un look casual, streetwear ou chic, nous avons ce qu’il vous
                        faut.
                        Nos collections pour hommes et femmes sont sélectionnées avec soin pour vous offrir style,
                        confort
                        et qualité au meilleur prix.
                    </p>

                    <div class=" fadeUp py-5 flex gap-5 mt-5 justify-center">
                        <a class=" hover:text-emerald-300 hover;text-bold transition-all" href="compte.html"><button
                                class=" text-white bg-transparent border border-[#03CCFF] p-4 hover:bg-[#03CCFF] transition-all rounded-full px-10">Découvrez
                                qui sommes nous</button></a>

                    </div>
                </div>

            </div>
        </div>
        </div>
    </section>


    <section class=" text-white flex p-10">
        <div>
            <div class=" flex items-center gap-2 text-zinc-400">
                <p class=" text-xl">A propos</p>
                <div class=" w-80 h-0.5  bg-gradient-to-br from-[#0033FF] via-[#03CCFF] to-[#00033D] "></div>
            </div>
            <h1 class=" text-5xl text-start font-bold  text-black">Qui sommes nous ?<span
                    class=" text-[#0033FF]">.</span> </h1>


            <div class=" w-full flex mt-10 relative">

                <div class=" w-full text-zinc-600">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis, dignissimos harum? Doloribus
                    provident nesciunt dignissimos sit eaque temporibus sunt quas delectus suscipit, laborum optio
                    nostrum, veritatis commodi omnis. Praesentium provident quae nostrum voluptas modi. Veritatis quam,
                    ea quo laborum deserunt, iure sequi temporibus nam culpa adipisci quae labore veniam voluptatem
                    perspiciatis enim velit harum. Asperiores quod esse magni porro laudantium repellat eum commodi,
                    fugit atque explicabo temporibus assumenda quam accusantium aperiam! Dignissimos numquam enim
                    explicabo dolorem sequi quae molestiae non velit inventore, unde iste cupiditate ipsa excepturi quia
                    veritatis, odit distinctio quidem perferendis porro aut ad amet. Laborum, assumenda suscipit.
                </div>



            </div>

        </div>
    </section>
    <section class=" text-white flex p-10">
        <div>
            <div class=" flex items-center gap-2 text-zinc-400">
                <p class=" text-xl">A propos</p>
                <div class=" w-80 h-0.5  bg-gradient-to-br from-[#0033FF] via-[#03CCFF] to-[#00033D] shadow-[#0033FF]"></div>
            </div>
            <h1 class=" text-5xl text-start font-bold  text-black">Pourquoi nous choisir ?<span
                    class=" text-[#0033FF]">.</span> </h1>


            <div class=" w-full flex mt-10 relative">

                <div class=" w-full text-zinc-600">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis, dignissimos harum? Doloribus
                    provident nesciunt dignissimos sit eaque temporibus sunt quas delectus suscipit, laborum optio
                    nostrum, veritatis commodi omnis. Praesentium provident quae nostrum voluptas modi. Veritatis quam,
                    ea quo laborum deserunt, iure sequi temporibus nam culpa adipisci quae labore veniam voluptatem
                    perspiciatis enim velit harum. Asperiores quod esse magni porro laudantium repellat eum commodi,
                    fugit atque explicabo temporibus assumenda quam accusantium aperiam! Dignissimos numquam enim
                    explicabo dolorem sequi quae molestiae non velit inventore, unde iste cupiditate ipsa excepturi quia
                    veritatis, odit distinctio quidem perferendis porro aut ad amet. Laborum, assumenda suscipit.
                </div>



            </div>

        </div>
    </section>

    <section class=" p-10">
        <div class=" flex justify-around">
            <h1 class=" text-5xl font-black">102 <small class=" text-xl font-normal">clients</small> </h1>
            <h1 class=" text-5xl font-black">1000+ <small class=" text-xl font-normal">Articles</small> </h1>
            <h1 class=" text-5xl font-black">99% <small class=" text-xl font-normal">vente</small> </h1>
            <h1 class=" text-5xl font-black">99% <small class=" text-xl font-normal">bénéfice</small> </h1>
        </div>
    </section>

    <section class="p-10">
        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ipsum consectetur accusantium dicta possimus est
        voluptas delectus necessitatibus. Inventore nam, recusandae autem quasi, sequi, ex ipsum quidem eius odit
        aliquid rem itaque. Ducimus in quisquam veniam. Voluptatem reprehenderit illo consectetur nostrum, recusandae
        eligendi nesciunt earum voluptatibus quos laboriosam iste neque ut quas, minus laudantium eveniet nam
        dignissimos est minima culpa mollitia! Id officia iste aliquid iure distinctio. Rem ut adipisci harum, vitae
        labore laudantium necessitatibus cupiditate modi numquam, vero quos iste in minus perspiciatis mollitia velit,
        commodi vel impedit tempore porro pariatur? Laborum cupiditate quasi ipsum ipsam repellendus commodi
        voluptatibus placeat.
    </section>

    <!-- la mise en place du petit bouton pour effectuer rapidement des choses -->

    <a href="galerie.html"
        class=" fixed rounded-full size-16 cursor-pointer hover:bg-black/60 transition-all bottom-5 bg- bg-gradient-to-br from-[#0033FF] via-[#03CCFF] to-[#00033D] shadow-[#0033FF] animate-bounce shadow-2xl flex text-white justify-center items-center right-20">
        <i class="fa fa-plus" aria-hidden="true"></i>
    </a>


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
                <h1 class=" text-xl font-black p-2">Liens utilisés</h1>
                <ul class="p-2 text-sm space-y-3 mt-5">
                    <li> Accueil</li>
                    <li> Produits</li>
                    <li> Panier</li>
                    <li> Commande</li>
                   
                </ul>

            </div>

            <div class="p-2">
                <h1 class=" text-xl font-black ">
                    Notre newsletter
                </h1>
                <p class=" mt-5 text-sm">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi praesentium dignissimos
                </p>
                <form>
                    <input type="email" name="" placeholder="votre email"
                        class=" p-5 w-full bg-transparent border rounded my-3" id="">
                    <button class=" p-2 px-5 rounded-full bg-[#03CCFF] float-end text-xs">valider</button>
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




            $(document).ready(function() {
                $('#hero-about').ripples({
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