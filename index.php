<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD | Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="app-shell">
        <div class="container">
            <section class="hero-panel hero-split">
                <div class="hero-copy">
                    <span class="eyebrow">ISESOD</span>
                    <h1 class="hero-title">Plateforme d'inscription étudiante</h1>
                    <p class="hero-subtitle">
                        Un espace clair, moderne et professionnel pour enregistrer les étudiants,
                        suivre les dossiers et consulter chaque reçu en toute simplicité.
                    </p>
                    <div class="hero-actions">
                        <a href="register.php" class="btn btn-primary">Nouvelle inscription</a>
                        <a href="verify.php" class="btn btn-outline-primary">Vérifier les dossiers</a>
                    </div>
                </div>
                <div class="hero-aside">
                    <div class="hero-metric">
                        <strong>Interface optimisée</strong>
                        <span>Navigation plus fluide sur ordinateur, tablette et mobile.</span>
                    </div>
                    <div class="hero-metric">
                        <strong>Suivi rapide</strong>
                        <span>Accès immédiat aux inscriptions, reçus et statuts des candidatures.</span>
                    </div>
                </div>
            </section>

            <section class="content-panel">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <h2 class="section-title">Menu principal</h2>
                        <p class="section-subtitle mb-0">Choisissez une action pour gérer efficacement les inscriptions ISESOD.</p>
                    </div>
                    <p class="meta-text mb-0">Une présentation élégante, pensée pour un usage administratif simple et fiable.</p>
                </div>

                <div class="faculty-panel faculty-panel-compact">
                    <div>
                        <h3 class="faculty-panel-title">Nos facultés</h3>
                        <p class="faculty-panel-text mb-0">RIT, Gestion, Informatique, Droit, Communication et Économie.</p>
                    </div>
                    <div class="faculty-chip-grid">
                        <span class="faculty-chip faculty-chip-static">RIT</span>
                        <span class="faculty-chip faculty-chip-static">Gestion</span>
                        <span class="faculty-chip faculty-chip-static">Informatique</span>
                        <span class="faculty-chip faculty-chip-static">Droit</span>
                        <span class="faculty-chip faculty-chip-static">Communication</span>
                        <span class="faculty-chip faculty-chip-static">Économie</span>
                    </div>
                </div>

                <div class="menu-grid">
                    <article class="feature-card">
                        <h3>Inscription</h3>
                        <p>Ajoutez un étudiant avec ses coordonnées, sa faculté et son document PDF en quelques instants.</p>
                        <a href="register.php" class="btn btn-primary">Ouvrir le formulaire</a>
                    </article>

                    <article class="feature-card">
                        <h3>Liste des étudiants</h3>
                        <p>Filtrez les inscriptions par faculté et consultez les reçus en un clic.</p>
                        <a href="list_students.php" class="btn btn-secondary">Voir la liste</a>
                    </article>

                    <article class="feature-card">
                        <h3>Vérification</h3>
                        <p>Contrôlez les dossiers et mettez à jour le statut des candidatures avec précision.</p>
                        <a href="verify.php" class="btn btn-warning">Gérer les statuts</a>
                    </article>
                </div>

                <p class="footer-note">ISESOD • Gestion des inscriptions et des dossiers étudiants</p>
            </section>
        </div>
    </main>
</body>
</html>
