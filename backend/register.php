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

$user_type = 'driver';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = $_POST['user_type'] ?? 'driver';
    
    $errors = [];
    
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($password)) $errors[] = "Password is required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";
    
    if ($user_type === 'admin') {
        $admin_count = getAdminCount();
        if ($admin_count >= MAX_ADMINS) {
            $errors[] = "Admin registration is currently closed. Maximum number of admins reached.";
        }
    }
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Email already exists";
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $approved = $user_type === 'driver';
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password, user_type, approved) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $email, $phone, $hashed_password, $user_type, $approved]);
        
        if ($user_type === 'admin') {
            $_SESSION['success'] = "Admin registration submitted! Your account needs approval from Super Admin.";
        } else {
            $_SESSION['success'] = "Registration successful! You can now login.";
        }
        
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - K@E Autohire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', 
            Tahoma, Geneva, Verdana, 
            sans-serif; 
        }
        body { 
            background: linear-gradient(135deg, #1a3a5f 0%, #2c5282 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px; 
        }
        .register-container { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 500px; 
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
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #333; 
            font-size: 0.95rem; 
        }
        input, select { 
            width: 100%; 
            padding: 15px; 
            border: 2px solid #e1e5e9; 
            border-radius: 8px; 
            font-size: 1rem; 
            transition: border-color 0.3s ease; 
        }
        input:focus, select:focus { 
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
            margin-top: 10px; 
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
        .login-link { 
            text-align: center; 
            margin-top: 25px; 
            padding-top: 20px; 
            border-top: 1px solid #e1e5e9; 
        }
        .login-link a { 
            color: #2c5282; 
            text-decoration: none; 
            font-weight: 600; 
        }
        .user-type-selector { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 20px; 
        }
        .user-type-option { 
            flex: 1; 
            text-align: center; 
            padding: 15px; 
            border: 2px solid #e1e5e9; 
            border-radius: 8px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
        }
        .user-type-option.selected { 
            border-color: #2c5282; 
            background: #f0f7ff; 
            color: #2c5282; 
        }
        .user-type-option input { 
            display: none; 
        }
        .admin-notice { 
            background: #fff3cd; 
            border: 1px solid #ffeaa7; 
            border-radius: 8px; 
            padding: 15px; 
            margin-bottom: 20px; 
            font-size: 0.9rem; 
            color: #856404; 
        }
        .password-strength { 
            margin-top: 5px; 
            font-size: 0.8rem; 
        }
        .strength-weak { 
            color: #e53e3e; 
        } 
        .strength-medium { 
            color: #d69e2e; 
        } 
        .strength-strong {
            color: #38a169;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">K@E AUTOHIRE</div>
        <div class="tagline">Create Your Account</div>
        
        <?php if (!empty($errors)): ?>
            <div class="error"><?php foreach ($errors as $error): ?><div><?php echo $error; ?></div><?php endforeach; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="user-type-selector">
                <label class="user-type-option <?php echo $user_type === 'driver' ? 'selected' : ''; ?>">
                    <input type="radio" name="user_type" value="driver" <?php echo $user_type === 'driver' ? 'checked' : ''; ?>>
                    <i class="fas fa-user"></i><br>Driver Account
                </label>
                <label class="user-type-option <?php echo $user_type === 'admin' ? 'selected' : ''; ?>">
                    <input type="radio" name="user_type" value="admin" <?php echo $user_type === 'admin' ? 'checked' : ''; ?>>
                    <i class="fas fa-user-shield"></i><br>Admin Account
                </label>
            </div>

            <?php if ($user_type === 'admin'): ?>
                <div class="admin-notice">
                    <i class="fas fa-info-circle"></i><strong>Admin Registration Notice:</strong> Only 2 admin accounts are allowed. Your account will require approval from Super Admin.
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" value="<?php echo $_POST['first_name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" value="<?php echo $_POST['last_name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" required onkeyup="checkPasswordStrength()">
                <div class="password-strength" id="passwordStrength"></div>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" id="confirmPassword" required onkeyup="checkPasswordMatch()">
                <div class="password-strength" id="passwordMatch"></div>
            </div>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Create Account</button>
        </form>
        
        <div class="login-link">Already have an account? <a href="login.php">Login here</a></div>
    </div>

    <script>
        document.querySelectorAll('.user-type-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.user-type-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input').checked = true;
                const adminNotice = document.querySelector('.admin-notice');
                if (this.querySelector('input').value === 'admin') {
                    if (!adminNotice) {
                        const notice = document.createElement('div');
                        notice.className = 'admin-notice';
                        notice.innerHTML = '<i class="fas fa-info-circle"></i><strong>Admin Registration Notice:</strong> Only 2 admin accounts are allowed. Your account will require approval from Super Admin.';
                        document.querySelector('form').insertBefore(notice, document.querySelector('.form-group'));
                    }
                } else if (adminNotice) adminNotice.remove();
            });
        });

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strength = document.getElementById('passwordStrength');
            if (password.length === 0) { strength.textContent = ''; return; }
            let score = 0;
            if (password.length >= 6) score++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) score++;
            if (password.match(/\d/)) score++;
            if (password.match(/[^a-zA-Z\d]/)) score++;
            if (score === 0) strength.textContent = '';
            else if (score <= 2) { strength.textContent = 'Weak password'; strength.className = 'password-strength strength-weak'; }
            else if (score === 3) { strength.textContent = 'Medium strength'; strength.className = 'password-strength strength-medium'; }
            else { strength.textContent = 'Strong password'; strength.className = 'password-strength strength-strong'; }
        }

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const match = document.getElementById('passwordMatch');
            if (confirmPassword.length === 0) { match.textContent = ''; return; }
            if (password === confirmPassword) { match.textContent = 'Passwords match'; match.className = 'password-strength strength-strong'; }
            else { match.textContent = 'Passwords do not match'; match.className = 'password-strength strength-weak'; }
        }
    </script>
</body>
</html>