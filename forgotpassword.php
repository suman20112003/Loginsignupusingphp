<?php
$usersFile = __DIR__ . '/users.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if ($username === '' || $newPassword === '') {
        $error = "Please fill in all fields.";
    } else {
        $users = [];
        if (file_exists($usersFile)) {
            $users = json_decode(file_get_contents($usersFile), true) ?? [];
        }

        $found = false;
        foreach ($users as &$user) {
            if ($user['username'] === $username) {
                $user['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $found = true;
                break;
            }
        }

        if ($found) {
            // Save users
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
            $success = "Password changed successfully!";
        } else {
            $error = "Username not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>
    <h2>Forgot Password</h2>
    <?php if (!empty($error)): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p style="color:green"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username:<br>
            <input type="text" name="username" required>
        </label><br><br>
        <label>New Password:<br>
            <input type="password" name="new_password" required>
        </label><br><br>
        <button type="submit">Change Password</button>
    </form>
</body>
</html>