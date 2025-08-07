<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
     if (!$username || !$password) {
        echo "Username and password are required!";
        exit;
    }
    $usersFile = 'users.json';

    
    if (file_exists($usersFile)) {
        $users = json_decode(file_get_contents($usersFile), true);
    } else {
        $users = [];
    }

    foreach ($users as $user) {
        if ($user['username'] === $username) {
            echo "User Already Exist please login here <a href='./login.php'>LOGIN</a>";
            exit;
        }
    }

    $users[] = [
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ];

    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

    echo "Signup successful! <a href='login.php'>Login here</a>";
    exit;
}
?>

<form method="POST">
    <h2>Signup</h2>
    Username: <input name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Signup</button>
</form>
