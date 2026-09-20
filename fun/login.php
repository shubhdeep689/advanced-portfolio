<?php

session_start();

require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['fun_user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '') {
        $errors[] = 'Please enter your username or email.';
    }

    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {

        $stmt = $conn->prepare(
            "SELECT id, username, email, password
             FROM fun_users
             WHERE username = ? OR email = ?
             LIMIT 1"
        );

        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {

            // Prevent session fixation
            session_regenerate_id(true);

            $_SESSION['fun_user_id'] = (int) $user['id'];
            $_SESSION['fun_username'] = $user['username'];
            $_SESSION['fun_email'] = $user['email'];

            header('Location: index.php');
            exit;

        } else {
            $errors[] = 'Incorrect username/email or password.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login — Fun Space</title>

    <link rel="stylesheet" href="fun.css">

</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <div class="auth-icon">
            🎮
        </div>

        <h1>Welcome Back</h1>

        <p class="auth-subtitle">
            Your private playground is waiting.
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


        <form method="POST">

            <div class="form-group">

                <label for="login">
                    Username or Email
                </label>

                <input
                    type="text"
                    id="login"
                    name="login"
                    placeholder="Enter username or email"
                    value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                    autocomplete="username"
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
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <button
                type="submit"
                class="auth-button"
            >
                Enter Fun Space 🚀
            </button>

        </form>


        <div class="auth-footer">

            New here?

            <a href="signup.php">
                Create an account
            </a>

        </div>


        <a href="../fun.php" class="back-link">
            ← Back
        </a>

    </div>

</div>

</body>

</html>