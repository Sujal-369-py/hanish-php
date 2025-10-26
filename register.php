<?php
# Include connection
require_once "./config.php";

# Define variables and initialize with empty values
$username_err = $email_err = $password_err = "";
$username = $email = $password = "";

# Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  # Validate username
  if (empty(trim($_POST["username"]))) {
    $username_err = "Please enter a username.";
  } else {
    $username = trim($_POST["username"]);
    if (!ctype_alnum(str_replace(array("@", "-", "_"), "", $username))) {
      $username_err = "Username can only contain letters, numbers and symbols like '@', '_', or '-'.";
    } else {
      $sql = "SELECT id FROM users WHERE username = ?";
      if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_username);
        $param_username = $username;
        if (mysqli_stmt_execute($stmt)) {
          mysqli_stmt_store_result($stmt);
          if (mysqli_stmt_num_rows($stmt) == 1) {
            $username_err = "This username is already registered.";
          }
        } else {
          echo "<script>alert('Oops! Something went wrong. Please try again later.');</script>";
        }
        mysqli_stmt_close($stmt);
      }
    }
  }

  # Validate email 
  if (empty(trim($_POST["email"]))) {
    $email_err = "Please enter an email address";
  } else {
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $email_err = "Please enter a valid email address.";
    } else {
      $sql = "SELECT id FROM users WHERE email = ?";
      if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_email);
        $param_email = $email;
        if (mysqli_stmt_execute($stmt)) {
          mysqli_stmt_store_result($stmt);
          if (mysqli_stmt_num_rows($stmt) == 1) {
            $email_err = "This email is already registered.";
          }
        } else {
          echo "<script>alert('Oops! Something went wrong. Please try again later.');</script>";
        }
        mysqli_stmt_close($stmt);
      }
    }
  }

  # Validate password
  if (empty(trim($_POST["password"]))) {
    $password_err = "Please enter a password.";
  } else {
    $password = trim($_POST["password"]);
    if (strlen($password) < 8) {
      $password_err = "Password must contain at least 8 or more characters.";
    }
  }

  # Insert data if no errors
  if (empty($username_err) && empty($email_err) && empty($password_err)) {
    $sql = "INSERT INTO users(username, email, password) VALUES (?, ?, ?)";
    if ($stmt = mysqli_prepare($link, $sql)) {
      mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);
      $param_username = $username;
      $param_email = $email;
      $param_password = password_hash($password, PASSWORD_DEFAULT);
      if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registration completed successfully. Login to continue.');</script>";
        echo "<script>window.location.href='./login.php';</script>";
        exit;
      } else {
        echo "<script>alert('Oops! Something went wrong. Please try again later.');</script>";
      }
      mysqli_stmt_close($stmt);
    }
  }

  mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | User System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="./img/favicon-16x16.png" type="image/x-icon">
  <script defer src="./js/script.js"></script>
  <style>
    body {
      background: linear-gradient(to right, #ff758c, #ff7eb3);
      font-family: 'Poppins', sans-serif;
    }
    .card {
      border-radius: 1.5rem;
      background-color: rgba(255, 255, 255, 0.95);
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
      padding: 2rem;
    }
    h1 {
      color: #ff4b6e;
      font-weight: 700;
      font-size: 2rem;
    }
    label {
      font-weight: 500;
    }
    .form-control:focus {
      border-color: #ff4b6e;
      box-shadow: 0 0 0 0.2rem rgba(255, 75, 110, 0.25);
    }
    .btn-primary {
      background: #ff4b6e;
      border: none;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background: #ff758c;
    }
    a {
      color: #ff4b6e;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    .text-danger {
      font-size: 0.875rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row min-vh-100 justify-content-center align-items-center">
      <div class="col-lg-5">
        <div class="card">
          <h1 class="mb-3">Sign Up</h1>
          <p class="mb-4">Please fill this form to register</p>

          <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" novalidate>
            <div class="mb-3">
              <label for="username">Username</label>
              <input type="text" class="form-control <?= !empty($username_err) ? 'is-invalid' : ''; ?>" name="username" id="username" value="<?= $username; ?>">
              <small class="text-danger"><?= $username_err; ?></small>
            </div>

            <div class="mb-3">
              <label for="email">Email Address</label>
              <input type="email" class="form-control <?= !empty($email_err) ? 'is-invalid' : ''; ?>" name="email" id="email" value="<?= $email; ?>">
              <small class="text-danger"><?= $email_err; ?></small>
            </div>

            <div class="mb-3">
              <label for="password">Password</label>
              <input type="password" class="form-control <?= !empty($password_err) ? 'is-invalid' : ''; ?>" name="password" id="password" value="<?= $password; ?>">
              <small class="text-danger"><?= $password_err; ?></small>
            </div>

            <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="togglePassword">
              <label class="form-check-label" for="togglePassword">Show Password</label>
            </div>

            <div class="mb-3">
              <input type="submit" class="btn btn-primary form-control" name="submit" value="Sign Up">
            </div>

            <p class="mb-0">Already have an account? <a href="./login.php">Log In</a></p>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
