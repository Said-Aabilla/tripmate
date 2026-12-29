<?php
session_start();
require __DIR__.'/../../../database/crud.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit();
}




$columns = ['id', 'is_banned', 'display_name' ,  'is_active',  'role'];

$users = select('users',$columns );

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | SkillSwap</title>
    <link rel="stylesheet" href="../../../public/css/styles.css">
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
                <a href="../index.php" class="nav-link active">
                    <span>▦</span> Tableau de bord
                </a>
                <a href="../users/index.php" class="nav-link">
                    <span>♙</span> Utilisateurs
                </a>
                <a href="../workshops/index.php" class="nav-link">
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

      

            <!-- Membres -->
            <section class="members-section">

                <div class="section-heading">
                    <div>
                        <h2>Liste des membres</h2>
                        <p>Consultez et gérez les comptes de la communauté.</p>
                    </div>

                    <button class="add-button" type="button">
                        + Ajouter un membres
                    </button>
                </div>

                <!-- SEARCH AND FILTER -->
                <div class="filters">

                    <div class="search-box">
                        <span>⌕</span>
                        <input type="search" placeholder="Rechercher un membre...">
                    </div>

                    <select>
                        <option value="">Tous les rôles</option>
                        <option value="admin">Administrateur</option>
                        <option value="membre">Membre</option>
                    </select>

                    <select>
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actif</option>
                        <option value="banni">Banni</option>
                    </select>

                </div>

                 <!-- TABLE -->
                <div class="table-container">

                    <table>
                        <thead>
                            <tr>
                              <?php foreach($columns as $col): ?>
                                  <th><?= $col ?></th>
                              <?php endforeach; ?>

                            <th> Actions</th>

                            </tr>
                        </thead>

                        <tbody>

                             <?php foreach($users as $key => $wsp): ?>
                                <tr>

                                    <?php foreach($columns as $col): ?>
                                     <td>
                                        <div class="member-info">
                                            <?=  $col === 'is_banned' ? ($wsp[$col] ? 'banned' : 'Not banned') : '' ?>
                                            <?=  $col === 'is_active' ? ($wsp[$col] ? 'true' : 'false') : '' ?>
                                            <strong><?= $wsp[$col] ?></strong>
                                        </div>
                                    </td>
                                    
                                    <?php endforeach; ?>
                                    
                                    <td>
                                        <div class="actions">
                                            <button type="button">Modifier</button>
                                            <button type="button" class="action-btn ban-btn">Bannir</button>
                                            <button type="button" class="action-btn delete-btn">Supprimer</button>
                                        </div>
                                    </td>
                                </tr>

                              <?php endforeach; ?>

                     
                        </tbody>
                    </table>

                </div>

                <div class="table-footer">
                    <p>Affichage de 4 membres sur 125</p>

                    <div class="pagination">
                        <button type="button">Précédent</button>
                        <button type="button" class="current-page">1</button>
                        <button type="button">2</button>
                        <button type="button">3</button>
                        <button type="button">Suivant</button>
                    </div>
                </div>

            </section>

            <footer class="admin-footer">
                © 2026 SkillSwap. Tous droits réservés.
            </footer>

        </main>

    </div>

</body>
</html>
