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
                <a href="#" class="nav-link active">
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
                                <th>MEMBRE</th>
                                <th>EMAIL</th>
                                <th>RÔLE</th>
                                <th>STATUT</th>
                                <th>INSCRIPTION</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <div class="member-info">
                                        <div class="member-avatar purple">S</div>
                                        <strong>Sarah Martin</strong>
                                    </div>
                                </td>
                                <td>sarah@example.com</td>
                                <td><span class="role">membre</span></td>
                                <td><span class="status active-status">Actif</span></td>
                                <td>12/12/2026</td>
                                <td>
                                    <div class="actions">
                                        <button type="button">Modifier</button>
                                        <button type="button" class="action-btn ban-btn">Bannir</button>
                                        <button type="button" class="action-btn delete-btn">Supprimer</button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="member-info">
                                        <div class="member-avatar purple">A</div>
                                        <strong>Ahmed Benali</strong>
                                    </div>
                                </td>
                                <td>ahmed@example.com</td>
                                <td><span class="role">admin</span></td>
                                <td><span class="status active-status">Actif</span></td>
                                <td>10/12/2026</td>
                                <td>
                                    <div class="actions">
                                        <button type="button">Modifier</button>
                                        <button type="button" class="action-btn ban-btn">Bannir</button>
                                        <button type="button" class="action-btn delete-btn">Supprimer</button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="member-info">
                                        <div class="member-avatar purple">M</div>
                                        <strong>Mehdi Alaoui</strong>
                                    </div>
                                </td>
                                <td>mehdi@example.com</td>
                                <td><span class="role">membre</span></td>
                                <td><span class="status banned-status">Banni</span></td>
                                <td>08/12/2026</td>
                                <td>
                                    <div class="actions">
                                        <button type="button">Modifier</button>
                                        <button type="button" class="action-btn activate-btn">Débannir</button>
                                        <button type="button" class="action-btn delete-btn">Supprimer</button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="member-info">
                                        <div class="member-avatar purple">N</div>
                                        <strong>Nadia Karim</strong>
                                    </div>
                                </td>
                                <td>nadia@example.com</td>
                                <td><span class="role">membre</span></td>
                                <td><span class="status inactive-status">Inactif</span></td>
                                <td>05/12/2026</td>
                                <td>
                                    <div class="actions">
                                        <button type="button">Modifier</button>
                                        <button type="button" class="action-btn ban-btn">Bannir</button>
                                        <button type="button" class="action-btn delete-btn">Supprimer</button>
                                    </div>
                                </td>
                            </tr>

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
