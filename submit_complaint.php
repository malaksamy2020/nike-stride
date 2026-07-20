if ($_SERVER['REQUEST_METHOD'] === 'POST' && basename($_SERVER['PHP_SELF']) === 'submit_complaint.php') {
  require 'db.php';

  $name = $_POST['name'];
  $email = $_POST['email'];
  $message = $_POST['message'];
  $type = 'customization'; // You can allow the user to select complaint/customization if needed

  $stmt = $pdo->prepare("INSERT INTO complaints (user_email, type, message) VALUES (?, ?, ?)");

  try {
    $stmt->execute([$email, $type, $message]);
    echo "<script>alert('Submitted successfully.'); window.location.href='index.html';</script>";
  } catch (PDOException $e) {
    echo "<script>alert('Submission failed: " . $e->getMessage() . "'); history.back();</script>";
  }
}
?>