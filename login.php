<?php
session_start();

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === TRUE) {
  echo "<script>window.location.href='./'</script>";
  exit;
}

require_once "./config.php";

$user_login_err = $user_password_err = $login_err = "";
$user_login = $user_password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user_login = trim($_POST["user_login"] ?? '');
  $user_password = trim($_POST["user_password"] ?? '');

  if (empty($user_login)) {
    $user_login_err = "Please enter your username or an email id.";
  }

  if (empty($user_password)) {
    $user_password_err = "Please enter your password.";
  }

  if (empty($user_login_err) && empty($user_password_err)) {
    $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
      mysqli_stmt_bind_param($stmt, "ss", $user_login, $user_login);
      if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) === 1) {
          mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
          if (mysqli_stmt_fetch($stmt) && password_verify($user_password, $hashed_password)) {
            $_SESSION["id"] = $id;
            $_SESSION["username"] = $username;
            $_SESSION["loggedin"] = TRUE;
            echo "<script>window.location.href='./'</script>";
            exit;
          } else {
            $login_err = "The email or password you entered is incorrect.";
          }
        } else {
          $login_err = "Invalid username or password.";
        }
      } else {
        echo "<script>alert('Oops! Something went wrong. Please try again later.');</script>";
        echo "<script>window.location.href='./login.php'</script>";
        exit;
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | User System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" />
  <link rel="icon" href="./img/favicon-16x16.png" type="image/x-icon" />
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
    .card-title {
      color: #ff4b6e;
      font-weight: 700;
      font-size: 1.75rem;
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
  </style>
</head>
<body>
  <main class="container py-5">
    <section class="row justify-content-center align-items-center min-vh-100">
      <div class="col-md-6 col-lg-5">

        <?php if (!empty($login_err)): ?>
          <div class="alert alert-danger"><?= $login_err; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
          <h2 class="card-title text-center mb-3">Welcome Back</h2>
          <p class="text-muted text-center mb-4">Please login to continue</p>

          <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" novalidate>
            <div class="mb-3">
              <label for="user_login" class="form-label">Email or Username</label>
              <input type="text" name="user_login" id="user_login" class="form-control <?= !empty($user_login_err) ? 'is-invalid' : ''; ?>" value="<?= htmlspecialchars($user_login); ?>" />
              <div class="invalid-feedback"><?= $user_login_err; ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="user_password" id="password" class="form-control <?= !empty($user_password_err) ? 'is-invalid' : ''; ?>" />
              <div class="invalid-feedback"><?= $user_password_err; ?></div>
            </div>

            <div class="form-check mb-3">
              <input type="checkbox" class="form-check-input" id="togglePassword" />
              <label class="form-check-label" for="togglePassword">Show Password</label>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Log In</button>
          </form>

          <hr class="my-4" />
          <p class="text-center mb-0">Don't have an account? <a href="./register.php">Sign Up</a></p>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
