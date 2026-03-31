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

if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM students ORDER BY registration_date DESC");
$stats = [
    'total' => 0,
    'pending' => 0,
    'verified' => 0,
    'rejected' => 0,
];
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
    $stats['total']++;
    if (isset($stats[$row['status']])) {
        $stats[$row['status']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD | Vérification des dossiers</title>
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
                    <span class="eyebrow">Administration</span>
                    <h1 class="hero-title">Vérification des dossiers</h1>
                    <p class="hero-subtitle">
                        Contrôlez les pièces reçues et mettez à jour l'état de chaque candidature depuis un seul tableau.
                    </p>
                </div>
                <div class="hero-aside">
                    <div class="hero-metric">
                        <strong>Vision globale</strong>
                        <span>Les indicateurs résument instantanément l'avancement des validations.</span>
                    </div>
                    <div class="hero-metric">
                        <strong>Action directe</strong>
                        <span>Chaque ligne permet de consulter le document et d'ajuster le statut immédiatement.</span>
                    </div>
                </div>
            </section>

            <section class="stats-grid">
                <article class="stat-card">
                    <span class="stat-label">Total des dossiers</span>
                    <span class="stat-value"><?php echo e($stats['total']); ?></span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">En attente</span>
                    <span class="stat-value"><?php echo e($stats['pending']); ?></span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Vérifiés</span>
                    <span class="stat-value"><?php echo e($stats['verified']); ?></span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Rejetés</span>
                    <span class="stat-value"><?php echo e($stats['rejected']); ?></span>
                </article>
            </section>

            <section class="content-panel">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <h2 class="section-title">Tableau de vérification</h2>
                        <p class="section-subtitle mb-0">Chaque ligne permet de consulter le document puis de mettre à jour le statut.</p>
                    </div>
                    <div class="alert-soft">Astuce : un statut clair rend le suivi des candidatures beaucoup plus rapide.</div>
                </div>

                <div class="table-card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Faculté</th>
                                <th>Document</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($students as $row): ?>
                                <tr>
                                    <td><?php echo e($row['id']); ?></td>
                                    <td><?php echo e($row['name']); ?></td>
                                    <td><?php echo e($row['email']); ?></td>
                                    <td><?php echo e($row['faculty']); ?></td>
                                    <td><a href="<?php echo e($row['document_path']); ?>" target="_blank">Voir le PDF</a></td>
                                    <td>
                                        <span class="badge-status status-<?php echo e($row['status']); ?>">
                                            <?php echo e(statusLabel($row['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="post" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                            <select name="status" class="form-select">
                                                <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>En attente</option>
                                                <option value="verified" <?php if ($row['status'] == 'verified') echo 'selected'; ?>>Vérifié</option>
                                                <option value="rejected" <?php if ($row['status'] == 'rejected') echo 'selected'; ?>>Rejeté</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Mettre à jour</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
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
$conn->close();
?>
