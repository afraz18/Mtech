<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
    <title>Admin Signup - Mohphret Technologies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v6.0.0/css/pro.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00AEEF, #0072BC);
            background-size: 400% 400%;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
            animation: gradientShift 10s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            padding: 3rem;
            border-radius: 2rem;
            box-shadow: 0 15px 40px rgba(0, 43, 92, 0.2);
            width: 100%;
            max-width: 480px;
            color: #002B5C;
            text-align: center;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .register-container:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 43, 92, 0.25);
        }

        .logo-container {
            background: linear-gradient(45deg, #00CFFF, #0072BC);
            padding: 1.5rem;
            border-radius: 1rem;
            display: inline-flex;
            margin-bottom: 2rem;
        }

        .register-container img {
            width: 160px;
            filter: drop-shadow(0 8px 12px rgba(0, 43, 92, 0.2));
            transition: transform 0.3s ease;
        }

        .register-container img:hover {
            transform: scale(1.08);
        }

        h2 {
            margin-bottom: 2rem;
            font-size: 2.5rem;
            font-weight: 700;
            color: #002B5C;
            text-shadow: 0 2px 4px rgba(0, 43, 92, 0.1);
        }

        .input-group {
            margin-bottom: 1.5rem;
            text-align: left;
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            border: 2px solid transparent;
            background: rgba(0, 174, 239, 0.1);
            color: #002B5C;
            font-size: 1rem;
            transition: all 0.3s ease;
            autocomplete: off;
        }

        .input-group input:focus {
            border-color: #00AEEF;
            background: rgba(0, 174, 239, 0.15);
            outline: none;
            box-shadow: 0 0 0 4px rgba(0, 174, 239, 0.2);
        }

        .input-group input::placeholder {
            color: #0072BC;
            opacity: 0.7;
        }

        button {
            margin-top: 2rem;
            background: linear-gradient(90deg, #00AEEF, #00CFFF);
            border: none;
            padding: 1rem 2rem;
            color: #002B5C;
            width: 100%;
            font-weight: 600;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        button:hover::before {
            left: 100%;
        }

        button:hover {
            background: linear-gradient(90deg, #00CFFF, #0072BC);
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 174, 239, 0.3);
        }

        button:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .error-msg {
            color: #dc2626;
            font-size: 0.9rem;
            margin-top: 1.5rem;
            padding: 0.75rem;
            border-radius: 0.75rem;
            background: rgba(239, 68, 68, 0.15);
            animation: pulse 2s infinite;
        }

        .success-msg {
            color: #16a34a;
            font-size: 0.9rem;
            margin-top: 1.5rem;
            padding: 0.75rem;
            border-radius: 0.75rem;
            background: rgba(34, 197, 94, 0.15);
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .login-link {
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }

        .login-link a {
            color: #00AEEF;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #00CFFF;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 2rem;
                margin: 1rem;
                max-width: 95%;
            }
            h2 {
                font-size: 2rem;
            }
            .logo-container {
                padding: 1rem;
            }
            .register-container img {
                width: 140px;
            }
            .input-group input {
                font-size: 0.9rem;
                padding: 0.75rem 1rem;
            }
            button {
                font-size: 0.9rem;
                padding: 0.75rem 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="register-container">
    <div class="logo-container">
        <img src="images/gallery/favicon.png" alt="Logo" class="mx-auto">
    </div>
    <h2>Admin Signup</h2>

    <form action="register_submit.php" method="POST" class="space-y-6">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required autocomplete="off">
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required autocomplete="off">
        </div>
        <button type="submit">Register</button>
    </form>

    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg">❌ Username already exists or registration failed.</p>
    <?php elseif (isset($_GET['success'])): ?>
        <p class="success-msg">✅ Registration successful! <a href="login.php">Login now</a></p>
    <?php endif; ?>

    <p class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>
</body>
</html>