<?php
include 'config.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        if (!$user['approved']) {
            if ($user['user_type'] === 'admin') {
                $error = "Admin account pending approval from Super Admin";
            } else {
                $error = "Account pending approval. Please contact administrator.";
            }
        } elseif ($user['status'] !== 'active') {
            $error = "Account is inactive. Please contact administrator.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['approved'] = $user['approved'];
            $_SESSION['is_super_admin'] = $user['is_super_admin'];
            
            if ($user['user_type'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        }
    } else {
        $error = "Invalid email or password";
    }
}

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - K@E Autohire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { 
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
             }
        body { 
            background: linear-gradient(135deg, #1a3a5f 0%, #2c5282 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            }
        .login-container {
            background: white; padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
            width: 100%; max-width: 450px; 
        }
        .logo { 
            text-align: center; 
            font-size: 2.5rem; 
            font-weight: bold; 
            color: #1a3a5f; 
            margin-bottom: 10px; 
        }
        .tagline { 
            text-align: center; 
            color: #666; 
            margin-bottom: 30px; 
            font-size: 1.1rem; 
        }
        .form-group {
             margin-bottom: 25px;
             }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; color: #333; 
            font-size: 0.95rem; 
        }
        input { 
            width: 100%;
            padding: 15px; 
            border: 2px solid #e1e5e9; 
            border-radius: 8px; 
            font-size: 1rem; 
            transition: border-color 0.3s ease; 
        }
        input:focus { 
            border-color: #2c5282; 
            outline: none; 
            box-shadow: 0 0 0 3px rgba(44, 82, 130, 0.1); 
        }
        .btn {
            width: 100%; 
            padding: 15px; 
            background: #2c5282; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-size: 1.1rem; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s ease; 
        }
        .btn:hover { 
            background: #1a3a5f; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(0,0,0,0.2); 
        }
        .error { 
            color: #e53e3e; 
            text-align: center; 
            margin-bottom: 20px; 
            padding: 12px; 
            background: #fef2f2; 
            border: 1px solid #fecaca; 
            border-radius: 8px; 
            font-size: 0.9rem; 
        }
        .success { 
            color: #22543d; 
            text-align: center; 
            margin-bottom: 20px; 
            padding: 12px; 
            background: #f0fff4; 
            border: 1px solid #9ae6b4; 
            border-radius: 8px; 
            font-size: 0.9rem; 
        }
        .register-link { 
            text-align: center; 
            margin-top: 25px; 
            padding-top: 20px; 
            border-top: 1px solid #e1e5e9; 
        }
        .register-link a { 
            color: #2c5282; 
            text-decoration: none; 
            font-weight: 600; 
        }
        .demo-accounts { 
            background: #f0f7ff; 
            padding: 15px; 
            border-radius: 8px; 
            margin-top: 20px; 
            font-size: 0.85rem; 
            color: #4a5568; 
        }
        .demo-accounts h4 { 
            margin-bottom: 
            8px; color: #2c5282; 
        }
        .account-type { 
            display: flex; 
            gap: 15px; 
            margin-bottom: 20px; 
        }
        .account-option { 
            flex: 1; 
            text-align: center; 
            padding: 12px; 
            border: 2px solid #e1e5e9; 
            border-radius: 8px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
        }
        .account-option.selected { 
            border-color: #2c5282; 
            background: #f0f7ff; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">K@E AUTOHIRE</div>
        <div class="tagline">Login to Your Account</div>
        
        <?php if (isset($error)): ?>
            <div class="error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</button>
        </form>
        
        <div class="register-link">Don't have an account? <a href="register.php">Create new account</a></div>

        <div class="demo-accounts">
            <h4>Demo Accounts:</h4>
            <div class="account-type">
                <div class="account-option" onclick="fillCredentials('superadmin@keautohire.com', 'password')">
                    <strong>Super Admin</strong><br><small>Full Access</small>
                </div>
                <div class="account-option" onclick="fillCredentials('admin@keautohire.com', 'password')">
                    <strong>Admin</strong><br><small>Management Access</small>
                </div>
                <div class="account-option" onclick="fillCredentials('driver@example.com', 'password')">
                    <strong>Driver</strong><br><small>User Access</small>
                </div>
            </div>
            <div><strong>Email:</strong> <span id="demoEmail">Click an account type</span></div>
            <div><strong>Password:</strong> password</div>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('input[name="password"]').value = password;
            document.getElementById('demoEmail').textContent = email;
            document.querySelectorAll('.account-option').forEach(opt => opt.classList.remove('selected'));
            event.target.classList.add('selected');
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.account-option').click();
        });
    </script>
</body>
</html>