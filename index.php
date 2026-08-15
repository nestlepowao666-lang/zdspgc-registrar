<?php
session_start();
$error = '';
$success = '';
$action = $_GET['action'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'login') {
        if (!empty($username) && !empty($password)) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Please fill in all fields!';
        }
    } elseif ($action === 'signup') {
        if (empty($username) || empty($password)) {
            $error = 'Please fill in all fields to sign up!';
        } else {
            $_SESSION['registered_user'] = $username;
            $_SESSION['registered_pass'] = $password;
            $success = 'Account successfully created! You can now log in.';
            $action = 'login';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($action === 'signup') ? 'Sign Up' : 'Login'; ?> - ZDSPGC Registrar System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: #800000; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-card { background: #ffffff; padding: 40px; border-radius: 16px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .login-card h2 { color: #800000; font-size: 22px; margin-bottom: 8px; text-align: center; font-weight: 700; }
        .login-card p { color: #64748b; font-size: 13px; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        .form-group input:focus { outline: none; border-color: #800000; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(128, 0, 0, 0.1); }
        .btn-login { width: 100%; background-color: #800000; color: #ffffff; border: none; padding: 12px; font-size: 14px; font-weight: 600; border-radius: 8px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background-color: #660000; }
        .error-msg { background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; font-size: 12px; text-align: center; margin-bottom: 15px; font-weight: 500; }
        .success-msg { background-color: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; font-size: 12px; text-align: center; margin-bottom: 15px; font-weight: 500; }
        .switch-link { text-align: center; margin-top: 20px; font-size: 12px; color: #64748b; }
        .switch-link a { color: #800000; text-decoration: none; font-weight: 600; }
        .switch-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>ZDSPGC REGISTRAR</h2>
        <p><?php echo ($action === 'signup') ? 'Create a new account' : 'Please log in to access the system'; ?></p>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-msg"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="index.php?action=<?php echo $action; ?>" method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Enter username..." value="" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Enter password..." value="" required autocomplete="off">
            </div>
            <button type="submit" class="btn-login"><?php echo ($action === 'signup') ? 'Register Account' : 'Log In to System'; ?></button>
        </form>

        <div class="switch-link">
            <?php if ($action === 'signup'): ?>
                Already have an account? <a href="index.php?action=login">Log In</a>
            <?php else: ?>
                Don't have an account yet? <a href="index.php?action=signup">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>