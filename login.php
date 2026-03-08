<?php
// login.php
session_name("admin_session");
session_start();

// Database connection constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dentacore');

$error = '';
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DENTACORE | SENTIMENTS Dental Clinic - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-light: #F4E4BC;
            --gold-dark: #B8860B;
            --charcoal: #2C2C2C;
            --dark-gray: #3D3D3D;
            --medium-gray: #6B6B6B;
            --light-gray: #F5F5F5;
            --pure-white: #FFFFFF;
            --soft-shadow: rgba(0, 0, 0, 0.08);
            --error-red: #DC3545;
            --success-green: #28A745;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #F5F5F5 0%, #E8E8E8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .back-to-site {
            position: fixed; top: 30px; right: 30px;
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--charcoal);
            font-size: 13px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 1px; background: rgba(255, 255, 255, 0.8);
            padding: 10px 18px; border-radius: 50px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease; backdrop-filter: blur(5px); z-index: 1000;
        }

        .back-to-site:hover { background: var(--pure-white); color: var(--gold-dark); transform: translateY(-2px); }

        .login-container {
            width: 100%; max-width: 420px;
            background: var(--pure-white); border-radius: 20px;
            box-shadow: 0 20px 60px var(--soft-shadow);
            overflow: hidden; position: relative;
        }

        .login-header-accent {
            height: 6px;
            background: linear-gradient(90deg, var(--gold-dark) 0%, var(--gold-primary) 50%, var(--gold-light) 100%);
        }

        .login-content { padding: 40px; }

        .brand-section { text-align: center; margin-bottom: 30px; }
        
        .logo-container {
            width: 90px; height: 90px; margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.3); position: relative;
        }

        .logo-container::before {
            content: ''; position: absolute; width: 80px; height: 80px;
            background: var(--pure-white); border-radius: 50%;
        }

        .logo-icon { font-size: 36px; color: var(--gold-primary); z-index: 1; position: relative; }

        .brand-name { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--charcoal); letter-spacing: 2px; margin-bottom: 5px; }
        .brand-subtitle { font-size: 12px; color: var(--medium-gray); text-transform: uppercase; letter-spacing: 3px; font-weight: 500; }
        .clinic-name { font-size: 14px; color: var(--gold-dark); margin-top: 8px; font-weight: 600; letter-spacing: 1px; }

        .divider { height: 1px; background: linear-gradient(90deg, transparent 0%, var(--gold-primary) 50%, transparent 100%); margin: 25px 0; opacity: 0.5; }

        /* --- ALIGNMENT FIX FOR ICONS --- */
        .form-group { margin-bottom: 20px; position: relative; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--charcoal); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }

        .input-wrapper { position: relative; display: flex; align-items: center; }

        .form-input {
            width: 100%;
            padding: 14px 45px 14px 45px; /* Added left & right padding to accommodate icons */
            border: 2px solid #E0E0E0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Montserrat', sans-serif;
            color: var(--charcoal);
            background: var(--pure-white);
            transition: all 0.3s ease;
        }

        .form-input:focus { outline: none; border-color: var(--gold-primary); box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1); }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%); /* Centers the icon vertically */
            color: var(--medium-gray);
            font-size: 16px;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%); /* Centers the eye icon vertically */
            color: var(--medium-gray);
            cursor: pointer;
            font-size: 16px;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .form-input:focus + .input-icon { color: var(--gold-primary); }
        /* ------------------------------- */

        .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; font-size: 13px; }
        .remember-me { display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--medium-gray); }
        .forgot-link { color: var(--gold-dark); text-decoration: none; font-weight: 600; }

        .login-btn {
            width: 100%; padding: 16px;
            background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
            color: var(--pure-white); border: none; border-radius: 12px;
            font-size: 15px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 2px; cursor: pointer; transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(212, 175, 55, 0.4);
        }

        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(212, 175, 55, 0.5); }

        .login-btn.loading { pointer-events: none; opacity: 0.8; }
        .login-btn.loading::after {
            content: ''; display: inline-block; width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.3); border-top-color: white;
            border-radius: 50%; animation: spin 0.8s linear infinite;
            margin-left: 10px; vertical-align: middle;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .alert { padding: 14px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 10px; }
        .alert-error { background: #FFF5F5; border-left: 4px solid var(--error-red); color: var(--error-red); }

        .login-footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #F0F0F0; }
        .footer-text { font-size: 12px; color: var(--medium-gray); line-height: 1.6; }
        .footer-address { font-size: 11px; color: var(--gold-dark); margin-top: 5px; font-weight: 500; }
    </style>
</head>
<body>

    <a href="index.php" class="back-to-site">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Website</span>
    </a>

    <div class="login-container">
        <div class="login-header-accent"></div>
        <div class="login-content">
            <div class="brand-section">
                <div class="logo-container">
                    <i class="fas fa-tooth logo-icon"></i>
                </div>
                <h1 class="brand-name">DENTACORE</h1>
                <p class="brand-subtitle">Dental Management System</p>
                <p class="clinic-name">SENTIMENTS DENTAL CLINIC</p>
            </div>

            <div class="divider"></div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST" id="loginForm">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i> <input type="email" name="email" class="form-input" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i> <input type="password" name="password" id="password" class="form-input" placeholder="Enter your password" required>
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i> </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    <span>Sign In</span>
                </button>
            </form>

            <div class="login-footer">
                <p class="footer-text">
                    © 2025 SENTIMENTS Dental Clinic<br>
                    <span class="footer-address">717 Lakandula St, Mabalacat City, Pampanga</span>
                </p>
            </div>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        // FIX: Reset button when page is shown (handles browser 'back' and errors)
        window.addEventListener('pageshow', function(event) {
            loginBtn.classList.remove('loading');
            loginBtn.innerHTML = '<span>Sign In</span>';
        });

        loginForm.addEventListener('submit', function() {
            loginBtn.classList.add('loading');
            loginBtn.innerHTML = '<span>Authenticating...</span>';
        });

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>