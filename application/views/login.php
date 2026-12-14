<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AsiaServ</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/asiaserv-logo.png') ?>" type="image/png">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            font-family: 'Poppins', sans-serif;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('<?= base_url('assets/img/log.jpg'); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #333;
        }

        .login-container {
            width: 100%;
            padding: 20px;
            display: flex; 
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 500px; 
            min-height: 620px;
            padding: 50px 40px; 
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15); 
            border: 1px solid rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease-in-out;
            text-align: center; 
        }

        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .login-card form {
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }

        .login-card img {
            max-width: 180px; 
            height: auto;
            margin: 0 auto 20px; 
            display: block;
            transition: transform 0.3s ease;
        }

        .login-card img:hover {
            transform: scale(1.03);
        }

        .login-card h3 {
            font-size: 30px;
            font-weight: 700;
            color: #007d91;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            text-align: left;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            display: block;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px 14px 45px; 
            font-size: 15px;
            border: 2px solid #e2e2e2;
            border-radius: 10px;
            background: rgba(255,255,255,0.95);
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #0097a7;
            box-shadow: 0 0 10px rgba(0,151,167,0.25);
            outline: none;
        }

        .input-icon-main {
            position: absolute;
            left: 14px; 
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 18px;
            pointer-events: none;
        }

        .toggle-password {
            position: absolute;
            right: 14px; 
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
            cursor: pointer;
            z-index: 10;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, #0097a7, #007d91);
            box-shadow: 0 4px 15px rgba(0, 125, 145, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .login-button:hover {
            background: linear-gradient(135deg, #007d91, #006c7a);
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 25px;
            font-size: 12px;
            color: #555;
            text-align: center;
        }

        .text-danger {
            color: #e3342f; 
            font-size: 12px;
            display: block;
            margin-top: 5px;
            text-align: left;
        }

        .alert-danger-custom {
            background-color: #fce8e6;
            color: #a51d12;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
            border: 1px solid #f5c2c1;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h3>Login</h3>
        <img src="<?= base_url('assets/img/asiaserv-logo.png'); ?>" alt="Logo AsiaServ">

        <?php if($this->session->flashdata('pesan_error')): ?>
            <div class="alert-danger-custom">
                <?= $this->session->flashdata('pesan_error'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= site_url('login/ceklogin') ?>" autocomplete="off">
            
            <div class="form-group">
                <label for="username">Account</label>
                <div class="input-icon-wrapper">
                    <input type="text" id="username" name="username" placeholder="Enter your username" value="<?= set_value('username'); ?>">
                    <span class="input-icon-main">👤</span> 
                </div>
                <?= form_error('username', '<small class="text-danger">', '</small>') ?>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group-wrapper" style="position: relative;">
                    <input type="password" id="password" name="pass" placeholder="Enter your password" style="padding-right: 45px;">
                    <span class="input-icon-main">🔒</span>
                    <span class="toggle-password" id="togglePassword">👁️</span> 
                </div>
                <?= form_error('pass', '<small class="text-danger">', '</small>') ?>
            </div>
            
            <button type="submit" class="login-button">Login</button>
        </form>
        
        <div class="footer-text">
            &copy; 2026 ASIASERV. All Rights Reserved
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                if (type === 'text') {
                    togglePassword.textContent = '🙈'; 
                } else {
                    togglePassword.textContent = '👁️'; 
                }
            });
        }
    });
</script>

</body>
</html>