<!DOCTYPE html>
<?php
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

// Handle language change
if (isset($_GET['lang'])) {
    LanguageManager::getInstance()->setLanguage($_GET['lang']);
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required.';
    } else {
        $result = authenticate_user($username, $password, $user_type);
        
        if ($result['success']) {
            redirect($result['redirect']);
        } else {
            $error = $result['message'];
        }
    }
}

// Display logout success message
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success = 'You have been logged out successfully.';
}

// Display session expired message
if (isset($_GET['error']) && $_GET['error'] === 'session_expired') {
    $error = 'Your session has expired. Please login again.';
}
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>" dir="<?php echo getLanguageDirection(); ?>" class="<?php echo getLanguageClass(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('system_name'); ?> - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #22c55e 0%, #10b981 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: <?php echo getLanguageDirection(); ?>;
        }

        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo h1 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .logo p {
            color: #666;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .btn {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #22c55e 0%, #10b981 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
        }

        .error {
            color: #e74c3c;
            background: #ffeaea;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #e74c3c;
        }

        .success {
            color: #27ae60;
            background: #eafaf1;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #27ae60;
        }

        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }

        .forgot-password a {
            color: #22c55e;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .role-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #666;
        }

        .demo-credentials {
            background: #e8f4fd;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 0.8rem;
        }

        .demo-credentials h4 {
            color: #16a34a;
            margin-bottom: 0.5rem;
        }

        .demo-credentials p {
            margin: 0.3rem 0;
            color: #34495e;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1><?php echo t('system_short'); ?></h1>
            <p><?php echo t('maktab'); ?></p>
        </div>

        <!-- Language Selector -->
        <div class="language-selector" style="text-align: center; margin-bottom: 1rem;">
            <?php foreach (LanguageManager::getInstance()->getAvailableLanguages() as $code => $name): ?>
                <a href="?lang=<?php echo $code; ?>" 
                   style="margin: 0 5px; padding: 5px 10px; text-decoration: none; 
                          background: <?php echo $code === getCurrentLanguage() ? '#22c55e' : '#f0f0f0'; ?>;
                          color: <?php echo $code === getCurrentLanguage() ? 'white' : '#333'; ?>;
                          border-radius: 5px; font-size: 0.8rem;">
                    <?php echo $name; ?>
                </a>
            <?php endforeach; ?>
        </div>



        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="user_type"><?php echo t('login_as') ?: 'Login As'; ?>:</label>
                <select name="user_type" id="user_type" required>
                    <option value=""><?php echo t('select_role') ?: 'Select Role'; ?></option>
                    <option value="super_admin"><?php echo t('super_admin'); ?></option>
                    <option value="school_admin"><?php echo t('school_admin'); ?></option>
                    <option value="teacher"><?php echo t('teacher'); ?></option>
                    <option value="student"><?php echo t('student'); ?></option>
                    <option value="parent"><?php echo t('parent'); ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="username"><?php echo t('username'); ?>:</label>
                <input type="text" name="username" id="username" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password"><?php echo t('password'); ?>:</label>
                <input type="password" name="password" id="password" required>
            </div>

            <button type="submit" class="btn"><?php echo t('login') ?: 'Login'; ?></button>
        </form>

        <div class="demo-credentials">
            <h4><?php echo t('demo_credentials') ?: 'Demo Credentials'; ?>:</h4>
            <p><strong><?php echo t('super_admin'); ?>:</strong> admin / password</p>
            <p><strong><?php echo t('note') ?: 'Note'; ?>:</strong> <?php echo t('demo_note') ?: 'Other accounts can be created through Super Admin panel'; ?></p>
        </div>

        <div class="forgot-password">
            <a href="#" onclick="alert('Please contact your administrator for password reset.')">Forgot Password?</a>
        </div>
    </div>

    <script>
        // Auto-fill demo credentials when role is selected
        document.getElementById('user_type').addEventListener('change', function() {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            
            if (this.value === 'super_admin') {
                username.value = 'admin';
                password.value = 'password';
            } else {
                username.value = '';
                password.value = '';
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const userType = document.getElementById('user_type').value;
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;

            if (!userType) {
                alert('Please select a role.');
                e.preventDefault();
                return;
            }

            if (!username) {
                alert('Please enter your username.');
                e.preventDefault();
                return;
            }

            if (!password) {
                alert('Please enter your password.');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>