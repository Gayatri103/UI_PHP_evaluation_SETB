
<?php

include 'dbcon.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone_number = trim($_POST['phone_number']);
    $date_of_birth = $_POST['date_of_birth'];
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $user_type = $_POST['user_type'];
    $preferred_vehicle = $_POST['preferred_vehicle'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "danger";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";
        $messageType = "danger";

    } elseif (!in_array($user_type, ['Individual', 'Business'], true)) {

        $message = "Invalid user type.";
        $messageType = "danger";

    } elseif (!in_array($preferred_vehicle, [
        'Two Wheeler',
        'Four Wheeler',
        'Commercial'
    ], true)) {

        $message = "Invalid preferred vehicle.";
        $messageType = "danger";

    } else {
        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
        $sql = $conn->prepare(
            "INSERT INTO Userinfo
            (full_name, email, password, phone_number,
            date_of_birth, address, city, user_type,
            preferred_vehicle)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssssss",
            $full_name,
            $email,
            $hashed_password,
            $phone_number,
            $date_of_birth,
            $address,
            $city,
            $user_type,
            $preferred_vehicle
        );

        if ($sql->execute()) {

            $message = "Registration successful! You can now login.";
            $messageType = "success";

        } else {

            if ($sql->errno == 1062) {

                $message = "This email is already registered.";

            } else {

                $message = "Registration failed. Please try again.";

            }

            $messageType = "danger";

        }

        $sql->close();

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | ChargePoint</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body {

            background: linear-gradient(
                120deg,
                #e0f2fe,
                #f0fdf4,
                #dbeafe
            );

            font-family: Arial, sans-serif;

            padding: 30px 0;

        }

        .register-card {

            max-width: 750px;

            margin: auto;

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

        .form-control,
        .form-select {

            padding: 11px;

            border-radius: 8px;

        }

        .register-btn {

            background: #198754;

            color: white;

            padding: 12px;

            font-weight: bold;

            border-radius: 8px;

        }

        .register-btn:hover {

            background: #146c43;

            color: white;

        }

    </style>

</head>

<body>


<div class="container">

    <div class="register-card">

        <!-- HEADING -->

        <div class="text-center mb-4">

            <div class="brand">⚡ ChargePoint</div>

            <h3 class="mt-3">Create Your Account</h3>

            <p class="text-muted">
                Register to manage EV charging stations
            </p>

        </div>


        <!-- MESSAGE -->

        <?php if (!empty($message)) { ?>

            <div class="alert alert-<?php echo $messageType; ?>">

                <?php echo htmlspecialchars($message); ?>

                <?php if ($messageType == "success") { ?>

                    <a href="login.php" class="fw-bold">
                        Login Here
                    </a>

                <?php } ?>

            </div>

        <?php } ?>


        <!-- REGISTRATION FORM -->

        <form method="POST" action="">


            <div class="row">


                <!-- 1 FULL NAME -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        name="full_name"
                        class="form-control"
                        placeholder="Enter full name"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- 2 EMAIL -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter email address"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- 3 PASSWORD -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Create password"
                        minlength="6"
                        required
                    >

                </div>


                <!-- 4 PHONE NUMBER -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Phone Number</label>

                    <input
                        type="tel"
                        name="phone_number"
                        class="form-control"
                        placeholder="Enter phone number"
                        maxlength="15"
                        required
                    >

                </div>


                <!-- 5 DATE OF BIRTH -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Date of Birth</label>

                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control"
                        required
                    >

                </div>


                <!-- 6 ADDRESS -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">Address</label>

                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        placeholder="Enter address"
                        maxlength="255"
                        required
                    >

                </div>


                <!-- 7 CITY -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">City</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control"
                        placeholder="Enter city"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- 8 USER TYPE -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">User Type</label>

                    <select
                        name="user_type"
                        class="form-select"
                        required
                    >

                        <option value="">Select User Type</option>

                        <option value="Individual">
                            Individual
                        </option>

                        <option value="Business">
                            Business
                        </option>

                    </select>

                </div>


                <!-- 9 PREFERRED VEHICLE -->

                <div class="col-md-12 mb-3">

                    <label class="form-label">
                        Preferred Vehicle
                    </label>

                    <select
                        name="preferred_vehicle"
                        class="form-select"
                        required
                    >

                        <option value="">Select Preferred Vehicle</option>

                        <option value="Two Wheeler">
                            Two Wheeler
                        </option>

                        <option value="Four Wheeler">
                            Four Wheeler
                        </option>

                        <option value="Commercial">
                            Commercial
                        </option>

                    </select>

                </div>


            </div>


            <!-- SUBMIT BUTTON -->

            <button type="submit" class="btn register-btn w-100">

                Register

            </button>


            <!-- LOGIN LINK -->

            <div class="text-center mt-4">

                Already have an account?

                <a href="login.php" class="text-success fw-bold">
                    Login Here
                </a>

            </div>


        </form>

    </div>

</div>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
