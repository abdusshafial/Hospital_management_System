<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = mysqli_prepare($conn, "SELECT username, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $username, $hash);

        if (mysqli_stmt_fetch($stmt)) {
                if (password_verify($password, $hash)) {
                        if (session_status() === PHP_SESSION_NONE) session_start();
                        $_SESSION['user'] = $username;
                        header("Location: dashboard.php");
                        exit;
                }
        }

        mysqli_stmt_close($stmt);
        $error = "Invalid credentials";
}
?>

<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="card card-body">
            <h2 class="mb-3">Login</h2>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button class="btn btn-primary" name="login">Login</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>