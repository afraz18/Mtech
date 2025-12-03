<?php
session_start();
include 'config.php';

$error = "";

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin_users WHERE username = '$username'";
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
    <title>Admin Login | Mohphret Technologies</title>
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

        .login-container {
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

        .login-container:hover {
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

        .login-container img {
            width: 160px;
            filter: drop-shadow(0 8px 12px rgba(0, 43, 92, 0.2));
            transition: transform 0.3s ease;
        }

        .login-container img:hover {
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

        .btn {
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

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            background: linear-gradient(90deg, #00CFFF, #0072BC);
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 174, 239, 0.3);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .alert {
            color: #dc2626;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            padding: 0.75rem;
            border-radius: 0.75rem;
            background: rgba(239, 68, 68, 0.15);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        .register-link {
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }

        .register-link a {
            color: #00AEEF;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #00CFFF;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-container {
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
            .login-container img {
                width: 140px;
            }
            .input-group input {
                font-size: 0.9rem;
                padding: 0.75rem 1rem;
            }
            .btn {
                font-size: 0.9rem;
                padding: 0.75rem 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="logo-container">
        <img src="images/gallery/favicon.png" alt="Logo" class="mx-auto">
    </div>
    <h2>Admin Login</h2>

    <?php if (!empty($error)): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-6">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required class="w-full">
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required class="w-full">
        </div>

        <button type="submit" name="submit" class="btn">Login</button>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </form>
</div>
</body>
</html>