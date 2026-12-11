
<?php
require_once "includes/session.php";
require_once "includes/csrf.php";

$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NIBBSS CONNECT</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-header">
            <div class="login-logo">N</div>
            <h1>NIBBSS <span>CONNECT</span></h1>
            <p>Welcome back! Sign in to continue.</p>
        </div>

        <form id="loginForm" action="auth/login.php" method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="role">Select your role</label>
            <select id="role" name="role" required>
                <option value="">Choose your role</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
                <option value="admin">Administrator</option>
                <option value="cafeteria_worker">Cafeteria Worker</option>
            </select>

            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="login-button">
                Sign In
            </button>

        </form>

        <p class="login-footer">
            <a href="index.html">← Back to homepage</a>
        </p>

    </div>

    <script src="login.js"></script>
</body>
</html>
