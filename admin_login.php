<?php
session_start();

// Admin credentials live in admin_config.php, which is kept out of git (see admin_config.example.php)
if (!file_exists(__DIR__ . '/admin_config.php')) {
    die('Admin login is not set up yet. Copy admin_config.example.php to admin_config.php and set a password.');
}
require __DIR__ . '/admin_config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraTours Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #0f172a;
            --navy-mid: rgba(4, 16, 47, 0.8);
            --gold: #1945c9;
            --gold-light: #03229d;
            --white: #f8f5ef;
            --grey: #ffffff;
            --error: #e05c5c;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: 'AURA TOURS';
            position: absolute;
            font-family: 'Playfair Display', serif;
            font-size: 11vw;
            font-weight: 700;
            color: rgba(219, 240, 244, 0.04);
            white-space: nowrap;
            letter-spacing: 0.2em;
            pointer-events: none;
            user-select: none;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .login-card {
            background: var(--navy-mid);
            border: 1px solid rgba(76, 132, 201, 0.2);
            border-radius: 3px;
            padding: 52px 48px;
            width: 420px;
            position: relative;
            box-shadow: 0 10px 10px rgba(2, 2, 10, 0.5);
            animation: fadeUp 0.6s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 48px; right: 48px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--white);
            letter-spacing: 0.02em;
        }

        .brand h1 span {
            color: var(--gold);
        }

        .brand p {
            font-size: 0.75rem;
            color: var(--grey);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 6px;
        }

        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--grey);
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 3px;
            padding: 13px 16px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.2s;
            outline: none;
        }

        .field input:focus {
            border-color: var(--gold);
        }

        .error-msg {
            background: rgba(224, 92, 92, 0.1);
            border: 1px solid rgba(224, 92, 92, 0.3);
            border-radius: 3px;
            color: var(--error);
            font-size: 0.85rem;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .btn-login {
            width: 100%;
            background: var(--gold);
            color: white;
            border: none;
            border-radius: 3px;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 8px;
        }

        .btn-login:hover { background: var(--gold-light); }
        .btn-login:active { transform: scale(0.99); }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: var(--grey);
            font-size: 0.8rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--gold); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <h1>Aura<span>Tours</span></h1>
            <p>Admin Panel</p>
        </div>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <label>Username</label>
                <input type="text" name="username" autocomplete="off" required>
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <a href="home.php" class="back-link">← Back to website</a>
    </div>
</body>
</html>