```php
<?php

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get information from the registration form
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check that all fields are filled in
    if ($username === "" || $email === "" || $password === "") {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Your password must contain at least 8 characters.";
        $messageType = "error";

    } else {

        // Find the user data file
        $file = dirname(__DIR__) . "/elsewhere-data/users.json";

        // Read existing users
        $users = json_decode(file_get_contents($file), true);

        if (!is_array($users)) {
            $users = [];
        }

        // Check whether the email is already registered
        $emailExists = false;

        foreach ($users as $user) {
            if (strtolower($user["email"]) === strtolower($email)) {
                $emailExists = true;
                break;
            }
        }

        if ($emailExists) {

            $message = "This email address is already registered.";
            $messageType = "error";

        } else {

            // Create a new user account
            $newUser = [
                "id" => count($users) > 0
                    ? max(array_column($users, "id")) + 1
                    : 1,
                "username" => $username,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            // Add the new account to the user list
            $users[] = $newUser;

            // Save the updated user list
            $saved = file_put_contents(
                $file,
                json_encode($users, JSON_PRETTY_PRINT),
                LOCK_EX
            );

            if ($saved !== false) {
                $message = "Your account has been created! You can now log in.";
                $messageType = "success";
            } else {
                $message = "Something went wrong while saving your account.";
                $messageType = "error";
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
    <title>Join ELSEWHERE</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-container">

        <section class="auth-form-section">

            <a href="index.php" class="auth-logo">elsewhere.</a>

            <div class="auth-content">
                <p class="auth-eyebrow">YOUR NEXT CHAPTER STARTS HERE</p>

                <h1>Create your account.</h1>

                <p class="auth-description">
                    A little place for all the places you'll go.
                </p>

                <form action="register.php" method="POST">

                    <?php if ($message !== ""): ?>
                        <p class="<?php echo $messageType; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           placeholder="Choose a username" required>

                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email"
                           placeholder="Your email address" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Create a password" required>

                    <button type="submit">Create account →</button>

                </form>

                <p class="auth-switch">
                    Already have an account?
                    <a href="login.php">Log in</a>
                </p>

            </div>

            <p class="auth-footer">© 2026 ELSEWHERE — MADE FOR THE JOURNEY.</p>

        </section>

        <section class="auth-image-section">
            <div class="auth-image-overlay">
                <p>COLLECT MOMENTS, NOT JUST MILES.</p>
                <h2>Every journey<br>has a story.</h2>
            </div>
        </section>

    </div>

</body>
</html>
```