<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'register';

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
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <section <?= isActiveForm('register', $activeForm); ?> id="register-form">
            <form action="authentication.php" method="post">
                <h2>Sign Up</h2>
                <?= showError($errors['register']) ?>
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="first_name" placeholder="John" required><br><br>
                </div>

                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="last_name" placeholder="Doe" required>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" placeholder="johndoe@gmail.com" required>
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="doe17John!" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password:</label>
                    <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" requireed>
                        <option value="">--Select Role--</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" name="sign_up">Sign Up</button>

                <p>Already have an account? <a href="index.php">Login</a></p>
            </form>
        </section>
    </div>
</body>

</html>