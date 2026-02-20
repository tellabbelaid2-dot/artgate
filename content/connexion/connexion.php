<?php
session_start();

// --- Configuration base de données ---
// IMPORTANT : changez ces valeurs selon votre environnement (XAMPP / hébergeur)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage basique
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $mot_de_passe === '') {
        header("Location: connexion.html?error=missing");
        exit;
    }

    // Préparation de la requête SQL
    $sql = "SELECT id_user, nom_user, prenom, mot_de_passe FROM utilisateurs WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id_user, $nom_user, $prenom, $hashed_password);
        $stmt->fetch();

        if (password_verify($mot_de_passe, $hashed_password)) {
            // Connexion OK → on stocke l'utilisateur en session
            $_SESSION['user'] = [
                'id' => $id_user,
                'nom' => $nom_user,
                'prenom' => $prenom,
                'email' => $email,
            ];

            // Redirection (303) vers l'accueil
            header("Location: ../../index.php", true, 303);
            exit;
        }
    }

    // Identifiants invalides
    header("Location: connexion.html?error=invalid");
    exit;
}

$conn->close();
?>