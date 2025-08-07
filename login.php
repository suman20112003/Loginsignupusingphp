<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $usersFile = 'users.json';

    if (!file_exists($usersFile)) {
        echo "No users registered!";
        exit;
    }

    $users = json_decode(file_get_contents($usersFile), true);

    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit;
        }
    }

    echo "Invalid username or password!";
    echo '<br><a href="forgotpassword.php">Forgot Password Page </a>';
}
?>

<form method="POST">
    <h2>Login</h2>
    Username: <input name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
