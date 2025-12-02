<?php

session_start();

$errors = [
  'login' => $_SESSION['login_error'] ?? '',
  'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form']);

function showError($error)
{
  return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm)
{
  return $formName === $activeForm ? 'active' : '';
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <div class="container">
    <section <?= isActiveForm('login', $activeForm); ?> id="login-form">
      <form action="authentication.php" method="post">
        <h2>Login</h2>
        <?= showError($errors['login']) ?>
        <div class="form-group">
          <label>Email:</label>
          <input type="email" name="email" required>
        </div>

        <div class="form-group">
          <label>Password:</label>
          <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
      </form>
    </section>
  </div>
</body>

</html>