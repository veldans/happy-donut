<?php
include 'header.php';
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    $stmt->execute();

    header("Location: login.php");
}
?>

<link rel="stylesheet" href="assets/style.css">
<div class="auth-container">
  <h2>Register</h2>
    <?php if (isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" class="auth-form">
        <input name="username" placeholder="Username" required>
        <input name="email" placeholder="Email" type="email" required>
        <input name="password" placeholder="Password" type="password" required>
        <button type="submit" class="btn">Register</button>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </form>
</div>

<?php include 'footer.php'; ?>