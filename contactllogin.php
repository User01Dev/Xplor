<?php
// Database configuration
$host = 'localhost';
$dbname = 'xplor';
$username = 'root'; // Change if needed
$password = ''; // Change if needed

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    header("Location: index.html?error=database");
    exit();
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $nom = htmlspecialchars(strip_tags($_POST['nom']));
    $adresse = htmlspecialchars(strip_tags($_POST['adresse']));
    $message = htmlspecialchars(strip_tags($_POST['message']));
    
    // Validation
    $errors = [];
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }
    
    // Name validation (minimum 2 characters)
    if (strlen($nom) < 2) {
        $errors[] = "Le nom doit contenir au moins 2 caractères";
    }
    
    // Address validation
    if (strlen($adresse) < 5) {
        $errors[] = "L'adresse est trop courte";
    }
    
    // Message validation
    if (strlen($message) < 10) {
        $errors[] = "Le message doit contenir au moins 10 caractères";
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO contact (email, nom, adresse, message) 
                    VALUES (:email, :nom, :adresse, :message)";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':message', $message);
            
            if ($stmt->execute()) {
                header("Location: contactlogin.php?success=1");
                exit();
            } else {
                header("Location: contactlogin.php?error=insert");
                exit();
            }
        } catch(PDOException $e) {
            header("Location: contactlogin.php?error=db");
            exit();
        }
    } else {
        // Store errors in session and redirect back
        session_start();
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = [
            'email' => $email,
            'nom' => $nom,
            'adresse' => $adresse,
            'message' => $message
        ];
        header("Location: contactlogin.php?error=validation");
        exit();
    }
} else {
    // If not POST request, redirect to form
    header("Location: contactlogin.php");
    exit();
}
?>