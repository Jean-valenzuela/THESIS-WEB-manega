<?php
include 'database.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_firstname   = trim($_POST['client_firstname']);
    $client_lastname    = trim($_POST['client_lastname']);
    $client_contact     = trim($_POST['client_contact']);
    $client_email       = trim($_POST['client_email']);
    $client_password    = trim($_POST['client_password']);
    $confirm_password   = trim($_POST['confirm_password']);

    if (empty($client_firstname) || empty($client_lastname) || empty($client_contact) || empty($client_email) || empty($client_password)) {
        $error = 'All fields are required.';
    } elseif ($client_password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($client_password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT client_id FROM client WHERE client_email = ?");
        $stmt->execute([$client_email]);

        if ($stmt->rowCount() > 0) {
            $error = 'Email already exists.';
        } else {
            $hashed_password = password_hash($client_password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO client (client_firstname, client_lastname, client_contact, client_email, client_password) VALUES (?,?,?,?,?)");
            if ($stmt->execute([$client_firstname, $client_lastname, $client_contact, $client_email, $hashed_password])) {
                $_SESSION['success'] = "Registration successful! Please login.";
                header('Location: login.php');
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Registration</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    
  </style>
</head>


<body >
  
  
<main class="bg-light d-flex justify-content-center align-items-center vh-100">
  

  <div class="registration-container card shadow p-4" style="width: 500px;">
    
    
    <h2 class="text-center mb-4">Create Account</h2>

    <?php if (!empty($error)): ?>
  <div class="alert alert-danger text-center"><?php echo $error; ?></div>
<?php endif; ?>

    <form id="registrationForm" method="POST" action="">
      <!-- Full Name -->
      <div class="row">
      <div class="mb-3 col">
        <label for="firstname" class="form-label">First Name</label>
        <input type="text" class="form-control" id="client_firstname" name="client_firstname" required>
      </div>
      <div class="mb-3 col">
        <label for="lastname" class="form-label">Last Name</label>
        <input type="text" class="form-control" id="client_lastname" name="client_lastname" required>
      </div>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Contact Number</label>
        <input type="text" class="form-control" id="client_contact" name="client_contact" required>
      </div>
      <!-- Email -->
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="client_email" name="client_email" required>
      </div>
      
      <!-- Password -->
      <div class="row">
      <div class="mb-3 col">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="client_password" name="client_password" required>
      </div>
      <!-- Confirm Password -->
      <div class="mb-3 col">
        <label for="confirmPassword" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
      </div>
      </div>
      <!-- Submit -->
      <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
      <p class="text-center">Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</main>

</body>
</html>
