
<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name == "" || $email == "" || $password == "") {

        $message = "All fields are required!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email!";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters!";

    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute(array($email));

        if ($check->rowCount() > 0) {

            $message = "Email already registered!";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute(array(
                $name,
                $email,
                $hashedPassword
            ));

            $message = "Registration Successful!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main-content">

    <section class="content-section">

        <h2>User Registration</h2>

        <?php if ($message != "") { ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <form method="POST" class="booking-form">

            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email Address</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password"
                   minlength="6" required>

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <p>Already have an account?
            <a href="login.php">Login Here</a>
        </p>

    </section>

</div>

</body>
</html>
