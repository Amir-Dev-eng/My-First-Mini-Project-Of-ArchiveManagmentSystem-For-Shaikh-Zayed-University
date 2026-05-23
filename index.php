<?php
session_start();
include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Find user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: add_letter.php");
        } else {
            header("Location: userletter_dashboard.php");
        }
        exit();
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            /* background: linear-gradient(to right, #6a11cb, #2575fc); */
            margin: 0;
        }
 
        header {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .card {
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            background-color: #ffffffcc;
            margin-top: 80px;
            /* height of header */
        }

        .card {
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            background-color: #ffffffcc;
            margin-top: 120px;
            /* دلته فاصله د header لپاره زیات شوه */
        }

        .btn-primary {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .input-group-text {
            background-color: #f0f0f0;
        }

        a.register-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #2575fc;
            text-decoration: none;
        }

        a.register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="text-center py-3  bg-primary text-white shadow-sm">
        <h2 class="fw-bold mb-1">د شیخ زاید پوهنتون</h2>
    <h5 class="mb-0">د آرشیف عمومي مدیریت ډیتابیس سیستم</h5>
    </header>

    <!-- Login Form -->
    <div class="card col-md-5 col-sm-8 col-11 mb-5">
        <h3 class="text-center mb-4">Login Form</h3>
        <hr>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" autocomplete="off" placeholder="Enter username" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" autocomplete="off" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-primary fw-bold">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

            <a href="registration.php" class="register-link"><i class="bi bi-person-plus-fill"></i> Create Account</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>