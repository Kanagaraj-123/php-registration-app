
<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);

    $message = "Registration successful! Welcome, " . $name;
}
?>

<!DOCTYPE html>
<html>
<head>
    <h1>Registration Form - My First DevOps Project</h1>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Registration Form</h1>

        <?php if ($message != ""): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name"
                   placeholder="Enter your name" required>

            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <input type="text" name="phone"
                   placeholder="Enter your phone number" required>

            <button type="submit">Register</button>
        </form>
    </div>

</body>
</html>
