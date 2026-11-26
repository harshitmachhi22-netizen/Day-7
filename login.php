
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {

        $message = "All fields are required!";

    } else {

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute(array($email));

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: index.php");
                exit();

            } else {

                $message = "Incorrect Email or Password!";

            }

        } else {

            $message = "Incorrect Email or Password!";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main-content">

    <section class="content-section">

        <h2>User Login</h2>

        <?php if ($message != "") { ?>

            <p style="color:red;">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

        <form method="POST" class="booking-form">

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   required>

            <button type="submit" name="login">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register Here</a>
        </p>

    </section>

</div>

</body>
</html>
