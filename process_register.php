<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $faculty = trim($_POST['faculty']);
    $address = trim($_POST['address']);

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $original_name = basename($_FILES["document"]["name"]);
    $safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
    $target_file = $target_dir . time() . '_' . $safe_name;
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($fileType != "pdf") {
        echo "Désolé, seuls les fichiers PDF sont autorisés.";
        $uploadOk = 0;
    }

    if ($_FILES["document"]["size"] > 5000000) {
        echo "Désolé, votre fichier est trop volumineux.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        echo "Désolé, votre fichier n'a pas été téléversé.";
    } else {
        if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone, faculty, address, document_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $phone, $faculty, $address, $target_file);

            if ($stmt->execute()) {
                $student_id = $stmt->insert_id;
                header("Location: receipt.php?id=$student_id");
                exit();
            } else {
                echo "Erreur: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Désolé, une erreur est survenue lors du téléversement du fichier.";
        }
    }
}

$conn->close();
?>
