
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAX Stok Takip Programı - Giriş Yap / Kaydol</title>
    <style>
        /* Stil kodları (değişiklik yapılmadı) */
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #0078D7, #005bb5); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            color: #333; 
        }
        .container { 
            background-color: #fff; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); 
            text-align: center; 
            width: 100%; 
            max-width: 400px; 
        }
        .container img { 
            max-width: 165px; 
        }
        .logo { 
            width: 100px; 
            margin-bottom: 1rem; 
        }
        h1 { 
            margin-bottom: 1.5rem; 
            font-size: 1.8rem; 
            color: #0078D7; 
        }
        .tab { 
            display: flex; 
            justify-content: space-around; 
            margin-bottom: 1.5rem; 
            cursor: pointer; 
        }
        .tab div { 
            padding: 0.5rem 1rem; 
            border-bottom: 2px solid transparent; 
            transition: border-color 0.3s; 
        }
        .tab div.active { 
            border-color: #0078D7; 
            font-weight: bold; 
        }
        form { 
            display: none; 
            text-align: left; 
        }
        form.active { 
            display: block; 
        }
        label { 
            display: block; 
            margin-bottom: 0.5rem; 
            font-weight: bold; 
        }
        input[type="text"], input[type="password"], input[type="email"] { 
            width: 100%; 
            padding: 0.5rem; 
            margin-bottom: 1rem; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
        }
        button { 
            width: 100%; 
            padding: 0.75rem; 
            background-color: #0078D7; 
            border: none;
            border-radius: 5px; 
            color: #fff; 
            font-size: 1rem; 
            cursor: pointer; 
            transition: background-color 0.3s; 
        }
        button:hover { 
            background-color: #005bb5; 
        }
        .forgot-password { 
            display: block; 
            margin-top: 1rem; 
            text-align: right; 
            font-size: 0.9rem; 
            color: #0078D7; 
            text-decoration: none; 
        }
        .forgot-password:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="http://localhost/img/logo.webp" alt="Logo"><style type="text/css">
        img {
            width: 150px;
            height: auto;
            box-shadow: 0px 0px 20px black inset,
            10px -10px 2px gray,
            20px -20px 2px black;
        }
    </style>
        <h1>RAX Stok Takip Programı</h1>
        <div class="tab">
            <div id="login-tab" class="active">Giriş Yap</div>
            <div id="signup-tab">Kaydol</div>
        </div>
        <form id="login-form" class="active" action="login_handler.php" method="POST">
            <label for="login-email">E-posta</label>
            <input type="email" id="login-email" name="email" required>
            <label for="login-password">Şifre</label>
            <input type="password" id="login-password" name="password" required>
            <button type="submit">Giriş Yap</button>
        </form>
        <form id="signup-form" action="signup.php" method="POST">
            <label for="email">E-posta</label>
            <input type="email" id="signup-email" name="email" required>
            <label for="password">Şifre</label>
            <input type="password" id="signup-password" name="password" required>
            <button type="submit">Kaydol</button>
        </form>
    </div>
    <script>
        const loginTab = document.getElementById('login-tab');
        const signupTab = document.getElementById('signup-tab');
        const loginForm = document.getElementById('login-form');
        const signupForm = document.getElementById('signup-form');

        loginTab.addEventListener('click', () => {
            loginTab.classList.add('active');
            signupTab.classList.remove('active');
            loginForm.classList.add('active');
            signupForm.classList.remove('active');
        });

        signupTab.addEventListener('click', () => {
            signupTab.classList.add('active');
            loginTab.classList.remove('active');
            signupForm.classList.add('active');
            loginForm.classList.remove('active');
        });
    </script>
</body>
</html>
