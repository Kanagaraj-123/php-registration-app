
<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $host = getenv("DB_HOST");
    $port = (int)getenv("DB_PORT");
    $user = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");
    $database = getenv("DB_NAME");

$conn = new mysqli($host, $user, $password, $database, $port);

    if ($conn->connect_error) {
        die("Database connection failed.");
    }

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, phone) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $email, $phone);

    if ($stmt->execute()) {
        $message = "Registration successful! Welcome Raj, " .
                   htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    } else {
        $message = "Registration failed.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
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
