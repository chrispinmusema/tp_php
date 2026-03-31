<?php
include 'config.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function statusLabel($status) {
    $labels = [
        'pending' => 'En attente',
        'verified' => 'Vérifié',
        'rejected' => 'Rejeté',
    ];

    return $labels[$status] ?? ucfirst((string) $status);
}

$faculty = isset($_GET['faculty']) ? $_GET['faculty'] : '';

if ($faculty) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE faculty = ? ORDER BY name");
    $stmt->bind_param("s", $faculty);
} else {
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY faculty, name");
}

$stmt->execute();
$result = $stmt->get_result();
$faculties = $conn->query("SELECT DISTINCT faculty FROM students ORDER BY faculty");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD | Liste des étudiants</title>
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
                    <span class="eyebrow">Suivi</span>
                    <h1 class="hero-title">Liste des étudiants</h1>
                    <p class="hero-subtitle">
                        Consultez les inscriptions par faculté et ouvrez les reçus individuels en quelques secondes.
                    </p>
                </div>
                <div class="hero-aside">
                    <div class="hero-metric">
                        <strong>Filtrage simple</strong>
                        <span>Affichez rapidement une faculté précise grâce au sélecteur intégré.</span>
                    </div>
                    <div class="hero-metric">
                        <strong>Consultation directe</strong>
                        <span>Chaque étudiant dispose d'un accès rapide à son reçu d'inscription.</span>
                    </div>
                </div>
            </section>

            <section class="content-panel">
                <div class="toolbar">
                    <div>
                        <h2 class="section-title mb-2">Inscriptions enregistrées<?php if ($faculty) echo ' • ' . e($faculty); ?></h2>
                        <p class="section-subtitle mb-0">Utilisez le filtre pour afficher uniquement la faculté souhaitée.</p>
                    </div>
                    <form method="get" class="toolbar-actions">
                        <select name="faculty" class="form-select">
                            <option value="">Toutes les facultés</option>
                            <?php while($row = $faculties->fetch_assoc()): ?>
                                <option value="<?php echo e($row['faculty']); ?>" <?php if ($faculty == $row['faculty']) echo 'selected'; ?>>
                                    <?php echo e($row['faculty']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="list_students.php" class="btn btn-secondary">Réinitialiser</a>
                    </form>
                </div>

                <div class="table-card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Faculté</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo e($row['id']); ?></td>
                                    <td><?php echo e($row['name']); ?></td>
                                    <td><?php echo e($row['email']); ?></td>
                                    <td><?php echo e($row['faculty']); ?></td>
                                    <td>
                                        <span class="badge-status status-<?php echo e($row['status']); ?>">
                                            <?php echo e(statusLabel($row['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="receipt.php?id=<?php echo e($row['id']); ?>" class="btn btn-sm btn-info">Voir le reçu</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="form-actions mt-4">
                    <a href="index.php" class="btn btn-secondary">Retour au menu</a>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
