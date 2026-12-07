<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIPN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #e2e8f0;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card p-4 shadow-sm">

                <h3 class="text-center mb-4">Login SIPN</h3>

                <?php if ($error == 'gagal') { ?>
                    <div class="alert alert-danger">
                        Username atau password salah!
                    </div>
                <?php } ?>

                <form action="aksi_login.php" method="POST">

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Masukkan username"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>
                    </div>

                    <button type="submit" name="login"
                            class="btn btn-secondary w-100">
                        Login
                    </button>

                    <p class="text-center mt-3 mb-0">
                        Belum punya akun?
                        <a href="register.php">Register</a>
                    </p>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>