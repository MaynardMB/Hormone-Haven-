<?php
// register.php - handles the registration form submission

require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Collect and sanitize input
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // 2. Basic validation
    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        header("Location: register.html?error=" . urlencode("All fields are required."));
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.html?error=" . urlencode("Invalid email address."));
        exit;
    }

    if (strlen($password) < 6) {
        header("Location: register.html?error=" . urlencode("Password must be at least 6 characters."));
        exit;
    }

    if ($password !== $confirm) {
        header("Location: register.html?error=" . urlencode("Passwords do not match."));
        exit;
    }

    // 3. Check if username or email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: register.html?error=" . urlencode("Username or email already taken."));
        exit;
    }
    $check->close();

    // 4. Hash the password (never store plain text passwords)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 5. Insert the new user using a prepared statement
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        header("Location: login.html?success=" . urlencode("Account created! You can now log in."));
        exit;
    } else {
        header("Location: register.html?error=" . urlencode("Something went wrong. Please try again."));
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    // If someone visits register.php directly without submitting the form
    header("Location: register.html");
    exit;
}
?>
