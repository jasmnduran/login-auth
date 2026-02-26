<?php
session_start();
require 'vendor/autoload.php';
require __DIR__ . '/config/db.php';

// redirect if already logged in
if (isset($_SESSION['email'])) {
    header("Location: welcome.php");
    exit();
}

$login_error = '';

// handle local email/password login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email'])) {
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $login_error = 'Invalid form submission.';
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];
        // note: existing database stores the bcrypt hash in `password` column
        $stmt = $conn->prepare('SELECT id,email,password,name FROM users WHERE email = ?');
        if (! $stmt) {
            die('DB prepare failed: ' . $conn->error);
        }
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['name'] = $row['name'];
                header('Location: welcome.php');
                exit();
            } else {
                $login_error = 'Incorrect password.';
                // debug output on server error log
                error_log('password_verify failed for email '. $email .', hash='. $row['password']);
            }
        } else {
            $login_error = 'No account found with that email.';
        }
    }
}

// generate CSRF token if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Google client for OAuth
$client = new Google_Client();
$client->setClientId('329994807347-s8k5mdaa16mus96s48bgcm7v0d0t5pkm.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/login-auth/oauth2callback.php');
$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | My App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e7e34 0%, #2d9a5a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        h2 {
            color: #1e7e34;
            margin-bottom: 20px;
            font-size: 24px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }
        input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        button[type="submit"] {
            background-color: #1e7e34;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        button[type="submit"]:hover {
            background-color: #155d25;
        }
        .divider {
            margin: 20px 0;
            display: flex;
            align-items: center;
            text-align: center;
            color: #888;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }
        .google-btn {
            display: inline-block;
            transition: transform 0.3s ease;
        }
        .google-btn:hover {
            transform: scale(1.02);
        }
        img {
            max-width: 100%;
            height: auto;
        }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Welcome Back</h2>
        <?php if ($login_error): ?>
            <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign In</button>
        </form>
        <div class="divider">or</div>
        <a href="<?php echo htmlspecialchars($login_url); ?>" class="google-btn">
            <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png" alt="Sign in with Google">
        </a>
    </div>
</body>
</html>