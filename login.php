
<?php
session_start();
include 'dbcon.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {

            // Create session
            session_regenerate_id(true);

            $_SESSION['userid'] = $user['id'];
            $_SESSION['username'] = $user['full_name'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid email or password!";
        }

    } else {
        $error = "Invalid email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | ChargePoint</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #e0f2fe, #f0fdf4, #dbeafe);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
        }

        .brand {
            color: #198754;
            font-size: 30px;
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .login-btn {
            background: #198754;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }

        .login-btn:hover {
            background: #146c43;
            color: white;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">

            <div class="brand">⚡ ChargePoint</div>

            <h4 class="mt-3">Welcome Back!</h4>

            <p class="text-muted">Login to manage EV charging stations</p>

        </div>
        <?php if (!empty($error)) { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <!-- Login Form -->
        <form method="POST" action="">

            <div class="mb-3">

                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit" class="btn login-btn w-100">
                Login
            </button>

        </form>

        <div class="text-center mt-4">

            <p class="mb-0">
                Don't have an account?

                <a href="register.php" class="text-success fw-bold">
                    Register Here
                </a>
            </p>

        </div>

</div>
</body>
</html>

