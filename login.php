<?php
// ======================
// SIMPLE CMS LOGIN SYSTEM
// ======================
require "engine/sql.php"; // Make sure this defines $conn = new PDO(...);

// session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Login</title>
    <style>
        :root {
            --cms-bg: #0f172a;
            --cms-card: #111827;
            --cms-input: #020617;
            --cms-primary: #3b82f6;
            --cms-text: #e5e7eb;
            --cms-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial;
        }

        body.cms-login-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #020617, #0f172a, #020617);
            color: var(--cms-text);
            padding: 16px;
        }

        .cms-login-card {
            background: rgba(17, 24, 39, .9);
            backdrop-filter: blur(10px);
            padding: 36px 24px;
            width: 100%;
            max-width: 400px;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .4);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .cms-login-logo {
            text-align: center;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: .3px;
            margin-bottom: 28px;
        }

        .cms-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 18px;
        }

        .cms-label {
            font-size: 15px;
            color: var(--cms-muted);
        }

        .cms-input {
            background: var(--cms-input);
            border: 1px solid rgba(255, 255, 255, .08);
            color: var(--cms-text);
            padding: 16px 14px;
            border-radius: 14px;
            font-size: 17px;
        }

        .cms-input:focus {
            outline: none;
            border-color: var(--cms-primary);
        }

        .cms-btn-primary {
            width: 100%;
            padding: 16px 14px;
            border: none;
            border-radius: 14px;
            background: var(--cms-primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            font-size: 17px;
        }

        .cms-btn-primary:hover {
            opacity: .9;
        }

        .cms-error-box {
            background: rgba(239, 68, 68, .15);
            color: #fecaca;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 12px;
            text-align: center;
        }

        .cms-login-footer {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: var(--cms-muted);
        }

        @media (max-width: 480px) {
            .cms-login-card {
                max-width: 100%;
                min-height: 70vh;
                padding: 36px 24px;
            }

            .cms-login-logo {
                font-size: 28px;
                margin-bottom: 30px;
            }

            .cms-input,
            .cms-btn-primary {
                font-size: 18px;
                padding: 18px 14px;
            }
        }
    </style>
</head>

<body class="cms-login-body">
    <div class="cms-login-card">
        <div class="cms-login-logo">Admin Panel</div>

        <?php if ($error): ?>
            <div class="cms-error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="cms-field">
                <label class="cms-label">Username</label>
                <input autocomplete="AdminPanelUsername" class="cms-input" name="username" required>
            </div>
            <div class="cms-field">
                <label class="cms-label">Password</label>
                <input autocomplete="AdminPanelPassword" class="cms-input" type="password" name="password" required>
            </div>
            <button class="cms-btn-primary" type="submit">Sign in</button>
        </form>

        <div class="cms-login-footer">Secure CMS Login</div>
    </div>
</body>

</html>
