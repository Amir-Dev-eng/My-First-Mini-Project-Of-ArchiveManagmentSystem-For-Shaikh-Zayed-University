<?php
include "connection.php"; // د DB کنکشن
session_start();

$message = "";

// Admin secret code
$admin_secret = "admin##**";

// Form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = "user";

    if (!empty($_POST['admin_code']) && $_POST['admin_code'] === $admin_secret) {
        $role = "admin";
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    if ($stmt->execute()) {
        // پیغام په پښتو
        $message = $role === 'admin' ? "اکاونټ د اډمین په توګه بریالی جوړ شو!" : "اکاونټ د کارونکي په توګه بریالی جوړ شو!";

        // Prevent form resubmission on refresh
        
        header("Location: ".$_SERVER['PHP_SELF']."?success=1&role=$role");
        exit();
    } else {
        $message = "ستونزه: " . $stmt->error;
    }
}

// Display success message after redirect
if (isset($_GET['success'])) {
    $role = $_GET['role'] ?? 'user';
    $message = $role === 'admin' ? "اکاونټ د اډمین په توګه بریالی جوړ شو!" : "ستاسو اکونټ په بریالیتوب سره راجسټر شه!!";
}
?>

<!DOCTYPE html>
<html lang="ps">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>اکونټ راجسټریشن</title>
<link rel="stylesheet" href="bootstrap-5.3.7-dist/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
       
    }
    .card {
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        background-color: #ffffffcc;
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
    a.login-link {
        display: block;
        margin-top: 15px;
        text-align: center;
        color: #2575fc;
        text-decoration: none;
    }
    a.login-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="card col-md-5 col-sm-8 col-11">
    <h3 class="text-center mb-4">Create an Account</h3>
    <hr>

    <?php if($message != ""): ?>
        <div class="alert <?php echo strpos($message,'بریالی')!==false ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="username" class="form-control" placeholder="خپل کارن نوم دننه کړئ" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" class="form-control" placeholder="خپل پټ نوم دننه کړئ" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">د اډمین کوډ (یوازې د اډمین لپاره)</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                <input type="text" name="admin_code" class="form-control" placeholder="که اړین وي اډمین کوډ دننه کړئ">
            </div>
        </div>

        <button type="submit" name="register" class="btn fw-bold btn-primary">
            <i class="bi bi-person-plus-fill"></i> register Account
        </button>

        <a href="index.php" class="login-link"><i class="bi bi-box-arrow-in-right"></i> Login here</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>