<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff7a00, orange);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease;
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ff7a00;
        }

        .form-control:focus {
            border-color: #ff7a00;
            box-shadow: 0 0 5px rgba(255,122,0,0.5);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, orange, #ff7a00);
            border: none;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .logo {
            text-align: center;
            font-size: 30px;
            margin-bottom: 10px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>

<body>

<div class="login-card">

    <div class="logo">🔐</div>
    <h2>Login Admin</h2>

    <form method="POST" action="proses_login.php">
        
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" class="btn btn-login text-white">Login</button>

    </form>

</div>

</body>
</html>