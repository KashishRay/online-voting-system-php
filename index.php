<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>voting system</title>
</head>
<body>
    <?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2, #ff6a00, #f83600);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-card {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }

        .login-card .form-control {
            padding-left: 40px;
        }

        .form-group {
            position: relative;
        }

        .form-icon {
            position: absolute;
            left: 15px;
            top: 10px;
            color: #888;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #2575fc;
            text-align: center;
            margin-bottom: 20px;
        }

        .dropdown-role select {
            padding-left: 35px;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo">🗳️ VoteSmart</div>
    <h4 class="text-center mb-4">Login to Continue</h4>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST" action="partical/action/login.php">

        <!-- Username -->
        <div class="mb-3 form-group">
            <i class="bi bi-person form-icon"></i>
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <!-- Password -->
        <div class="mb-3 form-group">
            <i class="bi bi-lock form-icon"></i>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <!-- Role Dropdown -->
        <div class="mb-3 form-group dropdown-role">
            <i class="bi bi-person-badge form-icon"></i>
            <select name="standard" class="form-control" required>
                <option value="" disabled selected>Select Role</option>
                <option value="voter">Voter</option>
                <option value="group">Group</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>

        <p class="text-center">Don't have an account? <a href="./partical/action/register.php">Register here</a></p>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

</body>
</html>