<?php
include 'database.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_email    = trim($_POST['client_email']);
    $client_password = trim($_POST['client_password']);

    if (empty($client_email) || empty($client_password)) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT client_id, client_firstname, client_lastname, client_email, client_password FROM client WHERE client_email = ?");
        $stmt->execute([$client_email]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($client && password_verify($client_password, $client['client_password'])) {
            $_SESSION['client_id']   = $client['client_id'];
            $_SESSION['client_firstname'] = $client['client_firstname'];
            $_SESSION['client_lastname']  = $client['client_lastname'];
            $_SESSION['client_email'] = $client['client_email'];
        
            header('Location: Client/dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DMAC Dashboard - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body">
            <h1 class="text-center mb-4">Login</h1>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
              <div class="alert alert-success text-center"><?php echo $_SESSION['success']; ?></div>
              <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <form method="POST" action="">
              <div class="mb-3">
                <label for="client_email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="client_email" name="client_email" required>
              </div>
              <div class="mb-3">
                <label for="client_password" class="form-label">Password</label>
                <input type="password" class="form-control" id="client_password" name="client_password" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>
            </form>

            <p class="text-center mt-3">Don't have an account? <a href="register.php">Register here</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
