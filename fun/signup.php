<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['fun_user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = '';
$validInviteCode = fun_invite_code();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $inviteCode = trim($_POST['invite_code'] ?? '');

    if ($validInviteCode === null) {
        $errors[] = 'Invitation access is not configured on this server.';
    } elseif ($inviteCode !== $validInviteCode) {
        $errors[] = 'Invalid invite code.';
    }

    if ($username === '') {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must contain at least 3 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if (empty($errors)) {

        // Check username/email
        $stmt = $conn->prepare(
            "SELECT id FROM fun_users WHERE username = ? OR email = ? LIMIT 1"
        );

        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = 'Username or email is already registered.';
        }

        $stmt->close();
    }

    if (empty($errors)) {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            "INSERT INTO fun_users (username, email, password)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            'sss',
            $username,
            $email,
            $hashedPassword
        );

        if ($stmt->execute()) {

            $success = 'Account created successfully! You can now login.';

            $_POST = [];

        } else {
            $errors[] = 'Something went wrong while creating your account.';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Join Fun Space</title>

    <link rel="stylesheet" href="fun.css">
</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <div class="auth-icon">
            🚀
        </div>

        <h1>Join the Fun Space</h1>

        <p class="auth-subtitle">
            This space is private and invite-based.
            Use your personal invite code to continue.
        </p>

        <?php if (!empty($errors)): ?>

            <div class="alert error">

                <?php foreach ($errors as $error): ?>

                    <div>
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <?php if ($success !== ''): ?>

            <div class="alert success">
                <?= htmlspecialchars($success) ?>
            </div>

            <a href="login.php" class="auth-button">
                Continue to Login →
            </a>

        <?php else: ?>

            <form method="POST">

                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Your nickname"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="invite_code">
                        Invite Code
                    </label>

                    <input
                        type="text"
                        id="invite_code"
                        name="invite_code"
                        placeholder="Enter your private invite code"
                        autocomplete="off"
                        required
                    >

                </div>


                <button type="submit" class="auth-button">
                    Create Account 🚀
                </button>

            </form>

        <?php endif; ?>


        <div class="auth-footer">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </div>

        <a href="../fun.php" class="back-link">
            ← Back
        </a>

    </div>

</div>

</body>
</html>