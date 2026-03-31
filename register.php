<?php
include 'config.php';

$defaultFaculties = [
    'RIT',
    'Gestion',
    'Informatique',
    'Droit',
    'Communication',
    'Économie',
];

$facultyNames = [];
$faculties = $conn->query("SELECT * FROM faculties ORDER BY name");

if ($faculties) {
    while ($row = $faculties->fetch_assoc()) {
        $facultyNames[] = $row['name'];
    }
}

$facultyNames = array_values(array_unique(array_merge($defaultFaculties, $facultyNames)));
sort($facultyNames, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD | Inscription</title>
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
                    <span class="eyebrow">Admission</span>
                    <h1 class="hero-title">Formulaire d'inscription</h1>
                    <p class="hero-subtitle">
                        Renseignez les informations de l'étudiant puis déposez le document demandé au format PDF.
                    </p>
                </div>
                <div class="hero-aside">
                    <div class="hero-metric">
                        <strong>Saisie structurée</strong>
                        <span>Les champs essentiels sont regroupés pour un enregistrement rapide et lisible.</span>
                    </div>
                    <div class="hero-metric">
                        <strong>Document sécurisé</strong>
                        <span>Seuls les fichiers PDF sont acceptés pour préserver la cohérence des dossiers.</span>
                    </div>
                </div>
            </section>

            <section class="content-panel">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <h2 class="section-title">Informations personnelles</h2>
                        <p class="section-subtitle mb-0">Tous les champs utiles sont regroupés pour une inscription claire et complète.</p>
                    </div>
                    <div class="alert-soft">
                        Le document accepté doit être au format PDF et ne pas dépasser 5 Mo.
                    </div>
                </div>

                <div class="faculty-panel">
                    <div>
                        <h3 class="faculty-panel-title">Facultés disponibles</h3>
                        <p class="faculty-panel-text mb-0">Choisissez rapidement une faculté avant de terminer l'inscription.</p>
                    </div>
                    <div class="faculty-chip-grid">
                        <?php foreach ($facultyNames as $facultyName): ?>
                            <button
                                type="button"
                                class="faculty-chip"
                                data-faculty="<?php echo htmlspecialchars($facultyName, ENT_QUOTES, 'UTF-8'); ?>"
                            >
                                <?php echo htmlspecialchars($facultyName, ENT_QUOTES, 'UTF-8'); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <form action="process_register.php" method="post" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div>
                            <label for="name" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Ex. Marie Dupont" required>
                        </div>

                        <div>
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="etudiant@email.com" required>
                        </div>

                        <div>
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="+33 6 00 00 00 00">
                        </div>

                        <div>
                            <label for="faculty" class="form-label">Faculté</label>
                            <select class="form-select" id="faculty" name="faculty" required>
                                <option value="">Choisir une faculté</option>
                                <?php foreach($facultyNames as $facultyName): ?>
                                    <option value="<?php echo htmlspecialchars($facultyName, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($facultyName, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field-span-2">
                            <label for="address" class="form-label">Adresse</label>
                            <textarea class="form-control" id="address" name="address" rows="4" placeholder="Adresse complète de l'étudiant"></textarea>
                        </div>

                        <div class="field-span-2">
                            <label for="document" class="form-label">Document justificatif</label>
                            <input type="file" class="form-control" id="document" name="document" accept=".pdf,application/pdf" required>
                        </div>
                    </div>

                    <div class="form-actions mt-4">
                        <button type="submit" class="btn btn-primary">Enregistrer l'inscription</button>
                        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <script>
        const facultySelect = document.getElementById('faculty');
        const facultyButtons = document.querySelectorAll('.faculty-chip');

        facultyButtons.forEach((button) => {
            button.addEventListener('click', () => {
                facultySelect.value = button.dataset.faculty;
                facultySelect.focus();
            });
        });
    </script>
</body>
</html>
