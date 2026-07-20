

// login.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && basename($_SERVER['PHP_SELF']) === 'login.php') {
  require 'db.php';

  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password'])) {
    echo "<script>alert('Login successful.'); window.location.href='index.html';</script>";
  } else {
    echo "<script>alert('Invalid email or password.'); history.back();</script>";
  }
}
