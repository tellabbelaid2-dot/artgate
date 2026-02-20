<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "db"; 


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plain = $_POST['mot_de_passe'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || $plain === '') {
        header("Location: signup.html?error=missing");
        exit;
    }

    // Empêche les doublons d'e-mail
    $check = $conn->prepare("SELECT id_user FROM utilisateurs WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        header("Location: signup.html?error=exists");
        exit;
    }
    $check->close();

    $mot_de_passe = password_hash($plain, PASSWORD_BCRYPT);
    $sql = "INSERT INTO utilisateurs (nom_user, prenom, mot_de_passe, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nom, $prenom, $mot_de_passe, $email);

    if ($stmt->execute()) {
            header("Location: ../connexion.html?success=created");
            exit;
    } else {
        // Éviter d'afficher des erreurs SQL en production
        header("Location: signup.html?error=server");
        exit;
    }

    $stmt->close();
}

$conn->close();
?>
