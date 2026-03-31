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

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        echo "Étudiant non trouvé.";
        exit();
    }
    $stmt->close();
} else {
    echo "ID non fourni.";
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISESOD | Reçu d'inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="app-shell">
        <div class="container">
            <section class="receipt-card">
                <span class="eyebrow">Confirmation</span>
                <h1 class="hero-title">Reçu d'inscription</h1>
                <p class="hero-subtitle">
                    Ce reçu récapitule les informations enregistrées pour l'étudiant et peut être imprimé.
                </p>

                <div class="receipt-grid">
                    <div class="receipt-item">
                        <strong>Numéro d'inscription</strong>
                        <span><?php echo e($student['id']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Nom</strong>
                        <span><?php echo e($student['name']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Email</strong>
                        <span><?php echo e($student['email']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Téléphone</strong>
                        <span><?php echo e($student['phone']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Faculté</strong>
                        <span><?php echo e($student['faculty']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Statut</strong>
                        <span class="badge-status status-<?php echo e($student['status']); ?>"><?php echo e(statusLabel($student['status'])); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Date d'inscription</strong>
                        <span><?php echo e($student['registration_date']); ?></span>
                    </div>
                    <div class="receipt-item">
                        <strong>Document</strong>
                        <a href="<?php echo e($student['document_path']); ?>" target="_blank">Voir le document</a>
                    </div>
                    <div class="receipt-item field-span-2">
                        <strong>Adresse</strong>
                        <span><?php echo nl2br(e($student['address'])); ?></span>
                    </div>
                </div>

                <div class="form-actions no-print">
                    <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
                    <a href="list_students.php" class="btn btn-secondary">Voir les étudiants</a>
                    <a href="index.php" class="btn btn-outline-primary">Retour au menu</a>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
