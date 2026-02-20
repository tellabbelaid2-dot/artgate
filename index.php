<?php
session_start();
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>ARTGATE</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="./content/style.css">
        <meta name="description" content="Enfin un site qui vous facilitera d'avoir une belle création humaine artisanale chez vous !">
        <link rel="icon" type="image/png" href="./content/image/artgate.png">
    </head>
    <body>
        <article class="menu">
            <div class="logo"><a class="logo-link" href="index.php" aria-label="Retour à l'accueil"><h3>artgate</h3></a></div>

            <?php if (!$user): ?>
                <div class="a"><a href="./content/connexion/inscription/signup.html" class="insc">Inscription</a></div>
                <div class="a"><a href="./content/connexion/connexion.html" class="insc">Connexion</a></div>
            <?php else: ?>
                <div class="a"><span class="insc">Bonjour, <?php echo htmlspecialchars($user['prenom']); ?></span></div>
                <div class="a"><a href="logout.php" class="insc">Déconnexion</a></div>
            <?php endif; ?>

            <div class="a"><a href="./content/produit/produit.php" class="prod" target="_self">Produits</a></div>

            <div class="input">
                <div class="losearch"><img src="./content/image/download.jpg" alt="search" width="22" height="22"></div>
                <div class="search"></div>
                <input class="rech" type="search" placeholder="Rechercher" aria-label="Rechercher">
            </div>
        </article>

        <header class="header">
            <br>
            <footer class="intro"> 
                <div class="sav"><h4>En savoir plus</h4></div>  
                <div class="ensavoir">
                    <h4><strong>ARTGATE</strong> est un site web qui vous aide à acheter de magnifiques œuvres.
                        Réveillez aussi votre créativité : publiez votre création et gagnez en visibilité (et pourquoi pas en revenus) !</h4>
                </div>  
            </footer>
            <p class="sous">Créez et inspirez</p>
        </header>

        <div class="fenetre">
            <article class="citation">
                <h3>"Nous avons l'art pour ne pas mourir de la vérité"<br>NIETZSCHE</h3>
            </article>

            <footer class="tab1">
                <p class="ecriture">Découvrez des sculptures et des tableaux magnifiques, réalisés par des artistes modernes.</p>
            </footer>

            <div class="tableau">
                <div class="citation2">
                    <h3><em>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Pour une vie heureuse et sûre, il faut l'art, l'ordre et la mesure.</em></h3>
                </div>

                <div class="tab2">
                    <p class="ecriture2">Inscrivez-vous pour nous envoyer vos produits si vous êtes adepte de l'art contemporain.</p>
                </div>
            </div>

            <div class="close"> 
                <div class="coop"></div>
                <p class="txtf"><strong>© copyright rymbig10.</strong></p>
            </div>

            <div class="final">
                <div class="plus"><h2>Pour plus de services</h2>
                    <div class="fb"></div>
                    <div class="insta"></div>
                    <div class="ln"></div>
                    <div class="tw"></div>
                    <div class="wp"></div>
                </div>

                <hr>
                <h3 class="co">Contactez-nous :</h3>
                <div class="tele">
                    <div class="mob"></div>
                    <p class="num"><strong class="st">: 05 40 59 03 28</strong></p>
                    <div class="fax"></div>
                    <strong class="nn">: 012 65 87 93</strong>
                    <div class="msg"></div>
                    <strong class="mm">: artgate123@gmail.com</strong>
                </div>
                <hr>
                <div class="product">
                    <div class="fff"><a href="#" class="fi">Coopération</a></div>
                    <div class="fff"><a href="#" class="fi">Politique</a></div>
                    <div class="fff"><a href="#" class="fi">Confidentialité</a></div>
                    <div class="fff"><a href="#" class="fi">Destination</a></div>
                    <div class="fff"><a href="#" class="fi">OracleSQL</a></div>
                </div>
            </div>
        </div>
    </body>
</html>
