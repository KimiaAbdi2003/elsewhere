<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Find the file containing registered users
    $file = dirname(__DIR__) . "/elsewhere-data/users.json";

    // Read the saved users
    $users = json_decode(file_get_contents($file), true);

    if (!is_array($users)) {
        $users = [];
    }

    // Look for the account with this email
    $loggedIn = false;

    foreach ($users as $user) {

        if (strtolower($user["email"]) === strtolower($email)
            && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            $loggedIn = true;
            break;
        }
    }

    if ($loggedIn) {
        header("Location: index.php");
        exit;
    } else {
        $message = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — ELSEWHERE</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-container">

        <section class="auth-form-section">

            <a href="index.php" class="auth-logo">elsewhere.</a>

            <div class="auth-content">

                <p class="auth-eyebrow">WELCOME BACK</p>

                <h1>Good to see you again.</h1>

                <p class="auth-description">
                    Your next adventure is waiting.
                </p>

                <form action="login.php" method="POST">

                    <?php if ($message !== ""): ?>
                        <p class="error">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>

                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Your email address"
                        required
                    >

                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Your password"
                        required
                    >

                    <button type="submit">Log in →</button>

                </form>

                <p class="auth-switch">
                    Don't have an account?
                    <a href="register.php">Sign up</a>
                </p>

            </div>

            <p class="auth-footer">
                © 2026 ELSEWHERE — MADE FOR THE JOURNEY.
            </p>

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
