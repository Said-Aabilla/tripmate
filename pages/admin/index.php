<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | SkillSwap</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <a href="../public/index.html" class="logo">
                Skill<span>Swap.</span>
            </a>

            <div class="sidebar-label">MENU PRINCIPAL</div>

            <nav class="sidebar-nav">
                <a href="#" class="nav-link active">
                    <span>▦</span> Tableau de bord
                </a>
                <a href="./users/index.php" class="nav-link">
                    <span>♙</span> Utilisateurs
                </a>
                <a href="./workshops/index.php" class="nav-link">
                    <span>▤</span> Ateliers
                </a>
                <a href="#" class="nav-link">
                    <span>✧</span> Compétences
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a href="../../auth/logout.php" class="logout-link">
                    ↪ Déconnexion
                </a>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <p class="topbar-label">ESPACE ADMINISTRATEUR</p>
                    <h1>Gestion des membres</h1>
                </div>

                <div class="admin-profile">
                    <div class="avatar">A</div>
                    <div>
                        <strong>Administrateur</strong>
                        <span>Admin Said</span>
                    </div>
                </div>
            </header>

            <!-- WELCOME -->
            <section class="welcome-section">
                <div>
                    <span class="welcome-tag">ADMINISTRATION</span>
                    <h2>Bonjour Said</h2>
                    <p>Gérez les membres et contrôlez les accès à SkillSwap.</p>
                </div>
            </section>

            <!-- STATISTICS -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon purple">♙</div>
                    <p>Total des membres</p>
                    <h2>125</h2>
                    <p>Nombre total d'utilisateurs</p>
                    <span>Comptes inscrits</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <p>Membres actifs</p>
                    <h3>110</h3>
                    <span>Comptes disponibles</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">⊘</div>
                    <p>Membres bannis</p>
                    <h3>10</h3>
                    <span>Accès suspendus</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">♛</div>
                    <p>Administrateurs</p>
                    <h3>5</h3>
                    <span>Comptes administrateurs</span>
                </div>

            </section>

        

            <footer class="admin-footer">
                © 2026 SkillSwap. Tous droits réservés.
            </footer>

        </main>

    </div>

</body>
</html>
