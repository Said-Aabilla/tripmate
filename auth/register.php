

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | SkillSwap</title>
    <link rel="stylesheet" href="../public/css/auth.css">
</head>

<body class="auth-page">

    <section class="auth-left">
        <a href="../public/index.php" class="auth-brand">
            Skill<span>Swap.</span>
        </a>

        <div class="auth-presentation">
            <span class="auth-tag">REJOIGNEZ LA COMMUNAUTÉ</span>

            <h1>Le partage commence avec vous.</h1>

            <p>
                Créez votre compte, découvrez de nouvelles compétences
                et partagez votre expertise avec les autres membres.
            </p>

            <div class="auth-quote">
                <span>«</span>
                Chaque personne a quelque chose à transmettre.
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
                <span class="form-label">NOUVEAU MEMBRE</span>
                <h2>Créez votre compte.</h2>
                <p>Quelques informations pour rejoindre SkillSwap.</p>
            </div>

            

            <form action="auth.php" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="username">Nom complet</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Votre username complet"
                        value=""
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value=""
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimum 8 caractères"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirmation">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        id="confirmation"
                        name="confirmation"
                        placeholder="Confirmez votre mot de passe"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" name="register_submit" class="submit-button">
                    Créer mon compte
                    <span>→</span>
                </button>

            </form>

            <div class="form-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="login.php" class="outline-button">
                    Se connecter
                </a>
            </div>

            <a href="../public/index.php" class="back-link">
                ← Retour à l'accueil
            </a>

        </div>

    </section>

</body>
</html>