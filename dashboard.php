
<?php
session_start();

// Check user login
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

// Database connection
include 'dbconn.php';

$username = $_SESSION['username'];

// Fetch all charging station records
$sql = "SELECT * FROM charging_stations ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ChargePoint - Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f7f6;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: #123c32;
        }

        .navbar-brand {
            color: white !important;
            font-size: 25px;
            font-weight: bold;
        }

        /* Dashboard Heading */
        .dashboard-title {
            color: #123c32;
            font-weight: bold;
        }

        /* Carousel */
        .carousel-item img {
            height: 350px;
            object-fit: cover;
            filter: brightness(65%);
        }

        .carousel-caption {
            bottom: 80px;
        }

        .carousel-caption h3 {
            font-weight: bold;
        }

        /* Table Container */
        .main-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        /* Animated Gradient Header */
        .table thead th {
            background: linear-gradient(
                270deg,
                #123c32,
                #198754,
                #20a879,
                #123c32
            );

            background-size: 400% 400%;

            animation: gradientMove 6s ease infinite;

            color: white;
            padding: 14px;
            white-space: nowrap;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Table Row Animation */
        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #e2f5eb;
            transform: scale(1.01) translateY(-2px);
        }

        .table tbody td {
            padding: 12px;
        }

        .welcome-text {
            color: #123c32;
        }

    </style>

</head>

<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="dashboard.php">
            ⚡ ChargePoint
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="ms-auto d-flex flex-wrap gap-2 mt-3 mt-lg-0">

                <a href="export_pdf.php" class="btn btn-danger">
                    Generate PDF
                </a>

                <a href="export_csv.php" class="btn btn-success">
                    Generate Excel
                </a>

                <a href="add_station.php" class="btn btn-warning">
                    + Add Charging Station
                </a>

                <a href="logout.php" class="btn btn-outline-light">
                    Logout
                </a>

            </div>

        </div>

    </div>

</nav>


<!-- MAIN CONTENT -->

<div class="container-fluid mt-4">


    <!-- WELCOME MESSAGE -->

    <div class="mb-4">

        <h2 class="dashboard-title">
            Welcome to ChargePoint!
        </h2>

        <p class="welcome-text">
            Hello,
            <?php echo htmlspecialchars($username); ?>!

            Manage your EV charging stations from one place.
        </p>

    </div>


    <!-- BOOTSTRAP WELCOME TOAST -->

    <div class="toast-container position-fixed top-0 end-0 p-3">

        <div id="welcomeToast" class="toast text-bg-success border-0">

            <div class="d-flex">

                <div class="toast-body">

                    Welcome,
                    <?php echo htmlspecialchars($username); ?>!

                    Welcome to ChargePoint.

                </div>

                <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
                </button>

            </div>

        </div>

    </div>


    <!-- IMAGE CAROUSEL -->

    <div id="evCarousel"
        class="carousel slide mb-5"
        data-bs-ride="carousel">


        <!-- Indicators -->

        <div class="carousel-indicators">

            <button type="button"
                data-bs-target="#evCarousel"
                data-bs-slide-to="0"
                class="active">
            </button>

            <button type="button"
                data-bs-target="#evCarousel"
                data-bs-slide-to="1">
            </button>

            <button type="button"
                data-bs-target="#evCarousel"
                data-bs-slide-to="2">
            </button>

        </div>


        <div class="carousel-inner rounded">


            <!-- IMAGE 1 -->

            <div class="carousel-item active">

                <img
                    src="https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=1400"
                    class="d-block w-100"
                    alt="Fast Charging Stations">

                <div class="carousel-caption">

                    <h3>Fast Charging Stations</h3>

                    <p>
                        Powering the future with fast EV charging.
                    </p>

                </div>

            </div>


            <!-- IMAGE 2 -->

            <div class="carousel-item">

                <img
                    src="https://images.unsplash.com/photo-1593941707874-ef25b8b4a92b?w=1400"
                    class="d-block w-100"
                    alt="Public EV Charging">

                <div class="carousel-caption">

                    <h3>Public EV Charging</h3>

                    <p>
                        Making electric mobility accessible to everyone.
                    </p>

                </div>

            </div>
            <div class="carousel-item">

                <img
                    src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=1400"
                    class="d-block w-100"
                    alt="Smart Charging Infrastructure">

                <div class="carousel-caption">

                    <h3>Smart Charging Infrastructure</h3>

                    <p>
                        Building a cleaner and smarter future.
                    </p>

                </div>

            </div>

        </div>

        <button class="carousel-control-prev"
            type="button"
            data-bs-target="#evCarousel"
            data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>
        <button class="carousel-control-next"
            type="button"
            data-bs-target="#evCarousel"
            data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

    </div>
    <div class="main-card">


        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

            <h4 class="dashboard-title">
                Charging Station Records
            </h4>

            <a href="add_station.php" class="btn btn-success">
                + Add New Station
            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle text-center">
                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Station Name</th>

                        <th>Station Location</th>

                        <th>City</th>

                        <th>Connector Type</th>

                        <th>Power (kW)</th>

                        <th>Status</th>

                        <th>Technician Name</th>

                        <th>Technician Email</th>

                        <th>Last Inspection</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <!-- TABLE DATA -->

                <tbody>

                    <?php

                    if ($result && $result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {

                    ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['station_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['station_location']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['city']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['connector_type']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['charging_power']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['station_status']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['technician_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['technician_email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['last_inspection_date']); ?>
                        </td>

                        <td>

                            <a href="edit_station.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-primary btn-sm mb-1">
                                Edit
                            </a>

                            <a href="delete_station.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Are you sure you want to delete this charging station?');">

                                Delete

                            </a>

                        </td>

                    </tr>

                    <?php

                        }

                    } else {

                    ?>

                    <tr>

                        <td colspan="11" class="text-muted py-4">

                            No Charging Station Records Found.

                            Click Add New Station to insert records.

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer class="text-center mt-5 mb-3 text-muted">

    <p>
        © 2026 ChargePoint |
        Electric Vehicle Charging Management System
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

    window.addEventListener('load', function () {

        var toastElement = document.getElementById('welcomeToast');

        var toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();

    });

</script>


</body>
</html>
