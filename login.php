<?php
// login.php - handles the login form submission

session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usernameOrEmail = trim($_POST['username'] ?? '');
    $password         = $_POST['password'] ?? '';

    if ($usernameOrEmail === '' || $password === '') {
        header("Location: login.html?error=" . urlencode("Please fill in both fields."));
        exit;
    }

    // Look up the user by username OR email
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the submitted password against the stored hash
        if (password_verify($password, $user['password'])) {
            // Success - start a session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: welcome.php");
            exit;
        } else {
            header("Location: login.html?error=" . urlencode("Incorrect password."));
            exit;
        }
    } else {
        header("Location: login.html?error=" . urlencode("No account found with that username/email."));
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    // If someone visits login.php directly without submitting the form
    header("Location: login.html");
    exit;
}
?>
