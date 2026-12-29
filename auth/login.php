<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | SkillSwap</title>
    <link rel="stylesheet" href="../public/css/auth.css">
</head>

<body class="auth-page">

    <section class="auth-left">
        <a href="../public/index.php" class="auth-brand">
            Skill<span>Swap.</span>
        </a>

        <div class="auth-presentation">
            <span class="auth-tag">LA COMMUNAUTÉ DU PARTAGE</span>

            <h1>Vos compétences ont de la valeur.</h1>

            <p>
                Rejoignez une communauté où chacun peut apprendre,
                partager son savoir et transmettre ses compétences.
            </p>

            <div class="auth-quote">
                <span>«</span>
                Apprendre ensemble, progresser ensemble.
            </div>
        </div>

        <div class="auth-left-footer">
            SKILLSWAP — LE SAVOIR SE PARTAGE.
        </div>
    </section>

    <section class="auth-right">

        <div class="auth-form-container">

            <a href="../public/index.php" class="mobile-brand">
                Skill<span>Swap.</span>
            </a>

            <div class="form-heading">
                <span class="form-label">ESPACE MEMBRE</span>
                <h2>Bon retour parmi nous.</h2>
                <p>Connectez-vous pour continuer votre parcours.</p>
            </div>

              
            <form action="auth.php" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value=""
                        autocomplete="email"
                        
                    >

                    <div>
                        <span style="background-color: red;"> <?=  $_SESSION["login_errors"]["email"] ?? '' ?> </span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="password">Mot de passe</label>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        
                    >
                     <div>
                        <span style="background-color: red;"> <?=  $_SESSION["login_errors"]["password"] ?? '' ?> </span>
                        
                    </div>
                </div>

                 <div>
                        <span style="background-color: red;"> <?=  $_SESSION["user_search"] ?? '' ?> </span>
                        <span style="background-color: red;"> <?=  $_SESSION["user_ban"] ?? '' ?> </span>
                </div>

                <button type="submit" name="login_submit" class="submit-button">
                    Se connecter
                    <span>→</span>
                </button>

            </form>

            <div class="form-footer">
                <p>Vous n'avez pas encore de compte ?</p>
                <a href="register.php" class="outline-button">
                    Créer un compte
                </a>
            </div>

            <a href="../public/index.php" class="back-link">
                ← Retour à l'accueil
            </a>

        </div>

    </section>

</body>
</html>
<?php 
unset($_SESSION["user_search"]);
unset($_SESSION["login_errors"]);
unset($_SESSION["user_ban"]);
?>
